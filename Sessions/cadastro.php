<?php

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $usuario = $_POST["usuario"];
    $senha = $_POST["senha"];
    $preferencia = $_POST["preferencia"];
    $area = $_POST["area"];

    $arquivo = "usuarios.json";

    $usuarios = [];

    if (file_exists($arquivo)) {

        $usuarios = json_decode(
            file_get_contents($arquivo),
            true
        );

        if (!$usuarios) {
            $usuarios = [];
        }
    }

    $usuarios[] = [
        "usuario" => $usuario,
        "senha" => $senha,
        "preferencia" => $preferencia,
        "area" => $area
    ];

    file_put_contents(
        $arquivo,
        json_encode($usuarios, JSON_PRETTY_PRINT)
    );

    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <title>Cadastro</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="Style.css">
</head>

<body>

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow">
                    <div class="card-header">

                        <h2> Criar Conta</h2>

                    </div>

                    <div class="card-body">

                        <form method="POST">
                            <div class="mb-3">

                                <label class="form-label"> Usuário </label>
                                <input type="text" name="usuario" class="form-control" required>

                            </div>

                            <div class="mb-3">

                                <label class="form-label"> Senha </label>
                                <input type="password" name="senha" class="form-control" required>

                            </div>

                            <div class="mb-3">

                                <label class="form-label"> Método de estudo preferido </label>

                                <select name="preferencia" class="form-select" required>
                                    <option value=""> Escolha... </option>
                                    <option value="videos"> Vídeos </option>
                                    <option value="livros"> Livros </option>
                                    <option value="professores"> Professores </option>
                                </select>

                            </div>

                            <div class="mb-3">

                                <label class="form-label"> Área de interesse </label>

                                <select name="area" class="form-select" required>
                                    <option value=""> Escolha...</option>
                                    <option value="web"> Desenvolvimento Web</option>
                                    <option value="frontend"> Front-End </option>
                                    <option value="backend"> Back-End </option>
                                    <option value="bancodedados"> Banco de Dados </option>
                                    <option value="ciberseguranca"> Cibersegurança </option>
                                </select>

                            </div>

                            <button class="btn btn-success w-100"> Cadastrar </button>
                        </form>
                        <hr>

                        <a href="index.php" class="btn btn-primary w-100"> Já tenho conta </a>

                    </div>

                </div>

            </div>

        </div>

    </div>

</body>

</html>