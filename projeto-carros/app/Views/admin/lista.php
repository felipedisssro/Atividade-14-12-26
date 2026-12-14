<?= view('cabecalho', ['titulo' => $titulo]) ?>

<h1>Painel de anúncios</h1>
<p>Olá, <?= esc(session()->get('admin_nome')) ?>.</p>
<p><a class="botao" href="<?= site_url('admin/anuncios/novo') ?>">Novo anúncio</a></p>

<?php if ($mensagem = session()->getFlashdata('mensagem')): ?>
    <p class="aviso" role="status"><?= esc($mensagem) ?></p>
<?php endif; ?>

<?php if (empty($anuncios)): ?>
    <p class="caixa">Nenhum anúncio cadastrado.</p>
<?php else: ?>
    <div class="tabela">
        <table>
            <thead>
                <tr><th scope="col">Veículo</th><th scope="col">Ano</th><th scope="col">Preço</th><th scope="col">Ações</th></tr>
            </thead>
            <tbody>
                <?php foreach ($anuncios as $anuncio): ?>
                    <tr>
                        <td><a href="<?= site_url('carros/' . $anuncio->id) ?>"><?= esc($anuncio->marca . ' ' . $anuncio->modelo . ' ' . $anuncio->versao) ?></a></td>
                        <td><?= esc($anuncio->ano) ?></td>
                        <td>R$ <?= number_format((float) $anuncio->preco, 2, ',', '.') ?></td>
                        <td>
                            <div class="acoes">
                                <a href="<?= site_url('admin/anuncios/editar/' . $anuncio->id) ?>">Editar</a>
                                <form method="post" action="<?= site_url('admin/anuncios/excluir/' . $anuncio->id) ?>"
                                      onsubmit="return confirm('Excluir este anúncio?')">
                                    <?= csrf_field() ?>
                                    <button class="excluir" type="submit">Excluir</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>

<?= view('rodape') ?>
