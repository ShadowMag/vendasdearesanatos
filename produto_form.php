<?php
require 'functions.php';
$db = ler_json('db.json');
$produtos = $db['produtos'] ?? [];
$id = $_GET['id'] ?? '';
$produto = null;
if ($id) {
  foreach ($produtos as $p) {
    if ($p['id'] === $id) { $produto = $p; break; }
  }
}
$erro = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $nome = trim($_POST['nome'] ?? '');
  $categoria = trim($_POST['categoria'] ?? '');
  $preco_custo = (float)str_replace(',', '.', $_POST['preco_custo'] ?? 0);
  $preco_venda = (float)str_replace(',', '.', $_POST['preco_venda'] ?? 0);
  $estoque = (int)($_POST['estoque'] ?? 0);
  $descricao = trim($_POST['descricao'] ?? '');
  $origem = $_POST['_origem'] ?? '';
  if (!$nome) { $erro = 'Nome é obrigatório.'; }
  else {
    $pid = $_POST['id'] ?? '';
    if ($pid) {
      foreach ($db['produtos'] as &$p) {
        if ($p['id'] === $pid) {
          $p['nome'] = $nome; $p['categoria'] = $categoria;
          $p['preco_custo'] = $preco_custo; $p['preco_venda'] = $preco_venda;
          $p['estoque'] = $estoque; $p['descricao'] = $descricao;
          break;
        }
      }
      salvar_json('db.json', $db);
      header('Location: index?aba=produtos&ok=Produto+atualizado+com+sucesso!');
      exit;
    } else {
      $novo = ['id'=>gerar_id(),'nome'=>$nome,'categoria'=>$categoria,'preco_custo'=>$preco_custo,'preco_venda'=>$preco_venda,'estoque'=>$estoque,'descricao'=>$descricao];
      $db['produtos'][] = $novo;
      salvar_json('db.json', $db);
      header('Location: index?aba=produtos&ok=Produto+inserido+com+sucesso!');
      exit;
    }
  }
}
if ($erro) {
  header('Location: index?aba=produtos&err='.urlencode($erro));
  exit;
}
header('Location: index?aba=produtos');
exit;