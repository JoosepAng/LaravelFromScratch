<x-layout>
    <x-form title="Log in" description="Great to have you back.">
        <form action="/login" method="POST" class="mx-auto mt-10 w-full max-w-md space-y-4">
            @csrf



            <x-form.field label="Email" name="email" type="email" />
            <x-form.field label="Password" name="password" type="password" />

            <button type="submit" class="btn mt-2 h-10 w-full">
                Log in
            </button>
        </form>
    </x-form>
</x-layout>
