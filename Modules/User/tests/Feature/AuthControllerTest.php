
<?php

use App\Models\User;
use Illuminate\Support\Facades\Hash;

test('it should register a user', function () {
    $response = $this->postJson('/api/register', [
        'name' => 'Test User',
        'email' => 'test@email.com',
        'password' => 'password123',
        'password_confirmation' => 'password123',
    ]);

    $response
        ->assertCreated()
        ->assertJsonStructure([
            'message',
            'user' => [
                'id',
                'name',
                'email',
                'created_at',
                'updated_at',
                'deleted_at',
            ],
            'token',
        ])
        ->assertJsonPath('user.name', 'Test User')
        ->assertJsonPath('user.email', 'test@email.com');

    $this->assertDatabaseHas('users', [
        'email' => 'test@email.com',
    ]);

    $this->assertDatabaseCount('personal_access_tokens', 1);

    $user = User::where('email', 'test@email.com')->first();

    expect($user)->not->toBeNull();

    expect(Hash::check('password123', $user->password))->toBeTrue();

    $this->assertDatabaseHas('personal_access_tokens', [
        'tokenable_id' => $user->id,
        'tokenable_type' => User::class,
        'name' => 'auth_token',
    ]);
});

test('it should not register a user with an existing email', function () {
    User::create([
        'name' => 'Existing User',
        'email' => 'test@email.com',
        'password' => Hash::make('password123'),
    ]);

    $response = $this->postJson('/api/register', [
        'name' => 'Test User',
        'email' => 'test@email.com',
        'password' => 'password123',
        'password_confirmation' => 'password123',
    ]);

    $response
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['email']);

    $this->assertDatabaseCount('users', 1);
});

test('it should not register a user with invalid data', function () {
    $response = $this->postJson('/api/register', [
        'name' => '',
        'email' => 'invalid-email',
        'password' => '123',
        'password_confirmation' => '456',
    ]);

    $response
        ->assertUnprocessable()
        ->assertJsonValidationErrors([
            'name',
            'email',
            'password',
        ]);
});

test('it should authenticate a user and return an access token', function () {
    $user = User::create([
        'name' => 'Test User',
        'email' => 'test@email.com',
        'password' => Hash::make('password123'),
    ]);

    $response = $this->postJson('/api/login', [
        'email' => 'test@email.com',
        'password' => 'password123',
    ]);

    $response
        ->assertOk()
        ->assertJsonStructure([
            'message',
            'user' => [
                'id',
                'name',
                'email',
            ],
            'token',
        ])
        ->assertJsonPath('user.id', $user->id)
        ->assertJsonPath('user.email', 'test@email.com');

    $this->assertDatabaseCount('personal_access_tokens', 1);
});

test('it should not authenticate a nonexistent user', function () {
    $response = $this->postJson('/api/login', [
        'email' => 'nonexistent@email.com',
        'password' => 'password123',
    ]);

    $response
        ->assertUnauthorized()
        ->assertJson([
            'message' => 'E-mail ou senha inválidos.',
        ]);

    $this->assertDatabaseCount('personal_access_tokens', 0);
});

test('it should not authenticate a user with an incorrect password', function () {
    User::create([
        'name' => 'Test User',
        'email' => 'test@email.com',
        'password' => Hash::make('password123'),
    ]);

    $response = $this->postJson('/api/login', [
        'email' => 'test@email.com',
        'password' => 'wrong_password',
    ]);

    $response
        ->assertUnauthorized()
        ->assertJson([
            'message' => 'E-mail ou senha inválidos.',
        ]);

    $this->assertDatabaseCount('personal_access_tokens', 0);
});

test('it should logout an authenticated user', function () {
    $user = User::create([
        'name' => 'Test User',
        'email' => 'test@email.com',
        'password' => Hash::make('password123'),
    ]);

    $token = $user->createToken('auth_token');

    $response = $this
        ->withToken($token->plainTextToken)
        ->postJson('/api/logout');

    $response
        ->assertOk()
        ->assertJson([
            'message' => 'Logout realizado com sucesso.',
        ]);

    $this->assertDatabaseMissing('personal_access_tokens', [
        'id' => $token->accessToken->id,
    ]);
});

test('it should not logout an unauthenticated user', function () {
    $response = $this->postJson('/api/logout');

    $response->assertUnauthorized();
});

test('it should return the authenticated user', function () {
    $user = User::create([
        'name' => 'Test User',
        'email' => 'test@email.com',
        'password' => Hash::make('password123'),
    ]);

    $token = $user->createToken('auth_token');

    $response = $this
        ->withToken($token->plainTextToken)
        ->getJson('/api/me');

    $response
        ->assertOk()
        ->assertJsonStructure([
            'user' => [
                'id',
                'name',
                'email',
                'created_at',
                'updated_at',
                'deleted_at',
            ],
        ])
        ->assertJsonPath('user.id', $user->id)
        ->assertJsonPath('user.email', 'test@email.com');
});

test('it should not return the authenticated user without a token', function () {
    $response = $this->getJson('/api/me');

    $response->assertUnauthorized();
});
