<?php
session_start();

if (
    isset($_SESSION['inicio']) &&
    (time() - $_SESSION['inicio']) > 180
) {

    session_unset();
    session_destroy();

    header("Location: Logout.php");
    exit();
}

if (!isset($_SESSION['usuario'])) {

    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>

    <meta charset="UTF-8">
    <title>Portal Acadêmico Dev</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="Style.css">

</head>

<body>
    <div class="container">
        <div class="card shadow">
            <div class="card-header">

                <h2>Portal Acadêmico Dev</h2>

            </div>

            <div class="card-body">
                <h4>
                    Bem-vindo, <?php echo $_SESSION['usuario']; ?>
                </h4>

                <p>
                    Área de Interesse:
                    <strong> <?php echo $_SESSION['area']; ?> </strong>
                </p>

                <p>
                    Método de Estudo:
                    <strong> <?php echo $_SESSION['preferencia']; ?> </strong>
                </p>

                <hr>

                <p>
                    Sua sessão expira em:
                </p>

                <h1 id="contador" class="text-danger">
                    03:00
                </h1>

                <hr>

                <h3>Central de Estudos</h3>

                <div class="card p-3 mt-3">

                    <h5>Livros Recomendados</h5>

                    <ul>

                        <li>Entendendo Algoritmos</li>
                        <li>Clean Code</li>
                        <li>Head First Java</li>
                        <li>PHP e MySQL</li>

                    </ul>

                </div>

                <div class="card p-3 mt-3">

                    <h5>Professores Recomendados</h5>

                    <ul>

                        <li>Gustavo Guanabara</li>
                        <li>André Iacono</li>
                        <li>Fábio Akita</li>

                    </ul>

                </div>

                <div class="card p-3 mt-3">

                    <h5>Cursos Recomendados</h5>

                    <ul>

                        <li>HTML e CSS</li>
                        <li>PHP Moderno</li>
                        <li>JavaScript</li>
                        <li>Banco de Dados MySQL</li>

                    </ul>

                </div>

                <hr>

                <h3>Faculdades Recomendadas</h3>

                <div class="row">
                    <div class="col-md-3">
                        <div class="card faculdade-card mt-3">
                            <h5>FIAP</h5>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card faculdade-card mt-3">
                            <h5>FATEC</h5>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card faculdade-card mt-3">
                            <h5>USP</h5>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card faculdade-card mt-3">
                            <h5>PUC Minas</h5>
                        </div>
                    </div>
                </div>

                <hr>

                <a
                    href="Logout.php"
                    class="btn btn-danger">

                    Encerrar Sessão

                </a>
            </div>
        </div>
    </div>

    <script>
        let tempo = 180;

        const contador = document.getElementById("contador");

        const intervalo = setInterval(() => {
            let minutos = Math.floor(tempo / 60);
            let segundos = tempo % 60;

            contador.innerText = `${String(minutos).padStart(2,'0')}:${String(segundos).padStart(2,'0')}`;

            tempo--;

            if (tempo < 0) {

                clearInterval(intervalo);

                alert("Sessão expirada.");

                window.location.href =
                    "Logout.php";

            }

        }, 1000);
    </script>

</body>

</html>