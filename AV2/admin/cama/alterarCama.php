<?php
    require_once("../includes/conexao.php");
    $cod = '';
    $codQua = "";
    $status = "";
    $msgErro = "";

    if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['cod'])) {
        $cod = $_GET['cod'];

        $sql = "SELECT c.codQua, c.status FROM cama c WHERE c.cod = ?";
        $stmt = $con->prepare($sql);
        $stmt->bind_param("i", $cod);
        $stmt->execute();

        $resultado = $stmt->get_result();

        if ($resultado->num_rows > 0) {
            $linha = $resultado->fetch_assoc();

            $codQua = $linha['codQua'];
            $status = $linha['status'];

        } else {
            $msgErro = "Cama não encontrada.";
        }

        $stmt->close();
        $con->close();
    }
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Alterar Cama</title>
</head>
<body>
    <script>
        function alterarCama() {
            let cod = document.getElementsByName("cod")[0].value;
            let codQua = document.getElementsByName("codQua").value;
            let status = document.getElementsByName("status").value;

            if (cod === ""){
                alert("Todos os campos são obrigatórios.");
                return false;
            }

            let xmlhttp = new XMLHttpRequest();

            xmlhttp.onreadystatechange = function() {
                if (this.readyState == 4 && this.status == 200) {
                    document.getElementById("msg").innerHTML = this.responseText;
                }
                else if (this.readyState == 4) {
                    document.getElementById("msg").innerHTML = "Erro ao alterar pergunta.";
                }
            };
            console.log("Enviando dados para o servidor...");

            xmlhttp.open("POST", "http://localhost/DAW/exercicios/AV2/admin/cama/alterarCamaFinal.php", true);
            xmlhttp.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
            xmlhttp.send("cod=" + encodeURIComponent(cod) + "&codQua=" + encodeURIComponent(codQua) + "&status=" + encodeURIComponent(status));
        }
    </script>

    <?php if ($msgErro != "") { ?>
        <p><?php echo htmlspecialchars($msgErro); ?></p>
    <?php } else { ?>

        <form action="alterarCamaFinal.php" method="POST">
            <input type="hidden" name="cod" id="cod"
                   value="<?php echo htmlspecialchars($cod); ?>">
            <br><br>

            Codigo do quarto:
            <input type="number" id="codQua" name="codQua"
                   value="<?php echo htmlspecialchars($codQua); ?>">
            <br><br>

            Status:
            <input type="number" id="status" name="status"
                   value="<?php echo htmlspecialchars($status); ?>">
            <br><br>

            <input type="button" value="Confirmar alteração"
                   onclick="alterarCama()">
        </form>
    <?php } ?>
    <p id="msg"></p>
    <a href="pedeCama.html">Voltar para alterar Pergunta</a>
    <a href="../../index.html">Voltar para tela inicial</a>
</body>
</html>