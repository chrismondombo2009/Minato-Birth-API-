<?php
declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');
header('X-Content-Type-Options: nosniff');

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    http_response_code(405);
    header('Allow: GET');
    echo json_encode(['success' => false, 'message' => 'Méthode non autorisée.'], JSON_PRETTY_PRINT);
    exit;
}

echo json_encode([
    'success' => true,
    'mode' => 'simulation',
    'message' => 'Réponse fictive pour tester votre intégration.',
    'data' => [
        'reference' => 'DEMO-0001',
        'person' => [
            'name' => 'Alex Exemple',
            'date_of_birth' => '2000-01-01',
            'place_of_birth' => 'Ville fictive'
        ],
        'notice' => 'Données inventées : aucun registre officiel ni dossier personnel consulté.'
    ]
], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
