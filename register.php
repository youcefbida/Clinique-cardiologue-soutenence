<?php
// register.php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

require_once 'config/database.php';

$data = json_decode(file_get_contents('php://input'), true);

if (!$data) {
    echo json_encode(['success' => false, 'message' => 'Données invalides']);
    exit;
}

$email = $data['email'] ?? '';
$first_name = $data['first_name'] ?? '';
$last_name = $data['last_name'] ?? '';
$password = $data['password'] ?? '';
$role = $data['role'] ?? 'patient';

if (empty($email) || empty($first_name) || empty($last_name) || empty($password)) {
    echo json_encode(['success' => false, 'message' => 'Tous les champs sont requis']);
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(['success' => false, 'message' => 'Email invalide']);
    exit;
}

if (strlen($password) < 6) {
    echo json_encode(['success' => false, 'message' => 'Le mot de passe doit contenir au moins 6 caractères']);
    exit;
}

// Vérifier si l'email existe déjà
$stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows > 0) {
    echo json_encode(['success' => false, 'message' => 'Cet email est déjà utilisé']);
    $stmt->close();
    $conn->close();
    exit;
}
$stmt->close();

// Hacher le mot de passe
$hashed_password = password_hash($password, PASSWORD_DEFAULT);

// Insérer l'utilisateur
$stmt = $conn->prepare("INSERT INTO users (email, first_name, last_name, password, role) VALUES (?, ?, ?, ?, ?)");
$stmt->bind_param("sssss", $email, $first_name, $last_name, $hashed_password, $role);

if ($stmt->execute()) {
    echo json_encode([
        'success' => true,
        'message' => 'Compte créé avec succès! Redirection vers la page de connexion...'
    ]);
} else {
    echo json_encode(['success' => false, 'message' => 'Erreur lors de la création du compte: ' . $stmt->error]);
}

$stmt->close();
$conn->close();
?>