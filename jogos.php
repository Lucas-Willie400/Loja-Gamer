<?php require 'config.php';
if (!isset($_SESSION['usuario'])) {
    header('Location: login.php');
    exit;
}

// CRUD
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['cadastrar'])) {
        $stmt = $pdo->prepare("INSERT INTO jogos (nome, descricao, preco, imagem, categoria_id, desenvolvedor_id) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([$_POST['nome'], $_POST['descricao'], $_POST['preco'], $_POST['imagem'], $_POST['categoria_id'], $_POST['desenvolvedor_id']]);
    } elseif (isset($_POST['editar'])) {
        $stmt = $pdo->prepare("UPDATE jogos SET nome=?, descricao=?, preco=?, imagem=?, categoria_id=?, desenvolvedor_id=? WHERE id=?");
        $stmt->execute([$_POST['nome'], $_POST['descricao'], $_POST['preco'], $_POST['imagem'], $_POST['categoria_id'], $_POST['desenvolvedor_id'], $_POST['id']]);
    } elseif (isset($_GET['excluir'])) {
        $stmt = $pdo->prepare("DELETE FROM jogos WHERE id=?");
        $stmt->execute([$_GET['excluir']]);
    }
}

$jogos = $pdo->query("SELECT j.*, c.nome as categoria, d.nome as desenvolvedor FROM jogos j JOIN categorias c ON j.categoria_id = c.id JOIN desenvolvedores d ON j.desenvolvedor_id = d.id")->fetchAll();
$categorias = $pdo->query("SELECT * FROM categorias")->fetchAll();
$desenvolvedores = $pdo->query("SELECT * FROM desenvolvedores")->fetchAll();
?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <title>Gerenciar Jogos</title>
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
        <h1 class="text-xl font-bold text-roxo">Gerenciar Jogos</h1>
        <a href="dashboard.php" class="text-roxo hover:underline">Voltar ao Dashboard</a>
    </nav>

    <div class="container mx-auto p-6">
        <div class="bg-gray-900 p-6 rounded-lg border border-roxo mb-8">
            <h3 class="text-xl font-bold mb-4">Adicionar/Editar Jogo</h3>
            <form method="POST" class="grid md:grid-cols-2 gap-4">
                <input type="hidden" name="id" id="id">
                <div>
                    <label class="block mb-1">Nome</label>
                    <input type="text" name="nome" id="nome" class="w-full p-2 rounded bg-gray-800 border border-roxo"
                        required>
                </div>
                <div>
                    <label class="block mb-1">Preço</label>
                    <input type="number" step="0.01" name="preco" id="preco"
                        class="w-full p-2 rounded bg-gray-800 border border-roxo" required>
                </div>
                <div class="md:col-span-2">
                    <label class="block mb-1">Descrição</label>
                    <textarea name="descricao" id="descricao"
                        class="w-full p-2 rounded bg-gray-800 border border-roxo"></textarea>
                </div>
                <div>
                    <label class="block mb-1">URL da Imagem</label>
                    <input type="text" name="imagem" id="imagem"
                        class="w-full p-2 rounded bg-gray-800 border border-roxo"
                        value="https://cdn.akamai.steamstatic.com/steam/apps/">
                </div>
                <div>
                    <label class="block mb-1">Categoria</label>
                    <select name="categoria_id" id="categoria_id"
                        class="w-full p-2 rounded bg-gray-800 border border-roxo">
                        <?php foreach ($categorias as $c): ?>
                            <option value="<?= $c['id'] ?>">
                                <?= $c['nome'] ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div>
                    <label class="block mb-1">Desenvolvedor</label>
                    <select name="desenvolvedor_id" id="desenvolvedor_id"
                        class="w-full p-2 rounded bg-gray-800 border border-roxo">
                        <?php foreach ($desenvolvedores as $d): ?>
                            <option value="<?= $d['id'] ?>">
                                <?= $d['nome'] ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="md:col-span-2 flex gap-2">
                    <button type="submit" name="cadastrar"
                        class="bg-roxo hover:bg-roxoEscuro px-4 py-2 rounded">Cadastrar</button>
                    <button type="submit" name="editar"
                        class="bg-yellow-600 hover:bg-yellow-700 px-4 py-2 rounded">Salvar Alterações</button>
                </div>
            </form>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full bg-gray-900 border border-roxo rounded-lg overflow-hidden">
                <thead>
                    <tr class="bg-roxoEscuro">
                        <th class="p-3 text-left">Imagem</th>
                        <th class="p-3 text-left">Nome</th>
                        <th class="p-3 text-left">Preço</th>
                        <th class="p-3 text-left">Categoria</th>
                        <th class="p-3 text-left">Desenvolvedor</th>
                        <th class="p-3 text-left">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($jogos as $j): ?>
                        <tr class="border-t border-roxo/30">
                            <td class="p-3"><img src="<?= $j['imagem'] ?>" width="60" class="rounded"></td>
                            <td class="p-3">
                                <?= $j['nome'] ?>
                            </td>
                            <td class="p-3">R$
                                <?= number_format($j['preco'], 2, ',', '.') ?>
                            </td>
                            <td class="p-3">
                                <?= $j['categoria'] ?>
                            </td>
                            <td class="p-3">
                                <?= $j['desenvolvedor'] ?>
                            </td>
                            <td class="p-3">
                                <button onclick="editar(<?= htmlspecialchars(json_encode($j)) ?>)"
                                    class="text-yellow-400 hover:underline mr-2">Editar</button>
                                <a href="?excluir=<?= $j['id'] ?>" class="text-red-400 hover:underline"
                                    onclick="return confirm('Excluir?')">Excluir</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <script>
        function editar(dados) {
            document.getElementById('id').value = dados.id;
            document.getElementById('nome').value = dados.nome;
            document.getElementById('descricao').value = dados.descricao;
            document.getElementById('preco').value = dados.preco;
            document.getElementById('imagem').value = dados.imagem;
            document.getElementById('categoria_id').value = dados.categoria_id;
            document.getElementById('desenvolvedor_id').value = dados.desenvolvedor_id;
        }
    </script>
</body>

</html>