<?php
$pageTitle = 'Cashback e benefícios KSS';
$currentPage = 'beneficios';
ob_start();
require __DIR__ . '/partials/cashback-conteudo.php';
$content = ob_get_clean();
require __DIR__ . '/../layouts/app.php';
