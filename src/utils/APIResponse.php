<?php

namespace App\utils;

class APIResponse {
    static public function success(int $code = 200, string $message, array $data) {
        http_response_code($code);
        return json_encode(
            [   
                "success"=> true,
                "data"=> $data,
                "message"=> $message,
                "errors" => []
                
            ],
            JSON_PRETTY_PRINT
        );
    }

    static public function error(int $code = 400, string $message, array $errors) {
        http_response_code($code);
        return json_encode(
            [   
                "success"=> false,
                "data"=> [],
                "message"=> $message,
                "errors" => $errors
                
            ],
            JSON_PRETTY_PRINT
        );
    }
}