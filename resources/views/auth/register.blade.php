<x-layout>
    <x-form title="Register an account" description="Start tracking your ideas today.">
        <form action="/register" method="POST" class="mt-6 space-y-4">
            @csrf

            <x-form.field name="name" label="Name" placeholder="Jeffrey Way" />
            <x-form.field type="email" name="email" label="Email" placeholder="jeffrey@gmail.com" />
            <x-form.field name="password" type="password" label="Password" placeholder="••••••••" />

            <button type="submit" class="btn mt-2 h-10 w-full">Create Account</button>
        </form>
    </x-form>
</x-layout>
