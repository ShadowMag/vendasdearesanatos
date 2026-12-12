<?php
require 'functions.php';
$db = ler_json('db.json');
$produtos = $db['produtos'] ?? [];
$erro = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $produto_id = $_POST['produto_id'] ?? '';
  $cliente = trim($_POST['cliente'] ?? '');
  $quantidade = (int)($_POST['quantidade'] ?? 1);
  $pagamento = $_POST['pagamento'] ?? 'Dinheiro';
  $data = $_POST['data'] ?? date('Y-m-d');
  $produto_ref = null;
  foreach ($db['produtos'] as $p) {
    if ($p['id'] === $produto_id) { $produto_ref = $p; break; }
  }
  if (!$produto_ref) { $erro = 'Selecione um produto válido.'; }
  elseif ($quantidade <= 0) { $erro = 'Quantidade deve ser maior que zero.'; }
  elseif (($produto_ref['estoque'] ?? 0) < $quantidade) { $erro = 'Estoque insuficiente! Disponível: '.$produto_ref['estoque']; }
  else {
    $preco_unit = (float)($produto_ref['preco_venda'] ?? 0);
    $total = $preco_unit * $quantidade;
    $venda = [
      'id' => gerar_id(),
      'produto_id' => $produto_id,
      'produto_nome' => $produto_ref['nome'],
      'cliente' => $cliente,
      'quantidade' => $quantidade,
      'preco_unit' => $preco_unit,
      'total' => $total,
      'pagamento' => $pagamento,
      'data' => $data
    ];
    $db['vendas'][] = $venda;
    foreach ($db['produtos'] as &$p) {
      if ($p['id'] === $produto_id) { $p['estoque'] = max(0, ($p['estoque'] ?? 0) - $quantidade); break; }
    }
    salvar_json('db.json', $db);
    header('Location: index?aba=vendas&ok=Venda+registrada+com+sucesso!');
    exit;
  }
}
if ($erro) {
  header('Location: index?aba=vendas&err='.urlencode($erro));
  exit;
}
header('Location: index?aba=vendas');
exit;