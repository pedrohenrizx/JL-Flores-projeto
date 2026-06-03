<?php
$dbFile = __DIR__ . '/database.sqlite';
$db = new PDO("sqlite:$dbFile");

$db->exec("CREATE TABLE IF NOT EXISTS produtos (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nome TEXT NOT NULL,
    descricao TEXT,
    preco REAL NOT NULL,
    imagem TEXT,
    categoria TEXT,
    cor TEXT
)");

$db->exec("CREATE TABLE IF NOT EXISTS mensagens_contato (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nome TEXT NOT NULL,
    email TEXT NOT NULL,
    mensagem TEXT NOT NULL,
    data_envio DATETIME DEFAULT CURRENT_TIMESTAMP
)");

// Insert some sample data if the table is empty
$stmt = $db->query("SELECT COUNT(*) FROM produtos");
$count = $stmt->fetchColumn();

if ($count == 0) {
    $db->exec("INSERT INTO produtos (nome, descricao, preco, imagem, categoria, cor) VALUES
        ('Buquê de Rosas Vermelhas', 'Clássico buquê com 12 rosas vermelhas, perfeito para demonstrar seu amor.', 120.00, 'https://images.unsplash.com/photo-1563241527-2004ab3ba4aa?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=60', 'Buquês', 'Vermelho'),
        ('Orquídea Phalaenopsis', 'Linda orquídea em vaso, elegante e duradoura. Excelente para presentear.', 85.00, 'https://images.unsplash.com/photo-1598466601429-cc523c9a6231?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=60', 'Plantas', 'Branco'),
        ('Arranjo de Girassóis', 'Arranjo alegre e vibrante com girassóis frescos.', 95.00, 'https://images.unsplash.com/photo-1559816053-157297e682e3?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=60', 'Arranjos', 'Amarelo'),
        ('Suculentas Variadas', 'Conjunto de pequenas suculentas em vasinhos decorativos.', 45.00, 'https://images.unsplash.com/photo-1459156212016-c812468e2115?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=60', 'Plantas', 'Verde')
    ");
} else {
    // Check if categoria column exists, if not, add it (basic migration)
    try {
        $db->exec("ALTER TABLE produtos ADD COLUMN categoria TEXT");
        $db->exec("UPDATE produtos SET categoria = 'Buquês' WHERE nome LIKE '%Buquê%'");
        $db->exec("UPDATE produtos SET categoria = 'Plantas' WHERE nome LIKE '%Orquídea%' OR nome LIKE '%Suculenta%'");
        $db->exec("UPDATE produtos SET categoria = 'Arranjos' WHERE nome LIKE '%Arranjo%'");
    } catch(PDOException $e) {
        // Column likely already exists
    }

    // Check if cor column exists, if not, add it (basic migration)
    try {
        $db->exec("ALTER TABLE produtos ADD COLUMN cor TEXT");
        $db->exec("UPDATE produtos SET cor = 'Vermelho' WHERE nome LIKE '%Rosa%'");
        $db->exec("UPDATE produtos SET cor = 'Amarelo' WHERE nome LIKE '%Girassol%'");
        $db->exec("UPDATE produtos SET cor = 'Verde' WHERE nome LIKE '%Suculenta%'");
        $db->exec("UPDATE produtos SET cor = 'Branco' WHERE cor IS NULL");
    } catch(PDOException $e) {
        // Column likely already exists
    }
}

echo "Database initialized successfully.\n";
