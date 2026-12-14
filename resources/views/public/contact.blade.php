@extends('public.layouts.app')

@section('title', 'Contact')
@section('page-class', 'page-contact')

@section('content')
    @php($email = config('herbarium.contact_email'))
    <div class="editorial container">
        <header class="contact-intro">
            <h1>Contact the herbarium</h1>
            <p>Volunteer with us, plan a visit or get in touch.</p>
        </header>

        <section class="contact-block" aria-labelledby="volunteering-title">
            <div class="media-split">
                <div class="media-split__copy">
                    <h2 id="volunteering-title">Volunteering</h2>
                    <p>Would you like to contribute to preserving India’s botanical heritage?</p>
                    <p>We have digitised nearly half of the collection with the help of more than 12 volunteers.</p>
                    <p>No special skills are required—just a love of plants, dedication and patience. Experience in photo processing is an added advantage.</p>
                    <p>Every contribution helps preserve botanical knowledge for future generations.</p>
                    <a class="button button--primary" href="mailto:{{ $email }}?subject={{ rawurlencode('HERBARIUM: Volunteering') }}">Enquire about volunteering</a>
                </div>
                <img class="media-split__photo" src="{{ asset('editorial/volunteering.jpg') }}" width="312" height="392" alt="Two volunteers arranging and photographing plant cuttings on an outdoor table">
            </div>
        </section>

        <section class="visiting-hours" aria-labelledby="hours-title">
            <div>
                <h2 id="hours-title">Visiting hours</h2>
                <div class="visiting-hours__time">
                    @include('public.partials.icon', ['icon' => 'clock'])
                    <p>Auroville Botanical Gardens<strong>Monday–Friday · 9:00 am–5:00 pm</strong></p>
                </div>
            </div>
            <div class="visiting-hours__access">
                <h3>Herbarium access</h3>
                <p>During working hours, by prior appointment only. As this is a working collection, all visits must be arranged in advance.</p>
            </div>
        </section>

        <div class="visit-layout">
            <section id="visit" aria-labelledby="visit-title">
                <h2 id="visit-title">Pre-book your visit</h2>
                <p>Would you like to explore the herbarium? Send us a visit request.</p>

                @if (session('visit_status'))
                    <p class="visit-message" role="status">{{ session('visit_status') }}</p>
                @endif
                @if (session('visit_error'))
                    <p class="visit-message visit-message--error" role="alert">{{ session('visit_error') }} <a class="text-link" href="mailto:{{ $email }}?subject=HERBARIUM">{{ $email }}</a></p>
                @endif

                <form class="visit-form" action="{{ route('public.visit-request') }}" method="post">
                    @csrf
                    <div class="visit-form__field">
                        <label for="visit-name">Full name</label>
                        <input id="visit-name" name="name" type="text" value="{{ old('name') }}" maxlength="120" autocomplete="name" required @error('name') aria-invalid="true" aria-describedby="visit-name-error" @enderror>
                        @error('name')<p class="visit-form__error" id="visit-name-error">{{ $message }}</p>@enderror
                    </div>
                    <div class="visit-form__field">
                        <label for="visit-email">Email address</label>
                        <input id="visit-email" name="email" type="email" value="{{ old('email') }}" maxlength="254" autocomplete="email" required @error('email') aria-invalid="true" aria-describedby="visit-email-error" @enderror>
                        @error('email')<p class="visit-form__error" id="visit-email-error">{{ $message }}</p>@enderror
                    </div>
                    <div class="visit-form__field visit-form__field--wide">
                        <label for="visit-date">Preferred date of visit</label>
                        <input id="visit-date" name="visit_date" type="date" value="{{ old('visit_date') }}" min="{{ now('Asia/Kolkata')->toDateString() }}" required @error('visit_date') aria-invalid="true" aria-describedby="visit-date-error" @enderror>
                        @error('visit_date')<p class="visit-form__error" id="visit-date-error">{{ $message }}</p>@enderror
                    </div>
                    <div class="visit-form__field visit-form__field--wide">
                        <label for="visit-purpose">Purpose of your visit</label>
                        <textarea id="visit-purpose" name="purpose" rows="4" maxlength="2000" required @error('purpose') aria-invalid="true" aria-describedby="visit-purpose-error" @enderror>{{ old('purpose') }}</textarea>
                        @error('purpose')<p class="visit-form__error" id="visit-purpose-error">{{ $message }}</p>@enderror
                    </div>
                    {{-- Left empty by people; automated form fillers tend to complete it. --}}
                    <div class="sr-only" aria-hidden="true">
                        <label for="visit-website">Leave this field empty</label>
                        <input id="visit-website" name="website" type="text" tabindex="-1" autocomplete="off">
                    </div>
                    <div class="visit-form__field--wide">
                        <button class="button button--primary" type="submit">Send visit request</button>
                    </div>
                </form>
                <p>Access to the Herbarium is subject to confirmation.</p>
            </section>

            <aside class="contact-panel" aria-labelledby="contact-us-title">
                <h2 id="contact-us-title">Contact us</h2>
                <a class="contact-panel__email" href="mailto:{{ $email }}?subject=HERBARIUM">@include('public.partials.icon', ['icon' => 'mail'])<span>{{ $email }}</span></a>
                <p>For further information, volunteering opportunities or visit requests, email us.</p>
                <p class="contact-panel__note">Please include <em>HERBARIUM</em> in your email subject line so your request reaches the right person.</p>
            </aside>
        </div>
    </div>
@endsection
