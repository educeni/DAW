<?php
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        require_once("../includes/conexao.php");

        $cod = $_POST['cod'];
        $codQua = $_POST['codQua'];
        $status = $_POST['status'];

        $sql = "UPDATE cama
                SET codQua = $codQua, status = '$status'
                WHERE cod = $cod";

        $resultado = $con->query($sql);

        if ($resultado) {
            $resp = "Cama alterada com sucesso!";
        } else {
            $resp = "Erro ao alterar cama!";
        }

        echo json_encode($resp);

        $con->close();
        exit();
    }
?>