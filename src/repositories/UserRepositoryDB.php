<?php

namespace App\repositories;

use App\db\Connection;
use App\dto\LoginUserDTO;
use App\models\User;
use App\repositories\IUserRepository;
use PDO;

class UserRepositoryDB implements IUserRepository {

    private PDO $pdo;

    public function __construct() {
        $connection = new Connection();
        $this->pdo = $connection->getPdo();
    }

    public function findById(string $id): ?User {
        $query = "SELECT * FROM users WHERE id = :id";
        $stmt = $this->pdo->prepare($query);
        $stmt->bindValue(":id", $id);
        $stmt->execute();
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user === null) {
            return null;
        }
        return new User(
            $user["id"],
            $user["email"],
            $user["password"],
        );
    }

    public function findAll(): array
    {
        $query = "SELECT * FROM users";
        $stmt = $this->pdo->prepare($query);
        $stmt->execute();
        $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
        if ($users == null) {
            return [];
        }

        $usersModel = [];
        foreach( $users as $user ) {
            $usersModel[] = new User(
                $user["id"],
                $user["email"],
                $user["password"],
            );
        }
        return $usersModel;
    }

    public function save(User $payload): User
    {
        $query = "INSERT INTO users (id, email, password) VALUES (:id, :email, :password)";

        $stmt = $this->pdo->prepare($query);
        $stmt->bindValue(":id", $payload->id);
        $stmt->bindValue(":email", $payload->email);
        $stmt->bindValue(":password", $payload->password);

        $stmt->execute();

        return $payload;
    }

    public function findByEmail(string $email): ?User
    {
        $query = "SELECT * FROM users WHERE email = :email";

        $stmt = $this->pdo->prepare($query);

        $stmt->bindValue(":email", $email);

        $stmt->execute();

        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($row == null) {
            return null;
        }

        return new User(
            $row["id"],
            $row["email"],
            $row["password"],
        );
    }

    
}