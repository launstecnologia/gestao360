<?php
$pageTitle = 'KSS Indicadores';
$currentPage = 'relatorios';
$compact = true;
$canManageBi = !empty($canManageBi);
ob_start();
?>
<?php require __DIR__ . '/partials/kpi-report.php'; ?>
<?php
$content = ob_get_clean();
require __DIR__ . '/../layouts/app.php';
