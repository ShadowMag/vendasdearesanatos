<?php
session_start();
require 'functions.php';
verificar_sessao();
$id = $_GET['id'] ?? '';
if ($id) {
  $db = ler_json('db.json');
  $db['insumos'] = array_values(array_filter($db['insumos'] ?? [], fn($i) => $i['id'] !== $id));
  salvar_json('db.json', $db);
}
header('Location: index?aba=insumos');
exit;
