<?php
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        require_once("../includes/conexao.php");

        $codQua = $_POST['codQua'];
        $numero = $_POST['numero'];
        $capacidade = $_POST['capacidade'];
        $descricao = $_POST['descricao'];
        $valorDiaria = $_POST['valorDiaria'];
        $status = $_POST['status'];

        $sql = "UPDATE quarto
                SET numero = $numero,
                    capacidade = $capacidade,
                    descricao = '$descricao',
                    valorDiaria = $valorDiaria,
                    status = '$status'
                WHERE codQua = $codQua";

        $resultado = $con->query($sql);

        if ($resultado) {
            $resp = "Quarto alterado com sucesso!";
        } else {
            $resp = "Erro ao alterar quarto!";
        }

        // Enviando a resposta em formato JSON
        echo json_encode($resp);

        $con->close();
        exit();
    }
?>