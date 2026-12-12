<?php
require 'functions.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $id = $_POST['id'] ?? '';
  $qtd = (int)($_POST['qtd'] ?? 0);
  if ($id && $qtd != 0) {
    $db = ler_json('db.json');
    foreach ($db['produtos'] as &$p) {
      if ($p['id'] === $id) {
        $p['estoque'] = max(0, ($p['estoque'] ?? 0) + $qtd);
        break;
      }
    }
    salvar_json('db.json', $db);
  }
}
header('Location: index?aba=estoque&ok=Estoque+atualizado!');
exit;