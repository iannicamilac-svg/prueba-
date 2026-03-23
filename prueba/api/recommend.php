<?php
header('Content-Type: application/json; charset=utf-8');
require __DIR__ . '/../conexion.php';

$q = trim($_GET['q'] ?? '');
if ($q === '') {
    echo json_encode(['error' => 'missing query']);
    exit;
}

// Búsqueda simple por tags, título o descripción
$like = '%' . $q . '%';
$stmt = $pdo->prepare("SELECT id, titulo, autor, imagen, precio, stock, tipo, tags, descripcion FROM libros WHERE tags LIKE ? OR titulo LIKE ? OR descripcion LIKE ? LIMIT 8");
$stmt->execute([$like, $like, $like]);
$rows = $stmt->fetchAll();

echo json_encode(['query' => $q, 'results' => $rows], JSON_UNESCAPED_UNICODE);

?>
