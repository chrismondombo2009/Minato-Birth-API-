<?php
declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');
header('X-Content-Type-Options: nosniff');

http_response_code(200);
echo json_encode([
    'service' => 'Minato Birth API',
    'status' => 'demo',
    'message' => 'Backend PHP opérationnel. Utilisez uniquement les données fictives de démonstration.',
    'php_version' => PHP_VERSION
], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
