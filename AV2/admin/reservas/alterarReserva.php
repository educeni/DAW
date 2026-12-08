<?php
    require_once("../includes/conexao.php");
    $cod = '';
    $codQua = "";
    $status = "";
    $msgErro = "";

    if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['codQua'])) {
        $codQua = $_GET['codQua'];

        $sql = "SELECT q.codQua, q.numero, q.capacidade, q.descricao, 
                    q.valorDiaria, q.status 
                FROM quarto q WHERE q.codQua = ?";

        $stmt = $con->prepare($sql);
        $stmt->bind_param("i", $codQua);
        $stmt->execute();

        $resultado = $stmt->get_result();

        if ($resultado->num_rows > 0) {
            $linha = $resultado->fetch_assoc();

            $codQua = $linha['codQua'];
            $status = $linha['status'];

        } else {
            $msgErro = "Quarto não encontrado.";
        }

        $stmt->close();
        $con->close();
    }
?>