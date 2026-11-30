<?php
$pageTitle = 'Início';
$currentPage = 'home';
ob_start();
?>
<div class="mb-6">
    <h3 class="text-lg font-semibold text-gray-900">Bem-vindo, <?= e((string) ($user['name'] ?? 'Imobiliária')) ?></h3>
    <p class="text-sm text-gray-500 mt-1">Comece pelos recursos principais da operação. Os demais módulos ficam abaixo.</p>
</div>

<p class="mb-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">Acesso prioritário</p>
<div class="grid gap-5 lg:grid-cols-3">
    <a href="/dashboard/bi" class="group relative overflow-hidden rounded-2xl border border-blue-100 bg-white p-5 sm:p-7 shadow-md hover:shadow-lg transition">
        <span class="absolute left-0 top-0 h-full w-1.5 bg-blue-600"></span>
        <div class="flex items-start justify-between gap-3">
            <img src="/assets/img/kss-indicadores.png?v=20261015" alt="KSS Indicadores" class="h-10 sm:h-12 w-auto max-w-[70%] sm:max-w-[240px] object-contain">
            <i class="fas fa-arrow-right text-blue-200 group-hover:text-blue-600 group-hover:translate-x-1 transition"></i>
        </div>
        <h4 class="mt-4 sm:mt-5 text-xl sm:text-2xl font-semibold text-gray-900">KSS Indicadores</h4>
        <p class="mt-2 text-sm text-gray-500">B.I. da carteira, proteção e valor entregue pela KSS.</p>
    </a>

    <a href="/sso/start?target=certificado" class="group relative overflow-hidden rounded-2xl border border-emerald-100 bg-white p-5 sm:p-7 shadow-md hover:shadow-lg transition">
        <span class="absolute left-0 top-0 h-full w-1.5 bg-emerald-500"></span>
        <div class="flex items-start justify-between gap-3">
            <img src="/assets/img/certificados-kss.png?v=20261015" alt="KSS Certificados — Seguro Incêndio" class="h-10 sm:h-12 w-auto max-w-[70%] sm:max-w-[240px] object-contain">
            <i class="fas fa-arrow-right text-emerald-200 group-hover:text-emerald-600 group-hover:translate-x-1 transition"></i>
        </div>
        <h4 class="mt-4 sm:mt-5 text-xl sm:text-2xl font-semibold text-gray-900">Certificados</h4>
        <p class="mt-2 text-sm text-gray-500">Emissão e gestão de certificados de seguro incêndio.</p>
    </a>

    <div class="relative overflow-hidden rounded-2xl border border-cyan-100 bg-white shadow-md">
        <span class="absolute left-0 top-0 h-full w-1.5 bg-cyan-500"></span>
        <a href="/sso/start?target=assist360" class="group block p-5 sm:p-7 hover:bg-cyan-50/40 transition">
            <div class="flex items-start justify-between gap-3">
                <img src="/assets/img/assist360-kss.png?v=20261015" alt="KSS Assistência 360°" class="h-10 sm:h-12 w-auto max-w-[70%] sm:max-w-[240px] object-contain">
                <i class="fas fa-arrow-right text-cyan-200 group-hover:text-cyan-600 group-hover:translate-x-1 transition"></i>
            </div>
            <h4 class="mt-4 sm:mt-5 text-xl sm:text-2xl font-semibold text-gray-900">Assist 360</h4>
            <p class="mt-2 text-sm text-gray-500">Painel da imobiliária para acompanhar solicitações de assistência.</p>
        </a>
        <?php if (!empty($assistPublicUrl)): ?>
            <button type="button" data-copy="<?= e((string) $assistPublicUrl) ?>"
                    class="js-copy-assist w-full border-t border-cyan-50 px-7 py-3 text-sm font-semibold text-slate-600 hover:bg-slate-50 hover:text-slate-900 transition">
                <i class="fas fa-paper-plane mr-1.5"></i> Enviar para o cliente
            </button>
        <?php endif; ?>
    </div>
</div>

