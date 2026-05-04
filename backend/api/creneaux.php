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
        obtenirCreneaux();
        break;
    case 'POST':
        creerCreneau();
        break;
    default:
        http_response_code(405);
        echo json_encode(['erreur' => 'Méthode non autorisée']);
        break;
}

function obtenirCreneaux() {
    $conn = getConnexion();
    
    $sql = "SELECT c.*, m.libelle AS matiere, 
            e.nom AS enseignant_nom, e.prenom AS enseignant_prenom,
            s.code AS salle, cl.code AS classe
            FROM creneaux c
            JOIN matieres m ON c.id_matiere = m.id
            JOIN enseignants e ON c.id_enseignant = e.id
            JOIN salles s ON c.id_salle = s.id
            JOIN emploi_temps et ON c.id_emploi_temps = et.id
            JOIN classes cl ON et.id_classe = cl.id
            ORDER BY FIELD(c.jour, 
                'Lundi','Mardi','Mercredi',
                'Jeudi','Vendredi','Samedi'), 
            c.heure_debut";
    
    $result = $conn->query($sql);
    
    $creneaux = [];
    while ($row = $result->fetch_assoc()) {
        $creneaux[] = $row;
    }
    
    echo json_encode([
        'succes' => true,
        'donnees' => $creneaux
    ]);
    
    $conn->close();
}

function creerCreneau() {
    $token = getTokenDepuisHeader();
    if (!$token || !verifierToken($token)) {
        http_response_code(401);
        echo json_encode(['erreur' => 'Non autorisé']);
        return;
    }
    
    $donnees = json_decode(file_get_contents('php://input'), true);
    
    if (!isset($donnees['id_emploi_temps']) || !isset($donnees['id_matiere']) ||
        !isset($donnees['id_enseignant']) || !isset($donnees['id_salle']) ||
        !isset($donnees['jour']) || !isset($donnees['heure_debut']) || 
        !isset($donnees['heure_fin'])) {
        http_response_code(400);
        echo json_encode(['erreur' => 'Données incomplètes']);
        return;
    }
    
    $conn = getConnexion();
    
    // Vérifier conflit enseignant
    $sqlConflit = "SELECT id FROM creneaux 
                   WHERE id_enseignant = ? 
                   AND jour = ?
                   AND ((heure_debut <= ? AND heure_fin > ?) 
                   OR (heure_debut < ? AND heure_fin >= ?))";
    $stmtConflit = $conn->prepare($sqlConflit);
    $stmtConflit->bind_param('isssss',
        $donnees['id_enseignant'],
        $donnees['jour'],
        $donnees['heure_fin'],
        $donnees['heure_debut'],
        $donnees['heure_fin'],
        $donnees['heure_debut']
    );
    $stmtConflit->execute();
    $resultConflit = $stmtConflit->get_result();
    
    if ($resultConflit->num_rows > 0) {
        http_response_code(409);
        echo json_encode([
            'erreur' => 'Conflit détecté : enseignant déjà occupé sur ce créneau'
        ]);
        return;
    }
    
    // Générer token QR
    $qrToken = bin2hex(random_bytes(16));
    $qrExpire = date('Y-m-d H:i:s', strtotime('+7 days'));
    
    $sql = "INSERT INTO creneaux 
            (id_emploi_temps, id_matiere, id_enseignant, id_salle, 
             jour, heure_debut, heure_fin, qr_token, qr_expire) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('iiiisssss',
        $donnees['id_emploi_temps'],
        $donnees['id_matiere'],
        $donnees['id_enseignant'],
        $donnees['id_salle'],
        $donnees['jour'],
        $donnees['heure_debut'],
        $donnees['heure_fin'],
        $qrToken,
        $qrExpire
    );
    
    if ($stmt->execute()) {
        http_response_code(201);
        echo json_encode([
            'succes' => true,
            'message' => 'Créneau créé avec succès',
            'id' => $conn->insert_id,
            'qr_token' => $qrToken
        ]);
    } else {
        http_response_code(500);
        echo json_encode(['erreur' => 'Erreur lors de la création']);
    }
    
    $conn->close();
}
?>