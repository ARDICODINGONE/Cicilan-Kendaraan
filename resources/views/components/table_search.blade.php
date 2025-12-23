<form method="GET" class="d-flex mb-3" role="search">
    <input type="search" name="q" value="{{ request('q') }}" class="form-control form-control-sm me-2" placeholder="Search...">

    {{-- Preserve other query params except page and q so filters remain when searching --}}
    @foreach(request()->except(['page','q']) as $name => $value)
        @if(is_array($value))
            @foreach($value as $v)
                <input type="hidden" name="{{ $name }}[]" value="{{ $v }}">
            @endforeach
        @else
            <input type="hidden" name="{{ $name }}" value="{{ $value }}">
        @endif
    @endforeach

    <button class="btn btn-sm btn-primary me-2">Search</button>
    @if(request('q'))
        <a href="{{ url()->current() }}?{{ http_build_query(request()->except(['q','page'])) }}" class="btn btn-sm btn-outline-secondary">Reset</a>
    @endif
</form>
