<?php
header('Content-Type: application/json; charset=utf-8');

$payload = array(
    'status' => 'ok',
    'application' => 'LER2TELECOM CI/CD Demo',
    'environment' => 'preproduction',
    'php_version' => PHP_VERSION,
    'server_time' => date('c')
);

http_response_code(200);
echo json_encode($payload, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
