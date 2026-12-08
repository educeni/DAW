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

        $sql = "INSERT INTO usuario (nome, email, telefone, senha, tipo)
                VALUES ('$nome', '$email', '$telefone', '$senha', '$tipo')";

        $resultado = $con->query($sql);

        if ($resultado) {
            $resp = "cliente";
        } else {
            $resp = "Erro ao realizar cadastro!";
        }

        // enviando a resposta em formato JSON
        echo json_encode($resp);

        mysqli_close($con);
        exit();
    }
?>
