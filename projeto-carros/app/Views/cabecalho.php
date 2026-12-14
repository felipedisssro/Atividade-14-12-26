<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($titulo) ?> | Garagem da Aula</title>
    <link rel="stylesheet" href="<?= base_url('estilo.css') ?>">
</head>
<body>
    <header class="topo">
        <div class="largura menu">
            <a class="marca" href="<?= site_url('/') ?>">Garagem da Aula</a>
            <nav aria-label="Menu principal">
                <a href="<?= site_url('/') ?>">Catálogo</a>
                <?php if (session()->has('admin_id')): ?>
                    <a href="<?= site_url('admin') ?>">Painel</a>
                    <form method="post" action="<?= site_url('admin/sair') ?>">
                        <?= csrf_field() ?>
                        <button type="submit" class="sair">Sair</button>
                    </form>
                <?php else: ?>
                    <a href="<?= site_url('login') ?>">Login</a>
                <?php endif; ?>
            </nav>
        </div>
    </header>
    <main class="largura">
