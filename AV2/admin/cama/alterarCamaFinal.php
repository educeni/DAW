<?php
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        require_once("../includes/conexao.php");

        $cod = $_POST['cod'];
        $codQua = $_POST['codQua'];
        $status = $_POST['status'];

        $con->begin_transaction();

        $sql = "UPDATE cama
                SET codQua = ?, status = ?
                WHERE cod = ?";

        $stmt = $con->prepare($sql);

        $stmt->bind_param("isi", $codQua, $status, $cod);

        $resultado = $stmt->execute();

        if ($resultado) {
            $con->commit();
            $resp = "Cama alterada com sucesso!";
        } else {
            $con->rollback();
            $resp = "Erro ao alterar cama!";
        }

        // Enviando a resposta em formato JSON
        echo json_encode($resp);

        $stmt->close();
        $con->close();
        exit();
    }
?>