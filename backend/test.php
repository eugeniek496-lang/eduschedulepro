<?php
require_once 'config/database.php';

$conn = getConnexion();

if ($conn) {
    echo "✅ Connexion réussie à la base de données !";
} else {
    echo "❌ Connexion échouée !";
}
?>