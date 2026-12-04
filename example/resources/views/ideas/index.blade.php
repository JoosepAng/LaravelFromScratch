<h1>Your ideas</h1>

@foreach ($ideas as $idea)
    <p>{{ $idea->description }}</p>
@endforeach
