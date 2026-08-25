<?php
header('Content-Type: application/json; charset=UTF-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode([
        'success' => false,
        'message' => 'Méthode non autorisée.'
    ]);
    exit;
}

$name = trim((string) ($_POST['name'] ?? ''));
$email = trim((string) ($_POST['email'] ?? ''));
$project = trim((string) ($_POST['project'] ?? ''));
$budget = trim((string) ($_POST['budget'] ?? ''));

$errors = [];

if ($name === '') {
    $errors[] = 'Le nom est requis.';
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'L’adresse email est invalide.';
}

if ($project === '') {
    $errors[] = 'Le type de projet est requis.';
}

if (!empty($errors)) {
    http_response_code(422);
    echo json_encode([
        'success' => false,
        'errors' => $errors
    ]);
    exit;
}

$entry = sprintf(
    "[%s] Nom: %s | Email: %s | Projet: %s | Budget: %s\n",
    date('Y-m-d H:i:s'),
    $name,
    $email,
    $project,
    $budget !== '' ? $budget : 'Non défini'
);

$filePath = __DIR__ . '/messages.txt';
$saved = file_put_contents($filePath, $entry, FILE_APPEND | LOCK_EX);

if ($saved === false) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Le message n’a pas pu être enregistré. Vérifiez les permissions du dossier.'
    ]);
    exit;
}

echo json_encode([
    'success' => true,
    'message' => 'Merci ! Votre demande a bien été reçue. Nous reviendrons vers vous très rapidement.'
]);
