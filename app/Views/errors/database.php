<section class="panel">
    <h1>Configurar banco de dados</h1>
    <p>O sistema nao conseguiu conectar ao PostgreSQL.</p>
    <p class="muted"><?= e($message ?? '') ?></p>
    <p>Copie <code>.env.example</code> para <code>.env</code>, ajuste as credenciais e execute <code>database/schema.sql</code>.</p>
</section>
