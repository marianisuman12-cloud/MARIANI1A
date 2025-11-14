<?php
return [
  'db' => [
    'dsn' => 'mysql:host=127.0.0.1;dbname=apiphp;charset=utf8mb4',
    'user' => 'root',
    'pass' => ''
  ],
  'app' => ['local',
  'debug' => true,
  'base_url' => 'http://localhost/API-PHP-NATIVE-MARIANI/public',
  'jwt_secret' => 'Semangat_pagi_kita_mulai_dengan_senyuman_>=32_chars',
  'allowed_origins' => ['http://localhost:3000','http:localhost']
  ]
];