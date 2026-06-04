<?php require 'config.php';
if (!isset($_SESSION['usuario'])) {
    header('Location: login.php');
    exit;
}

// CRUD
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['cadastrar'])) {
        $stmt = $pdo->prepare("INSERT INTO categorias (nome, descricao) VALUES (?, ?)");
        $stmt->execute([$_POST['nome'], $_POST['descricao']]);
    } elseif (isset($_POST['editar'])) {
        $stmt = $pdo->prepare("UPDATE categorias SET nome=?, descricao=? WHERE id=?");
        $stmt->execute([$_POST['nome'], $_POST['descricao'], $_POST['id']]);
    } elseif (isset($_GET['excluir'])) {
        $stmt = $pdo->prepare("DELETE FROM categorias WHERE id=?");
        $stmt->execute([$_GET['excluir']]);
    }
}

$categorias = $pdo->query("SELECT * FROM categorias")->fetchAll();
?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <title>Gerenciar Categorias</title>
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
        <h1 class="text-xl font-bold text-roxo">Gerenciar Categorias</h1>
        <a href="dashboard.php" class="text-roxo hover:underline">Voltar ao Dashboard</a>
    </nav>

    <div class="container mx-auto p-6">
        <div class="bg-gray-900 p-6 rounded-lg border border-roxo mb-8">
            <h3 class="text-xl font-bold mb-4">Adicionar/Editar Categoria</h3>
            <form method="POST" class="grid md:grid-cols-1 gap-4">
                <input type="hidden" name="id" id="id">
                <div>
                    <label class="block mb-1">Nome da Categoria</label>
                    <input type="text" name="nome" id="nome" class="w-full p-2 rounded bg-gray-800 border border-roxo"
                        required>
                </div>
                <div>
                    <label class="block mb-1">Descrição</label>
                    <textarea name="descricao" id="descricao" class="w-full p-2 rounded bg-gray-800 border border-roxo"
                        rows="3"></textarea>
                </div>
                <div class="flex gap-2">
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
                        <th class="p-3 text-left">ID</th>
                        <th class="p-3 text-left">Nome</th>
                        <th class="p-3 text-left">Descrição</th>
                        <th class="p-3 text-left">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($categorias as $c): ?>
                        <tr class="border-t border-roxo/30">
                            <td class="p-3">
                                <?= $c['id'] ?>
                            </td>
                            <td class="p-3">
                                <?= $c['nome'] ?>
                            </td>
                            <td class="p-3">
                                <?= $c['descricao'] ?>
                            </td>
                            <td class="p-3">
                                <button onclick="editar(<?= htmlspecialchars(json_encode($c)) ?>)"
                                    class="text-yellow-400 hover:underline mr-2">Editar</button>
                                <a href="?excluir=<?= $c['id'] ?>" class="text-red-400 hover:underline"
                                    onclick="return confirm('Tem certeza que deseja excluir?')">Excluir</a>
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
        }
    </script>
</body>

</html>