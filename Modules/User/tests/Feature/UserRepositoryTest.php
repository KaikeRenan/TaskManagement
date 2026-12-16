
<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Modules\User\Repositories\UserRepository;

beforeEach(function () {
    $this->userRepository = app(UserRepository::class);
});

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

    $result = $this->userRepository->getAll();

    expect($result)
        ->toHaveCount(2)
        ->each->toBeInstanceOf(User::class);
});

test('it should return a user by id', function () {
    $user = User::create([
        'name' => 'Test User',
        'email' => 'test@email.com',
        'password' => Hash::make('password123'),
    ]);

    $result = $this->userRepository->findById($user->id);

    expect($result)
        ->toBeInstanceOf(User::class)
        ->id->toBe($user->id);
});

test('it should return null when the user is not found', function () {
    $result = $this->userRepository->findById(999);

    expect($result)->toBeNull();
});

test('it should create a user', function () {
    $data = [
        'name' => 'Test User',
        'email' => 'test@email.com',
        'password' => Hash::make('password123'),
    ];

    $result = $this->userRepository->create($data);

    expect($result)
        ->toBeInstanceOf(User::class)
        ->name->toBe('Test User')
        ->email->toBe('test@email.com');

    $this->assertDatabaseHas('users', [
        'id' => $result->id,
        'name' => 'Test User',
        'email' => 'test@email.com',
    ]);
});

test('it should update a user', function () {
    $user = User::create([
        'name' => 'Test User',
        'email' => 'test@email.com',
        'password' => Hash::make('password123'),
    ]);

    $data = [
        'name' => 'Updated User',
    ];

    $result = $this->userRepository->update($user->id, $data);

    expect($result)
        ->toBeInstanceOf(User::class)
        ->name->toBe('Updated User');

    $this->assertDatabaseHas('users', [
        'id' => $user->id,
        'name' => 'Updated User',
    ]);
});

test('it should soft delete a user', function () {
    $user = User::create([
        'name' => 'Test User',
        'email' => 'test@email.com',
        'password' => Hash::make('password123'),
    ]);

    $result = $this->userRepository->delete($user->id);

    expect($result)->toBeTrue();

    $this->assertSoftDeleted('users', [
        'id' => $user->id,
    ]);
});

test('it should return a user by email', function () {
    $user = User::create([
        'name' => 'Test User',
        'email' => 'test@email.com',
        'password' => Hash::make('password123'),
    ]);

    $result = $this->userRepository->findByEmail('test@email.com');

    expect($result)
        ->toBeInstanceOf(User::class)
        ->id->toBe($user->id);
});

test('it should return null when the email does not exist', function () {
    $result = $this->userRepository->findByEmail('nonexistent@email.com');

    expect($result)->toBeNull();
});
