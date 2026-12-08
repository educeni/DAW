<?php
    require_once("../includes/conexao.php");

    $cod = '';
    $codQua = "";
    $status = "";
    $msgErro = "";

    if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['cod'])) {
        $cod = $_GET['cod'];

        $sql = "SELECT c.codQua, c.status
                FROM cama c
                WHERE c.cod = $cod";

        $resultado = $con->query($sql);

        if ($resultado && $resultado->num_rows > 0) {
            $linha = $resultado->fetch_assoc();

            $codQua = $linha['codQua'];
            $status = $linha['status'];

        } else {
            $msgErro = "Cama não encontrada.";
        }
        $con->close();
    }
?>