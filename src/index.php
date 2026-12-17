<?php
declare(strict_types=1);

header('Content-Type: text/html; charset=UTF-8');

$host = getenv('DB_HOST') ?: 'db';
$port = getenv('DB_PORT') ?: '3306';
$name = getenv('DB_NAME') ?: 'lab_devops';
$user = getenv('DB_USER') ?: 'lab_user';
$pass = getenv('DB_PASSWORD') ?: '';

$status = 'desconectado';
$clientes = [];
$erro = null;

try {
    if ($pass === '') {
        throw new RuntimeException('DB_PASSWORD nao definida: crie o arquivo .env a partir de .env.example');
    }
    $pdo = new PDO(
        "mysql:host={$host};port={$port};dbname={$name};charset=utf8mb4",
        $user,
        $pass,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );
    $status = 'conectado';
    $clientes = $pdo->query('SELECT id, codigo, razao_social, email FROM clientes ORDER BY id')
                    ->fetchAll(PDO::FETCH_ASSOC);
} catch (Throwable $e) {
    $erro = $e->getMessage();
}
?>
<!doctype html>
<html lang="pt-BR">
<head>
  <meta charset="utf-8">
  <title>Lab 00 — PHP + MySQL no Docker</title>
  <style>
    body { font-family: system-ui, sans-serif; margin: 2rem; line-height: 1.5; }
    .ok { color: #137333; font-weight: 700; }
    .erro { color: #b3261e; font-weight: 700; }
    table { border-collapse: collapse; margin-top: 1rem; }
    td, th { border: 1px solid #ccc; padding: .4rem .7rem; text-align: left; }
    code { background: #f1f3f4; padding: .1rem .3rem; border-radius: 4px; }
  </style>
</head>
<body>
  <h1>Lab 00 — Infra local com Docker</h1>
  <p>PHP <code><?= htmlspecialchars(PHP_VERSION) ?></code> rodando em container.</p>
  <p>Banco MySQL: <span class="<?= $status === 'conectado' ? 'ok' : 'erro' ?>"><?= htmlspecialchars($status) ?></span></p>

  <?php if ($erro): ?>
    <p class="erro">Erro: <?= htmlspecialchars($erro) ?></p>
    <p>Confira com <code>docker compose logs db</code> e <code>docker compose ps</code>.</p>
  <?php else: ?>
    <h2>Clientes (tabela criada pelo init.sql)</h2>
    <table>
      <tr><th>ID</th><th>Código</th><th>Razão social</th><th>E-mail</th></tr>
      <?php foreach ($clientes as $c): ?>
        <tr>
          <td><?= (int) $c['id'] ?></td>
          <td><?= htmlspecialchars($c['codigo']) ?></td>
          <td><?= htmlspecialchars($c['razao_social']) ?></td>
          <td><?= htmlspecialchars($c['email'] ?? '') ?></td>
        </tr>
      <?php endforeach; ?>
    </table>
  <?php endif; ?>
</body>
</html>
