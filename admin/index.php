// salvar_json.php
<?php
$path = $_GET['file'] ?? '';
$input = file_get_contents('php://input');
if ($path && in_array($path, ['biografia/bio.json', 'fotos/fotos.json'])) {
  file_put_contents($path, $input);
  echo json_encode(['status' => 'ok']);
} else {
  http_response_code(400);
  echo json_encode(['error' => 'Caminho inválido']);
}
?>
