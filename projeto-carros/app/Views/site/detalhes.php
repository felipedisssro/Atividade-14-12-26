<?= view('cabecalho', ['titulo' => $titulo]) ?>

<p><a href="<?= site_url('/') ?>">← Voltar ao catálogo</a></p>
<article class="caixa detalhes">
    <h1><?= esc($titulo) ?></h1>
    <p><?= esc($anuncio->versao) ?></p>
    <p class="preco">R$ <?= number_format((float) $anuncio->preco, 2, ',', '.') ?></p>

    <dl>
        <dt>Ano</dt><dd><?= esc($anuncio->ano) ?></dd>
        <dt>Quilometragem</dt><dd><?= number_format((int) $anuncio->quilometragem, 0, ',', '.') ?> km</dd>
        <dt>Cidade</dt><dd><?= esc($anuncio->cidade) ?></dd>
    </dl>

    <h2>Descrição</h2>
    <p class="descricao"><?= esc($anuncio->descricao) ?></p>
</article>

<?= view('rodape') ?>
