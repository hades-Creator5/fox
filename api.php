<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
require_once __DIR__ . '/config.php';

header("Access-Control-Allow-Origin: *");
header('Content-Type: application/json');

if (!isset($_GET['source']) || !in_array($_GET['source'], ['database', 'api'])) {
    http_response_code(400);
    die(json_encode(["error" => "source must be 'database' or 'api'"]));
}

$query = $_GET['query'] ?? '';
$source = $_GET['source'];
$db = connect_database();

// Sla zoekterm op
if (!empty($query)) {
    $stmt = $db->prepare("INSERT INTO searches (term) VALUES (?)");
    $stmt->execute([$query]);
}

// Haal zoekgeschiedenis op
$stmt = $db->query("SELECT term, created_at FROM searches ORDER BY created_at DESC LIMIT 10");
$history = $stmt->fetchAll();

$results = null;

if ($source === 'database') {
    if (!empty($query)) {
        $stmt = $db->prepare("SELECT * FROM foxes WHERE name LIKE ? OR species LIKE ? OR habitat LIKE ? OR description LIKE ?");
        $searchTerm = "%$query%";
        $stmt->execute([$searchTerm, $searchTerm, $searchTerm, $searchTerm]);
        $results = $stmt->fetchAll();
    }
} else {
    $apiUrl = "https://randomfox.ca/floof/";
    $response = @file_get_contents($apiUrl);
    if ($response) {
        $results = json_decode($response, true);
    }
}

echo json_encode([
    'results' => $results,
    'search_history' => $history,
    'search_term' => $query,
    'source' => $source
]);
?>