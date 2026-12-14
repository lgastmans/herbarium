<?php

namespace App\Http\Controllers\PublicSite;

use App\Http\Controllers\Controller;
use App\Http\Requests\VisitRequest;
use App\Mail\VisitRequestReceived;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Mail;
use Symfony\Component\Mailer\Exception\TransportExceptionInterface;

class VisitRequestController extends Controller
{
    public function __invoke(VisitRequest $request): RedirectResponse
    {
        $back = redirect()->to(route('public.contact').'#visit');
        $sent = 'Thank you. Your visit request has been sent; we will confirm by email.';

        // The hidden field is only ever filled in by bots, which get no hint they were ignored.
        if ($request->filled('website')) {
            return $back->with('visit_status', $sent);
        }

        try {
            Mail::to(config('herbarium.contact_email'))->send(new VisitRequestReceived($request->validated()));
        } catch (TransportExceptionInterface $exception) {
            report($exception);

            return $back->withInput()->with('visit_error', 'Your request could not be sent. Please email us instead:');
        }

        return $back->with('visit_status', $sent);
    }
}
