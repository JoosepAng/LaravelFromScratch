@props(['title', 'description'])

   <div class="flex flex-col items-center justify-center gap-4">
       <h1 class="text-3xl font-bold tracking-tight">{{ $title }}</h1>
       <p class="text-muted-foreground mt-1">{{ $description }}</p>
    </div>

    {{ $slot }}

