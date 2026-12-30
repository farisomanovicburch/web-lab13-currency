<?php
require_once __DIR__ . '/../../vendor/autoload.php';

use App\FrankfurterClient;
use App\ExchangeRates;

header('Content-Type: application/json; charset=utf-8');

$base = $_GET['base'] ?? 'EUR';
if (!preg_match('/^[A-Za-z]{3}$/', $base)) {
    http_response_code(400);
    echo json_encode(['error' => 'Base currency must be a 3-letter ISO code (e.g. EUR).']);
    exit;
}

$targets = ['USD', 'GBP', 'CHF', 'JPY', 'BAM'];

try {
    $client = new FrankfurterClient();
    $raw = $client->latest($base, $targets);
    echo json_encode(ExchangeRates::summarize($raw, $targets));
} catch (\Throwable $e) {
    http_response_code(502);
    echo json_encode(['error' => $e->getMessage()]);
}