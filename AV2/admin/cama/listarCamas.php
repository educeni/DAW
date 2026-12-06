<?php
    require_once("../includes/conexao.php");

    echo "<h1>Lista de camas</h1>";

    $sql = "SELECT
                c.cod,
                c.codQua,
                c.status,
            FROM cama c";

    $resultado = $con->query($sql);

    if (!$resultado) {
        die("Erro ao consultar camas: " . $con->error);
    }

    $idAtual = null;

    while ($linha = $resultado->fetch_assoc()) {
        if ($idAtual != $linha['cod']) {

            $idAtual = $linha['cod'];

            echo "<br>codigo da cama: " . htmlspecialchars($linha['cod']);
            echo "<br>codigo do quarto: " . htmlspecialchars($linha['codQua']);
            echo "<br>status da cama: " . htmlspecialchars($linha['status']) . "<br><br>";
        }
    }
    $resultado->free();
    echo "<h1>Lista de camas</h1>";
    exit();
?>