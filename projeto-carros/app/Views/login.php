<?= view('cabecalho', ['titulo' => $titulo]) ?>

<section class="caixa login">
    <h1>Entrar no painel</h1>

    <?php if (!empty($erro)): ?>
        <p class="erro" role="alert"><?= esc($erro) ?></p>
    <?php endif; ?>

    <form method="post" action="<?= site_url('login') ?>">
        <?= csrf_field() ?>

        <label for="email">E-mail</label>
        <input id="email" name="email" type="email" maxlength="150" autocomplete="username" required>

        <label for="senha">Senha</label>
        <input id="senha" name="senha" type="password" autocomplete="current-password" required>

        <button class="botao" type="submit">Entrar</button>
    </form>
</section>

<?= view('rodape') ?>
