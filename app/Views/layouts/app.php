<?php
/**
 * Layout base do Portal Imobiliária KSS — espelha o padrão do Assist360.
 *
 * Uso na view:
 *   <?php $pageTitle = 'Título'; $currentPage = 'home'; ob_start(); ?>
 *   ... HTML do conteúdo ...
 *   <?php $content = ob_get_clean(); require __DIR__ . '/../layouts/app.php'; ?>
 *
 * Variáveis esperadas no escopo da view:
 *   $content      (string)  HTML já renderizado da página
 *   $pageTitle    (string)  título exibido na barra superior
 *   $currentPage  (string)  item ativo: home|relatorios|admin-users|admin-admins|admin-bi
 *   $user | $authUser (array) usuário autenticado (name/login/is_admin)
 */
$layoutUser  = $user ?? $authUser ?? [];
$isAdmin     = !empty($layoutUser['is_admin']);
$displayName = trim((string) ($layoutUser['name'] ?? '')) ?: (string) ($layoutUser['login'] ?? 'Usuário');
$currentPage = $currentPage ?? '';
$pageTitle   = $pageTitle ?? 'Portal Imobiliária KSS';

$navBase   = 'flex items-center px-4 py-2 text-gray-700 rounded-lg hover:bg-gray-100 transition-colors';
$navActive = 'bg-lime-50 text-lime-800 font-medium';
$navCls = static function (bool $active) use ($navBase, $navActive): string {
    return $navBase . ($active ? ' ' . $navActive : '');
};
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title><?= e($pageTitle) ?> - Portal Imobiliária KSS</title>
    <link rel="icon" type="image/png" href="/favicon.png">
    <script>
        try { localStorage.removeItem('kss-theme'); document.documentElement.classList.remove('kss-dark'); } catch (e) {}
    </script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="/assets/css/kss-site.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .sidebar-transition { transition: all 0.3s ease-in-out; }
    </style>
