<?php

$host = 'localhost';
$user = 'root';
$password = 'root';
$database = 'crud_aula';

$conn = new mysqli($host, $user, $password, $database);

if ($conn->connect_error) {
    die("Erro na conexão: " . $conn->connect_error); 
}

$usuarioEditar = null;

// CADASTRAR
if (isset($_POST['cadastrar'])) {
    $nome = $_POST['nome'];
    $email = $_POST['email'];

    $sql = "INSERT INTO usuarios (nome, email) VALUES (?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $nome, $email);
    $stmt->execute();

    header("Location: index.php");
    exit();
}

// EXCLUIR
if (isset($_GET['excluir'])) {
    $id = $_GET['excluir'];

    $sql = "DELETE FROM usuarios WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();

    header("Location: index.php");
    exit();
}

// CARREGAR DADOS PARA EDITAR
if (isset($_GET['editar'])) {
    $id = $_GET['editar'];

    $sql = "SELECT id, nome, email FROM usuarios WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $usuarioEditar = $stmt->get_result()->fetch_assoc();
}

// EDITAR (SALVAR ALTERAÇÕES)
if (isset($_POST['editar'])) {
    $id = $_POST['id'];
    $nome = $_POST['nome'];
    $email = $_POST['email'];

    $sql = "UPDATE usuarios SET nome = ?, email = ? WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssi", $nome, $email, $id); 
    $stmt->execute();

    header("Location: index.php");
    exit();
}
    
// BUSCAR USUÁRIOS
$sql = "SELECT id, nome, email FROM usuarios ORDER BY id DESC";
$resultado = $conn->query($sql);

?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>CRUD de Usuários</title>
</head>

<body>

    <h1>Cadastro de Usuários</h1>

    <?php if ($usuarioEditar): ?>

        <h2>Editar Usuário</h2>

        <form method="POST">

            <input type="hidden" name="id" value="<?= $usuarioEditar['id'] ?>">

            <label>Nome:</label>
            <input
                type="text"
                name="nome"
                value="<?= htmlspecialchars($usuarioEditar['nome'], ENT_QUOTES, 'UTF-8') ?>"
                required
            >

            <br><br>

            <label>E-mail:</label>
            <input
                type="email"
                name="email"
                value="<?= htmlspecialchars($usuarioEditar['email'], ENT_QUOTES, 'UTF-8') ?>"
                required
            >

            <br><br>

            <button type="submit" name="editar">
                Salvar Alterações
            </button>

            <a href="index.php">Cancelar</a>

        </form>

    <?php else: ?>

        <form method="POST">

            <label>Nome:</label>
            <input type="text" name="nome" required>

            <br><br>

            <label>E-mail:</label>
            <input type="email" name="email" required>

            <br><br>

            <button type="submit" name="cadastrar">
                Cadastrar
            </button>

        </form>

    <?php endif; ?>


    <h2>Usuários cadastrados</h2>

    <table border="1">

        <tr>
            <th>ID</th>
            <th>Nome</th>
            <th>E-mail</th>
            <th>Ações</th>
        </tr>

        <?php while ($usuario = $resultado->fetch_assoc()) { ?>

            <tr>

                <td>
                    <?= $usuario['id'] ?>
                </td>

                <td>
                    <?= htmlspecialchars($usuario['nome'], ENT_QUOTES, 'UTF-8') ?>
                </td>

                <td>
                    <?= htmlspecialchars($usuario['email'], ENT_QUOTES, 'UTF-8') ?>
                </td>

                <td>

                    <a href="index.php?editar=<?= $usuario['id'] ?>">
                        Editar
                    </a>

                    |

                    <a
                        href="index.php?excluir=<?= $usuario['id'] ?>"
                        onclick="return confirm('Tem certeza que deseja excluir este usuário?')"
                    >
                        Excluir
                    </a>

                </td>

            </tr>

        <?php } ?>

    </table>

</body>

</html>