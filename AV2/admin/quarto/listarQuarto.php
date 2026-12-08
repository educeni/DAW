<?php
    include "../includes/conexao.php";

    $sql = "SELECT * FROM quarto ORDER BY numero";
    $resultado = mysqli_query($con, $sql);
?>