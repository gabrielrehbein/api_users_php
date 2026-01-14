<?php

namespace App\repositories;

use App\dto\CreateUserDTO;
use App\dto\ListUserDTO;
use App\models\User;
use App\repositories\IUserRepository;

class UserRepositoryInMemory implements IUserRepository{
    private array $users;

    public function __construct()
    {
        $this->users = [];
    }
    
    public function findById(string $id): ?User{
        foreach ($this->users as $user) {
            if ($user->id == $id) return new User(
                $user->id,
                $user->email,
                $user->password
            );
        }
        return null;
    }

    public function findAll(): array {
        return $this->users;
    }

    public function save(User $payload): User
    {
        $this->users[] = $payload;
        return $payload;
    }

    public function findByEmail(string $email): ?User
    {
        throw new \Exception('Not implemented');
    }
};
