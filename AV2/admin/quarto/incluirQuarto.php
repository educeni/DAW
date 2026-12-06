<?php
    require_once("conexao.php");
    
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {

        $numero = $_POST['numero'];
        $capacidade = $_POST['capacidade'];
        $descricao = $_POST['descricao'];
        $valorDiaria = $_POST['valorDiaria'];

        if ($numero <= 0 || $valorDiaria <= 0 ||
            ($capacidade != 4 && $capacidade != 8 && $capacidade != 12)) {

            echo json_encode("Dados inválidos!");
            exit;
        }

        if ($capacidade == 8) {
            $banheiro = "Nao";
        } else {
            $banheiro = "Sim";
        }

        $sql = "INSERT INTO quarto
                (numero, capacidade, banheiro, descricao, valorDiaria)
                VALUES
                ($numero, $capacidade, '$banheiro', '$descricao', $valorDiaria)";

        $resultado = mysqli_query($con, $sql);

        if ($resultado) {
            $resp = "Quarto cadastrado com sucesso!";
        } else {
            $resp = "Erro ao cadastrar quarto!";
        }

        // enviando a resposta em formato JSON
        echo json_encode($resp);

        mysqli_close($con);

        exit;
    }
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Incluir Quarto</title>
</head>
<body>
    <script>
        function IncluirQuarto() {
            let numero = document.getElementById("numero").value;
            let capacidade = document.getElementById("capacidade").value;
            let descricao = document.getElementById("descricao").value;
            let valorDiaria = document.getElementById("valorDiaria").value;

            if (numero === "" || valorDiaria === "" || numero <= 0 || valorDiaria <= 0) {
                die("Preencha os campos corretamente!");
            }

            let xmlhttp = new XMLHttpRequest();

            xmlhttp.onreadystatechange = function() {
                if (this.readyState == 4 && this.status == 200) {
                    // Converte o JSON e exibe a mensagem
                    let resp = JSON.parse(this.responseText);
                    document.getElementById("msg").textContent = resp;

                } else if (this.readyState == 4) {
                    document.getElementById("msg").textContent = "Erro na requisição.";
                }
            };

            // envia os dados para o próprio arquivo
            xmlhttp.open("POST", "http://localhost/DAW/exercicios/AV2/admin/quarto/incluirQuarto.php", true);

            xmlhttp.setRequestHeader("Content-type", "application/x-www-form-urlencoded");

            // envia os valores preenchidos
            xmlhttp.send(
                "numero=" + encodeURIComponent(numero) +
                "&capacidade=" + encodeURIComponent(capacidade) +
                "&descricao=" + encodeURIComponent(descricao) +
                "&valorDiaria=" + encodeURIComponent(valorDiaria)
            );
        }
    </script>
    <main>
        <h2>Incluir Quarto</h2>

        <form action="" method="POST">
            Número do quarto:
            <input type="number" id="numero" required>
            <br>

            Capacidade:
            <select id="capacidade">
                <option value="4">4 camas - Com banheiro</option>
                <option value="8">8 camas - Sem banheiro</option>
                <option value="12">12 camas - Com banheiro</option>
            </select>
            <br>

            Descrição:
            <input type="text" id="descricao" maxlength="255">
            <br>

            Valor da diária por cama:
            <input type="number" id="valorDiaria" required>
            <br>

            <input type="button" value="Incluir Quarto" onclick="IncluirQuarto()">
        </form>

        <p id="msg"></p>

        <a href="index.html">Tela inicial</a>
    </main>
</body>
</html>