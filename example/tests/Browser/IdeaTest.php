<?php

use App\Models\User;

it('shows all ideas', function () {

    $user = User::factory()->create();
    $this->actingAs($user);

    $user->ideas()->create([
        'description' => 'Build a thing',
        'state' => 'pending',
    ]);
    visit('/ideas')->assertSee('Build a thing');
});

it('shows a single idea', function () {
    $user = User::factory()->create();
    $idea = $user->ideas()->create([
        'description' => 'Build a thing',
        'state' => 'pending',
    ]);

    $this->actingAs($user);

    visit("/ideas/{$idea->id}")
        ->assertSee('Build a thing');
});

it('shows an edit form to update an idea', function () {
    $user = User::factory()->create();
    $idea = $user->ideas()->create([
        'description' => 'Build a thing',
        'state' => 'pending',
    ]);

    $this->actingAs($user);

    visit("/ideas/{$idea->id}/edit")
        ->assertSee('Edit Your Idea')
        ->assertValue('textarea[name="description"]', 'Build a thing');
});
