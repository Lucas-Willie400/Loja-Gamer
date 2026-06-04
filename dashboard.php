<?php require 'config.php';
if (!isset($_SESSION['usuario'])) {
    header('Location: login.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <title>Dashboard - Loja de Jogos</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        preto: '#0b0b0f',
                        roxo: '#6c2bd9',
                        roxoEscuro: '#4b1f99',
                    },
                }
            }
        }
    </script>
</head>

<body class="bg-preto text-white min-h-screen">
    <nav class="bg-gray-900 border-b border-roxo px-6 py-4 flex justify-between items-center">
        <h1 class="text-xl font-bold text-roxo">Loja de Jogos</h1>
        <div>
            <span class="mr-4">Olá,
                <?= $_SESSION['usuario'] ?>
            </span>
            <a href="logout.php" class="text-red-400 hover:underline">Sair</a>
        </div>
    </nav>

    <div class="container mx-auto p-8">
        <h2 class="text-3xl font-bold mb-8 text-center">Gerenciamento</h2>
        <div class="grid md:grid-cols-3 gap-8">
            <a href="jogos.php" class="bg-gray-900 border border-roxo rounded-lg p-6 hover:scale-105 transition">
                <h3 class="text-2xl font-bold text-roxo mb-2">Jogos</h3>
                <p>Gerenciar produtos da loja</p>
            </a>
            <a href="categorias.php" class="bg-gray-900 border border-roxo rounded-lg p-6 hover:scale-105 transition">
                <h3 class="text-2xl font-bold text-roxo mb-2">Categorias</h3>
                <p>Gerenciar categorias de jogos</p>
            </a>
            <a href="desenvolvedores.php"
                class="bg-gray-900 border border-roxo rounded-lg p-6 hover:scale-105 transition">
                <h3 class="text-2xl font-bold text-roxo mb-2">Desenvolvedores</h3>
                <p>Gerenciar empresas desenvolvedoras</p>
            </a>
        </div>

        <h2 class="text-3xl font-bold mt-16 mb-8 text-center">Catálogo de Jogos</h2>
        <div class="grid md:grid-cols-3 gap-6">
            <?php
            $stmt = $pdo->query("SELECT j.*, c.nome as categoria, d.nome as desenvolvedor 
                                 FROM jogos j 
                                 JOIN categorias c ON j.categoria_id = c.id 
                                 JOIN desenvolvedores d ON j.desenvolvedor_id = d.id");
            while ($jogo = $stmt->fetch()):
                ?>
                <div class="bg-gray-900 border border-roxo rounded-lg overflow-hidden">
                    <img src="<?= $jogo['imagem'] ?>" alt="<?= $jogo['nome'] ?>" class="w-full h-48 object-cover">
                    <div class="p-4">
                        <h3 class="text-xl font-bold text-roxo">
                            <?= $jogo['nome'] ?>
                        </h3>
                        <p class="text-sm text-gray-400 mb-2">
                            <?= $jogo['categoria'] ?> •
                            <?= $jogo['desenvolvedor'] ?>
                        </p>
                        <p class="text-lg font-bold">R$
                            <?= number_format($jogo['preco'], 2, ',', '.') ?>
                        </p>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    </div>
</body>

</html>