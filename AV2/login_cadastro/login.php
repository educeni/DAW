<?php
    include "includes/conexao.php";

    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $email = $_POST['email'];
        $senha = $_POST['senha'];

        $sql = "SELECT * FROM usuario WHERE email = ?";

        $result = $con->prepare($sql);
        $result->bind_param("s", $email);
        $result->execute();

        $resultado = $result->get_result();

        if ($resultado->num_rows > 0) {
            $linha = $resultado->fetch_assoc();

            if ($linha['senha'] == $senha && ($linha['email'] == $email)) {
                if ($linha['tipo'] == "admin") {
                    $resp = "admin";
                } else {
                    $resp = "cliente";
                }
            } else {
                $resp = "Email ou senha incorretos!";
            }
        }
        else {
            $resp = "Email ou senha incorretos!";
        }
         
        echo json_encode($resp);

        $result->close();
        mysqli_close($con);

        exit();
    }
?>