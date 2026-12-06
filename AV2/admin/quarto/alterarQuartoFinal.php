<?php
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        require_once("../includes/conexao.php");

        $codQua = $_POST['codQua'];
        $numero = $_POST['numero'];
        $capacidade = $_POST['capacidade'];
        $descricao = $_POST['descricao'];
        $valorDiaria = $_POST['valorDiaria'];
        $status = $_POST['status'];

        $con->begin_transaction();

        $sql = "UPDATE quarto
                SET numero = ?, capacidade = ?, descricao = ?,
                    valorDiaria = ?, status = ?
                WHERE codQua = ?";

        $stmt = $con->prepare($sql);

        $stmt->bind_param(
            "iisdsi",
            $numero,
            $capacidade,
            $descricao,
            $valorDiaria,
            $status,
            $codQua
        );

        $resultado = $stmt->execute();

        if ($resultado) {
            $con->commit();
            $resp = "Quarto alterado com sucesso!";
        } else {
            $con->rollback();
            $resp = "Erro ao alterar quarto!";
        }

        // Enviando a resposta em formato JSON
        echo json_encode($resp);

        $stmt->close();
        $con->close();
        exit();
    }
?>