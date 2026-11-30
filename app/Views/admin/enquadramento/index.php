<?php
$pageTitle = 'Enquadramento';
$currentPage = 'admin-enquadramento';
ob_start();
?>
<iframe
    title="Central de Enquadramento KSS"
    src="/admin/enquadramento/conteudo"
    style="display:block;width:100%;height:calc(100dvh - 7.5rem);border:0;border-radius:18px;background:#f4f6f1"
></iframe>
<?php
$content = ob_get_clean();
require __DIR__ . '/../../layouts/app.php';
