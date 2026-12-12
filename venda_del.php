<?php
require 'functions.php';
$id = $_GET['id'] ?? '';
if ($id) {
  $db = ler_json('db.json');
  $venda = null;
  foreach ($db['vendas'] ?? [] as $v) {
    if ($v['id'] === $id) { $venda = $v; break; }
  }
  if ($venda) {
    $db['vendas'] = array_values(array_filter($db['vendas'], fn($v) => $v['id'] !== $id));
    foreach ($db['produtos'] as &$p) {
      if ($p['id'] === $venda['produto_id']) { $p['estoque'] = ($p['estoque'] ?? 0) + $venda['quantidade']; break; }
    }
    salvar_json('db.json', $db);
  }
}
header('Location: index?aba=vendas&ok=Venda+excluída+e+estoque+devolvido.');
exit;