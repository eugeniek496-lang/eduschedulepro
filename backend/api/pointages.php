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
require_once '../utils/qrcode.php';

$methode = $_SERVER['REQUEST_METHOD'];

switch($methode) {
    case 'GET':
        genererQR();
        break;
    case 'POST':
        validerPointage();
        break;
    default:
        http_response_code(405);
        echo json_encode(['erreur' => 'Méthode non autorisée']);
        break;
}

function genererQR() {
    $token = getTokenDepuisHeader();
    if (!$token || !verifierToken($token)) {
        http_response_code(401);
        echo json_encode(['erreur' => 'Non autorisé']);
        return;
    }

    if (!isset($_GET['id_creneau'])) {
        http_response_code(400);
        echo json_encode(['erreur' => 'ID créneau manquant']);
        return;
    }

    $idCreneau = $_GET['id_creneau'];
    $conn = getConnexion();

    $stmt = $conn->prepare("SELECT * FROM creneaux WHERE id = ?");
    $stmt->bind_param('i', $idCreneau);
    $stmt->execute();
    $creneau = $stmt->get_result()->fetch_assoc();

    if (!$creneau) {
        http_response_code(404);
        echo json_encode(['erreur' => 'Créneau non trouvé']);
        return;
    }

    $tokenQR = genererTokenQR($idCreneau);
    $expiration = date('Y-m-d H:i:s', time() + (15 * 60));

    $stmt2 = $conn->prepare(
        "UPDATE creneaux SET qr_token = ?, qr_expire = ? WHERE id = ?"
    );
    $stmt2->bind_param('ssi', $tokenQR, $expiration, $idCreneau);
    $stmt2->execute();

    $imageQR = genererQRCode($tokenQR);

    echo json_encode([
        'succes'     => true,
        'token'      => $tokenQR,
        'expiration' => $expiration,
        'qr_image'   => $imageQR
    ]);

    $conn->close();
}

function validerPointage() {
    $donnees = json_decode(file_get_contents('php://input'), true);

    if (!isset($donnees['token_qr'])) {
        http_response_code(400);
        echo json_encode(['erreur' => 'Token QR manquant']);
        return;
    }

    $tokenQR = $donnees['token_qr'];

    if (!validerTokenQR($tokenQR)) {
        http_response_code(400);
        echo json_encode(['erreur' => 'QR Code invalide ou expiré']);
        return;
    }

    $parties = explode('_', $tokenQR);
    $idCreneau = $parties[1];

    $conn = getConnexion();

    $stmt = $conn->prepare(
        "SELECT * FROM creneaux WHERE id = ? AND qr_token = ?"
    );
    $stmt->bind_param('is', $idCreneau, $tokenQR);
    $stmt->execute();
    $creneau = $stmt->get_result()->fetch_assoc();

    if (!$creneau) {
        http_response_code(400);
        echo json_encode(['erreur' => 'Token QR non reconnu']);
        return;
    }

    $stmtCheck = $conn->prepare(
        "SELECT id FROM pointages WHERE id_creneau = ?"
    );
    $stmtCheck->bind_param('i', $idCreneau);
    $stmtCheck->execute();
    if ($stmtCheck->get_result()->num_rows > 0) {
        http_response_code(409);
        echo json_encode(['erreur' => 'Cette séance a déjà été pointée']);
        return;
    }

    $heurePointage = date('H:i:s');
    $heureDebut = $creneau['heure_debut'];
    $retard = strtotime($heurePointage) - strtotime($heureDebut);
    $statut = ($retard > 1800) ? 'retard' : 'valide';

    $ip = $_SERVER['REMOTE_ADDR'];
    $stmt2 = $conn->prepare(
        "INSERT INTO pointages 
         (id_creneau, heure_pointage_reelle, ip_source, token_utilise, statut)
         VALUES (?, NOW(), ?, ?, ?)"
    );
    $stmt2->bind_param('isss', $idCreneau, $ip, $tokenQR, $statut);
    $stmt2->execute();

    $stmt3 = $conn->prepare(
        "UPDATE creneaux SET qr_token = NULL, qr_expire = NULL WHERE id = ?"
    );
    $stmt3->bind_param('i', $idCreneau);
    $stmt3->execute();

    echo json_encode([
        'succes'  => true,
        'message' => 'Pointage enregistré avec succès',
        'statut'  => $statut
    ]);

    $conn->close();
}
?>