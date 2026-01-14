<?php

require_once __DIR__ . '/../vendor/autoload.php';

use App\dto\CreateUserDTO;
use App\dto\LoginUserDTO;
use App\repositories\UserRepositoryDB;
use App\repositories\UserRepositoryInMemory;
use App\use_cases\FindAllUsersUseCase;
use App\use_cases\FindUserByIdUseCase;
use App\use_cases\LoginUseCase;
use App\use_cases\RegisterUserUseCase;
use App\utils\APIResponse;

$userRepository = new UserRepositoryInMemory();
$userRepositoryDB = new UserRepositoryDB();


header('Content-Type: application/json');

$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

switch ($_SERVER["REQUEST_METHOD"]) {
    case "GET": 
        $userId = $_GET["user_id"] ?? null;

        $findAllUserUseCase = new FindAllUsersUseCase($userRepositoryDB);
        $findUserByIdUseCase = new FindUserByIdUseCase($userRepositoryDB);
        
        if ($userId !== null) {
            $users = $findUserByIdUseCase->execute($userId);
            if ($users == null) {
                echo APIResponse::error(404, "Usuario não encontrado", ["erro" => "not found"]);
                break;
            }
            $users = [$users];
        }
        else {
            $users = $findAllUserUseCase->execute();
        };
        echo APIResponse::success(200,"Usuarios listados com sucesso", $users);
        break;

    case "POST":
        $email = $_POST["email"] ?? null;
        $password = $_POST["password"] ?? null;
        
        if ($uri == "/public/login") {
            $payload = new LoginUserDTO(
                $email,
                $password,
            );
    
            $loginUseCase = new LoginUseCase(
                new UserRepositoryDB(),
            );
            $response = $loginUseCase->execute($payload);
    
            if (!$response["success"]) {
                echo APIResponse::error(
                    400, 
                    $response["message"], 
                    ["senha_e_ou_email"=> "credenciais invalidas"]
                );
                break;
            }
            echo APIResponse::success(200, $response["message"], []);
            break;
        }

        $hasError = false;

        $registerUserUseCase = new RegisterUserUseCase($userRepositoryDB);

        $errors = [];

        if ($email === null) {
            $hasError = true;
            $errors[] = ["email" => "email deve ser preenchido"];
        }
        if ($password === null) {
            $hasError = true;
            $errors[] = ["password"=> "senha deve ser preenchida"];
        }

        if ($hasError) {
            echo APIResponse::error(
                400, 
                "Erro ao criar usuario", 
                $errors,
            );
            break;
        }

        $createUserDTO = new CreateUserDTO(
            $email,
            $password,
        );

        $user = $registerUserUseCase->execute($createUserDTO);

        echo APIResponse::success(201,"Sucesso ao criar usuario", [$user->toArray()]);
        break;

    case "PUT":
        break;

    case "DELETE":
        break;

    default:
        http_response_code(405);
        echo json_encode(['error' => 'Method not allowed']);
}