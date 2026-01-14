<?php

namespace App\use_cases;

use App\dto\LoginUserDTO;
use App\use_cases\BaseUserUseCase;


class LoginUseCase extends BaseUserUseCase{

    public function execute(LoginUserDTO $payload): array {
        $user = $this->repository->findByEmail($payload->email);
        if($user === null) {
            return [
                "success" => false,
                "message" => "Email e/ou senha incorretos"
            ];
        }
        if (!$user->comparePasswords($payload->password)){
            return [
                "success" => false,
                "message" => "Email e/ou senha incorretos"
            ];
        }

        session_start();
        $_SESSION["user_id"] = $user->id;
        return [
            "success"=> true,
            "message"=> "Usuario logado com sucesso"
        ];
    }
}