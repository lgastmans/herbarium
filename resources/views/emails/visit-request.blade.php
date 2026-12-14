A visit to the Herbarium was requested through the website.

Full name: {!! $visit['name'] !!}
Email address: {!! $visit['email'] !!}
Preferred date: {!! \Illuminate\Support\Carbon::parse($visit['visit_date'])->format('l j F Y') !!}

Purpose of the visit:
{!! $visit['purpose'] !!}

Reply to this email to answer the visitor.
