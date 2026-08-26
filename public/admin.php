<?php
include "../infra/conexao.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nome = $_POST['nome'] ?? '';
    $email = $_POST['email'] ?? '';
    
    if (!empty($email) && !empty($nome)) {
        $stmt = $conexao->prepare("SELECT id, nome, email FROM usuarios WHERE email = ? AND nome = ?");
        $stmt->bind_param("ss", $email, $nome);
        $stmt->execute();

        $resultado = $stmt->get_result();

        if ($usuarios = $resultado->fetch_assoc()) {      
            session_regenerate_id(true);

            $_SESSION['usuarios_id'] = $usuarios['id'];
            $_SESSION['usuarios_nome'] = $usuarios['nome'];
            $_SESSION['logado'] = true;

            if($_SESSION['usuarios_id'] === 1) {
                header('Location: public/admin.php');
            } else {
                header('Location: public/usuario.php');
            }

            exit;
        } else {
            $erro = "Nome ou E-mail incorretos!";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin</title>
    <link rel="stylesheet" href="style/styles.css">
</head>

<body>
    <main>
        <?php if (!empty($erro)): ?>
        <p> <?php echo $erro; ?></p>
        <?php endif; ?>

        <h2>Cadastro de Animais</h2>

        <form action="cadastrar_pet.php" method="POST">
            <label for="nome">Nome:</label>
            <input required type="text" name="nome" id="nome">
            <br><br>
            
            <label for="animal">Animal:</label>
            <input required type="animal" name="animal" id="animal">
            <br><br>

            <label for="raca">Raça:</label>
            <input required type="raca" name="raca" id="raca">
            <br><br>
            
            <label for="idade">Idade:</label>
            <input required type="idade" name="idade" id="idade">
            <br><br>

            <label for="dono">Dono:</label>
            <select name="dono" id="">
                <?php
                    $sql_usuarios = "SELECT id, nome FROM usuarios ORDER BY nome ASC";
                    $result_usuarios = $conexao->query($sql_usuarios);

                    if ($result_usuarios && $result_usuarios->num_rows > 0) {
                        while ($usuario = $result_usuarios->fetch_assoc()) {
                            if ($usuario['id'] != 1) {
                            echo "<option value='" . $usuario['id'] . "'>" . htmlspecialchars($usuario['nome']) . "</option>";
                            }

                        }
                    }
                ?>
            </select>
            <br><br>
            
            <button type="submit">Login</button>
        </form>

        <h2>Cadastro de Usuários</h2>

        <form action="cadastrar_usuario.php" method="POST">
            <label for="nome">Nome:</label>
            <input required type="text" name="nome" id="nome">
            <br><br>
            
            <label for="email">Email:</label>
            <input required type="email" name="email" id="email">
            <br><br>
            
            <button type="submit">Login</button>
        </form>
    </main>
    </main>
</body>
</html>