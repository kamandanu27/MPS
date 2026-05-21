<?php
/**
 * QZ Tray Final Signing Script
 */
ob_start();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("HTTP/1.1 405 Method Not Allowed");
    exit("POST required");
}

$data = file_get_contents("php://input");
$privateKeyPath = __DIR__ . "/private-key.pem";

if (!file_exists($privateKeyPath)) {
    header("HTTP/1.1 500 Internal Server Error");
    exit("Key missing");
}

$privateKey = file_get_contents($privateKeyPath);
$keyResource = openssl_pkey_get_private($privateKey);

$signature = "";
if (openssl_sign($data, $signature, $keyResource, OPENSSL_ALGO_SHA512)) {
    ob_clean();
    header("Content-Type: text/plain");
    echo base64_encode($signature);
} else {
    header("HTTP/1.1 500 Internal Server Error");
}
exit();
