<?php
session_start();
require 'functions.php';
verificar_sessao();
$db = ler_json('db.json');
$insumos = $db['insumos'] ?? [];
$id = $_GET['id'] ?? '';
$insumo = null;
if ($id) {
  foreach ($insumos as $i) {
    if ($i['id'] === $id) { $insumo = $i; break; }
  }
}
$erro = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $nome = trim($_POST['nome'] ?? '');
  $unidade = trim($_POST['unidade'] ?? '');
  $quantidade = (float)str_replace(',', '.', $_POST['quantidade'] ?? 0);
  $custo_unit = (float)str_replace(',', '.', $_POST['custo_unit'] ?? 0);
  $fornecedor = trim($_POST['fornecedor'] ?? '');
  if (!$nome) { $erro = 'Nome é obrigatório.'; }
  else {
    $pid = $_POST['id'] ?? '';
    if ($pid) {
      foreach ($db['insumos'] as &$i) {
        if ($i['id'] === $pid) {
          $i['nome'] = $nome; $i['unidade'] = $unidade;
          $i['quantidade'] = $quantidade; $i['custo_unit'] = $custo_unit;
          $i['fornecedor'] = $fornecedor; break;
        }
      }
    } else {
      $db['insumos'][] = ['id'=>gerar_id(),'nome'=>$nome,'unidade'=>$unidade,'quantidade'=>$quantidade,'custo_unit'=>$custo_unit,'fornecedor'=>$fornecedor];
    }
    salvar_json('db.json', $db);
    header('Location: index?aba=insumos');
    exit;
  }
}
$titulo = $insumo ? 'Editar Insumo' : 'Novo Insumo';
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= $titulo ?> — Artesanato Manager</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<div class="app-layout">
  <aside class="sidebar">
    <div class="sidebar-logo"><span class="logo-icon">🧶</span><span class="logo-text">Artesanato<br><small>Manager</small></span></div>
    <nav class="sidebar-nav">
      <a href="index?aba=dashboard" class="nav-item">📊 Dashboard</a>
      <a href="index?aba=produtos" class="nav-item">🎁 Produtos</a>
      <a href="index?aba=estoque" class="nav-item">📦 Estoque</a>
      <a href="index?aba=vendas" class="nav-item">💰 Vendas</a>
      <a href="index?aba=insumos" class="nav-item active">🧵 Insumos</a>
    </nav>
    <div class="sidebar-footer"><a href="logout" class="btn-logout">⏻ Sair</a><p class="dev-sign">Desenvolvido por: Patricia</p></div>
  </aside>
  <main class="main-content">
    <div class="page-header">
      <h1><?= $titulo ?></h1>
      <a href="index?aba=insumos" class="btn btn-secondary">← Voltar</a>
    </div>
    <?php if($erro): ?><div class="alert alert-err"><?= htmlspecialchars($erro) ?></div><?php endif; ?>
    <div class="panel panel-form">
      <form method="POST" action="insumo_form">
        <input type="hidden" name="id" value="<?= htmlspecialchars($insumo['id'] ?? '') ?>">
        <div class="form-row">
          <div class="form-group">
            <label>Nome do Insumo *</label>
            <input type="text" name="nome" value="<?= htmlspecialchars($insumo['nome'] ?? '') ?>" required placeholder="Ex: Fio de algodão">
          </div>
          <div class="form-group">
            <label>Unidade de Medida</label>
            <input type="text" name="unidade" value="<?= htmlspecialchars($insumo['unidade'] ?? '') ?>" placeholder="Ex: metros, gramas, unid">
          </div>
        </div>
        <div class="form-row">
          <div class="form-group">
            <label>Quantidade em Estoque</label>
            <input type="number" step="0.01" min="0" name="quantidade" value="<?= $insumo['quantidade'] ?? '0' ?>">
          </div>
          <div class="form-group">
            <label>Custo Unitário (R$)</label>
            <input type="number" step="0.01" min="0" name="custo_unit" value="<?= $insumo['custo_unit'] ?? '0' ?>">
          </div>
          <div class="form-group">
            <label>Fornecedor</label>
            <input type="text" name="fornecedor" value="<?= htmlspecialchars($insumo['fornecedor'] ?? '') ?>" placeholder="Nome do fornecedor">
          </div>
        </div>
        <div class="form-actions">
          <button type="submit" class="btn btn-primary">💾 Salvar Insumo</button>
          <a href="index?aba=insumos" class="btn btn-secondary">Cancelar</a>
        </div>
      </form>
    </div>
  </main>
</div>
</body>
</html>