<p class="mt-10 mb-3 text-xs font-semibold text-gray-400 uppercase tracking-wider">Demais recursos</p>
<div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
    <a href="/dashboard/sinistros" class="group rounded-xl border border-slate-100 bg-slate-50/70 p-5 hover:bg-white hover:shadow-sm transition">
        <span class="inline-flex h-9 w-9 items-center justify-center rounded-lg bg-rose-50 text-rose-600">
            <i class="fas fa-file-circle-exclamation"></i>
        </span>
        <h4 class="mt-3 text-base font-semibold text-gray-800">Sinistros</h4>
        <p class="mt-1 text-xs text-gray-500">Incêndio, garantias e capitalização.</p>
    </a>

    <a href="/dashboard/comunicacoes" class="group rounded-xl border border-slate-100 bg-slate-50/70 p-5 hover:bg-white hover:shadow-sm transition">
        <span class="inline-flex h-9 w-9 items-center justify-center rounded-lg bg-amber-50 text-amber-600">
            <i class="fas fa-bullhorn"></i>
        </span>
        <h4 class="mt-3 text-base font-semibold text-gray-800">Comunicados</h4>
        <p class="mt-1 text-xs text-gray-500">Textos e documentos para enviar aos inquilinos.</p>
    </a>

    <a href="/dashboard/solucoes" class="group rounded-xl border border-slate-100 bg-slate-50/70 p-5 hover:bg-white hover:shadow-sm transition">
        <span class="inline-flex h-9 w-9 items-center justify-center rounded-lg bg-sky-50 text-sky-600">
            <i class="fas fa-box-open"></i>
        </span>
        <h4 class="mt-3 text-base font-semibold text-gray-800">Soluções e Benefícios</h4>
        <p class="mt-1 text-xs text-gray-500">Produtos para oferecer à carteira das imobiliárias.</p>
    </a>

    <a href="/dashboard/beneficios" class="group rounded-xl border border-slate-100 bg-slate-50/70 p-5 hover:bg-white hover:shadow-sm transition">
        <span class="inline-flex h-9 w-9 items-center justify-center rounded-lg bg-violet-50 text-violet-600">
            <i class="fas fa-gift"></i>
        </span>
        <h4 class="mt-3 text-base font-semibold text-gray-800">Cashback</h4>
        <p class="mt-1 text-xs text-gray-500">Repasses, descontos e diferenciais exclusivos da KSS.</p>
    </a>

    <a href="/dashboard/garantias" class="group rounded-xl border border-slate-100 bg-slate-50/70 p-5 hover:bg-white hover:shadow-sm transition">
        <span class="inline-flex h-9 w-9 items-center justify-center rounded-lg bg-indigo-50 text-indigo-600">
            <i class="fas fa-file-signature"></i>
        </span>
        <h4 class="mt-3 text-base font-semibold text-gray-800">Garantias</h4>
        <p class="mt-1 text-xs text-gray-500">Em desenvolvimento.</p>
    </a>
</div>

