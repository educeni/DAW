<?php
    session_start();

    // limpando os dados da sessão
    session_unset();

    // encerrando a sessão
    session_destroy();

    header("Location: index.php");

    exit;
?>