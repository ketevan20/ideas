<nav class="border-border border-b px-6">
    <div class="mx-auto flex h-16 max-w-7xl items-center justify-between">
        <div>
            <a href="/">
                <img src="/images/idea.webp" alt="Idea logo" width="50" />
            </a>
        </div>
        <div class="flex items-center gap-x-5">
            @auth
                <a href="{{ route('profile.edit') }}">Edit Profile</a>

                <form action="/logout" method="POST">
                    @csrf
                    <button type="submit" class="btn">Log Out</button>
                </form>
            @endauth

            @guest
                <a href="/login">Login</a>
                <a href="/register" class="btn">Register</a>
            @endguest
        </div>
    </div>
</nav>
