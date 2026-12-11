<x-layout>
    <x-form title="Log in" description="Glad to have you back.">
        <form action="/login" method="POST" class="mt-6 space-y-4">
            @csrf

            <x-form.field type="email" name="email" label="Email" placeholder="jeffrey@gmail.com" />
            <x-form.field name="password" type="password" label="Password" placeholder="••••••••" />

            <button type="submit" class="btn mt-2 h-10 w-full" data-test="login-button">Log in</button>
        </form>
    </x-form>
</x-layout>
