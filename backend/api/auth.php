<?php
$origine = isset($_SERVER['HTTP_ORIGIN']) ? $_SERVER['HTTP_ORIGIN'] : '*';
header('Access-Control-Allow-Origin: ' . $origine);
header('Access-Control-Allow-Credentials: true');
header('Access-Control-Allow-Methods: POST, GET, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}
require_once '../config/database.php';
require_once '../middleware/jwt.php';

$methode = $_SERVER['REQUEST_METHOD'];

if ($methode === 'POST') {
    $donnees = json_decode(file_get_contents('php://input'), true);

    if (!isset($donnees['email']) || !isset($donnees['password'])) {
        http_response_code(400);
        echo json_encode(['erreur' => 'Email et mot de passe requis']);
        exit;
    }

    $email = $donnees['email'];
    $password = $donnees['password'];

    $conn = getConnexion();

    $sql = "SELECT * FROM utilisateurs WHERE email = ? AND actif = 1";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('s', $email);
    $stmt->execute();
    $result = $stmt->get_result();
    $utilisateur = $result->fetch_assoc();

    if (!$utilisateur || !password_verify($password, $utilisateur['mot_de_passe_hash'])) {
        http_response_code(401);
        echo json_encode(['erreur' => 'Email ou mot de passe incorrect']);
        exit;
    }

    $token = genererToken($utilisateur);

    echo json_encode([
        'succes' => true,
        'token'  => $token,
        'utilisateur' => [
            'id'    => $utilisateur['id'],
            'email' => $utilisateur['email'],
            'role'  => $utilisateur['role']
        ]
    ]);

    $conn->close();
} else {
    http_response_code(405);
    echo json_encode(['erreur' => 'Méthode non autorisée']);
}
?>