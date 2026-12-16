
<?php

use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Modules\User\Interfaces\UserRepositoryInterface;
use Modules\User\Services\UserService;

beforeEach(function () {
    $this->userRepository = Mockery::mock(UserRepositoryInterface::class);

    $this->userService = new UserService(
        $this->userRepository
    );
});

test('it should create a user' , function () {
    $data = [
        'name' => 'Test User',
        'email' => 'test@email.com',
        'password' => '12345678',
    ];

    $user = Mockery::mock(User::class);

    $this->userRepository
        ->shouldReceive('create')
        ->once()
        ->with($data)
        ->andReturn($user);

    $result = $this->userService->create($data);

    expect($result)->toBe($user);
});

test('it should return all users', function () {
    $users = new Collection([
        new User(['name' => 'User 1', 'email' => 'user1@email.com']),
        new User(['name' => 'User 2', 'email' => 'user2@email.com']),
    ]);

    $this->userRepository
        ->shouldReceive('getAll')
        ->once()
        ->andReturn($users);

    $result = $this->userService->getAll();

    expect($result)
        ->toBeInstanceOf(Collection::class)
        ->toHaveCount(2);
});

test('it should return a user by id', function () {
    $user = new User([
        'name' => 'Test User',
        'email' => 'test@email.com',
    ]);

    $this->userRepository
        ->shouldReceive('findById')
        ->once()
        ->with(1)
        ->andReturn($user);

    $result = $this->userService->getById(1);

    expect($result)->toBe($user);
});

test('it should return null when the user is not found', function () {
    $this->userRepository
        ->shouldReceive('findById')
        ->once()
        ->with(999)
        ->andReturn(null);

    $result = $this->userService->getById(999);

    expect($result)->toBeNull();
});

test('it should update a user' , function () {
    $data = [
        'name' => 'Updated Name',
    ];

    $user = new User([
        'name' => 'Updated Name',
        'email' => 'test@email.com',
    ]);

    $this->userRepository
        ->shouldReceive('update')
        ->once()
        ->with(1, $data)
        ->andReturn($user);

    $result = $this->userService->update(1, $data);

    expect($result)->toBe($user);
});

test('it should delete a user' , function () {
    $this->userRepository
        ->shouldReceive('delete')
        ->once()
        ->with(1)
        ->andReturn(true);

    $result = $this->userService->delete(1);

    expect($result)->toBeTrue();
});

test('it should return false when the user cannot be deleted', function () {
    $this->userRepository
        ->shouldReceive('delete')
        ->once()
        ->with(999)
        ->andReturn(false);

    $result = $this->userService->delete(999);

    expect($result)->toBeFalse();
});
