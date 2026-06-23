<?php

use App\Core\Auth;
use App\Core\Csrf;

$pageTitle = isset($title) ? $title . ' - Regulacao Municipal' : 'Regulacao Municipal';
?>
<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?= e(Csrf::token()) ?>">
    <title><?= e($pageTitle) ?></title>
    <link rel="stylesheet" href="<?= e(asset_path('/assets/app.css')) ?>">
    <script defer src="<?= e(asset_path('/assets/app.js')) ?>"></script>
</head>
<body>
<div class="shell">
    <header class="topbar">
        <a class="brand" href="<?= e(url_path('/')) ?>">Regulacao Municipal</a>
        <?php if (Auth::check()): ?>
            <nav class="nav">
                <a href="<?= e(url_path('/')) ?>">Painel</a>
                <a href="<?= e(url_path('/regulador')) ?>">Regulador</a>
                <a href="<?= e(url_path('/regulacao/consulta')) ?>">Consulta</a>
                <a href="<?= e(url_path('/prontuario')) ?>">Prontuario</a>
                <a href="<?= e(url_path('/pacientes')) ?>">Pacientes</a>
                <a href="<?= e(url_path('/solicitacoes')) ?>">Solicitacoes</a>
                <a href="<?= e(url_path('/fila')) ?>">Fila unica</a>
                <span class="muted"><?= e(Auth::user()['nome'] ?? '') ?></span>
                <form class="inline" method="post" action="<?= e(url_path('/logout')) ?>">
                    <?= Csrf::field() ?>
                    <button class="logout" type="submit">Sair</button>
                </form>
            </nav>
        <?php endif; ?>
    </header>
    <main class="container">
        <?= $content ?>
    </main>
</div>
</body>
</html>
