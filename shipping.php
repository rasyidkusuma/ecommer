<?php
include 'config.php';
header('Content-Type: application/json');

$destination = isset($_GET['destination']) ? intval($_GET['destination']) : 0;
$weight = isset($_GET['weight']) ? intval($_GET['weight']) : DEFAULT_WEIGHT;
$courier = isset($_GET['courier']) ? $_GET['courier'] : 'jne';

if(RAJAONGKIR_API_KEY){
    $url = 'https://api.rajaongkir.com/starter/cost';
    $data = [
        'origin' => RAJAONGKIR_ORIGIN,
        'destination' => $destination,
        'weight' => $weight,
        'courier' => $courier,
    ];
    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'key: ' . RAJAONGKIR_API_KEY,
        'Content-Type: application/x-www-form-urlencoded'
    ]);
    curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data));
    $response = curl_exec($ch);
    if(curl_errno($ch)){
        echo json_encode(['success'=>false,'message'=>curl_error($ch)]);
        exit;
    }
    curl_close($ch);
    echo $response;
    exit;
}

$options = [
    [ 'service' => 'jne', 'description' => 'JNE Reg', 'cost' => 15000 ],
    [ 'service' => 'tiki', 'description' => 'TIKI Reg', 'cost' => 13000 ],
    [ 'service' => 'pos', 'description' => 'Pos Indonesia', 'cost' => 17000 ],
];

echo json_encode(['success'=>true,'origin'=>RAJAONGKIR_ORIGIN,'destination'=>$destination,'weight'=>$weight,'courier'=>$courier,'results'=>$options]);
