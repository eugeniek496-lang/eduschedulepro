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

$token = getTokenDepuisHeader();
if (!$token || !verifierToken($token)) {
    http_response_code(401);
    echo json_encode(['erreur' => 'Non autorisé']);
    exit;
}

$conn = getConnexion();

// Nombre de classes
$nbClasses = $conn->query("SELECT COUNT(*) AS total FROM classes")->fetch_assoc()['total'];

// Nombre d'enseignants
$nbEnseignants = $conn->query("SELECT COUNT(*) AS total FROM enseignants")->fetch_assoc()['total'];

// Nombre de matières
$nbMatieres = $conn->query("SELECT COUNT(*) AS total FROM matieres")->fetch_assoc()['total'];

// Nombre de cahiers clôturés
$nbCahiers = $conn->query("SELECT COUNT(*) AS total FROM cahiers_texte WHERE statut = 'cloture'")->fetch_assoc()['total'];

// Nombre de vacations en attente
$nbVacations = $conn->query("SELECT COUNT(*) AS total FROM vacations WHERE statut = 'generee'")->fetch_assoc()['total'];

// Nombre de créneaux aujourd'hui
$aujourdhui = date('l');
$joursMap = [
    'Monday' => 'Lundi',
    'Tuesday' => 'Mardi',
    'Wednesday' => 'Mercredi',
    'Thursday' => 'Jeudi',
    'Friday' => 'Vendredi',
    'Saturday' => 'Samedi'
];
$jourFr = $joursMap[$aujourdhui] ?? 'Lundi';
$stmt = $conn->prepare("SELECT COUNT(*) AS total FROM creneaux WHERE jour = ?");
$stmt->bind_param('s', $jourFr);
$stmt->execute();
$nbSeancesAujourdhui = $stmt->get_result()->fetch_assoc()['total'];

echo json_encode([
    'succes' => true,
    'donnees' => [
        'nb_classes' => $nbClasses,
        'nb_enseignants' => $nbEnseignants,
        'nb_matieres' => $nbMatieres,
        'nb_cahiers_clotures' => $nbCahiers,
        'nb_vacations_attente' => $nbVacations,
        'nb_seances_aujourdhui' => $nbSeancesAujourdhui
    ]
]);

$conn->close();
?>