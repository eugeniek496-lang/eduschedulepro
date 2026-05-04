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

switch($methode) {
    case 'GET':
        obtenirClasses();
        break;
    case 'POST':
        creerClasse();
        break;
    default:
        http_response_code(405);
        echo json_encode(['erreur' => 'Méthode non autorisée']);
        break;
}

function obtenirClasses() {
    $conn = getConnexion();
    
    $sql = "SELECT * FROM classes ORDER BY niveau, code";
    $result = $conn->query($sql);
    
    $classes = [];
    while ($row = $result->fetch_assoc()) {
        $classes[] = $row;
    }
    
    echo json_encode([
        'succes' => true,
        'donnees' => $classes
    ]);
    
    $conn->close();
}

function creerClasse() {
    $token = getTokenDepuisHeader();
    if (!$token || !verifierToken($token)) {
        http_response_code(401);
        echo json_encode(['erreur' => 'Non autorisé']);
        return;
    }
    
    $donnees = json_decode(file_get_contents('php://input'), true);
    
    if (!isset($donnees['code']) || !isset($donnees['libelle']) || 
        !isset($donnees['niveau']) || !isset($donnees['annee_academique'])) {
        http_response_code(400);
        echo json_encode(['erreur' => 'Données incomplètes']);
        return;
    }
    
    $conn = getConnexion();
    
    $sql = "INSERT INTO classes (code, libelle, niveau, annee_academique) 
            VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('ssss', 
        $donnees['code'], 
        $donnees['libelle'],
        $donnees['niveau'],
        $donnees['annee_academique']
    );
    
    if ($stmt->execute()) {
        http_response_code(201);
        echo json_encode([
            'succes' => true,
            'message' => 'Classe créée avec succès',
            'id' => $conn->insert_id
        ]);
    } else {
        http_response_code(500);
        echo json_encode(['erreur' => 'Erreur lors de la création']);
    }
    
    $conn->close();
}
?>