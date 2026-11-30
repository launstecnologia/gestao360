<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>Recuperar Senha</title>
    <link rel="icon" type="image/png" href="/favicon.png">
    <script>
        try { localStorage.removeItem('kss-theme'); document.documentElement.classList.remove('kss-dark'); } catch (e) {}
    </script>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="/assets/css/kss-site.css">
</head>
<body class="min-h-screen bg-gradient-to-br from-stone-100 via-lime-50 to-stone-200 flex items-center justify-center p-4 md:p-8">
    <div class="w-full max-w-lg rounded-3xl shadow-2xl border border-stone-200 bg-white p-5 sm:p-8 md:p-10">
        <div class="flex justify-center mb-6">
            <img src="/assets/img/kss-gestao-360.png" alt="KSS Gestão 360" class="kss-brand-logo h-16 w-auto max-w-full object-contain">
        </div>

        <h1 class="text-2xl sm:text-3xl font-black text-stone-900">Esqueci minha senha</h1>
        <p class="text-stone-600 mt-2">Informe seu e-mail para receber o link de recuperação.</p>

        <?php if (!empty($success)): ?>
            <div class="mt-4 rounded-xl bg-emerald-50 border border-emerald-200 p-3 text-sm text-emerald-700">
                <?= e((string) $success) ?>
            </div>
        <?php endif; ?>

        <?php if (!empty($error)): ?>
            <div class="mt-4 rounded-xl bg-red-50 border border-red-200 p-3 text-sm text-red-700">
                <?= e((string) $error) ?>
            </div>
        <?php endif; ?>

        <form method="post" action="/forgot-password" class="mt-6 space-y-4">
            <input type="hidden" name="_csrf" value="<?= e($_SESSION['_csrf']) ?>">

            <div>
                <label class="block text-sm font-semibold text-stone-700 mb-1.5">E-mail</label>
                <input type="email" name="email" class="block w-full rounded-xl border border-stone-300 px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-lime-500 focus:border-lime-500" placeholder="seuemail@dominio.com" required>
            </div>

            <button type="submit" class="w-full rounded-xl bg-lime-600 text-white font-bold py-3 hover:bg-lime-700 transition">Enviar link de recuperação</button>
        </form>

        <a href="/" class="inline-block mt-6 text-sm font-semibold text-stone-600 hover:text-stone-800 hover:underline">Voltar para login</a>
    </div>
</body>
</html>
