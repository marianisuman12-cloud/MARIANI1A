<?php
$api_contract = [
    [
        "endpoint" => "/api/v1/health",
        "method" => "GET",
        "controller" => "Src\\Controllers\\HealthController@show",
        "description" => "Menampilkan status kesehatan server API.",
        "request_body" => [],
        "response" => [
            "status" => "success",
            "message" => "API is healthy"
        ],
        "status_code" => 200,
        "version" => "v1"
    ],
    [
        "endpoint" => "/api/v1/version",
        "method" => "GET",
        "controller" => "Controllers\\VersionController@show",
        "description" => "Menampilkan versi API saat ini.",
        "request_body" => [],
        "response" => [
            "status" => "success",
            "version" => "v1.0.0"
        ],
        "status_code" => 200,
        "version" => "v1"
    ],
    [
        "endpoint" => "/api/v1/auth/login",
        "method" => "POST",
        "controller" => "Src\\Controllers\\AuthController@login",
        "description" => "Login user dengan email dan password untuk mendapatkan token autentikasi.",
        "request_body" => [
            "email" => "string (required)",
            "password" => "string (required)"
        ],
        "response" => [
            "status" => "success",
            "token" => "string (JWT token)"
        ],
        "status_code" => 200,
        "version" => "v1"
    ],
    [
        "endpoint" => "/api/v1/users",
        "method" => "GET",
        "controller" => "Src\\Controllers\\UserController@index",
        "description" => "Menampilkan daftar semua pengguna.",
        "request_body" => [],
        "response" => [
            "status" => "success",
            "data" => "array of users"
        ],
        "status_code" => 200,
        "version" => "v1"
    ],
    [
        "endpoint" => "/api/v1/users/{id}",
        "method" => "GET",
        "controller" => "Src\\Controllers\\UserController@show",
        "description" => "Menampilkan detail pengguna berdasarkan ID.",
        "request_body" => [],
        "response" => [
            "status" => "success",
            "data" => "user object"
        ],
        "status_code" => 200,
        "version" => "v1"
    ],
    [
        "endpoint" => "/api/v1/users",
        "method" => "POST",
        "controller" => "Src\\Controllers\\UserController@store",
        "description" => "Menambahkan data pengguna baru.",
        "request_body" => [
            "name" => "string (required)",
            "email" => "string (required)",
            "password" => "string (required)"
        ],
        "response" => [
            "status" => "success",
            "message" => "User created successfully"
        ],
        "status_code" => 201,
        "version" => "v1"
    ],
    [
        "endpoint" => "/api/v1/users/{id}",
        "method" => "PUT",
        "controller" => "Src\\Controllers\\UserController@update",
        "description" => "Memperbarui data pengguna berdasarkan ID.",
        "request_body" => [
            "name" => "string (optional)",
            "email" => "string (optional)",
            "password" => "string (optional)"
        ],
        "response" => [
            "status" => "success",
            "message" => "User updated successfully"
        ],
        "status_code" => 200,
        "version" => "v1"
    ],
    [
        "endpoint" => "/api/v1/users/{id}",
        "method" => "DELETE",
        "controller" => "Src\\Controllers\\UserController@destroy",
        "description" => "Menghapus pengguna berdasarkan ID.",
        "request_body" => [],
        "response" => [
            "status" => "success",
            "message" => "User deleted successfully"
        ],
        "status_code" => 200,
        "version" => "v1"
    ],
    [
        "endpoint" => "/api/v1/upload",
        "method" => "POST",
        "controller" => "Src\\Controllers\\UploadController@store",
        "description" => "Mengunggah file ke server.",
        "request_body" => [
            "file" => "binary file (required)"
        ],
        "response" => [
            "status" => "success",
            "message" => "File uploaded successfully",
            "file_url" => "string (URL file yang diunggah)"
        ],
        "status_code" => 201,
        "version" => "v1"
    ]
];

header("Content-Type: application/json");
echo json_encode($api_contract, JSON_PRETTY_PRINT);
?>
