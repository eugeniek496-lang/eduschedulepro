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
        obtenirVacations();
        break;
    case 'POST':
        genererVacation();
        break;
    case 'PUT':
        validerVacation();
        break;
    default:
        http_response_code(405);
        echo json_encode(['erreur' => 'Méthode non autorisée']);
        break;
}

function obtenirVacations() {
    $token = getTokenDepuisHeader();
    if (!$token || !verifierToken($token)) {
        http_response_code(401);
        echo json_encode(['erreur' => 'Non autorisé']);
        return;
    }

    $conn = getConnexion();

    $sql = "SELECT v.*, 
            e.nom AS enseignant_nom,
            e.prenom AS enseignant_prenom,
            e.matricule
            FROM vacations v
            JOIN enseignants e ON v.id_enseignant = e.id
            ORDER BY v.annee DESC, v.mois DESC";

    $result = $conn->query($sql);

    $vacations = [];
    while ($row = $result->fetch_assoc()) {
        $vacations[] = $row;
    }

    echo json_encode([
        'succes' => true,
        'donnees' => $vacations
    ]);

    $conn->close();
}

function genererVacation() {
    $token = getTokenDepuisHeader();
    if (!$token || !verifierToken($token)) {
        http_response_code(401);
        echo json_encode(['erreur' => 'Non autorisé']);
        return;
    }

    $donnees = json_decode(file_get_contents('php://input'), true);

    if (!isset($donnees['id_enseignant']) || 
        !isset($donnees['mois']) || 
        !isset($donnees['annee'])) {
        http_response_code(400);
        echo json_encode(['erreur' => 'Données incomplètes']);
        return;
    }

    $conn = getConnexion();

    // Récupérer les séances clôturées de l'enseignant pour le mois
    $sql = "SELECT ct.*, c.heure_debut, c.heure_fin, 
            e.taux_horaire
            FROM cahiers_texte ct
            JOIN creneaux c ON ct.id_creneau = c.id
            JOIN enseignants e ON c.id_enseignant = e.id
            WHERE c.id_enseignant = ?
            AND MONTH(ct.date_creation) = ?
            AND YEAR(ct.date_creation) = ?
            AND ct.statut = 'cloture'";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('iii',
        $donnees['id_enseignant'],
        $donnees['mois'],
        $donnees['annee']
    );
    $stmt->execute();
    $result = $stmt->get_result();

    $montantBrut = 0;
    $lignes = [];

    while ($row = $result->fetch_assoc()) {
        $debut = strtotime($row['heure_debut']);
        $fin = strtotime($row['heure_fin']);
        $duree = ($fin - $debut) / 3600;
        $montant = $duree * $row['taux_horaire'];
        $montantBrut += $montant;

        $lignes[] = [
            'id_creneau' => $row['id_creneau'],
            'duree_heures' => $duree,
            'taux' => $row['taux_horaire'],
            'montant' => $montant
        ];
    }

    $montantNet = $montantBrut * 0.95;

    // Créer la fiche vacation
    $sqlVacation = "INSERT INTO vacations 
                    (id_enseignant, mois, annee, montant_brut, montant_net, statut)
                    VALUES (?, ?, ?, ?, ?, 'generee')";
    $stmtVacation = $conn->prepare($sqlVacation);
    $stmtVacation->bind_param('iiiddd',
        $donnees['id_enseignant'],
        $donnees['mois'],
        $donnees['annee'],
        $montantBrut,
        $montantNet
    );
    $stmtVacation->execute();
    $idVacation = $conn->insert_id;

    // Insérer les lignes
    foreach ($lignes as $ligne) {
        $sqlLigne = "INSERT INTO vacation_lignes 
                     (id_vacation, id_creneau, duree_heures, taux, montant)
                     VALUES (?, ?, ?, ?, ?)";
        $stmtLigne = $conn->prepare($sqlLigne);
        $stmtLigne->bind_param('iiddd',
            $idVacation,
            $ligne['id_creneau'],
            $ligne['duree_heures'],
            $ligne['taux'],
            $ligne['montant']
        );
        $stmtLigne->execute();
    }

    echo json_encode([
        'succes' => true,
        'message' => 'Fiche de vacation générée',
        'id' => $idVacation,
        'montant_brut' => $montantBrut,
        'montant_net' => $montantNet
    ]);

    $conn->close();
}

function validerVacation() {
    $token = getTokenDepuisHeader();
    if (!$token || !verifierToken($token)) {
        http_response_code(401);
        echo json_encode(['erreur' => 'Non autorisé']);
        return;
    }

    $utilisateur = verifierToken($token);
    $donnees = json_decode(file_get_contents('php://input'), true);

    if (!isset($donnees['id'])) {
        http_response_code(400);
        echo json_encode(['erreur' => 'ID manquant']);
        return;
    }

    $conn = getConnexion();

    $nouveauStatut = ($utilisateur['role'] === 'surveillant') 
        ? 'validee' : 'approuvee';

    $sql = "UPDATE vacations SET statut = ? WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('si', $nouveauStatut, $donnees['id']);

    if ($stmt->execute()) {
        echo json_encode([
            'succes' => true,
            'message' => 'Vacation ' . $nouveauStatut . ' avec succès'
        ]);
    } else {
        http_response_code(500);
        echo json_encode(['erreur' => 'Erreur lors de la validation']);
    }

    $conn->close();
}
?>