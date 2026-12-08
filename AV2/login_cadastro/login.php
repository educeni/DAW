<?php
    include "includes/conexao.php";

    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $email = $_POST['email'];
        $senha = $_POST['senha'];

        $sql = "SELECT * FROM usuario WHERE email = '$email'";

        $resultado = $con->query($sql);

        if ($resultado && $resultado->num_rows > 0) {

            $linha = $resultado->fetch_assoc();

            if ($linha['senha'] == $senha && $linha['email'] == $email) {
                if ($linha['tipo'] == "admin") {
                    $resp = "admin";
                } else {
                    $resp = "cliente";
                }
        } else {
            $resp = "Email ou senha incorretos!";
        }
        echo json_encode($resp);

        mysqli_close($con);
        exit();
    }
    }
?>