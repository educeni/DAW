<?php
    require_once("../includes/conexao.php");

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $codQua = $_POST['codQua'];

        $sql = "DELETE FROM quarto WHERE codQua = $codQua";
        $resultado = $con->query($sql);

        if ($resultado && $con->affected_rows > 0) {
            $resp = "Quarto excluído com sucesso!";
        } else {
            $resp = "Erro ao excluir quarto ou quarto não encontrado!";
        }

        // Enviando a resposta em formato JSON
        echo json_encode($resp);

        $con->close();
        exit();
    }
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Excluir Quarto</title>
</head>
<body>
    <script>
        function excluirQuarto(){
            let codQua = document.getElementById("codQua").value;

            if(codQua == ""){
                alert("Informe o código do quarto.");
                return false;
            }

            let xmlhttp = new XMLHttpRequest();
            xmlhttp.onreadystatechange = function() {
                if (this.readyState == 4 && this.status == 200) {
                    document.getElementById("msg").innerHTML = JSON.parse(this.responseText);
                }
                else if (this.readyState == 4) {
                    document.getElementById("msg").innerHTML = "Erro ao excluir quarto.";
                }
            };
            xmlhttp.open("POST", "http://localhost/DAW/AV2/admin/quarto/excluirQuarto.php", true);
            xmlhttp.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
            xmlhttp.send("codQua=" + encodeURIComponent(codQua));
        }
    </script>

    <h1>Deseja excluir um quarto?</h1>

    <form action="" method="POST">
        <label for="codQua">Forneça o código do quarto</label>
        <input type="number" id="codQua" name="codQua" required>
        <br>

        <input type="button" value="Confirmar exclusão" onclick="excluirQuarto()">
    </form>

    <p id="msg"></p>
</body>
</html>