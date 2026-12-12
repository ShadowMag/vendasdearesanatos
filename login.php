<?php
session_start();
if (!empty($_GET['_db_fresh'])) { $_SESSION = []; session_regenerate_id(true); }
if (!empty($_SESSION['logado'])) { header('Location: index'); exit; }
$erro = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $user = trim($_POST['usuario'] ?? '');
  $pass = trim($_POST['senha'] ?? '');
  if ($user === 'admin' && $pass === 'admin123') {
    $_SESSION['logado'] = true;
    $_SESSION['usuario'] = 'admin';
    header('Location: index');
    exit;
  } else {
    $erro = 'Usuário ou senha incorretos.';
  }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login — Artesanato Manager</title>
<style>
*{box-sizing:border-box;margin:0;padding:0}
body{font-family:'Segoe UI',sans-serif;display:flex;height:100vh;background:#f1f5f9}
.col-left{flex:1;background:linear-gradient(145deg,#4b5563,#1f2937);display:flex;flex-direction:column;align-items:center;justify-content:center;padding:40px;color:#fff;min-width:0}
.col-left .ico{font-size:4rem;margin-bottom:18px}
.col-left h1{font-size:2.4rem;font-weight:800;line-height:1.2;text-align:center;margin-bottom:12px}
.col-left p{font-size:1rem;opacity:.8;text-align:center;max-width:280px;line-height:1.6}
.col-right{flex:1;display:flex;flex-direction:column;align-items:center;justify-content:center;padding:40px;background:#f8fafc;min-width:0}
.login-box{width:100%;max-width:360px}
.login-box h2{font-size:1.5rem;font-weight:700;color:#1f2937;margin-bottom:24px}
.form-group{margin-bottom:16px}
.form-group label{display:block;font-size:.85rem;font-weight:600;color:#374151;margin-bottom:6px}
.form-group input{width:100%;padding:10px 14px;border:1px solid #d1d5db;border-radius:8px;font-size:.95rem;color:#1f2937;background:#fff;outline:none;transition:border .2s}
.form-group input:focus{border-color:#6b7280}
.btn-login{width:100%;padding:11px;background:#374151;color:#fff;border:none;border-radius:8px;font-size:1rem;font-weight:700;cursor:pointer;margin-top:8px;transition:background .2s}
.btn-login:hover{background:#1f2937}
.erro{background:#fee2e2;color:#991b1b;border:1px solid #fca5a5;padding:9px 12px;border-radius:7px;font-size:.85rem;margin-bottom:14px}
.cred-box{margin-top:18px;padding:11px 14px;background:#fef3c7;border:1px solid #f59e0b;border-radius:8px;font-size:.78rem;color:#78350f}
.dev{font-size:.7rem;color:#9ca3af;text-align:center;margin-top:30px}
@media(max-width:800px){body{flex-direction:column}.col-left{min-height:30vh;flex:none}.col-right{flex:1}}
</style>
</head>
<body>
<div class="col-left">
  <div class="ico">🧶</div>
  <h1>Artesanato Manager</h1>
  <p>Controle de produtos, estoque, insumos e vendas para o seu ateliê.</p>
</div>
<div class="col-right">
  <div class="login-box">
    <h2>Entrar</h2>
    <?php if($erro): ?>
    <div class="erro"><?= htmlspecialchars($erro) ?></div>
    <?php endif; ?>
    <form method="POST" action="login">
      <div class="form-group">
        <label>Usuário</label>
        <input type="text" name="usuario" placeholder="admin" required autofocus>
      </div>
      <div class="form-group">
        <label>Senha</label>
        <input type="password" name="senha" placeholder="••••••••" required>
      </div>
      <button type="submit" class="btn-login">Entrar</button>
    </form>
    <div class="cred-box">
      <strong>🔑 Credenciais de teste:</strong> usuário <code>admin</code> | senha <code>admin123</code><br>
      <span style="font-size:.7rem;opacity:.85">Remova esta caixa antes de publicar em produção.</span>
    </div>
    <p class="dev">Desenvolvido por: Patricia</p>
  </div>
</div>
</body>
</html>
