
<?php

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Laravel\Sanctum\PersonalAccessToken;
use Modules\User\Interfaces\UserRepositoryInterface;
use Modules\User\Services\AuthService;

uses(Tests\TestCase::class);

beforeEach(function () {
    $this->userRepository = Mockery::mock(UserRepositoryInterface::class);

    $this->authService = new AuthService(
        $this->userRepository
    );
});

test('it should register a user and return an access token', function () {
    $data = [
        'name' => 'Test User',
        'email' => 'test@email.com',
        'password' => '12345678',
    ];

    $user = Mockery::mock(User::class);

    Hash::shouldReceive('make')
        ->once()
        ->with('12345678')
        ->andReturn('hashed_password');

    $this->userRepository
        ->shouldReceive('create')
        ->once()
        ->with([
            'name' => 'Test User',
            'email' => 'test@email.com',
            'password' => 'hashed_password',
        ])
        ->andReturn($user);

    $user->shouldReceive('createToken')
        ->once()
        ->with('auth_token')
        ->andReturn((object) [
            'plainTextToken' => 'test_access_token',
        ]);

    $result = $this->authService->register($data);

    expect($result)
        ->toHaveKey('user', $user)
        ->toHaveKey('token', 'test_access_token');
});

test('it should authenticate a user and return an access token', function () {
    $credentials = [
        'email' => 'test@email.com',
        'password' => '12345678',
    ];

    $user = Mockery::mock(User::class)->makePartial();

    $user->setRawAttributes([
        'password' => 'hashed_password',
    ]);

    $this->userRepository
        ->shouldReceive('findByEmail')
        ->once()
        ->with('test@email.com')
        ->andReturn($user);

    Hash::shouldReceive('check')
        ->once()
        ->with('12345678', 'hashed_password')
        ->andReturn(true);

    $user->shouldReceive('createToken')
        ->once()
        ->with('auth_token')
        ->andReturn((object) [
            'plainTextToken' => 'test_access_token',
        ]);

    $result = $this->authService->login($credentials);

    expect($result)
        ->toHaveKey('user', $user)
        ->toHaveKey('token', 'test_access_token');
});

test('it should return null when the user does not exist', function () {
    $credentials = [
        'email' => 'nonexistent@email.com',
        'password' => '12345678',
    ];

    $this->userRepository
        ->shouldReceive('findByEmail')
        ->once()
        ->with('nonexistent@email.com')
        ->andReturn(null);

    $result = $this->authService->login($credentials);

    expect($result)->toBeNull();
});

test('it should return null when the password is incorrect', function () {
    $credentials = [
        'email' => 'test@email.com',
        'password' => 'wrong_password',
    ];

    $user = new User();

    $user->setRawAttributes([
        'password' => 'hashed_password',
    ]);

    $this->userRepository
        ->shouldReceive('findByEmail')
        ->once()
        ->with('test@email.com')
        ->andReturn($user);

    Hash::shouldReceive('check')
        ->once()
        ->with('wrong_password', 'hashed_password')
        ->andReturn(false);

    $result = $this->authService->login($credentials);

    expect($result)->toBeNull();
});

test('it should revoke the current access token', function () {
    $user = Mockery::mock(User::class);
    $token = Mockery::mock(PersonalAccessToken::class);

    $user->shouldReceive('currentAccessToken')
        ->once()
        ->andReturn($token);

    $token->shouldReceive('delete')
        ->once();

    $this->authService->logout($user);
});

test('it should not revoke the token when it is not a personal access token', function () {
    $user = Mockery::mock(User::class);

    $user->shouldReceive('currentAccessToken')
        ->once()
        ->andReturn('non_persistent_token');

    $this->authService->logout($user);
});

test('it should return the authenticated user', function () {
    $user = Mockery::mock(User::class);

    $result = $this->authService->me($user);

    expect($result)->toBe($user);
});
