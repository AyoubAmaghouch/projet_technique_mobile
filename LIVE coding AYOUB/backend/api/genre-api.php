
<?php

require_once __DIR__ . '/../classes/Genre.php';
require_once __DIR__ . '/../services/GenreService.php';

header('Content-Type: application/json; charset=utf-8');

$service = new GenreService();
$method = $_SERVER['REQUEST_METHOD'];

try {

    if ($method === 'GET') {

        echo json_encode(
            $service->getAll(),
            JSON_UNESCAPED_UNICODE
        );

        exit;
    }

    if ($method === 'POST') {

        $contenu = file_get_contents('php://input');
        $data = json_decode($contenu, true);

        if (
            !is_array($data) ||
            !isset($data['nom'], $data['description']) ||
            !is_string($data['nom']) ||
            !is_string($data['description']) ||
            trim($data['nom']) === '' ||
            trim($data['description']) === ''
        ) {
            http_response_code(400);

            throw new InvalidArgumentException(
                'Nom et description obligatoires'
            );
        }

        $genre = new Genre(
            trim($data['nom']),
            trim($data['description'])
        );

        $service->add($genre);

        echo json_encode([
            'success' => true,
            'message' => 'Genre ajouté avec succès'
        ]);

        exit;
    }

    http_response_code(405);

    throw new Exception('Méthode HTTP non autorisée');

} catch (InvalidArgumentException $e) {

    if (http_response_code() === 200) {
        http_response_code(400);
    }

    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);

} catch (Exception $e) {

    if (http_response_code() === 200) {
        http_response_code(500);
    }

    error_log($e->getMessage());

    echo json_encode([
        'success' => false,
        'message' => 'Une erreur interne est survenue'
    ]);
}
