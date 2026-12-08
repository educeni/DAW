<?php
    require_once("conexao.php");
    if($_SERVER['REQUEST_METHOD'] === 'POST') {
        $cod = $_POST['cod'];
        $status = $_POST['status'];
        $codQua = $_POST['codQua'];

        if ($cod == "" || $codQua == "" || ($status == "")) {
            echo json_encode("Dados inválidos!");
            exit;
        }
        $sql = "INSERT INTO cama (cod, status, codQua) VALUES ('$cod', '$status', '$codQua')";
        
        $resultado = $con->query($sql);

        $retorno = json_encode($resultado);
        echo $retorno;
        exit();
    }      
?>