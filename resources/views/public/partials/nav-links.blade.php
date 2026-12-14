@foreach (['home' => 'Home', 'explore' => 'Explore', 'about' => 'About', 'contact' => 'Contact'] as $page => $label)
    <a href="{{ route('public.'.$page) }}" @if (($markCurrent ?? false) && request()->routeIs('public.'.$page)) aria-current="page" @endif>{{ $label }}</a>
@endforeach
