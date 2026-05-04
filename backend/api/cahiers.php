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
        obtenirCahiers();
        break;
    case 'POST':
        creerCahier();
        break;
    case 'PUT':
        modifierCahier();
        break;
    default:
        http_response_code(405);
        echo json_encode(['erreur' => 'Méthode non autorisée']);
        break;
}

function obtenirCahiers() {
    $token = getTokenDepuisHeader();
    if (!$token || !verifierToken($token)) {
        http_response_code(401);
        echo json_encode(['erreur' => 'Non autorisé']);
        return;
    }

    $conn = getConnexion();

    $sql = "SELECT ct.*, 
            m.libelle AS matiere,
            e.nom AS enseignant_nom, 
            e.prenom AS enseignant_prenom,
            cl.code AS classe,
            u.email AS delegue_email
            FROM cahiers_texte ct
            JOIN creneaux c ON ct.id_creneau = c.id
            JOIN matieres m ON c.id_matiere = m.id
            JOIN enseignants e ON c.id_enseignant = e.id
            JOIN emploi_temps et ON c.id_emploi_temps = et.id
            JOIN classes cl ON et.id_classe = cl.id
            JOIN utilisateurs u ON ct.id_delegue = u.id
            ORDER BY ct.date_creation DESC";

    $result = $conn->query($sql);

    $cahiers = [];
    while ($row = $result->fetch_assoc()) {
        $cahiers[] = $row;
    }

    echo json_encode([
        'succes' => true,
        'donnees' => $cahiers
    ]);

    $conn->close();
}

function creerCahier() {
    $token = getTokenDepuisHeader();
    if (!$token || !verifierToken($token)) {
        http_response_code(401);
        echo json_encode(['erreur' => 'Non autorisé']);
        return;
    }

    $utilisateur = verifierToken($token);
    $donnees = json_decode(file_get_contents('php://input'), true);

    if (!isset($donnees['id_creneau']) || !isset($donnees['titre_cours'])) {
        http_response_code(400);
        echo json_encode(['erreur' => 'Données incomplètes']);
        return;
    }

    $conn = getConnexion();

    $contenuJson = json_encode($donnees['contenu'] ?? []);

    $sql = "INSERT INTO cahiers_texte 
            (id_creneau, id_delegue, titre_cours, contenu_json, statut)
            VALUES (?, ?, ?, ?, 'brouillon')";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('iiss',
        $donnees['id_creneau'],
        $utilisateur['id'],
        $donnees['titre_cours'],
        $contenuJson
    );

    if ($stmt->execute()) {
        http_response_code(201);
        echo json_encode([
            'succes' => true,
            'message' => 'Cahier créé avec succès',
            'id' => $conn->insert_id
        ]);
    } else {
        http_response_code(500);
        echo json_encode(['erreur' => 'Erreur lors de la création']);
    }

    $conn->close();
}

function modifierCahier() {
    $token = getTokenDepuisHeader();
    if (!$token || !verifierToken($token)) {
        http_response_code(401);
        echo json_encode(['erreur' => 'Non autorisé']);
        return;
    }

    $donnees = json_decode(file_get_contents('php://input'), true);

    if (!isset($donnees['id'])) {
        http_response_code(400);
        echo json_encode(['erreur' => 'ID manquant']);
        return;
    }

    $conn = getConnexion();

    $contenuJson = json_encode($donnees['contenu'] ?? []);

    $sql = "UPDATE cahiers_texte 
            SET titre_cours = ?, contenu_json = ?, statut = ?
            WHERE id = ? AND statut = 'brouillon'";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('sssi',
        $donnees['titre_cours'],
        $contenuJson,
        $donnees['statut'],
        $donnees['id']
    );

    if ($stmt->execute()) {
        echo json_encode([
            'succes' => true,
            'message' => 'Cahier modifié avec succès'
        ]);
    } else {
        http_response_code(500);
        echo json_encode(['erreur' => 'Erreur lors de la modification']);
    }

    $conn->close();
}
?>