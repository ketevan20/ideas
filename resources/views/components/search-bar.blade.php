<form 
    action="{{ route('idea.index') }}" 
    method="GET"
    x-data="{ search: @js(request('search', '')) }"
>
    @if (request('status'))
        <input type="hidden" value="{{ request('status') }}" name="status">
    @endif

    <input x-model="search" name="search" type="text" class="input w-110" placeholder="Search the idea...">
    <button type="submit" class="btn h-full">Search</button>

    <a x-show="search" href="{{ route('idea.index', ['status' => request('status')]) }}" class="btn btn-outlined">Clear</a>
</form>