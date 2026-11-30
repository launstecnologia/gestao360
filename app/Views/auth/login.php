<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>Login - Portal Imobiliária</title>
    <link rel="icon" type="image/png" href="/favicon.png">
    <script>
        try { localStorage.removeItem('kss-theme'); document.documentElement.classList.remove('kss-dark'); } catch (e) {}
    </script>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="/assets/css/kss-site.css">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-white min-h-screen flex items-center justify-center px-4 py-8">
    <div class="max-w-md w-full space-y-6 sm:space-y-8">
        <div class="text-center">
            <div class="mx-auto flex items-center justify-center mb-6">
                <img src="/assets/img/logo-kss-1600x900.png"
                     alt="KSS Gestão 360"
                     class="kss-brand-logo w-full max-w-md h-auto object-contain"
                     onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                <div class="h-16 w-16 bg-blue-600 rounded-full items-center justify-center hidden">
                    <i class="fas fa-shield-alt text-white text-xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-white py-6 px-4 sm:py-8 sm:px-6 shadow-lg rounded-lg">
            <?php if (!empty($success)): ?>
            <div class="mb-6 bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3 rounded-lg">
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

            <form class="space-y-6" method="post" action="/login">
                <input type="hidden" name="_csrf" value="<?= e((string) ($_SESSION['_csrf'] ?? '')) ?>">

                <div>
                    <label for="login" class="block text-sm font-medium text-gray-700">
                        Email
                    </label>
                    <div class="mt-1 relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-envelope text-gray-400"></i>
                        </div>
                        <input id="login" name="login" type="text" required
                               autocomplete="username"
                               class="appearance-none block w-full pl-10 pr-3 py-2 border border-gray-300 rounded-md placeholder-gray-400 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
                               placeholder="seu@email.com">
                    </div>
                </div>

                <div>
                    <label for="passwordField" class="block text-sm font-medium text-gray-700">
                        Senha
                    </label>
                    <div class="mt-1 relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-lock text-gray-400"></i>
                        </div>
                        <input id="passwordField" name="password" type="password" required
                               autocomplete="current-password"
                               class="appearance-none block w-full pl-10 pr-10 py-2 border border-gray-300 rounded-md placeholder-gray-400 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
                               placeholder="Sua senha">
                        <button type="button"
                                onclick="togglePassword()"
                                class="absolute inset-y-0 right-0 pr-3 flex items-center"
                                aria-label="Mostrar senha">
                            <i id="password-icon" class="fas fa-eye text-gray-400 hover:text-gray-600"></i>
                        </button>
                    </div>
                </div>

                <div class="flex items-center justify-between">
                    <div class="text-sm">
                        <a href="/forgot-password" class="font-medium text-blue-600 hover:text-blue-500">
                            Esqueceu sua senha?
                        </a>
                    </div>
                </div>

                <div>
                    <button type="submit"
                            class="group relative w-full flex justify-center py-2 px-4 border border-transparent text-sm font-medium rounded-md text-white bg-green-600 hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 transition duration-150 ease-in-out">
                        <span class="absolute left-0 inset-y-0 flex items-center pl-3">
                            <i class="fas fa-sign-in-alt text-green-300 group-hover:text-green-200"></i>
                        </span>
                        Entrar
                    </button>
                </div>
            </form>
        </div>

        <div class="text-center">
            <p class="text-xs text-gray-500">
                © <?= date('Y') ?> KSS Soluções. Todos os direitos reservados.
            </p>
        </div>
    </div>

    <script>
        function togglePassword() {
            const passwordInput = document.getElementById('passwordField');
            const passwordIcon = document.getElementById('password-icon');

            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                passwordIcon.classList.remove('fa-eye');
                passwordIcon.classList.add('fa-eye-slash');
            } else {
                passwordInput.type = 'password';
                passwordIcon.classList.remove('fa-eye-slash');
                passwordIcon.classList.add('fa-eye');
            }
        }

        setTimeout(function () {
            document.querySelectorAll('.bg-red-50, .bg-emerald-50').forEach(function (alert) {
                alert.style.transition = 'opacity 0.5s ease-out';
                alert.style.opacity = '0';
                setTimeout(function () { alert.remove(); }, 500);
            });
        }, 5000);
    </script>
</body>
</html>
