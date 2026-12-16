<?php

use App\Models\Todo;
use App\Models\User;

test('index: todo guztiak bueltatzen ditu', function () {
    Todo::factory()->count(3)->create();

    $this->getJson('/api/todos')
        ->assertStatus(200)
        ->assertJsonCount(3);
});

test('store: todo berri bat sortzen du', function () {
    User::factory()->create();

    $datuak = [
        'title'       => 'Laravel ikasi',
        'description' => 'Ariketa 4 bukatu',
        'state'       => 'pending',
        'priority'    => 2,
    ];

    $this->postJson('/api/todos', $datuak)
        ->assertStatus(201)
        ->assertJsonFragment(['title' => 'Laravel ikasi']);

    $this->assertDatabaseHas('todos', ['title' => 'Laravel ikasi']);
});

test('show: todo bat bueltatzen du', function () {
    $todo = Todo::factory()->create();

    $this->getJson('/api/todos/' . $todo->id)
        ->assertStatus(200)
        ->assertJsonFragment(['title' => $todo->title]);
});

test('update: todo bat aldatzen du', function () {
    $todo = Todo::factory()->create(['state' => 'pending']);

    $this->putJson('/api/todos/' . $todo->id, ['state' => 'done'])
        ->assertStatus(200)
        ->assertJsonFragment(['state' => 'done']);

    $this->assertDatabaseHas('todos', ['id' => $todo->id, 'state' => 'done']);
});

test('delete: todo bat ezabatzen du', function () {
    $todo = Todo::factory()->create();

    $this->deleteJson('/api/todos/' . $todo->id)
        ->assertStatus(204);

    $this->assertDatabaseMissing('todos', ['id' => $todo->id]);
});