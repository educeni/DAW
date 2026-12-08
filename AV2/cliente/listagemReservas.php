<?php
    require_once("../includes/conexao.php");

    $sqlRes = "SELECT r.id, c.nome AS cliente, r.id_cama, r.data_inicio, r.data_fim FROM reservas r INNER JOIN clientes c ON r.id_cliente = c.id";
    $resR = $conn->query($sqlRes);
    $reservas = array();
    if ($resR->num_rows > 0) {
        while ($row = $resR->fetch_assoc()) {
            $reservas[] = $row;
        }
    }

    $sqlPag = "SELECT p.id, c.nome AS cliente, p.ids_reservas, p.valor_total, p.forma_pagamento FROM pagamentos p INNER JOIN clientes c ON p.id_cliente = c.id";
    $resP = $conn->query($sqlPag);
    $pagamentos = array();
    if ($resP->num_rows > 0) {
        while ($row = $resP->fetch_assoc()) {
            $pagamentos[] = $row;
        }
    }

    $conn->close();
    echo json_encode(array("reservas" => $reservas, "pagamentos" => $pagamentos));
?>