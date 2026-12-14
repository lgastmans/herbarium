<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Query\Builder as QueryBuilder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class Herbarium extends Model
{
    use HasFactory;

    /** A record can name up to four collectors. */
    public const COLLECTOR_COLUMNS = ['collector1_id', 'collector2_id', 'collector3_id', 'collector4_id'];

    protected $table = 'herbarium';

    protected $fillable = [
        'family_id','place_id','taluk_id','district_id','state_id','genus_id','status_id','collector1_id','collector2_id','collector3_id','collector4_id','specific_id','collection_number','herbarium_number','vernacular_name','quantity_main','quantity_duplicate','quantity_lent','notes','collected_on','latitude','longitude','altitude','habit','description','association','frequency','micro_habitat','leaf','phenology','flower','fruit','seeds','forest'
    ];


    /**
     * Ids of the first record of every collection number, for the public site,
     * which lists one entry per collection rather than one per physical record.
     */
    public static function firstRecordIds(): QueryBuilder
    {
        // MIN(id) per group has no query builder method that works as a subquery.
        return DB::table('herbarium')->selectRaw('MIN(id)')->groupBy('collection_number');
    }

    public function scopeOnePerCollection(Builder $query): Builder
    {
        return $query->whereIn('herbarium.id', static::firstRecordIds());
    }

    /**
     * Ids of the collectors named on this record, in order and without repeats.
     *
     * @return Collection<int, int>
     */
    public function collectorIds(): Collection
    {
        return collect(self::COLLECTOR_COLUMNS)->map(fn (string $column) => $this->{$column})->filter()->unique()->values();
    }

    public function images(): HasMany
    {
        return $this->hasMany(HerbariumImages::class, 'herbarium_id', 'id');
    }

    public function family(): BelongsTo
    {
        return $this->belongsTo(Family::class);
    }    

    public function genus(): BelongsTo
    {
        return $this->belongsTo(Genus::class, 'genus_id');
    }

    public function place(): BelongsTo
    {
        return $this->belongsTo(Place::class);
    }

    public function taluk(): BelongsTo
    {
        return $this->belongsTo(Taluk::class);
    }

    public function district(): BelongsTo
    {
        return $this->belongsTo(District::class);
    }

    public function state(): BelongsTo
    {
        return $this->belongsTo(State::class);
    }

    public function specific(): BelongsTo
    {
        return $this->belongsTo(Specific::class);
    }

    public function status(): BelongsTo
    {
        return $this->belongsTo(Status::class);
    }


    public function collector1(): BelongsTo
    {
        return $this->belongsTo(Collector::class, 'collector1_id');
    }

    public function getDisplayCollector1Attribute()
    {
        return optional($this->collector1)->name . ' ' . optional($this->collector1)->surname;
    }

    /*
    public function getDisplayCollector1Attribute()
    {

        if (!is_null($this->collector1))
            return $this->collector1->name." ".(is_null($this->collector1->surname)? "" : $this->collector1->surname);
        else return "";
    }
    */

    public function collector2(): BelongsTo
    {
        return $this->belongsTo(Collector::class, 'collector2_id');
    }

    public function getDisplayCollector2Attribute()
    {
        return optional($this->collector2)->name . ' ' . optional($this->collector2)->surname;

        /*
        if (!is_null($this->collector2))
            return $this->collector2->name." ".(is_null($this->collector2->surname)? "" : $this->collector2->surname);
        else return "";
        */
    }

    public function collector3(): BelongsTo
    {

        return $this->belongsTo(Collector::class, 'collector3_id');
    }

    public function getDisplayCollector3Attribute()
    {
        return optional($this->collector3)->name . ' ' . optional($this->collector3)->surname;
        /*
        if (!is_null($this->collector3))
            return $this->collector3->name." ".(is_null($this->collector3->surname)? "" : $this->collector3->surname);
        else return "";
        */
    }

    

    public function getCollectedByAttribute()
    {
        return "{$this->display_collector1}<br>{$this->display_collector2}<br>{$this->display_collector3}";
    }

    

    public function getDisplayCollectedOnAttribute()
    {
        if ($this->collected_on){
            $dt = Carbon::parse($this->collected_on);
            return $dt->format('d.m.Y');
            //return $dt->toFormattedDateString(); 
        } 
        return "";
    }
}