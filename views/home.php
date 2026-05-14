<div class="relative bg-white dark:bg-gray-800 overflow-hidden transition-theme">
    <div class="max-w-7xl mx-auto">
        <div class="relative z-10 pb-8 bg-white dark:bg-gray-800 sm:pb-16 md:pb-20 lg:max-w-2xl lg:w-full lg:pb-28 xl:pb-32 transition-theme">
            <main class="mt-10 mx-auto max-w-7xl px-4 sm:mt-12 sm:px-6 md:mt-16 lg:mt-20 lg:px-8 xl:mt-28">
                <div class="sm:text-center lg:text-left">
                    <h1 class="text-4xl tracking-tight font-extrabold text-gray-900 dark:text-white sm:text-5xl md:text-6xl">
                        <span class="block xl:inline">Sua floricultura em</span>
                        <span class="block text-primary dark:text-emerald-400 xl:inline">Araruama, RJ</span>
                    </h1>
                    <p class="mt-3 text-base text-gray-500 dark:text-gray-300 sm:mt-5 sm:text-lg sm:max-w-xl sm:mx-auto md:mt-5 md:text-xl lg:mx-0">
                        Bem-vindo à JL Flores. Oferecemos os mais belos arranjos e flores frescas para alegrar o seu dia ou presentear quem você ama. Venha nos visitar!
                    </p>
                    <div class="mt-5 sm:mt-8 sm:flex sm:justify-center lg:justify-start">
                        <div class="rounded-md shadow">
                            <a href="/catalogo" class="w-full flex items-center justify-center px-8 py-3 border border-transparent text-base font-medium rounded-md text-white bg-primary hover:bg-emerald-600 md:py-4 md:text-lg md:px-10 transition-colors">
                                Ver Catálogo
                            </a>
                        </div>
                        <div class="mt-3 sm:mt-0 sm:ml-3">
                            <a href="/sobre" class="w-full flex items-center justify-center px-8 py-3 border border-transparent text-base font-medium rounded-md text-primary bg-emerald-100 hover:bg-emerald-200 dark:bg-emerald-900 dark:text-emerald-200 dark:hover:bg-emerald-800 md:py-4 md:text-lg md:px-10 transition-colors">
                                Conheça a Loja
                            </a>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>
    <div class="lg:absolute lg:inset-y-0 lg:right-0 lg:w-1/2">
        <img class="h-56 w-full object-cover sm:h-72 md:h-96 lg:w-full lg:h-full" src="https://images.unsplash.com/photo-1561181286-d3fee7d55ef6?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80" alt="Flores na loja">
    </div>
</div>

<div class="bg-gray-100 dark:bg-gray-900 py-12 transition-theme">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="lg:text-center">
            <h2 class="text-base text-primary dark:text-emerald-400 font-semibold tracking-wide uppercase">Destaques</h2>
            <p class="mt-2 text-3xl leading-8 font-extrabold tracking-tight text-gray-900 dark:text-white sm:text-4xl">
                Nossos Favoritos
            </p>
            <p class="mt-4 max-w-2xl text-xl text-gray-500 dark:text-gray-400 lg:mx-auto">
                Confira algumas das nossas opções mais procuradas.
            </p>
        </div>

        <div class="mt-10">
            <dl class="space-y-10 md:space-y-0 md:grid md:grid-cols-2 md:gap-x-8 md:gap-y-10">
                <?php
                // Fetch two random products for highlights
                global $db;
                $stmt = $db->query("SELECT * FROM produtos ORDER BY RANDOM() LIMIT 2");
                $destaques = $stmt->fetchAll(PDO::FETCH_ASSOC);

                foreach ($destaques as $produto):
                ?>
                <div class="relative bg-white dark:bg-gray-800 p-6 rounded-lg shadow-sm border border-gray-200 dark:border-gray-700 transition-theme flex flex-col sm:flex-row gap-4 items-center">
                    <img src="<?= htmlspecialchars($produto['imagem']) ?>" alt="<?= htmlspecialchars($produto['nome']) ?>" class="w-32 h-32 object-cover rounded-md shadow-sm">
                    <div>
                        <dt>
                            <p class="text-lg leading-6 font-medium text-gray-900 dark:text-white"><?= htmlspecialchars($produto['nome']) ?></p>
                        </dt>
                        <dd class="mt-2 text-base text-gray-500 dark:text-gray-400">
                            R$ <?= number_format($produto['preco'], 2, ',', '.') ?>
                        </dd>
                    </div>
                </div>
                <?php endforeach; ?>
            </dl>
        </div>
    </div>
</div>
