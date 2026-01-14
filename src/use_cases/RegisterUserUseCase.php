<?php

namespace App\use_cases;

use App\dto\CreateUserDTO;
use App\models\User;

use Ramsey\Uuid\Uuid;

class RegisterUserUseCase extends BaseUserUseCase {
    public function execute(CreateUserDTO $payload) {
        $hashedPassword = password_hash($payload->password, PASSWORD_DEFAULT);
        $user = new User(
            Uuid::uuid4()->toString(),
            $payload->email,
            $hashedPassword
        );
        return $this->repository->save($user);
    }
}
