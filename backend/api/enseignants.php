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
        obtenirEnseignants();
        break;
    case 'POST':
        creerEnseignant();
        break;
    default:
        http_response_code(405);
        echo json_encode(['erreur' => 'Méthode non autorisée']);
        break;
}

function obtenirEnseignants() {
    $conn = getConnexion();
    
    $sql = "SELECT * FROM enseignants ORDER BY nom, prenom";
    $result = $conn->query($sql);
    
    $enseignants = [];
    while ($row = $result->fetch_assoc()) {
        $enseignants[] = $row;
    }
    
    echo json_encode([
        'succes' => true,
        'donnees' => $enseignants
    ]);
    
    $conn->close();
}

function creerEnseignant() {
    $token = getTokenDepuisHeader();
    if (!$token || !verifierToken($token)) {
        http_response_code(401);
        echo json_encode(['erreur' => 'Non autorisé']);
        return;
    }
    
    $donnees = json_decode(file_get_contents('php://input'), true);
    
    if (!isset($donnees['nom']) || !isset($donnees['prenom']) || 
        !isset($donnees['email']) || !isset($donnees['taux_horaire'])) {
        http_response_code(400);
        echo json_encode(['erreur' => 'Données incomplètes']);
        return;
    }
    
    $conn = getConnexion();
    
    $matricule = 'ENS' . str_pad(rand(1, 999), 3, '0', STR_PAD_LEFT);
    
    $sql = "INSERT INTO enseignants 
            (matricule, nom, prenom, email, specialite, statut, taux_horaire) 
            VALUES (?, ?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('ssssssd', 
        $matricule,
        $donnees['nom'], 
        $donnees['prenom'],
        $donnees['email'],
        $donnees['specialite'],
        $donnees['statut'],
        $donnees['taux_horaire']
    );
    
    if ($stmt->execute()) {
        http_response_code(201);
        echo json_encode([
            'succes' => true,
            'message' => 'Enseignant créé avec succès',
            'id' => $conn->insert_id
        ]);
    } else {
        http_response_code(500);
        echo json_encode(['erreur' => 'Erreur lors de la création']);
    }
    
    $conn->close();
}
?>