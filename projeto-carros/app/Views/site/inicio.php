<?= view('cabecalho', ['titulo' => $titulo]) ?>

<h1>Carros anunciados</h1>

<form class="caixa filtros" method="get" action="<?= site_url('/') ?>">
    <div>
        <label for="busca">Modelo ou versão</label>
        <input type="search" id="busca" name="busca" placeholder="Ex.: Jetta ou TSI"
            value="<?= esc($busca, 'attr') ?>">
    </div>
    <div>
        <label for="marca">Marca</label>
        <select id="marca" name="marca">
            <option value="">Todas as marcas</option>
            <?php foreach ($marcas as $opcao): ?>
                <option value="<?= (int) $opcao->id ?>" <?= $marca === (int) $opcao->id ? 'selected' : '' ?>>
                    <?= esc($opcao->nome) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="filtro-acoes">
        <button class="botao" type="submit">Buscar</button>
        <a href="<?= site_url('/') ?>">Limpar</a>
    </div>
</form>

<p class="resultado">
    <?= count($anuncios) ?> <?= count($anuncios) === 1 ? 'anúncio encontrado' : 'anúncios encontrados' ?>
</p>

<?php if (empty($anuncios)): ?>
    <p class="caixa">Nenhum anúncio corresponde à busca.</p>
<?php else: ?>
    <div class="catalogo">
        <?php foreach ($anuncios as $anuncio): ?>
            <article class="cartao">
                <div class="cartao-corpo">
                    <h2><?= esc($anuncio->marca . ' ' . $anuncio->modelo) ?></h2>
                    <p><?= esc($anuncio->versao) ?></p>
                    <p class="resumo"><?= esc($anuncio->ano) ?> · <?= number_format((int) $anuncio->quilometragem, 0, ',', '.') ?> km</p>
                    <p class="resumo"><?= esc($anuncio->cidade) ?></p>
                    <p class="preco">R$ <?= number_format((float) $anuncio->preco, 2, ',', '.') ?></p>
                    <a class="botao" href="<?= site_url('carros/' . $anuncio->id) ?>">Ver detalhes</a>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<?= view('rodape') ?>
