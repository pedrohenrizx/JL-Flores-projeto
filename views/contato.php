<?php
$mensagem_status = '';
$interesse_previo = $_GET['interesse'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = $_POST['nome'] ?? '';
    $email = $_POST['email'] ?? '';
    $mensagem = $_POST['mensagem'] ?? '';

    if (!empty($nome) && !empty($email) && !empty($mensagem)) {
        global $db;
        $stmt = $db->prepare("INSERT INTO mensagens_contato (nome, email, mensagem) VALUES (:nome, :email, :mensagem)");
        $stmt->bindParam(':nome', $nome);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':mensagem', $mensagem);

        if ($stmt->execute()) {
            $mensagem_status = 'success';
        } else {
            $mensagem_status = 'error';
        }
    } else {
        $mensagem_status = 'empty';
    }
}
?>

<div class="bg-gray-50 dark:bg-gray-900 transition-theme py-16">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-10">
            <h1 class="text-3xl font-extrabold text-gray-900 dark:text-white sm:text-4xl">
                Fale Conosco
            </h1>
            <p class="mt-4 text-lg text-gray-500 dark:text-gray-400">
                Tem alguma dúvida ou deseja reservar um arranjo para retirada? Envie-nos uma mensagem.
            </p>
        </div>

        <div class="bg-white dark:bg-gray-800 shadow rounded-lg p-8 transition-theme border border-gray-200 dark:border-gray-700">
            <?php if ($mensagem_status === 'success'): ?>
                <div class="mb-6 p-4 rounded-md bg-green-50 dark:bg-green-900 border border-green-200 dark:border-green-800">
                    <p class="text-green-800 dark:text-green-200 font-medium text-center">Mensagem enviada com sucesso! Responderemos em breve.</p>
                </div>
            <?php elseif ($mensagem_status === 'error'): ?>
                <div class="mb-6 p-4 rounded-md bg-red-50 dark:bg-red-900 border border-red-200 dark:border-red-800">
                    <p class="text-red-800 dark:text-red-200 font-medium text-center">Ocorreu um erro ao enviar a mensagem. Tente novamente.</p>
                </div>
            <?php elseif ($mensagem_status === 'empty'): ?>
                <div class="mb-6 p-4 rounded-md bg-yellow-50 dark:bg-yellow-900 border border-yellow-200 dark:border-yellow-800">
                    <p class="text-yellow-800 dark:text-yellow-200 font-medium text-center">Por favor, preencha todos os campos.</p>
                </div>
            <?php endif; ?>

            <form action="/contato" method="POST" class="space-y-6">
                <div>
                    <label for="nome" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Nome</label>
                    <div class="mt-1">
                        <input type="text" name="nome" id="nome" required class="shadow-sm focus:ring-primary focus:border-primary block w-full sm:text-sm border-gray-300 dark:border-gray-600 rounded-md dark:bg-gray-700 dark:text-white px-4 py-2 bg-gray-50 border">
                    </div>
                </div>

                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Email</label>
                    <div class="mt-1">
                        <input type="email" name="email" id="email" required class="shadow-sm focus:ring-primary focus:border-primary block w-full sm:text-sm border-gray-300 dark:border-gray-600 rounded-md dark:bg-gray-700 dark:text-white px-4 py-2 bg-gray-50 border">
                    </div>
                </div>

                <div>
                    <label for="mensagem" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Mensagem</label>
                    <div class="mt-1">
                        <textarea id="mensagem" name="mensagem" rows="4" required class="shadow-sm focus:ring-primary focus:border-primary block w-full sm:text-sm border-gray-300 dark:border-gray-600 rounded-md dark:bg-gray-700 dark:text-white px-4 py-2 bg-gray-50 border"><?php if($interesse_previo) echo "Olá, tenho interesse no produto: " . htmlspecialchars($interesse_previo) . ". Gostaria de saber mais."; ?></textarea>
                    </div>
                </div>

                <div>
                    <button type="submit" class="w-full flex justify-center py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-primary hover:bg-emerald-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary transition-colors">
                        Enviar Mensagem
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
