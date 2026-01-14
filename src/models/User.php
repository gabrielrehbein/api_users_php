<?php

namespace App\models;

class User {
    public string $id;
    public string $email;
    public string $password;

    public function __construct(string $id, string $email, string $password) {
        $this->id = $id;
        $this->email = $email;
        $this->password = $password;
    }

    public function toArray(){
        return [
            "id"=> $this->id,
            "email"=> $this->email,
        ];
    }

    public function comparePasswords(string $password): bool{
        return password_verify($password, $this->password);
    }
}
