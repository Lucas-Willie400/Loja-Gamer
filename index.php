<?php require 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuario = $_POST['usuario'];
    $senha = md5($_POST['senha']);

    $stmt = $pdo->prepare("SELECT * FROM usuarios WHERE usuario = ? AND senha = ?");
    $stmt->execute([$usuario, $senha]);
    $user = $stmt->fetch();

    if ($user) {
        $_SESSION['usuario'] = $user['usuario'];
        header('Location: dashboard.php');
        exit;
    } else {
        $erro = "Usuário ou senha inválidos!";
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <title>Login - Loja de Jogos</title>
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

<body class="bg-preto text-white min-h-screen flex items-center justify-center">
    <div class="w-full max-w-md bg-gray-900 p-8 rounded-lg shadow-lg border border-roxo">
        <h2 class="text-3xl font-bold text-center text-roxo mb-6">Loja de Jogos</h2>
        <?php if (isset($erro))
            echo "<p class='text-red-500 text-center mb-4'>$erro</p>"; ?>
        <form method="POST">
            <div class="mb-4">
                <label class="block mb-1">Usuário</label>
                <input type="text" name="usuario"
                    class="w-full p-2 rounded bg-gray-800 border border-roxo focus:outline-none focus:ring-2 focus:ring-roxo"
                    required>
            </div>
            <div class="mb-6">
                <label class="block mb-1">Senha</label>
                <input type="password" name="senha"
                    class="w-full p-2 rounded bg-gray-800 border border-roxo focus:outline-none focus:ring-2 focus:ring-roxo"
                    required>
            </div>
            <button type="submit"
                class="w-full bg-roxo hover:bg-roxoEscuro py-2 rounded font-bold transition">Entrar</button>
        </form>
    </div>
</body>

</html>