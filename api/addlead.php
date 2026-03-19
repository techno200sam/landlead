<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

define('CRM_URL', 'https://crm.belmar.pro/api/v1/addlead');
define('TOKEN',   'ba67df6a-a17c-476f-8e95-bcdb75ed3958');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['status' => false, 'error' => 'Method not allowed']);
    exit;
}

$body = json_decode(file_get_contents('php://input'), true);

if (!$body) {
    http_response_code(400);
    echo json_encode(['status' => false, 'error' => 'Invalid JSON']);
    exit;
}

$payload = [
    'firstName'   => $body['firstName']   ?? '',
    'lastName'    => $body['lastName']    ?? '',
    'phone'       => $body['phone']       ?? '',
    'email'       => $body['email']       ?? '',
    'ip'          => $body['ip']          ?? '',
    'landingUrl'  => $body['landingUrl']  ?? '',
    'box_id'      => 28,
    'offer_id'    => 5,
    'countryCode' => 'GB',
    'language'    => 'en',
    'password'    => 'qwerty12',
];

$ch = curl_init(CRM_URL);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST,           true);
curl_setopt($ch, CURLOPT_POSTFIELDS,     json_encode($payload));
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'token: ' . TOKEN,
    'Content-Type: application/json',
]);

$response = curl_exec($ch);
$error    = curl_error($ch);
curl_close($ch);

if ($error) {
    http_response_code(500);
    echo json_encode(['status' => false, 'error' => $error]);
    exit;
}

echo $response;
