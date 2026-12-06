<?php
    require_once("../includes/conexao.php");
    $cod = '';
    $codQua = "";
    $status = "";
    $msgErro = "";

    if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['codQua'])) {
        $codQua = $_GET['codQua'];

        $sql = "SELECT q.codQua, q.numero, q.capacidade, q.descricao, 
                    q.valorDiaria, q.status 
                FROM quarto q WHERE q.codQua = ?";

        $stmt = $con->prepare($sql);
        $stmt->bind_param("i", $codQua);
        $stmt->execute();

        $resultado = $stmt->get_result();

        if ($resultado->num_rows > 0) {
            $linha = $resultado->fetch_assoc();

            $codQua = $linha['codQua'];
            $status = $linha['status'];

        } else {
            $msgErro = "Quarto não encontrado.";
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
    <title>Alterar Quarto</title>
</head>
<body>
    <script>
        function alterarQuarto() {
            let codQua = document.getElementById("codQua").value;
            let status = document.getElementById("status").value;
            let numero = document.getElementById("numero").value;
            let capacidade = document.getElementById("capacidade").value;
            let descricao = document.getElementById("descricao").value;
            let valorDiaria = document.getElementById("valorDiaria").value;

            if (numero === "" || capacidade === "" || descricao === "" || valorDiaria === "" || status === "") {
                alert("Todos os campos são obrigatórios.");
                return false;
            }

            let xmlhttp = new XMLHttpRequest();

            xmlhttp.onreadystatechange = function() {
                if (this.readyState == 4 && this.status == 200) {
                    document.getElementById("msg").innerHTML = this.responseText;
                }
                else if (this.readyState == 4) {
                    document.getElementById("msg").innerHTML = "Erro ao alterar quarto.";
                }
            };
            console.log("Enviando dados para o servidor...");

            xmlhttp.open("POST", "http://localhost/DAW/exercicios/AV2/admin/quarto/alterarQuartoFinal.php", true);
            xmlhttp.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
            xmlhttp.send(
                "codQua=" + encodeURIComponent(codQua) +
                "&numero=" + encodeURIComponent(numero) +
                "&capacidade=" + encodeURIComponent(capacidade) +
                "&descricao=" + encodeURIComponent(descricao) +
                "&valorDiaria=" + encodeURIComponent(valorDiaria) +
                "&status=" + encodeURIComponent(status)
            );
        }
    </script>

    <?php if ($msgErro != "") { ?>
        <p><?php echo htmlspecialchars($msgErro); ?></p>
    <?php } else { ?>

        <form action="alterarQuartoFinal.php" method="POST">
            Codigo do quarto:
            <input type="number" id="codQua" value="<?php echo $linha['codQua']; ?>" readonly>
            <br>

            Número do quarto:
            <input type="number" id="numero" min="1" value="<?php echo $linha['numero']; ?>" required>
            <br>

            Capacidade:
            <select id="capacidade">
                <option value="4"
                    <?php if ($linha['capacidade'] == 4) echo "selected"; ?>>
                    4 camas - Com banheiro
                </option>

                <option value="8"
                    <?php if ($linha['capacidade'] == 8) echo "selected"; ?>>
                    8 camas - Sem banheiro
                </option>

                <option value="12"
                    <?php if ($linha['capacidade'] == 12) echo "selected"; ?>>
                    12 camas - Com banheiro
                </option>
            </select>
            <br>

            Descrição:
            <input type="text" id="descricao" maxlength="255"
                value="<?php echo htmlspecialchars($linha['descricao']); ?>">
            <br>

            Valor da diária por cama:
            <input type="number" id="valorDiaria" step="0.01" min="0.01"
                value="<?php echo $linha['valorDiaria']; ?>" required>
            <br>

            Status:
            <select id="status">
                <option value="Ativo"
                    <?php if ($linha['status'] == "Ativo") echo "selected"; ?>>
                    Ativo
                </option>

                <option value="Inativo"
                    <?php if ($linha['status'] == "Inativo") echo "selected"; ?>>
                    Inativo
                </option>
            </select>
            <br>
            <input type="button" value="Confirmar alteração"
                   onclick="alterarQuarto()">
        </form>
    <?php } ?>
    <p id="msg"></p>
    <a href="pedeQuarto.html">Voltar para alterar quarto</a>
    <a href="../../index.html">Voltar para tela inicial</a>
</body>
</html>