<?php

namespace App\use_cases;

use App\dto\ListUserDTO;

class FindUserByIdUseCase extends BaseUserUseCase {
    public function execute(string $id) {
        $user = $this->repository->findById($id);
        return ListUserDTO::fromUser($user);
    }
}