<?php
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        require_once("../includes/conexao.php");

        $cod = $_POST['cod'];
        $codQua = $_POST['codQua'];
        $status = $_POST['status'];

        if ($certa < 1 || $certa > 4) {
            echo "Erro: Selecione uma alternativa válida!";
            exit();
        }

        $con->begin_transaction();

        $sql = "UPDATE  c.codQua, c.status
                SET c.codQua = $codQua and c.status = $status
                WHERE cod = $cod";

            $stmt = $con->prepare($sql);
            $stmt->bind_param("si", $status, $codQua);
            $stmt->execute();

            $con->commit();

            echo "Alteração realizada com sucesso!";
        }
        $stmt->close();
        $con->close();
        exit();  
?>