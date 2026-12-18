<x-layout>
    <div>
        <header class="py-8 md:py-12">
            <h1 class="text-3xl font-bold">{{ __('text.title') }}</h1>
            <p class="text-muted-foreground mt-2 text-sm">{{ __('text.description') }}</p>

            <x-card
                x-data
                data-test="create-idea-button"
                @click="$dispatch('open-modal', 'create-idea')"
                is="button"
                type="button"
                class="mt-10 h-32 w-full cursor-pointer text-left"
            >
                <p>What's the idea?</p>
            </x-card>
        </header>

        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <a
                    href="{{ route('idea.index', ['search' => request('search')]) }}"
                    class="btn {{ request()->has('status') ? 'btn-outlined' : '' }}"
                >All</a>
                @foreach (App\IdeaStatus::cases() as $status)
                    <a
                        href="{{ route('idea.index', ['search' => request('search'), 'status' => $status->value ]) }}"
                        class="btn {{ request('status') === $status->value ? '' : 'btn-outlined' }}"
                    >
                        {{ $status->label() }}
                        <span class="pl-3 text-xs">{{ $statusCounts->get($status->value) }}</span>
                    </a>
                @endforeach
            </div>

            <x-search-bar></x-search-bar>
        </div>

        <div class="text-muted-foreground mt-10">
            <div class="grid gap-6 md:grid-cols-2">
                @forelse ($ideas as $idea)
                    <x-card href="{{ route('idea.show', $idea) }}">
                        @if ($idea->image_path)
                            <div class="-mx-4 -mt-4 mb-4 overflow-hidden rounded-t-lg">
                                <img
                                    src="{{ asset('storage/' . $idea->image_path) }}"
                                    alt=""
                                    class="h-48 w-full object-cover"
                                />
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
                        <h2 class="text-sm font-bold">No ideas at this time</h2>
                    </x-card>
                @endforelse
            </div>

            {{-- Pagination --}}
            <div class="mt-6">{{ $ideas->onEachSide(4)->links() }}</div>
        </div>

        {{-- modal --}}
        <x-idea.modal />
    </div>
</x-layout>
