<?php

namespace App\dto;

use App\models\User;

class ListUserDTO {
    public string $id;
    public string $email;

    public function __construct(string $id, string $email) {
        $this->id = $id;
        $this->email = $email;
    }

    public static function fromUser(User $user): ListUserDTO {
        return new self($user->id, $user->email);
    }
}