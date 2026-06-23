<?php use App\Core\Csrf; ?>

<section class="auth-box panel">
    <h1>Criar administrador</h1>
    <p class="muted">Disponivel somente enquanto nao existir usuario cadastrado.</p>

    <form method="post" action="<?= e(url_path('/setup')) ?>" class="grid">
        <?= Csrf::field() ?>
        <label>
            Nome
            <input name="name" required>
        </label>
        <label>
            E-mail
            <input type="email" name="email" required>
        </label>
        <label>
            Senha
            <input type="password" name="password" required minlength="8">
        </label>
        <button type="submit">Criar administrador</button>
    </form>
</section>
