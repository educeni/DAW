<?php
    include "includes/conexao.php";

    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $nome = $_POST['nome'];
        $email = $_POST['email'];
        $telefone = $_POST['telefone'];
        $senha = $_POST['senha'];
        $tipo = "cliente";

        if ($nome == "" || $email == "" || $senha == "" || $telefone == "") {
            echo json_encode("Preencha os campos obrigatórios!");
            exit;
        }

        $sql = "INSERT INTO usuario (nome, email, telefone, senha, tipo) VALUES (?, ?, ?, ?, ?)";

        $stmt = $con->prepare($sql);
        $stmt->bind_param("sssss", $nome, $email, $telefone, $senha, $tipo);

        $resultado = $stmt->execute();

        if ($resultado){
            $resp = "cliente";
        }
        else {
            $resp = "Erro ao realizar cadastro!";
        }

        // enviando a resposta em formato JSON
        echo json_encode($resp);

        $stmt->close();
        mysqli_close($con);

        exit();
    }
?>