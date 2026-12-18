@props(['name', 'title'])
<div
    x-data="{show: false,  name: @js($name)}"
    x-show="show"
    @open-modal.window="if ($event.detail === name) show = true;"
    @close-modal.window="show = false"
    @keydown.escape.window="show = false"
    x-transition:enter="ease-out duration-200"
    x-transition:enter-start="opacity-0 -translate-y-4 -translate-x-4"
    x-transition:leave="ease-in duration-150"
    x-transition:leave-end="opacity-0 -translate-y-4 -translate-x-4"
    class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 backdrop-blur-xs"
    style="display: none"
    role="dialog"
    aria-modal="true"
    :aria-hidden="! show"
    aria-labelledby="modal-{{ $name }}-title"
    tabindex="-1"
>
    <x-card @click.away="show = false" class="max-h-[80dvh] w-full max-w-2xl overflow-auto shadow-xl">
        <div class="flex items-center justify-between">
            <h2 id="moadl-{{ $name }}-title" class="text-xl font-bold">{{ $title }}</h2>

            <button aria-label="close-modal" @click="show = false"><x-icons.close /></button>
        </div>
        <div class="mt-4">{{ $slot }}</div>
    </x-card>
</div>
