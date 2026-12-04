<?php

function sendErrorLog($errorMessage, $rabbitIp = '100.92.251.116') {
    $url = 'http://' . $rabbitIp . ':15672/api/exchanges/testHost/logExchange/publish';
    
    $data = json_encode([
        'machine' => gethostname(),
        'error' => $errorMessage,
        'time' => date('Y-m-d H:i:s')
    ]);

    $payload = json_encode([
        'properties' => (object) [],
        'routing_key' => '',
        'payload' => $data,
        'payload_encoding' => 'string'
    ]);

    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_USERPWD, "admin:admin");
    curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: application/json'));
    
    curl_exec($ch);
    curl_close($ch);
}

sendErrorLog("TEST LOG YAY");
?>
