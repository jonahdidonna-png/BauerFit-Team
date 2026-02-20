<?php
/**
 * Proxy per Nominatim reverse geocoding — evita CORS
 */

// Validazione parametri
$lat = isset($_GET['lat']) ? floatval($_GET['lat']) : null;
$lon = isset($_GET['lon']) ? floatval($_GET['lon']) : null;

if ( ! $lat || ! $lon || $lat < -90 || $lat > 90 || $lon < -180 || $lon > 180 ) {
    http_response_code(400);
    echo json_encode(['error' => 'Parametri non validi']);
    exit;
}

$url = "https://nominatim.openstreetmap.org/reverse?lat={$lat}&lon={$lon}&format=json&accept-language=it";

$ctx = stream_context_create([
    'http' => [
        'header'  => "User-Agent: BauerFitness-Demo/1.0\r\n",
        'timeout' => 8,
    ]
]);

$response = @file_get_contents($url, false, $ctx);

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

if ( $response === false ) {
    http_response_code(502);
    echo json_encode(['error' => 'Impossibile contattare Nominatim']);
    exit;
}

echo $response;