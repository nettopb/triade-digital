<!doctype html>
<html lang="pt-BR"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title><?= $escape($title) ?> | Tríade Digital</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"><link rel="stylesheet" href="assets/css/app.css"></head>
<body><a class="skip" href="#conteudo">Ir ao conteúdo</a>
<?php if ($page !== 'login'): ?>
<aside><h2>Tríade Digital</h2><nav aria-label="Menu principal"><?php foreach ($pages as $key=>$label): if ($key==='login') continue; ?><a href="?page=<?= $escape($key) ?>" <?= $key===$page?'aria-current="page"':'' ?>><?= $escape($label) ?></a><?php endforeach; ?><a href="?page=login">Voltar à entrada</a></nav></aside>
<?php endif; ?>
<main id="conteudo" class="<?= $page==='login'?'login':'' ?>"><header><h1><?= $escape($title) ?></h1><p class="notice">V0.1.0 • Demonstração com dados fictícios • Sem autenticação ou persistência</p></header>
<?php require __DIR__.'/../screens.php'; ?>
<footer>Tríade Digital — Projeto 10 | Ambiente demonstrativo</footer></main>
<script src="assets/js/app.js"></script></body></html>
