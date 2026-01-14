<?php

namespace App\use_cases;

use App\dto\ListUserDTO;
use App\models\User;
use App\use_cases\BaseUserUseCase;


class FindAllUsersUseCase extends BaseUserUseCase {
    public function execute() {
        $users = $this->repository->findAll();
        return array_map(function(User $user): ListUserDTO {
            return ListUserDTO::fromUser($user);
        },
        $users);
    }
}
