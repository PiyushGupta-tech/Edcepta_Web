<?php
/**
 * GET /api/products.php  (also /api/products via rewrite if configured)
 * Returns the full product catalog as JSON for billing_system and other clients.
 */
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');
header('Cache-Control: public, max-age=60');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    http_response_code(405);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode(['status' => false, 'message' => 'Method not allowed']);
    exit;
}

$file = dirname(__DIR__) . '/data/products.json';
if (!is_file($file)) {
    http_response_code(500);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode(['status' => false, 'message' => 'Product catalog missing']);
    exit;
}

$raw = file_get_contents($file);
$data = json_decode($raw, true);
if (!is_array($data) || empty($data['products']) || !is_array($data['products'])) {
    http_response_code(500);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode(['status' => false, 'message' => 'Invalid product catalog']);
    exit;
}

$id = isset($_GET['id']) ? trim((string) $_GET['id']) : '';
if ($id !== '') {
    foreach ($data['products'] as $product) {
        if ((string) ($product['id'] ?? '') === $id) {
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode(['status' => true, 'product' => $product]);
            exit;
        }
    }
    http_response_code(404);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode(['status' => false, 'message' => 'Product not found']);
    exit;
}

header('Content-Type: application/json; charset=utf-8');
echo json_encode([
    'status' => true,
    'count' => count($data['products']),
    'products' => $data['products'],
]);
