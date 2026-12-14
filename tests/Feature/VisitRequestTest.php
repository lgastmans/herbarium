<?php

namespace Tests\Feature;

use App\Mail\VisitRequestReceived;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class VisitRequestTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        config(['herbarium.public_site_enabled' => true, 'herbarium.contact_email' => 'herbarium@example.test']);
        Mail::fake();
    }

    public function test_a_visit_request_is_emailed_to_the_herbarium(): void
    {
        $this->post(route('public.visit-request'), $this->visit())
            ->assertRedirect(route('public.contact').'#visit')
            ->assertSessionHas('visit_status');

        Mail::assertSent(VisitRequestReceived::class, function (VisitRequestReceived $mail) {
            $mail->assertSeeInText("Studying the forest's <native> trees.");

            return $mail->hasTo('herbarium@example.test')
                && $mail->hasReplyTo('asha@example.test')
                && $mail->hasSubject('HERBARIUM: Visit request from Asha Visitor');
        });
    }

    public function test_an_incomplete_or_past_request_returns_to_the_form(): void
    {
        $this->post(route('public.visit-request'), $this->visit(['email' => 'nope', 'visit_date' => '2001-01-01', 'purpose' => '']))
            ->assertRedirect(route('public.contact').'#visit')
            ->assertSessionHasErrors(['email', 'visit_date', 'purpose']);

        Mail::assertNothingSent();
    }

    public function test_a_filled_honeypot_sends_nothing(): void
    {
        $this->post(route('public.visit-request'), $this->visit(['website' => 'https://spam.example']))
            ->assertSessionHas('visit_status');

        Mail::assertNothingSent();
    }

    public function test_repeated_requests_are_throttled(): void
    {
        foreach (range(1, 5) as $attempt) {
            $this->post(route('public.visit-request'), $this->visit())->assertRedirect();
        }

        $this->post(route('public.visit-request'), $this->visit())->assertTooManyRequests();
    }

    /**
     * @param  array<string, string>  $overrides
     * @return array<string, string>
     */
    private function visit(array $overrides = []): array
    {
        return array_merge([
            'name' => 'Asha Visitor',
            'email' => 'asha@example.test',
            'visit_date' => now()->addWeek()->toDateString(),
            'purpose' => "Studying the forest's <native> trees.",
        ], $overrides);
    }
}
