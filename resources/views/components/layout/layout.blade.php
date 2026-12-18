<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Idea</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-background text-foreground">
    <x-layout.nav />

    <main class="mx-auto max-w-7xl px-6 py-10">{{ $slot }}</main>

    @session('success')
        <div
            x-data="{ show: true }"
            x-init="setTimeout(() => (show = false), 3000)"
            x-show="show"
            x-transition.opacity.duration.1000ms
            class="bg-primary absolute right-4 bottom-4 rounded-lg px-8 py-3"
        >
            {{ $value }}
            <button class="absolute top-0 right-2" @click="show = false">x</button>
        </div>
    @endsession
</body>
</html>
