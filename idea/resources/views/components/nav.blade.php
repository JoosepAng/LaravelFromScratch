<nav class="border-b border-border px-6">
    <div class="max-w-7xl mx-auto h-16 flex items-center justify-between">
        <div>
            <a href="/"><img src="/images/decohouse-logo-valge-tekst-labipaistev.png" alt="Idea Logo" width="100"> </a>
        </div>
        <div class="flex gap-x-5">
            @auth
                <form action="/logout" method="POST">
                    @csrf
                    <button type="submit">Log out</button>
                </form>
            @endauth

            @guest
                <a href="/login">Sign in</a>
            <a href="/register" class="btn">Register</a>
            @endguest

        </div>
    </div>
</nav>
