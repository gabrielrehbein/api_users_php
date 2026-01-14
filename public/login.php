<?php


use App\dto\LoginUserDTO;
use App\repositories\UserRepositoryDB;
use App\use_cases\LoginUseCase;
use App\utils\APIResponse;

header('Content-Type: application/json');


switch ($_SERVER["REQUEST_METHOD"]) {
    case "POST":
        echo($uri);
        $email = $_POST["email"] ?? null;
        $password = $_POST["password"] ?? null;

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

    default:
        http_response_code(405);
        echo json_encode(['error' => 'Method not allowed']);
}