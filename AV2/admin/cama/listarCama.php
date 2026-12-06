<?php
    require_once("../includes/conexao.php");
    if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['cod'])) {

        $cod = trim($_GET['cod']);

        if (($cod <= 0) || $cod == "") {
            echo "<p>codigo da cama inválido!</p>";
            exit();
        }

        $sql = "SELECT c.cod, c.codQua, c.status
                    FROM cama c
                    WHERE cod = $cod";

        $stmt = $con->prepare($sql);
        $stmt->bind_param("i", $cod);
        $stmt->execute();

        $resultado = $stmt->get_result();

        if ($resultado->num_rows > 0) {

            $dados = $resultado->fetch_assoc();

            echo "codigo da cama: " . htmlspecialchars($dados['cod']) . "<br>";
            echo "status da cama: " . htmlspecialchars($dados['status']) . "<br>";
            echo "codigo do quarto: " . htmlspecialchars($dados['codQua']) . "<br>";
            echo "<p>cama encontrada!</p>";

        } else {
            echo "<p>cama não encontrada!</p>";
        }

        $stmt->close();
        $con->close();
        exit();
    }
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Listar cama</title>
</head>
<body>
    <script>
        function listarPergunta(){
            let cod = document.getElementById("cod").value;

            if (cod === ""){
                alert("Todos os campos são obrigatórios.");
                return false;
            }

            let xmlhttp = new XMLHttpRequest();

            xmlhttp.onreadystatechange = function() {
                if(this.readyState == 4 && this.status == 200){
                    document.getElementById("msg").innerHTML = this.responseText;
                }
                else if(this.readyState == 4){
                    console.log("Requisição falhou.");
                }
            };

            console.log("Enviando dados para o servidor...");
            xmlhttp.open("GET", "http://localhost/DAW/AV2/admin/cama/listarCama.php" +
                        "?cod=" + encodeURIComponent(cod), true);
            xmlhttp.send();
        }
    </script>

    <h1>Deseja listar uma cama?</h1>

    <form action="" method="GET">
        <label for="cod">Forneça o código da cama:</label>
        <input type="number" name="cod" id="cod" required>

        <input type="button" value="Confirmar" onclick="listarCama()">
    </form>
    <br><br>
    <p id="msg"></p>
    <a href="../../index.html">Voltar para tela inicial</a>
</body>
</html>