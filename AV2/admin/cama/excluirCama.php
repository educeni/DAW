<?php
    require_once("conexao.php");

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $cod = trim($_POST['cod']);
        $sql = "DELETE FROM cama WHERE cod = ($cod)";

        $resultado = $con->query($sql);

        if (!$stmt) {
            die("Erro ao preparar exclusão: " . $con->error);
        }

        $stmt->close();
        $con->close();

        $retorno = json_encode($resultado);
        echo $retorno;
        exit();
    }
?>