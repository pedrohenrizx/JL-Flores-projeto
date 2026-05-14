    </main>

    <!-- Footer -->
    <footer class="bg-white dark:bg-gray-800 py-8 mt-12 border-t border-gray-200 dark:border-gray-700 transition-theme">
        <div class="container mx-auto px-4 text-center">
            <h3 class="text-xl font-bold text-primary dark:text-emerald-400 mb-2">JL Flores</h3>
            <p class="text-gray-600 dark:text-gray-400 mb-4">Alegria em forma de flor, direto de Araruama para você.</p>
            <div class="inline-block bg-amber-100 dark:bg-amber-900 text-amber-800 dark:text-amber-200 px-4 py-2 rounded-full text-sm font-medium mb-4">
                Lembrete: Não trabalhamos com entregas. Retire seu pedido em nossa loja!
            </div>
            <p class="text-sm text-gray-500 dark:text-gray-500">
                &copy; <?= date('Y') ?> JL Flores - Araruama RJ. Todos os direitos reservados.
            </p>
        </div>
    </footer>

    <!-- Theme and Mobile Menu Script -->
    <script>
        // Setup Theme
        const themeToggleDarkIcons = document.querySelectorAll('#theme-toggle-dark-icon, #theme-toggle-dark-icon-mobile');
        const themeToggleLightIcons = document.querySelectorAll('#theme-toggle-light-icon, #theme-toggle-light-icon-mobile');

        // Change the icons inside the button based on previous settings
        if (localStorage.getItem('color-theme') === 'dark' || (!('color-theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            themeToggleLightIcons.forEach(icon => icon.classList.remove('hidden'));
            document.documentElement.classList.add('dark');
        } else {
            themeToggleDarkIcons.forEach(icon => icon.classList.remove('hidden'));
            document.documentElement.classList.remove('dark');
        }

        const themeToggleBtns = document.querySelectorAll('#theme-toggle, #theme-toggle-mobile');

        themeToggleBtns.forEach(btn => {
            btn.addEventListener('click', function() {
                // toggle icons
                themeToggleDarkIcons.forEach(icon => icon.classList.toggle('hidden'));
                themeToggleLightIcons.forEach(icon => icon.classList.toggle('hidden'));

                // if is set in localStorage
                if (localStorage.getItem('color-theme')) {
                    if (localStorage.getItem('color-theme') === 'light') {
                        document.documentElement.classList.add('dark');
                        localStorage.setItem('color-theme', 'dark');
                    } else {
                        document.documentElement.classList.remove('dark');
                        localStorage.setItem('color-theme', 'light');
                    }
                // if NOT set in localStorage
                } else {
                    if (document.documentElement.classList.contains('dark')) {
                        document.documentElement.classList.remove('dark');
                        localStorage.setItem('color-theme', 'light');
                    } else {
                        document.documentElement.classList.add('dark');
                        localStorage.setItem('color-theme', 'dark');
                    }
                }
            });
        });

        // Mobile Menu Toggle
        const mobileMenuBtn = document.getElementById('mobile-menu-btn');
        const mobileMenu = document.getElementById('mobile-menu');

        mobileMenuBtn.addEventListener('click', () => {
            mobileMenu.classList.toggle('hidden');
        });
    </script>
</body>
</html>
