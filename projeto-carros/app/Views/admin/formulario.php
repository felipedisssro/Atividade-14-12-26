<?= view('cabecalho', ['titulo' => $titulo]) ?>

<p><a href="<?= site_url('admin') ?>">← Voltar ao painel</a></p>

<section class="caixa formulario">
    <h1><?= esc($titulo) ?></h1>

    <?php if (!empty($erro)): ?>
        <p class="erro" role="alert"><?= esc($erro) ?></p>
    <?php endif; ?>

    <form method="post" action="<?= site_url($acao) ?>">
        <?= csrf_field() ?>

        <label for="modelo_id">Marca e modelo</label>
        <select id="modelo_id" name="modelo_id" required>
            <option value="">Selecione</option>
            <?php foreach ($modelos as $modelo): ?>
                <option value="<?= esc($modelo->id, 'attr') ?>" <?= (string) ($campos['modelo_id'] ?? '') === (string) $modelo->id ? 'selected' : '' ?>>
                    <?= esc($modelo->marca . ' ' . $modelo->nome) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label for="versao">Versão</label>
        <input id="versao" name="versao" maxlength="60" placeholder="Ex.: GLI 2.0"
               value="<?= esc($campos['versao'] ?? '', 'attr') ?>" required>

        <div class="campos-juntos">
            <div>
                <label for="ano">Ano</label>
                <input id="ano" name="ano" type="number" min="1900" max="<?= date('Y') + 1 ?>"
                       value="<?= esc($campos['ano'] ?? '', 'attr') ?>" required>
            </div>
            <div>
                <label for="preco">Preço em reais</label>
                <input id="preco" name="preco" type="number" min="0.01" max="99999999.99" step="0.01"
                       value="<?= esc($campos['preco'] ?? '', 'attr') ?>" required>
            </div>
        </div>

        <label for="quilometragem">Quilometragem</label>
        <input id="quilometragem" name="quilometragem" type="number" min="0" max="9999999"
               value="<?= esc($campos['quilometragem'] ?? '', 'attr') ?>" required>

        <label for="cidade">Cidade</label>
        <input id="cidade" name="cidade" maxlength="80" placeholder="Ex.: Capivari - SP"
               value="<?= esc($campos['cidade'] ?? '', 'attr') ?>" required>

        <label for="descricao">Descrição</label>
        <textarea id="descricao" name="descricao" maxlength="3000" rows="5" required><?= esc($campos['descricao'] ?? '') ?></textarea>

        <button class="botao" type="submit">Salvar anúncio</button>
    </form>
</section>

<?= view('rodape') ?>
