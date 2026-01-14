<?php

namespace App\repositories;

use App\dto\ListUserDTO;
use App\models\User;

interface IReadableUser{
    /**
    * @return ListUserDTO[]
    */
    public function findAll(): array;

    public function findById(string $id): ?User;

    public function findByEmail(string $email): ?User;
};

interface IWritableUser {
    public function save(User $payload): User;
}


interface IUserRepository extends IReadableUser, IWritableUser {};