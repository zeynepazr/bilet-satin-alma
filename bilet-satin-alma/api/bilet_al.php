<?php
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Origin: *"); 
header("Access-Control-Allow-Methods: POST, GET");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

$method = $_SERVER['REQUEST_METHOD'];

if ($method == 'GET') {
    $biletler = [
        ['id' => 1, 'film' => 'Film Adı']
    ];
    echo json_encode($biletler);
}
else if ($method == 'POST') {
    $biletBilgisi = json_decode(file_get_contents('php://input'), true);

    $response = [
        'status' => 'success',
        'message' => 'Bilet başarıyla alındı!'
    ];
    echo json_encode($response);
}
else {
    http_response_code(405); 
    echo json_encode(['status' => 'error', 'message' => 'Method Not Allowed']);
}
?>