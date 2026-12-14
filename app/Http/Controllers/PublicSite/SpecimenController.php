<?php

namespace App\Http\Controllers\PublicSite;

use App\Http\Controllers\Controller;
use App\Models\Collector;
use App\Models\Herbarium;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class SpecimenController extends Controller
{
    private const PLACEHOLDERS = ['name1', '-', '--', 'n/a', 'na', 'nil', 'null'];

    public function __invoke(Request $request, string $collection): View
    {
        $records = Herbarium::query()
            ->where('collection_number', $collection)
            ->with([
                'genus', 'family', 'place', 'taluk', 'district', 'state',
                'images' => fn ($query) => $query->orderBy('id'),
            ])
            ->orderBy('id')
            ->get();

        abort_if($records->isEmpty(), 404);

        // A collection can span several records; the first one describes it.
        $specimen = $records->first();

        $images = $records->flatMap->images
            ->filter(fn ($image) => Storage::disk('public')->exists('herbarium/'.$image->filename))
            ->values();

        $collectorIds = $specimen->collectorIds();
        $collectorsById = Collector::query()->whereKey($collectorIds)->get()->keyBy('id');
        $collectors = $collectorIds
            ->mapWithKeys(fn ($id) => [$id => trim((string) $collectorsById->get($id)?->display_collector)])
            ->filter();

        $neighbour = fn () => Herbarium::query()->onePerCollection()
            ->with(['genus', 'images' => fn ($query) => $query->orderBy('id')]);
        $before = $neighbour()->where('herbarium.id', '<', $specimen->id)->orderByDesc('herbarium.id')->limit(2)->get()->reverse()->values();
        $after = $neighbour()->where('herbarium.id', '>', $specimen->id)->orderBy('herbarium.id')->limit(3)->get();

        // A window of four records around this one; it slides when near either end.
        $strip = $before->concat([$specimen])->concat($after);
        $strip = $strip->slice(min(max($before->count() - 2, 0), max($strip->count() - 4, 0)), 4)->values();

        return view('public.specimen', [
            'specimen' => $specimen,
            'images' => $images,
            'vernacular' => $this->present($specimen->vernacular_name) ? $specimen->vernacular_name : null,
            'summary' => $this->summary($specimen, $collectors),
            'sections' => $this->sections($specimen),
            'previous' => $before->last(),
            'next' => $after->first(),
            'strip' => $strip,
            'backUrl' => $this->resultsUrl($request),
        ]);
    }

    /**
     * The headline rows under the name. Each value links to Explore with that filter applied.
     *
     * @param  Collection<int, string>  $collectors  names keyed by collector id
     * @return array<int, array{icon: string, label: string, values: array<int, array{text: string, url: ?string}>}>
     */
    private function summary(Herbarium $specimen, Collection $collectors): array
    {
        $date = $specimen->collected_on ? Carbon::parse($specimen->collected_on) : null;
        $value = fn (mixed $text, ?string $url) => $this->present($text) ? [['text' => (string) $text, 'url' => $url]] : [];

        $rows = [
            ['icon' => 'leaf', 'label' => 'Family', 'values' => $value($specimen->family?->family, $this->explore('family', $specimen->family_id))],
            ['icon' => 'pin', 'label' => 'Location', 'values' => $value($specimen->place?->name, $this->explore('place', $specimen->place_id))],
            ['icon' => 'calendar', 'label' => 'Collected', 'values' => $value($date?->format('d M Y'), $this->explore('year', $date?->format('Y')))],
            ['icon' => 'person', 'label' => 'Collectors', 'values' => $collectors
                ->map(fn (string $name, int $id) => ['text' => $name, 'url' => $this->explore('collector', $id)])
                ->values()->all()],
        ];

        return array_values(array_filter($rows, fn (array $row) => $row['values'] !== []));
    }

    /**
     * The titled tables of the record, leaving out empty rows and empty sections.
     *
     * @return array<string, array<string, array{text: string, url: ?string}>>
     */
    private function sections(Herbarium $specimen): array
    {
        $sections = [
            'Collection details' => [
                'Collection number' => $specimen->collection_number,
                'Accession number' => $specimen->herbarium_number,
                'Herbarium' => 'AURO',
                'Habit' => $specimen->habit,
                'Micro habitat' => $specimen->micro_habitat,
                'Forest type' => $specimen->forest,
                'Frequency' => $specimen->frequency,
                'Phenology' => $specimen->phenology,
            ],
            'Location' => [
                'Place' => $specimen->place?->name,
                'Taluk' => $specimen->taluk?->name,
                'District' => $specimen->district?->name,
                'State' => $specimen->state?->name,
                'Latitude' => $specimen->latitude,
                'Longitude' => $specimen->longitude,
                'Altitude' => $specimen->altitude,
            ],
            'Description' => [
                'Description' => $specimen->description,
                'Leaf' => $specimen->leaf,
                'Flower' => $specimen->flower,
                'Fruit' => $specimen->fruit,
                'Seeds' => $specimen->seeds,
            ],
            'Field observations' => [
                'Association' => $specimen->association,
                'Notes' => $specimen->notes,
            ],
        ];
        $links = [
            'Place' => $this->explore('place', $specimen->place_id),
            'District' => $this->explore('district', $specimen->district_id),
        ];

        return collect($sections)
            ->map(fn (array $rows) => collect($rows)
                ->filter(fn (mixed $text) => $this->present($text))
                ->map(fn (mixed $text, string $label) => ['text' => (string) $text, 'url' => $links[$label] ?? null])
                ->all())
            ->filter()
            ->all();
    }

    /** A value counts as nothing when blank or a known import placeholder. */
    private function present(mixed $value): bool
    {
        return is_scalar($value) && filled($value) && ! in_array(strtolower(trim((string) $value)), self::PLACEHOLDERS, true);
    }

    private function explore(string $filter, int|string|null $value): ?string
    {
        return $value ? route('public.explore', [$filter => $value]) : null;
    }

    /** Return to the filtered Explore page the visitor came from, if any. */
    private function resultsUrl(Request $request): string
    {
        $referrer = parse_url($request->headers->get('referer', ''));

        if (($referrer['host'] ?? null) === $request->getHost()
            && ($referrer['path'] ?? null) === route('public.explore', [], false)) {
            return route('public.explore').(isset($referrer['query']) ? '?'.$referrer['query'] : '');
        }

        return route('public.explore');
    }
}
