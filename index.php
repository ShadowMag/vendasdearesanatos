<?php
require 'functions.php';
$aba = $_GET['aba'] ?? 'dashboard';
$db = ler_json('db.json');
$produtos = $db['produtos'] ?? [];
$vendas = $db['vendas'] ?? [];
$insumos = $db['insumos'] ?? [];
$total_vendas = array_sum(array_column($vendas, 'total'));
$total_produtos = count($produtos);
$estoque_baixo = array_filter($produtos, fn($p) => ($p['estoque'] ?? 0) <= 5);
$insumos_baixo = array_filter($insumos, fn($i) => ($i['quantidade'] ?? 0) <= 5);
$vendas_mes = array_filter($vendas, fn($v) => date('Y-m', strtotime($v['data'])) === date('Y-m'));
$total_mes = array_sum(array_column($vendas_mes, 'total'));
$msg_ok = $_GET['ok'] ?? '';
$msg_err = $_GET['err'] ?? '';
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Artesanato Manager</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<div class="app-layout">
  <aside class="sidebar">
    <div class="sidebar-logo">
      <span class="logo-icon">🧶</span>
      <span class="logo-text">Artesanato<br><small>Manager</small></span>
    </div>
    <nav class="sidebar-nav">
      <a href="index?aba=dashboard" class="nav-item <?= $aba==='dashboard'?'active':'' ?>">📊 Dashboard</a>
      <a href="index?aba=produtos" class="nav-item <?= $aba==='produtos'?'active':'' ?>">🎁 Produtos</a>
      <a href="index?aba=estoque" class="nav-item <?= $aba==='estoque'?'active':'' ?>">📦 Estoque</a>
      <a href="index?aba=vendas" class="nav-item <?= $aba==='vendas'?'active':'' ?>">💰 Vendas</a>
      <a href="index?aba=insumos" class="nav-item <?= $aba==='insumos'?'active':'' ?>">🧵 Insumos</a>
    </nav>
    <div class="sidebar-footer">
      <p class="dev-sign">Desenvolvido por: Patricia</p>
    </div>
  </aside>
  <main class="main-content">
    <?php if($msg_ok): ?><div class="alert alert-ok" style="margin-bottom:10px"><?= htmlspecialchars($msg_ok) ?></div><?php endif; ?>
    <?php if($msg_err): ?><div class="alert alert-err" style="margin-bottom:10px"><?= htmlspecialchars($msg_err) ?></div><?php endif; ?>

    <?php if($aba === 'dashboard'): ?>
    <div class="page-header"><h1>📊 Dashboard</h1><span class="subtitle">Visão geral do negócio</span></div>
    <div class="cards-grid">
      <div class="card-stat">
        <div class="card-stat-icon" style="background:#e0f2fe">💰</div>
        <div>
          <div class="card-stat-label">Vendas Totais</div>
          <div class="card-stat-value"><?= formatar_moeda($total_vendas) ?></div>
        </div>
      </div>
      <div class="card-stat">
        <div class="card-stat-icon" style="background:#dcfce7">📅</div>
        <div>
          <div class="card-stat-label">Vendas do Mês</div>
          <div class="card-stat-value"><?= formatar_moeda($total_mes) ?></div>
        </div>
      </div>
      <div class="card-stat">
        <div class="card-stat-icon" style="background:#fef9c3">🎁</div>
        <div>
          <div class="card-stat-label">Total Produtos</div>
          <div class="card-stat-value"><?= $total_produtos ?></div>
        </div>
      </div>
      <div class="card-stat">
        <div class="card-stat-icon" style="background:#fce7f3">🛒</div>
        <div>
          <div class="card-stat-label">Nº de Vendas</div>
          <div class="card-stat-value"><?= count($vendas) ?></div>
        </div>
      </div>
    </div>
    <div class="grid-2">
      <div class="panel">
        <div class="panel-header">⚠️ Estoque Baixo (≤5 unidades)</div>
        <?php if(empty($estoque_baixo)): ?>
        <p class="empty-msg">✅ Todos os produtos com estoque OK</p>
        <?php else: ?>
        <table class="table">
          <thead><tr><th>Produto</th><th>Estoque</th></tr></thead>
          <tbody>
          <?php foreach($estoque_baixo as $p): ?>
          <tr><td><?= htmlspecialchars($p['nome']) ?></td><td><span class="badge badge-warn"><?= $p['estoque'] ?></span></td></tr>
          <?php endforeach; ?>
          </tbody>
        </table>
        <?php endif; ?>
      </div>
      <div class="panel">
        <div class="panel-header">⚠️ Insumos Baixos (≤5 unidades)</div>
        <?php if(empty($insumos_baixo)): ?>
        <p class="empty-msg">✅ Todos os insumos com estoque OK</p>
        <?php else: ?>
        <table class="table">
          <thead><tr><th>Insumo</th><th>Qtd</th></tr></thead>
          <tbody>
          <?php foreach($insumos_baixo as $i): ?>
          <tr><td><?= htmlspecialchars($i['nome']) ?></td><td><span class="badge badge-warn"><?= $i['quantidade'] ?></span></td></tr>
          <?php endforeach; ?>
          </tbody>
        </table>
        <?php endif; ?>
      </div>
    </div>
    <div class="panel">
      <div class="panel-header">🕐 Últimas Vendas</div>
      <?php $ult = array_slice(array_reverse($vendas), 0, 5); ?>
      <?php if(empty($ult)): ?>
      <p class="empty-msg">Nenhuma venda registrada ainda.</p>
      <?php else: ?>
      <table class="table">
        <thead><tr><th>#</th><th>Produto</th><th>Cliente</th><th>Qtd</th><th>Total</th><th>Data</th></tr></thead>
        <tbody>
        <?php foreach($ult as $v): ?>
        <tr>
          <td><?= htmlspecialchars($v['id']) ?></td>
          <td><?= htmlspecialchars($v['produto_nome'] ?? '-') ?></td>
          <td><?= htmlspecialchars($v['cliente'] ?? '-') ?></td>
          <td><?= $v['quantidade'] ?></td>
          <td><?= formatar_moeda($v['total']) ?></td>
          <td><?= date('d/m/Y', strtotime($v['data'])) ?></td>
        </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
      <?php endif; ?>
    </div>

    <?php elseif($aba === 'produtos'): ?>
    <div class="page-header">
      <h1>🎁 Produtos</h1>
    </div>
    <div class="panel">
      <div class="panel-header">➕ Inserir Novo Produto</div>
      <div class="panel-form">
        <form method="POST" action="produto_form">
          <input type="hidden" name="_origem" value="planilha">
          <div class="form-row">
            <div class="form-group"><label>Nome *</label><input type="text" name="nome" required placeholder="Nome do produto"></div>
            <div class="form-group"><label>Categoria</label><input type="text" name="categoria" placeholder="Ex: Crochê"></div>
            <div class="form-group"><label>Preço Custo (R$)</label><input type="number" step="0.01" min="0" name="preco_custo" value="0"></div>
            <div class="form-group"><label>Preço Venda (R$)</label><input type="number" step="0.01" min="0" name="preco_venda" value="0"></div>
            <div class="form-group"><label>Estoque Inicial</label><input type="number" min="0" name="estoque" value="0"></div>
            <div class="form-group" style="justify-content:flex-end"><label>&nbsp;</label><button type="submit" class="btn btn-primary">➕ Inserir</button></div>
          </div>
        </form>
      </div>
    </div>
    <div class="panel">
      <div class="panel-header">📋 Planilha de Produtos</div>
      <table class="table">
        <thead><tr><th>Nome</th><th>Categoria</th><th>Preço Custo</th><th>Preço Venda</th><th>Margem</th><th>Estoque</th><th>Ações</th></tr></thead>
        <tbody>
        <?php if(empty($produtos)): ?>
        <tr><td colspan="7" class="empty-msg">Nenhum produto cadastrado.</td></tr>
        <?php else: ?>
        <?php foreach($produtos as $p): ?>
        <?php
          $margem = ($p['preco_venda'] ?? 0) - ($p['preco_custo'] ?? 0);
          $e = $p['estoque'] ?? 0;
          $cl = $e <= 5 ? 'badge-warn' : ($e <= 15 ? 'badge-info' : 'badge-ok');
          $edicao = ($_GET['editar'] ?? '') === $p['id'];
        ?>
        <?php if($edicao): ?>
        <tr class="row-editing">
          <form method="POST" action="produto_form">
          <input type="hidden" name="id" value="<?= $p['id'] ?>">
          <input type="hidden" name="_origem" value="planilha">
          <td><input type="text" name="nome" value="<?= htmlspecialchars($p['nome']) ?>" required class="input-inline" style="width:100%"></td>
          <td><input type="text" name="categoria" value="<?= htmlspecialchars($p['categoria'] ?? '') ?>" class="input-inline" style="width:100%"></td>
          <td><input type="number" step="0.01" min="0" name="preco_custo" value="<?= $p['preco_custo'] ?? 0 ?>" class="input-inline" style="width:90px"></td>
          <td><input type="number" step="0.01" min="0" name="preco_venda" value="<?= $p['preco_venda'] ?? 0 ?>" class="input-inline" style="width:90px"></td>
          <td><?= formatar_moeda($margem) ?></td>
          <td><input type="number" min="0" name="estoque" value="<?= $e ?>" class="input-inline" style="width:70px"></td>
          <td class="actions">
            <input type="hidden" name="descricao" value="<?= htmlspecialchars($p['descricao'] ?? '') ?>">
            <button type="submit" class="btn btn-sm btn-primary">💾</button>
            <a href="index?aba=produtos" class="btn btn-sm btn-secondary">✖</a>
          </td>
          </form>
        </tr>
        <?php else: ?>
        <tr>
          <td><strong><?= htmlspecialchars($p['nome']) ?></strong></td>
          <td><?= htmlspecialchars($p['categoria'] ?? '-') ?></td>
          <td><?= formatar_moeda($p['preco_custo'] ?? 0) ?></td>
          <td><?= formatar_moeda($p['preco_venda'] ?? 0) ?></td>
          <td><span class="badge badge-ok"><?= formatar_moeda($margem) ?></span></td>
          <td><span class="badge <?= $cl ?>"><?= $e ?></span></td>
          <td class="actions">
            <a href="index?aba=produtos&editar=<?= $p['id'] ?>" class="btn btn-sm btn-edit">✏️ Editar</a>
            <a href="produto_del?id=<?= $p['id'] ?>" class="btn btn-sm btn-del" onclick="return confirm('Excluir produto?')">🗑️</a>
          </td>
        </tr>
        <?php endif; ?>
        <?php endforeach; ?>
        <?php endif; ?>
        </tbody>
      </table>
    </div>

    <?php elseif($aba === 'estoque'): ?>
    <div class="page-header"><h1>📦 Ajuste de Estoque</h1></div>
    <div class="panel">
      <div class="panel-header">📋 Planilha de Estoque — Ajuste de Quantidade</div>
      <table class="table">
        <thead><tr><th>Produto</th><th>Categoria</th><th>Estoque Atual</th><th>Ajuste (+/-)</th><th>Novo Estoque</th><th>Aplicar</th></tr></thead>
        <tbody>
        <?php if(empty($produtos)): ?>
        <tr><td colspan="6" class="empty-msg">Nenhum produto cadastrado.</td></tr>
        <?php else: ?>
        <?php foreach($produtos as $p): ?>
        <?php $e = $p['estoque'] ?? 0; $cl = $e<=5?'badge-warn':($e<=15?'badge-info':'badge-ok'); ?>
        <tr>
          <td><strong><?= htmlspecialchars($p['nome']) ?></strong></td>
          <td><?= htmlspecialchars($p['categoria'] ?? '-') ?></td>
          <td><span class="badge <?= $cl ?>"><?= $e ?></span></td>
          <td>
            <form method="POST" action="estoque_ajuste" style="display:flex;gap:6px;align-items:center" id="form_<?= $p['id'] ?>">
              <input type="hidden" name="id" value="<?= $p['id'] ?>">
              <input type="number" name="qtd" id="qtd_<?= $p['id'] ?>" placeholder="+10 ou -3" style="width:110px" class="input-inline" oninput="calcNovo('<?= $p['id'] ?>',<?= $e ?>)">
            </form>
          </td>
          <td><span id="novo_<?= $p['id'] ?>" style="font-weight:700;color:#374151"><?= $e ?></span></td>
          <td><button type="submit" form="form_<?= $p['id'] ?>" class="btn btn-sm btn-primary">✔ Aplicar</button></td>
        </tr>
        <?php endforeach; ?>
        <?php endif; ?>
        </tbody>
      </table>
    </div>
    <script>
    function calcNovo(id, atual) {
      var v = parseInt(document.getElementById('qtd_'+id).value) || 0;
      var novo = Math.max(0, atual + v);
      document.getElementById('novo_'+id).textContent = novo;
    }
    </script>

    <?php elseif($aba === 'vendas'): ?>
    <div class="page-header"><h1>💰 Vendas</h1></div>
    <div class="panel">
      <div class="panel-header">➕ Registrar Nova Venda</div>
      <div class="panel-form">
        <form method="POST" action="venda_form">
          <input type="hidden" name="_origem" value="planilha">
          <div class="form-row">
            <div class="form-group">
              <label>Produto *</label>
              <select name="produto_id" required>
                <option value="">Selecione...</option>
                <?php foreach($produtos as $p): ?>
                <option value="<?= $p['id'] ?>"><?= htmlspecialchars($p['nome']) ?> (Estq: <?= $p['estoque'] ?> | <?= formatar_moeda($p['preco_venda'] ?? 0) ?>)</option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="form-group"><label>Cliente</label><input type="text" name="cliente" placeholder="Nome do cliente"></div>
            <div class="form-group"><label>Qtd *</label><input type="number" name="quantidade" min="1" value="1" required></div>
            <div class="form-group">
              <label>Pagamento</label>
              <select name="pagamento">
                <option>Dinheiro</option><option>Pix</option><option>Cartão Débito</option><option>Cartão Crédito</option><option>Transferência</option>
              </select>
            </div>
            <div class="form-group"><label>Data</label><input type="date" name="data" value="<?= date('Y-m-d') ?>"></div>
            <div class="form-group" style="justify-content:flex-end"><label>&nbsp;</label><button type="submit" class="btn btn-primary">💾 Registrar</button></div>
          </div>
        </form>
      </div>
    </div>
    <div class="panel">
      <div class="panel-header">📋 Planilha de Vendas</div>
      <table class="table">
        <thead><tr><th>#</th><th>Produto</th><th>Cliente</th><th>Qtd</th><th>Preço Unit.</th><th>Total</th><th>Pagamento</th><th>Data</th><th>Ação</th></tr></thead>
        <tbody>
        <?php if(empty($vendas)): ?>
        <tr><td colspan="9" class="empty-msg">Nenhuma venda registrada.</td></tr>
        <?php else: ?>
        <?php foreach(array_reverse($vendas) as $v): ?>
        <tr>
          <td><?= htmlspecialchars($v['id']) ?></td>
          <td><?= htmlspecialchars($v['produto_nome'] ?? '-') ?></td>
          <td><?= htmlspecialchars($v['cliente'] ?? '-') ?></td>
          <td><?= $v['quantidade'] ?></td>
          <td><?= formatar_moeda($v['preco_unit'] ?? 0) ?></td>
          <td><strong><?= formatar_moeda($v['total']) ?></strong></td>
          <td><?= htmlspecialchars($v['pagamento'] ?? '-') ?></td>
          <td><?= date('d/m/Y', strtotime($v['data'])) ?></td>
          <td><a href="venda_del?id=<?= $v['id'] ?>" class="btn btn-sm btn-del" onclick="return confirm('Excluir venda? O estoque será devolvido.')">🗑️ Excluir</a></td>
        </tr>
        <?php endforeach; ?>
        <?php endif; ?>
        </tbody>
      </table>
    </div>

    <?php elseif($aba === 'insumos'): ?>
    <div class="page-header"><h1>🧵 Insumos</h1></div>
    <div class="panel">
      <div class="panel-header">➕ Inserir Novo Insumo</div>
      <div class="panel-form">
        <form method="POST" action="insumo_form">
          <input type="hidden" name="_origem" value="planilha">
          <div class="form-row">
            <div class="form-group"><label>Nome *</label><input type="text" name="nome" required placeholder="Nome do insumo"></div>
            <div class="form-group"><label>Unidade</label><input type="text" name="unidade" placeholder="Ex: rolo, metros"></div>
            <div class="form-group"><label>Quantidade</label><input type="number" min="0" name="quantidade" value="0"></div>
            <div class="form-group"><label>Custo Unit. (R$)</label><input type="number" step="0.01" min="0" name="custo_unit" value="0"></div>
            <div class="form-group"><label>Fornecedor</label><input type="text" name="fornecedor" placeholder="Nome do fornecedor"></div>
            <div class="form-group" style="justify-content:flex-end"><label>&nbsp;</label><button type="submit" class="btn btn-primary">➕ Inserir</button></div>
          </div>
        </form>
      </div>
    </div>
    <div class="panel">
      <div class="panel-header">📋 Planilha de Insumos</div>
      <table class="table">
        <thead><tr><th>Nome</th><th>Unidade</th><th>Quantidade</th><th>Custo Unit.</th><th>Custo Total</th><th>Fornecedor</th><th>Ações</th></tr></thead>
        <tbody>
        <?php if(empty($insumos)): ?>
        <tr><td colspan="7" class="empty-msg">Nenhum insumo cadastrado.</td></tr>
        <?php else: ?>
        <?php foreach($insumos as $i): ?>
        <?php
          $q = $i['quantidade'] ?? 0;
          $cl = $q<=5?'badge-warn':($q<=20?'badge-info':'badge-ok');
          $custo_total = $q * ($i['custo_unit'] ?? 0);
          $edicao = ($_GET['editar_insumo'] ?? '') === $i['id'];
        ?>
        <?php if($edicao): ?>
        <tr class="row-editing">
          <form method="POST" action="insumo_form">
          <input type="hidden" name="id" value="<?= $i['id'] ?>">
          <input type="hidden" name="_origem" value="planilha">
          <td><input type="text" name="nome" value="<?= htmlspecialchars($i['nome']) ?>" required class="input-inline" style="width:100%"></td>
          <td><input type="text" name="unidade" value="<?= htmlspecialchars($i['unidade'] ?? '') ?>" class="input-inline" style="width:80px"></td>
          <td><input type="number" min="0" name="quantidade" value="<?= $q ?>" class="input-inline" style="width:80px"></td>
          <td><input type="number" step="0.01" min="0" name="custo_unit" value="<?= $i['custo_unit'] ?? 0 ?>" class="input-inline" style="width:90px"></td>
          <td><?= formatar_moeda($custo_total) ?></td>
          <td><input type="text" name="fornecedor" value="<?= htmlspecialchars($i['fornecedor'] ?? '') ?>" class="input-inline" style="width:100%"></td>
          <td class="actions">
            <button type="submit" class="btn btn-sm btn-primary">💾</button>
            <a href="index?aba=insumos" class="btn btn-sm btn-secondary">✖</a>
          </td>
          </form>
        </tr>
        <?php else: ?>
        <tr>
          <td><strong><?= htmlspecialchars($i['nome']) ?></strong></td>
          <td><?= htmlspecialchars($i['unidade'] ?? '-') ?></td>
          <td><span class="badge <?= $cl ?>"><?= $q ?></span></td>
          <td><?= formatar_moeda($i['custo_unit'] ?? 0) ?></td>
          <td><?= formatar_moeda($custo_total) ?></td>
          <td><?= htmlspecialchars($i['fornecedor'] ?? '-') ?></td>
          <td class="actions">
            <a href="index?aba=insumos&editar_insumo=<?= $i['id'] ?>" class="btn btn-sm btn-edit">✏️ Editar</a>
            <a href="insumo_del?id=<?= $i['id'] ?>" class="btn btn-sm btn-del" onclick="return confirm('Excluir insumo?')">🗑️</a>
          </td>
        </tr>
        <?php endif; ?>
        <?php endforeach; ?>
        <?php endif; ?>
        </tbody>
      </table>
    </div>
    <?php endif; ?>
  </main>
</div>
</body>
</html>