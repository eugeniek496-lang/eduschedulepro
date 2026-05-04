<?php
define('JWT_SECRET', 'eduschedulepro_secret_key_2026');

function genererToken($utilisateur) {
    $header = base64_encode(json_encode([
        'typ' => 'JWT',
        'alg' => 'HS256'
    ]));

    $payload = base64_encode(json_encode([
        'id'    => $utilisateur['id'],
        'email' => $utilisateur['email'],
        'role'  => $utilisateur['role'],
        'exp'   => time() + (24 * 60 * 60)
    ]));

    $signature = base64_encode(hash_hmac(
        'sha256',
        "$header.$payload",
        JWT_SECRET,
        true
    ));

    return "$header.$payload.$signature";
}

function verifierToken($token) {
    $parties = explode('.', $token);
    
    if (count($parties) !== 3) {
        return null;
    }

    list($header, $payload, $signature) = $parties;

    $signatureValide = base64_encode(hash_hmac(
        'sha256',
        "$header.$payload",
        JWT_SECRET,
        true
    ));

    if ($signature !== $signatureValide) {
        return null;
    }

    $donnees = json_decode(base64_decode($payload), true);

    if ($donnees['exp'] < time()) {
        return null;
    }

    return $donnees;
}

function getTokenDepuisHeader() {
    $headers = getallheaders();
    if (isset($headers['Authorization'])) {
        $auth = $headers['Authorization'];
        if (strpos($auth, 'Bearer ') === 0) {
            return substr($auth, 7);
        }
    }
    return null;
}
?>