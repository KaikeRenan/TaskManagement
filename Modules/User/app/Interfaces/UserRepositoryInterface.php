<?php

namespace Modules\User\Interfaces;

use App\Models\User;
use App\Repositories\Interfaces\BaseInterface;

interface UserRepositoryInterface extends BaseInterface
{
    // We need to define the methods that are specific to the User model here, if any.
    public function findByEmail(string $email): ?User;
}
