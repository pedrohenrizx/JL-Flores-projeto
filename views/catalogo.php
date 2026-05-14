<div class="bg-white dark:bg-gray-800 transition-theme py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h1 class="text-3xl font-extrabold text-gray-900 dark:text-white sm:text-4xl">
                Nosso Catálogo
            </h1>
            <p class="mt-4 text-xl text-gray-500 dark:text-gray-400">
                Escolha o arranjo perfeito. Lembre-se: retirada apenas em nossa loja física em Araruama - RJ.
            </p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
            <?php
            global $db;
            $stmt = $db->query("SELECT * FROM produtos ORDER BY id DESC");
            $produtos = $stmt->fetchAll(PDO::FETCH_ASSOC);

            if (empty($produtos)):
            ?>
                <div class="col-span-full text-center py-12">
                    <p class="text-gray-500 dark:text-gray-400">Nenhum produto cadastrado no momento.</p>
                </div>
            <?php else:
                foreach ($produtos as $produto):
            ?>
                <div class="bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-700 rounded-lg shadow-sm overflow-hidden transition-theme hover:shadow-md">
                    <div class="aspect-w-3 aspect-h-2 w-full h-48 overflow-hidden">
                        <img src="<?= htmlspecialchars($produto['imagem']) ?>" alt="<?= htmlspecialchars($produto['nome']) ?>" class="w-full h-full object-cover object-center">
                    </div>
                    <div class="p-6">
                        <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-2"><?= htmlspecialchars($produto['nome']) ?></h3>
                        <p class="text-gray-600 dark:text-gray-400 text-sm mb-4 h-12 overflow-hidden"><?= htmlspecialchars($produto['descricao']) ?></p>
                        <div class="flex items-center justify-between">
                            <span class="text-xl font-extrabold text-primary dark:text-emerald-400">
                                R$ <?= number_format($produto['preco'], 2, ',', '.') ?>
                            </span>
                            <a href="/contato?interesse=<?= urlencode($produto['nome']) ?>" class="inline-flex items-center px-3 py-1.5 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-primary hover:bg-emerald-600 focus:outline-none transition-colors">
                                Tenho Interesse
                            </a>
                        </div>
                    </div>
                </div>
            <?php
                endforeach;
            endif;
            ?>
        </div>
    </div>
</div>