</head>
<body class="bg-gray-100">
    <!-- Sidebar -->
    <div id="sidebar" class="fixed inset-y-0 left-0 z-50 w-64 bg-white shadow-lg sidebar-transition transform -translate-x-full lg:translate-x-0 flex flex-col">
        <div class="flex items-center h-16 px-2 flex-shrink-0 border-b border-gray-100">
            <a href="/dashboard" class="flex flex-1 items-center justify-center min-w-0 h-full px-2 hover:bg-gray-50 transition-colors" title="Página inicial">
                <img src="/assets/img/kss-gestao-360.png" alt="KSS Gestão 360" class="kss-brand-logo h-12 w-auto max-w-[180px] object-contain"
                     onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                <div class="flex items-center space-x-2" style="display: none;">
                    <span class="text-green-600 font-bold text-xl">KSS</span>
                    <span class="text-gray-600 text-sm">IMOBILIÁRIAS</span>
                </div>
            </a>
            <button type="button" id="sidebar-close" class="lg:hidden mr-1 inline-flex items-center justify-center rounded-lg text-gray-500 hover:bg-gray-100 hover:text-gray-800" aria-label="Fechar menu">
                <i class="fas fa-times text-lg"></i>
            </button>
        </div>

        <nav class="mt-6 flex-1 overflow-y-auto">
            <div class="px-4 space-y-2 pb-4">
                <div class="pt-2">
                    <h3 class="px-4 text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">Prioridade</h3>
                </div>

                <a href="/dashboard/bi" class="<?= $navCls($currentPage === 'relatorios') ?>">
                    <i class="fas fa-chart-pie mr-3 w-5 text-center"></i>
                    B.I.
                </a>

                <a href="/sso/start?target=certificado" class="<?= $navCls(false) ?>">
                    <i class="fas fa-file-shield mr-3 w-5 text-center"></i>
                    <span class="flex-1">Certificados</span>
                    <i class="fas fa-arrow-up-right-from-square text-xs text-gray-300"></i>
                </a>

                <a href="/sso/start?target=assist360" class="<?= $navCls(false) ?>">
                    <i class="fas fa-headset mr-3 w-5 text-center"></i>
                    <span class="flex-1">Assist 360</span>
                    <i class="fas fa-arrow-up-right-from-square text-xs text-gray-300"></i>
                </a>

                <div class="pt-4">
                    <h3 class="px-4 text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">Recursos</h3>
                </div>

                <a href="/dashboard/sinistros" class="<?= $navCls($currentPage === 'sinistros') ?>">
                    <i class="fas fa-file-circle-exclamation mr-3 w-5 text-center"></i>
                    Sinistros
                </a>

                <a href="/dashboard/comunicacoes" class="<?= $navCls($currentPage === 'comunicacoes') ?>">
                    <i class="fas fa-bullhorn mr-3 w-5 text-center"></i>
                    Comunicados
                </a>

                <a href="/dashboard/solucoes" class="<?= $navCls($currentPage === 'solucoes') ?>">
                    <i class="fas fa-box-open mr-3 w-5 text-center"></i>
                    Soluções e Benefícios
                </a>

                <a href="/dashboard/beneficios" class="<?= $navCls($currentPage === 'beneficios') ?>">
                    <i class="fas fa-gift mr-3 w-5 text-center"></i>
                    Cashback
                </a>

                <a href="/dashboard/garantias" class="<?= $navCls($currentPage === 'garantias') ?>">
                    <i class="fas fa-file-signature mr-3 w-5 text-center"></i>
                    Garantias
                </a>

                <?php if ($isAdmin): ?>
                    <!-- ADMINISTRAÇÃO -->
                    <div class="pt-4">
                        <h3 class="px-4 text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">Carteira</h3>
                    </div>

                    <a href="/admin/simulacao" class="<?= $navCls($currentPage === 'admin-simulacao') ?>">
                        <i class="fas fa-calculator mr-3 w-5 text-center"></i>
                        Simulação
                    </a>

                    <a href="/admin/calculadora" class="<?= $navCls($currentPage === 'admin-calculadora') ?>">
                        <i class="fas fa-percent mr-3 w-5 text-center"></i>
                        Calculadora
                    </a>

                    <a href="/admin/enquadramento" class="<?= $navCls($currentPage === 'admin-enquadramento') ?>">
                        <i class="fas fa-clipboard-check mr-3 w-5 text-center"></i>
                        Enquadramento
                    </a>

                    <a href="/admin/bi" class="<?= $navCls($currentPage === 'admin-bi') ?>">
                        <i class="fas fa-sliders mr-3 w-5 text-center"></i>
                        Indicadores
                    </a>

                    <a href="/admin/bi/importar" class="<?= $navCls($currentPage === 'admin-planilha') ?>">
                        <i class="fas fa-file-excel mr-3 w-5 text-center"></i>
                        Importar planilha
                    </a>

                    <a href="/admin/garantias" class="<?= $navCls($currentPage === 'admin-garantias') ?>">
                        <i class="fas fa-file-signature mr-3 w-5 text-center"></i>
                        Lançamentos
                    </a>

                    <div class="pt-4">
                        <h3 class="px-4 text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">Conteúdo</h3>
                    </div>

                    <a href="/admin/comunicacoes" class="<?= $navCls($currentPage === 'admin-comunicacoes') ?>">
                        <i class="fas fa-bullhorn mr-3 w-5 text-center"></i>
                        Comunicados
                    </a>

                    <a href="/admin/sinistros" class="<?= $navCls($currentPage === 'admin-sinistros') ?>">
                        <i class="fas fa-file-circle-exclamation mr-3 w-5 text-center"></i>
                        Sinistros
                    </a>

                    <a href="/admin/solucoes" class="<?= $navCls($currentPage === 'admin-solucoes') ?>">
                        <i class="fas fa-box-open mr-3 w-5 text-center"></i>
                        Soluções
                    </a>

                    <div class="pt-4">
                        <h3 class="px-4 text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">Acesso</h3>
                    </div>

                    <a href="/admin/users" class="<?= $navCls($currentPage === 'admin-users') ?>">
                        <i class="fas fa-users mr-3 w-5 text-center"></i>
                        Usuários
                    </a>

                    <a href="/admin/admins" class="<?= $navCls($currentPage === 'admin-admins') ?>">
                        <i class="fas fa-user-shield mr-3 w-5 text-center"></i>
                        Administradores
                    </a>
                <?php endif; ?>
            </div>
        </nav>

        <!-- Rodapé usuário -->
        <div class="w-full p-4 flex-shrink-0 border-t border-gray-200">
            <div class="flex items-center px-4 py-2 bg-gray-50 rounded-lg">
                <div class="flex-shrink-0">
                    <div class="w-8 h-8 bg-blue-500 rounded-full flex items-center justify-center">
                        <i class="fas fa-user text-white text-sm"></i>
                    </div>
                </div>
                <div class="ml-3 flex-1 min-w-0">
                    <p class="text-sm font-medium text-gray-900 truncate"><?= e($displayName) ?></p>
                    <p class="text-xs text-gray-500"><?= $isAdmin ? 'Administrador' : 'Imobiliária' ?></p>
                </div>
                <form method="post" action="/logout" class="ml-1">
                    <input type="hidden" name="_csrf" value="<?= e((string) ($_SESSION['_csrf'] ?? '')) ?>">
                    <button type="submit" class="text-gray-400 hover:text-gray-600" title="Sair">
                        <i class="fas fa-sign-out-alt"></i>
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Conteúdo principal -->
    <div id="app-shell" class="lg:ml-64">
        <!-- Barra superior -->
        <header class="sticky top-0 z-30 bg-white shadow-sm border-b border-gray-200">
            <div class="flex items-center gap-1 px-3 py-2 sm:px-6 sm:py-4">
                <button type="button" id="sidebar-toggle" class="lg:hidden inline-flex items-center justify-center rounded-lg text-gray-500 hover:bg-gray-100 hover:text-gray-800" aria-label="Abrir menu" aria-expanded="false" aria-controls="sidebar">
                    <i class="fas fa-bars text-xl"></i>
                </button>
                <h2 class="min-w-0 text-lg sm:text-2xl font-semibold leading-tight text-gray-900"><?= e($pageTitle) ?></h2>
            </div>
        </header>

        <!-- Área de página -->
        <main class="px-4 pb-8 pt-4 sm:px-6 sm:pb-6 sm:pt-6">
            <?php if (!empty($success)): ?>
                <div class="mb-6 bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg alert-message">
                    <div class="flex">
                        <i class="fas fa-check-circle mt-1 mr-3"></i>
                        <div><?= e((string) $success) ?></div>
                    </div>
                </div>
            <?php endif; ?>
            <?php if (!empty($error)): ?>
                <div class="mb-6 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg">
                    <div class="flex">
                        <i class="fas fa-exclamation-circle mt-1 mr-3"></i>
                        <div><?= e((string) $error) ?></div>
                    </div>
                </div>
            <?php endif; ?>

            <?= $content ?? '' ?>
        </main>
    </div>

    <!-- Overlay mobile -->
    <div id="sidebar-overlay" class="fixed inset-0 z-40 bg-black bg-opacity-50 hidden lg:hidden"></div>

    <script>
        (function () {
            var toggle = document.getElementById('sidebar-toggle');
            var closeBtn = document.getElementById('sidebar-close');
            var sidebar = document.getElementById('sidebar');
            var overlay = document.getElementById('sidebar-overlay');
            function open() {
                sidebar.classList.remove('-translate-x-full');
                overlay.classList.remove('hidden');
                document.body.classList.add('kss-nav-open');
                if (toggle) toggle.setAttribute('aria-expanded', 'true');
            }
            function close() {
                sidebar.classList.add('-translate-x-full');
                overlay.classList.add('hidden');
                document.body.classList.remove('kss-nav-open');
                if (toggle) toggle.setAttribute('aria-expanded', 'false');
            }
            if (toggle) {
                toggle.addEventListener('click', function () {
                    if (sidebar.classList.contains('-translate-x-full')) open();
                    else close();
                });
            }
            if (closeBtn) closeBtn.addEventListener('click', close);
            if (overlay) overlay.addEventListener('click', close);
            sidebar.querySelectorAll('a').forEach(function (link) {
                link.addEventListener('click', close);
            });
            document.addEventListener('keydown', function (event) {
                if (event.key === 'Escape') close();
            });

            setTimeout(function () {
                document.querySelectorAll('.alert-message').forEach(function (el) {
                    el.style.transition = 'opacity 0.5s ease-out';
                    el.style.opacity = '0';
                    setTimeout(function () { el.remove(); }, 500);
                });
            }, 5000);
        })();
    </script>
</body>
</html>
