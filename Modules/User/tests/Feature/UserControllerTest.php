
<?php

use App\Models\User;
use Illuminate\Support\Facades\Hash;

test('it should return all users', function () {
    User::create([
        'name' => 'User 1',
        'email' => 'user1@email.com',
        'password' => Hash::make('password123'),
    ]);

    User::create([
        'name' => 'User 2',
        'email' => 'user2@email.com',
        'password' => Hash::make('password123'),
    ]);

    $response = $this->getJson('/api/users');

    $response
        ->assertOk()
        ->assertJsonCount(2, 'data')
        ->assertJsonPath('meta.total', 2);
});

test('it should return a user by id', function () {
    $user = User::create([
        'name' => 'Test User',
        'email' => 'test@email.com',
        'password' => Hash::make('password123'),
    ]);

    $response = $this->getJson("/api/users/{$user->id}");

    $response
        ->assertOk()
        ->assertJsonStructure([
            'data' => [
                'id',
                'name',
                'email',
                'created_at',
                'updated_at',
                'deleted_at',
            ],
        ])
        ->assertJsonPath('data.id', $user->id)
        ->assertJsonPath('data.name', 'Test User');
});

test('it should create a user', function () {
    $response = $this->postJson('/api/users', [
        'name' => 'Test User',
        'email' => 'test@email.com',
        'password' => 'password123',
    ]);

    $response
        ->assertCreated()
        ->assertJsonStructure([
            'data' => [
                'id',
                'name',
                'email',
                'created_at',
                'updated_at',
                'deleted_at',
            ],
        ])
        ->assertJsonPath('data.name', 'Test User')
        ->assertJsonPath('data.email', 'test@email.com');

    $this->assertDatabaseHas('users', [
        'email' => 'test@email.com',
    ]);

    $user = User::where('email', 'test@email.com')->first();

    expect(Hash::check('password123', $user->password))->toBeTrue();
});

test('it should not create a user with an existing email', function () {
    User::create([
        'name' => 'Existing User',
        'email' => 'test@email.com',
        'password' => Hash::make('password123'),
    ]);

    $response = $this->postJson('/api/users', [
        'name' => 'Test User',
        'email' => 'test@email.com',
        'password' => 'password123',
    ]);

    $response
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['email']);

    $this->assertDatabaseCount('users', 1);
});

test('it should update a user', function () {
    $user = User::create([
        'name' => 'Test User',
        'email' => 'test@email.com',
        'password' => Hash::make('password123'),
    ]);

    $response = $this->putJson("/api/users/{$user->id}", [
        'name' => 'Updated User',
    ]);

    $response
        ->assertOk()
        ->assertJsonPath('data.name', 'Updated User');

    $this->assertDatabaseHas('users', [
        'id' => $user->id,
        'name' => 'Updated User',
    ]);
});

test('it should return not found when updating a nonexistent user', function () {
    $response = $this->putJson('/api/users/999', [
        'name' => 'Updated User',
    ]);

    $response->assertNotFound();
});

test('it should delete a user', function () {
    $user = User::create([
        'name' => 'Test User',
        'email' => 'test@email.com',
        'password' => Hash::make('password123'),
    ]);

    $response = $this->deleteJson("/api/users/{$user->id}");

    $response->assertNoContent();

    $this->assertSoftDeleted('users', [
        'id' => $user->id,
    ]);
});

test('it should return not found when deleting a nonexistent user', function () {
    $response = $this->deleteJson('/api/users/999');

    $response->assertNotFound();
});
