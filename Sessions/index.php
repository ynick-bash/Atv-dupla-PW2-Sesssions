<?php
session_start();

if (isset($_SESSION['usuario'])) {
    header("Location: Home.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $usuario = trim($_POST["usuario"]);
    $senha = trim($_POST["senha"]);

    $arquivo = "usuarios.json";

    if (file_exists($arquivo)) {

        $usuarios = json_decode(
            file_get_contents($arquivo),
            true
        );

        if (!$usuarios) {
            $usuarios = [];
        }

        foreach ($usuarios as $user) {

            if (
                $user["usuario"] === $usuario &&
                $user["senha"] === $senha
            ) {

                $_SESSION["usuario"] = $usuario;
                $_SESSION["preferencia"] = $user["preferencia"];
                $_SESSION["area"] = $user["area"];
                $_SESSION["inicio"] = time();

                header("Location: Home.php");
                exit();
            }
        }
    }

    $erro = "Usuário ou senha inválidos!";
}
?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Portal Acadêmico Dev</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="Style.css">

</head>

<body>

    <div class="container">
        <div class="row justify-content-center align-items-center min-vh-100">
            <div class="col-md-6 col-lg-5">
                <div class="card shadow-lg">
                    <div class="card-header text-center">

                        <h2> Portal Acadêmico Dev</h2>

                        <p class="mb-0"> Sua plataforma de estudos em programação </p>

                    </div>

                    <div class="card-body">
                        <form method="POST">
                            <div class="mb-3">
                                <label class="form-label"> Usuário </label>
                                <input type="text" name="usuario" class="form-control" placeholder="Digite seu usuário" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label"> Senha </label>
                                <input type="password" name="senha" class="form-control" placeholder="Digite sua senha" required>
                            </div>

                            <button type="submit" class="btn btn-primary w-100"> Entrar </button>
                        </form>

                        <?php

                        if (isset($erro)) {
                            echo "<div class='alert alert-danger mt-3'>$erro</div>";
                        }

                        ?>

                        <hr>
                        <a href="Cadastro.php" class="btn btn-success w-100"> Criar Conta </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>

</html>