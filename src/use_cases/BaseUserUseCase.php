<?php

namespace App\use_cases;

use App\repositories\IUserRepository;

abstract class BaseUserUseCase implements IUseCase {
    protected readonly IUserRepository $repository;
    public function __construct(IUserRepository $repository) {
        $this->repository = $repository;
    }
}