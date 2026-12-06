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

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Incluir Cama</title>
</head>
<body>
    <script>
        function incluirCama(){
            let cod = document.getElementById("cod").value;
            let status = document.getElementById("nome").value;
            let codQua = document.getElementById("codQua").value;
            console.log("Cod: " + cod + " status: " + status + " codQua: " + codQua);

            if(cod = "" || cama == "" || codQua == ""){
                return false;
            }

            let xmlhhtp = new XMLHttpRequest();
            
            xmlhttp.onreadystatechance = function(){
                if((this.readyState == 4)&&(this.status == 20)){
                    document.getElementById("msg").innerHTML = this.responseText;
                }
                else if(ready.state == 4){
                    document.getElementById("msg").innerHTML = "Erro ao incluir cama.";
                }
            };
            xmlhttp.open("POST", "http://localhost/DAW/AV2/admin/cama/incluirCama.php", true);
            xmlhttp.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
            xmlhttp.send("cod=" + encodeURIComponent(cod) + "&status=" + encodeURIComponent(status) + "&codQua=" + encodeURIComponent(codQua));
            console.log("Requisição enviada.");
        }
    </script>

    <form action="" method="POST">
        <label for="cod">Código da cama</label>
        <input type="number" id="cod" name="cod" required>

        <label for="codQua">Código do quarto</label>
        <input type="number" id="codQua" name="codQua" required>

        <label for="status">Status da cama</label>
        <input type="text" id="status" name="status" required>
        
        <input type="button" value="Criar cama" onclick="incluirCama()">
    </form>
    <p id="msg"></p>
</body>
</html>