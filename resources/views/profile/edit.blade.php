<x-layout>
    <x-form title="Edit your account" description="Need to make a tweak?">
        <form action="/profile" method="POST" class="mt-6 space-y-4">
            @csrf
            @method('PATCH')

            <x-form.field name="name" label="Name" placeholder="Jeffrey Way" :value="$user->name" />
            <x-form.field
                type="email"
                name="email"
                label="Email"
                placeholder="jeffrey@gmail.com"
                :value="$user->email"
            />
            <x-form.field name="password" type="password" label="New Password" placeholder="••••••••" />

            <button type="submit" class="btn mt-2 h-10 w-full">Update Account</button>
        </form>
    </x-form>
</x-layout>
