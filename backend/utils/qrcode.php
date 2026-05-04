<?php
function genererQRCode($data) {
    $dataEncode = urlencode($data);
    $url = "https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=" . $dataEncode;
    
    $imageData = file_get_contents($url);
    $base64 = 'data:image/png;base64,' . base64_encode($imageData);
    return $base64;
}

function genererTokenQR($idCreneau) {
    $secret = 'eduschedulepro_qr_secret_2026';
    $timestamp = time();
    $token = hash_hmac('sha256', $idCreneau . $timestamp, $secret);
    return $token . '_' . $idCreneau . '_' . $timestamp;
}

function validerTokenQR($token) {
    $parties = explode('_', $token);
    if (count($parties) !== 3) return false;

    $hash = $parties[0];
    $idCreneau = $parties[1];
    $timestamp = $parties[2];

    $maintenant = time();
    $fenetre = 15 * 60;
    if (abs($maintenant - $timestamp) > $fenetre) {
        return false;
    }

    $secret = 'eduschedulepro_qr_secret_2026';
    $hashAttendu = hash_hmac('sha256', $idCreneau . $timestamp, $secret);
    return hash_equals($hashAttendu, $hash);
}
?>