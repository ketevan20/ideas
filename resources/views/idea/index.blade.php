<x-layout>
    <div>
        <header class="py-8 md:py-12">
            <h1 class="text-3xl font-bold">Ideas</h1>
            <p class="text-muted-foreground text-sm mt-2"> Capture yor thoughts. Make a plan.</p>
        
            <x-card 
                x-data
                data-test="create-idea-button"
                @click="$dispatch('open-modal', 'create-idea')"
                is='button' 
                type="button"
                class='w-full text-left mt-10 cursor-pointer h-32'
                >
                <p>What's the idea?</p>
            </x-card>
        </header>

        <div class="flex justify-between items-center gap-4 flex-wrap">
            <div>
                <a href="{{ route('idea.index', ['search' => request('search')]) }}" class="btn {{ request()->has('status') ? 'btn-outlined' : '' }}">All</a>
                @foreach (App\IdeaStatus::cases() as $status)
                    <a 
                        href="{{ route('idea.index', ['search' => request('search'), 'status' => $status->value ]) }}" 
                        class="btn {{ request('status') === $status->value ? '' : 'btn-outlined' }}"
                    >
                        {{ $status->label() }} <span class="text-xs pl-3">{{ $statusCounts->get($status->value) }}</span>
                    </a>
                @endforeach
            </div>

            <x-search-bar></x-search-bar>
        </div>

        <div class="mt-10 text-muted-foreground">
            <div class="grid md:grid-cols-2 gap-6">
                @forelse($ideas as $idea)
                    <x-card href="{{ route('idea.show', $idea) }}">
                        @if ($idea->image_path)
                            <div class="mb-4 -mx-4 -mt-4 rounded-t-lg overflow-hidden">
                                <img src="{{ asset('storage/' . $idea->image_path) }}" alt="" class="w-full h-48 object-cover">                
                            </div>
                        @endif

                        <h3 class="text-foreground text-lg">{{ $idea->title }}</h3>

                        <div>
                            <x-idea.status-label status="{{ $idea->status }}">
                                {{ $idea->status->label() }}
                            </x-idea.status-label>
                        </div>

                        <div class="mt-5 line-clamp-3">{{ Str::limit($idea->description, 120) }}</div>
                        <div class="mt-4">{{ $idea->created_at->diffForHumans() }}</div>
                    </x-card>
                @empty
                    <x-card>
                        <h2 class="text-sm font-bold ">No ideas at this time</h2>
                    </x-card>
                @endforelse
            </div>
            
            {{-- Pagination --}}
            <div class="mt-6">
                {{ $ideas->onEachSide(4)->links() }}
            </div>
        </div>

        {{-- modal --}}
        <x-idea.modal />
    </div>
</x-layout>