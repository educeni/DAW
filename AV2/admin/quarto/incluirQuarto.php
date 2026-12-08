<?php
    require_once("conexao.php");
    
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $numero = $_POST['numero'];
        $capacidade = $_POST['capacidade'];
        $descricao = $_POST['descricao'];
        $valorDiaria = $_POST['valorDiaria'];

        if ($numero <= 0 || $valorDiaria <= 0 || ($capacidade != 4 && $capacidade != 8 && $capacidade != 12)) {
            echo json_encode("Dados inválidos!");
            exit();
        }

        if ($capacidade == 8) {
            $banheiro = "Nao";
        } else {
            $banheiro = "Sim";
        }

        $sql = "INSERT INTO quarto (numero, capacidade, banheiro, descricao, valorDiaria)
                VALUES ($numero, $capacidade, '$banheiro', '$descricao', $valorDiaria)";

        $resultado = $con->query($sql);

        if ($resultado) {
            $resp = "Quarto cadastrado com sucesso!";
        } else {
            $resp = "Erro ao cadastrar quarto!";
        }

        // enviando a resposta em formato JSON
        echo json_encode($resp);
        $con->close();
        exit();
    }
?>