<?php
global $db;
$id = $_GET['id'] ?? null;
$produto = null;

if ($id) {
    $stmt = $db->prepare("SELECT * FROM produtos WHERE id = :id");
    $stmt->execute([':id' => $id]);
    $produto = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$produto) {
        die("Produto não encontrado.");
    }
}
$isEditing = $produto !== null;
$title = $isEditing ? "Editar Produto" : "Novo Produto";
$action = $isEditing ? "update" : "create";
?>
<div class="bg-gray-50 dark:bg-gray-900 transition-theme py-12 min-h-screen">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="mb-8 flex items-center justify-between">
            <h1 class="text-3xl font-bold text-gray-900 dark:text-white"><?= $title ?></h1>
            <a href="/admin" class="text-gray-600 dark:text-gray-400 hover:text-primary">&larr; Voltar ao Painel</a>
        </div>

        <div class="bg-white dark:bg-gray-800 shadow sm:rounded-lg border border-gray-200 dark:border-gray-700 p-8">
            <form action="/admin" method="POST" class="space-y-6">
                <input type="hidden" name="action" value="<?= $action ?>">
                <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
                <?php if ($isEditing): ?>
                    <input type="hidden" name="id" value="<?= $produto['id'] ?>">
                <?php endif; ?>

                <div class="grid grid-cols-1 gap-y-6 gap-x-4 sm:grid-cols-2">
                    <div class="sm:col-span-2">
                        <label for="nome" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Nome do Produto</label>
                        <div class="mt-1">
                            <input type="text" name="nome" id="nome" required value="<?= htmlspecialchars($produto['nome'] ?? '') ?>" class="shadow-sm focus:ring-primary focus:border-primary block w-full sm:text-sm border-gray-300 dark:border-gray-600 rounded-md dark:bg-gray-700 dark:text-white px-4 py-2 bg-gray-50 border">
                        </div>
                    </div>

                    <div>
                        <label for="categoria" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Categoria</label>
                        <div class="mt-1">
                            <input type="text" name="categoria" id="categoria" required value="<?= htmlspecialchars($produto['categoria'] ?? '') ?>" class="shadow-sm focus:ring-primary focus:border-primary block w-full sm:text-sm border-gray-300 dark:border-gray-600 rounded-md dark:bg-gray-700 dark:text-white px-4 py-2 bg-gray-50 border">
                        </div>
                    </div>

                    <div>
                        <label for="cor" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Cor das Flores</label>
                        <div class="mt-1">
                            <input type="text" name="cor" id="cor" required value="<?= htmlspecialchars($produto['cor'] ?? '') ?>" class="shadow-sm focus:ring-primary focus:border-primary block w-full sm:text-sm border-gray-300 dark:border-gray-600 rounded-md dark:bg-gray-700 dark:text-white px-4 py-2 bg-gray-50 border">
                        </div>
                    </div>

                    <div>
                        <label for="preco" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Preço (R$)</label>
                        <div class="mt-1">
                            <input type="number" step="0.01" min="0" name="preco" id="preco" required value="<?= htmlspecialchars($produto['preco'] ?? '') ?>" class="shadow-sm focus:ring-primary focus:border-primary block w-full sm:text-sm border-gray-300 dark:border-gray-600 rounded-md dark:bg-gray-700 dark:text-white px-4 py-2 bg-gray-50 border">
                        </div>
                    </div>

                    <div class="sm:col-span-2">
                        <label for="imagem" class="block text-sm font-medium text-gray-700 dark:text-gray-300">URL da Imagem</label>
                        <div class="mt-1">
                            <input type="url" name="imagem" id="imagem" required value="<?= htmlspecialchars($produto['imagem'] ?? '') ?>" class="shadow-sm focus:ring-primary focus:border-primary block w-full sm:text-sm border-gray-300 dark:border-gray-600 rounded-md dark:bg-gray-700 dark:text-white px-4 py-2 bg-gray-50 border">
                        </div>
                        <p class="mt-2 text-sm text-gray-500">Insira um link direto para a imagem (ex: Unsplash).</p>
                    </div>

                    <div class="sm:col-span-2">
                        <label for="descricao" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Descrição</label>
                        <div class="mt-1">
                            <textarea id="descricao" name="descricao" rows="4" required class="shadow-sm focus:ring-primary focus:border-primary block w-full sm:text-sm border-gray-300 dark:border-gray-600 rounded-md dark:bg-gray-700 dark:text-white px-4 py-2 bg-gray-50 border"><?= htmlspecialchars($produto['descricao'] ?? '') ?></textarea>
                        </div>
                    </div>
                </div>

                <div class="pt-5 border-t border-gray-200 dark:border-gray-700 flex justify-end gap-3">
                    <a href="/admin" class="bg-white dark:bg-gray-700 py-2 px-4 border border-gray-300 dark:border-gray-600 rounded-md shadow-sm text-sm font-medium text-gray-700 dark:text-gray-200 hover:bg-gray-50 dark:hover:bg-gray-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary">
                        Cancelar
                    </a>
                    <button type="submit" class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-primary hover:bg-emerald-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary">
                        Salvar Produto
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
