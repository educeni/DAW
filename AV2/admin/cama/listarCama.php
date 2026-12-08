<?php
    require_once("../includes/conexao.php");

    if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['cod'])) {
        $cod = trim($_GET['cod']);

        if ($cod <= 0) {
            echo "<p>codigo da cama inválido!</p>";
            exit();
        }

        $sql = "SELECT c.cod, c.codQua, c.status
                FROM cama c
                WHERE c.cod = $cod";

        $resultado = $con->query($sql);

        if ($resultado && $resultado->num_rows > 0) {
            $dados = $resultado->fetch_assoc();

            echo "codigo da cama: " . htmlspecialchars($dados['cod']) . "<br>";
            echo "status da cama: " . htmlspecialchars($dados['status']) . "<br>";
            echo "codigo do quarto: " . htmlspecialchars($dados['codQua']) . "<br>";
            echo "<p>cama encontrada!</p>";

        } else {
            echo "<p>cama não encontrada!</p>";
        }

        $con->close();
        exit();
    }
?>