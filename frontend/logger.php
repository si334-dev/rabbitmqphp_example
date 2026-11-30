<?php
require_once(__DIR__ . '/../vendor/autoload.php'); 

use PhpAmqpLib\Connection\AMQPStreamConnection;
use PhpAmqpLib\Message\AMQPMessage;

function sendErrorLog($errorMessage) {
    try {
        $connection = new AMQPStreamConnection('100.92.251.116', 5672, 'admin', 'admin', 'testHost');
        $channel = $connection->channel();
        $channel->exchange_declare('logExchange', 'fanout', false, false, false);
        
        $logData = json_encode([
            'machine' => gethostname(),
            'error' => $errorMessage,
            'time' => date('Y-m-d H:i:s')
        ]);
        
        $msg = new AMQPMessage($logData);
        $channel->basic_publish($msg, 'logExchange');
        
        $channel->close();
        $connection->close();
    } catch (Exception $e) {
        
    }
}
?>