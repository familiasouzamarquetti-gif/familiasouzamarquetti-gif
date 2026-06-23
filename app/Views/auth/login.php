<?php use App\Core\Csrf; ?>

<section class="auth-box panel">
    <h1>Entrar</h1>
    <p class="muted">Acesse o sistema municipal de regulacao.</p>

    <?php if (!empty($error)): ?>
        <div class="alert error"><?= e($error) ?></div>
    <?php endif; ?>

    <form method="post" action="<?= e(url_path('/login')) ?>" class="grid">
        <?= Csrf::field() ?>
        <label>
            E-mail
            <input type="email" name="email" required autocomplete="username">
        </label>
        <label>
            Senha
            <input type="password" name="password" required autocomplete="current-password">
        </label>
        <button type="submit">Entrar</button>
    </form>

    <p class="muted">Primeiro acesso: execute o schema e acesse <a href="<?= e(url_path('/setup')) ?>">criar administrador</a>.</p>
</section>
