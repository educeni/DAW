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