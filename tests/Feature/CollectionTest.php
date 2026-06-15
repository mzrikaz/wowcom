<?php

use App\Livewire\Collections\ManageCollections;
use App\Models\Collection;
use App\Models\User;
use Livewire\Livewire;

test('collection can be mass-assigned', function () {
    $attributes = [
        'name' => 'Main Collection',
        'slug' => 'main-collection',
        'description' => 'A top-level collection',
        'image' => 'https://example.com/collection.jpg',
        'parent_id' => null,
        'sort_order' => 1,
    ];

    $collection = Collection::create($attributes);

    expect($collection->id)->not->toBeNull();
    expect($collection->name)->toEqual('Main Collection');
    expect($collection->slug)->toEqual('main-collection');
    expect($collection->description)->toEqual('A top-level collection');
    expect($collection->image)->toEqual('https://example.com/collection.jpg');
    expect($collection->parent_id)->toBeNull();
    expect($collection->sort_order)->toEqual(1);
});

test('collections page is protected by auth', function () {
    $this->get(route('collections.index'))->assertRedirect(route('login'));
});

test('collections page can be displayed to authenticated user', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->get(route('collections.index'))
        ->assertOk();
});

test('user can search for collections', function () {
    $user = User::factory()->create();
    Collection::factory()->create(['name' => 'Electronics']);
    Collection::factory()->create(['name' => 'Clothing']);

    $this->actingAs($user);

    Livewire::test(ManageCollections::class)
        ->set('search', 'Electronics')
        ->assertSee('Electronics');
});

test('user can sort collections', function () {
    $user = User::factory()->create();
    $collection1 = Collection::factory()->create(['name' => 'A Collection', 'sort_order' => 2]);
    $collection2 = Collection::factory()->create(['name' => 'B Collection', 'sort_order' => 1]);

    $this->actingAs($user);

    Livewire::test(ManageCollections::class)
        ->set('sortField', 'sort_order')
        ->set('sortDirection', 'asc')
        ->call('sortBy', 'sort_order')
        ->assertSet('sortDirection', 'desc');
});

test('user can create a collection', function () {
    $user = User::factory()->create();

    $this->actingAs($user);

    Livewire::test(ManageCollections::class)
        ->call('createCollection')
        ->set('form.name', 'New Collection')
        ->set('form.slug', 'new-collection')
        ->set('form.sort_order', 1)
        ->call('saveCollection')
        ->assertHasNoErrors();

    $this->assertDatabaseHas('collections', [
        'name' => 'New Collection',
        'slug' => 'new-collection',
        'sort_order' => 1,
    ]);
});

test('user can edit a collection', function () {
    $user = User::factory()->create();
    $collection = Collection::factory()->create([
        'name' => 'Original Collection',
        'slug' => 'original-collection',
    ]);

    $this->actingAs($user);

    Livewire::test(ManageCollections::class)
        ->call('editCollection', $collection)
        ->set('form.name', 'Updated Collection')
        ->set('form.slug', 'updated-collection')
        ->call('saveCollection')
        ->assertHasNoErrors();

    expect($collection->fresh()->name)->toEqual('Updated Collection');
    expect($collection->fresh()->slug)->toEqual('updated-collection');
});

test('user can delete a collection', function () {
    $user = User::factory()->create();
    $collection = Collection::factory()->create();

    $this->actingAs($user);

    Livewire::test(ManageCollections::class)
        ->call('confirmDeleteCollection', $collection->id)
        ->assertSet('deletingCollectionId', $collection->id)
        ->call('deleteCollection')
        ->assertSet('deletingCollectionId', null);

    $this->assertDatabaseMissing('collections', ['id' => $collection->id]);
});
