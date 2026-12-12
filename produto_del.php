<?php
require 'functions.php';
$id = $_GET['id'] ?? '';
if ($id) {
  $db = ler_json('db.json');
  $db['produtos'] = array_values(array_filter($db['produtos'] ?? [], fn($p) => $p['id'] !== $id));
  salvar_json('db.json', $db);
}
header('Location: index?aba=produtos&ok=Produto+excluído.');
exit;