<?php if (!empty($user['is_admin'])): ?>
    <h3 class="mt-10 mb-3 text-xs font-semibold text-gray-400 uppercase tracking-wider">Administração</h3>

    <p class="mb-2 text-xs font-semibold text-gray-500">Carteira</p>
    <div class="grid gap-3 sm:grid-cols-3">
        <a href="/admin/simulacao" class="rounded-xl border border-slate-100 bg-white px-4 py-4 hover:shadow-sm transition">
            <span class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-lime-50 text-lime-800"><i class="fas fa-calculator"></i></span>
            <h4 class="mt-3 text-sm font-semibold text-gray-900">Simulação</h4>
            <p class="mt-1 text-xs text-gray-500">Carteira em branco, com ticket médio e fatura.</p>
        </a>
        <a href="/admin/bi" class="rounded-xl border border-slate-100 bg-white px-4 py-4 hover:shadow-sm transition">
            <span class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-emerald-50 text-emerald-600"><i class="fas fa-sliders"></i></span>
            <h4 class="mt-3 text-sm font-semibold text-gray-900">Indicadores</h4>
            <p class="mt-1 text-xs text-gray-500">Meses e números do BI por imobiliária.</p>
        </a>
        <a href="/admin/bi/importar" class="rounded-xl border border-slate-100 bg-white px-4 py-4 hover:shadow-sm transition">
            <span class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-lime-50 text-lime-700"><i class="fas fa-file-excel"></i></span>
            <h4 class="mt-3 text-sm font-semibold text-gray-900">Importar planilha</h4>
            <p class="mt-1 text-xs text-gray-500">Envie o mês e reverta quando precisar.</p>
        </a>
        <a href="/admin/garantias" class="rounded-xl border border-slate-100 bg-white px-4 py-4 hover:shadow-sm transition">
            <span class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-indigo-50 text-indigo-600"><i class="fas fa-file-signature"></i></span>
            <h4 class="mt-3 text-sm font-semibold text-gray-900">Lançamentos</h4>
            <p class="mt-1 text-xs text-gray-500">Funil de garantias por consultor.</p>
        </a>
    </div>

    <p class="mt-6 mb-2 text-xs font-semibold text-gray-500">Conteúdo</p>
    <div class="grid gap-3 sm:grid-cols-3">
        <a href="/admin/comunicacoes" class="rounded-xl border border-slate-100 bg-white px-4 py-4 hover:shadow-sm transition">
            <span class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-amber-50 text-amber-600"><i class="fas fa-bullhorn"></i></span>
            <h4 class="mt-3 text-sm font-semibold text-gray-900">Comunicados</h4>
            <p class="mt-1 text-xs text-gray-500">Textos e PDFs para os inquilinos.</p>
        </a>
        <a href="/admin/sinistros" class="rounded-xl border border-slate-100 bg-white px-4 py-4 hover:shadow-sm transition">
            <span class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-rose-50 text-rose-600"><i class="fas fa-file-circle-exclamation"></i></span>
            <h4 class="mt-3 text-sm font-semibold text-gray-900">Sinistros</h4>
            <p class="mt-1 text-xs text-gray-500">Orientações e andamento.</p>
        </a>
        <a href="/admin/solucoes" class="rounded-xl border border-slate-100 bg-white px-4 py-4 hover:shadow-sm transition">
            <span class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-sky-50 text-sky-600"><i class="fas fa-box-open"></i></span>
            <h4 class="mt-3 text-sm font-semibold text-gray-900">Soluções</h4>
            <p class="mt-1 text-xs text-gray-500">Produtos para a carteira.</p>
        </a>
    </div>

    <p class="mt-6 mb-2 text-xs font-semibold text-gray-500">Acesso</p>
    <div class="grid gap-3 sm:grid-cols-2">
        <a href="/admin/users" class="rounded-xl border border-slate-100 bg-white px-4 py-4 hover:shadow-sm transition">
            <span class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-blue-50 text-blue-600"><i class="fas fa-users"></i></span>
            <h4 class="mt-3 text-sm font-semibold text-gray-900">Usuários</h4>
            <p class="mt-1 text-xs text-gray-500">Logins das imobiliárias.</p>
        </a>
        <a href="/admin/admins" class="rounded-xl border border-slate-100 bg-white px-4 py-4 hover:shadow-sm transition">
            <span class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-blue-50 text-blue-600"><i class="fas fa-user-shield"></i></span>
            <h4 class="mt-3 text-sm font-semibold text-gray-900">Administradores</h4>
            <p class="mt-1 text-xs text-gray-500">Quem gerencia o portal.</p>
        </a>
    </div>
<?php endif; ?>

<script>
(function () {
    document.querySelectorAll('.js-copy-assist').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var url = btn.getAttribute('data-copy') || '';
            if (!url) return;
            var ok = function () {
                var old = btn.innerHTML;
                btn.innerHTML = '<i class="fas fa-check mr-1.5"></i> Copiado';
                setTimeout(function () { btn.innerHTML = old; }, 2000);
            };
            if (navigator.clipboard && navigator.clipboard.writeText) {
                navigator.clipboard.writeText(url).then(ok).catch(function () { window.prompt('Copie o link:', url); });
            } else {
                window.prompt('Copie o link:', url);
            }
        });
    });
})();
</script>
<?php
$content = ob_get_clean();
require __DIR__ . '/../layouts/app.php';
