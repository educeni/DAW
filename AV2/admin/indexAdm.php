<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pagina Inicial do Administrador</title>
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

        function excluirCama(){
            let cod = document.getElementById("cod").value;

            if(cod == ""){
                return false;
            }

            let xmlhttp = new XMLHttpRequest();

            xmlhttp.onreadystatechange = function() {
                if (this.readyState == 4 && this.status == 200) {
                    document.getElementById("msg").innerHTML = this.responseText;
                }
                else if (this.readyState == 4) {
                    document.getElementById("msg").innerHTML = "Erro ao excluir cama.";
                }
            };
            xmlhttp.open("POST", "http://localhost/DAW/AV2/admin/cama/excluirCama.php", true);
            xmlhttp.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
            xmlhttp.send("cod=" + encodeURIComponent(cod));
        }

        function alterarCama() {
            let cod = document.getElementsByName("cod")[0].value;
            let codQua = document.getElementsByName("codQua").value;
            let status = document.getElementsByName("status").value;

            if (cod === ""){
                alert("Todos os campos são obrigatórios.");
                return false;
            }

            let xmlhttp = new XMLHttpRequest();

            xmlhttp.onreadystatechange = function() {
                if (this.readyState == 4 && this.status == 200) {
                    document.getElementById("msg").innerHTML = this.responseText;
                }
                else if (this.readyState == 4) {
                    document.getElementById("msg").innerHTML = "Erro ao alterar pergunta.";
                }
            };
            console.log("Enviando dados para o servidor...");

            xmlhttp.open("POST", "http://localhost/DAW/exercicios/AV2/admin/cama/alterarCamaFinal.php", true);
            xmlhttp.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
            xmlhttp.send("cod=" + encodeURIComponent(cod) + "&codQua=" + encodeURIComponent(codQua) + "&status=" + encodeURIComponent(status));
        }

        function listarCama(){
            let cod = document.getElementById("cod").value;

            if (cod === ""){
                alert("Todos os campos são obrigatórios.");
                return false;
            }

            let xmlhttp = new XMLHttpRequest();

            xmlhttp.onreadystatechange = function() {
                if(this.readyState == 4 && this.status == 200){
                    document.getElementById("msg").innerHTML = this.responseText;
                }
                else if(this.readyState == 4){
                    console.log("Requisição falhou.");
                }
            };

            console.log("Enviando dados para o servidor...");
            xmlhttp.open("GET", "http://localhost/DAW/AV2/admin/cama/listarCama.php" +
                        "?cod=" + encodeURIComponent(cod), true);
            xmlhttp.send();
        }

        function alterarQuarto() {
            let codQua = document.getElementById("codQua").value;
            let status = document.getElementById("status").value;
            let numero = document.getElementById("numero").value;
            let capacidade = document.getElementById("capacidade").value;
            let descricao = document.getElementById("descricao").value;
            let valorDiaria = document.getElementById("valorDiaria").value;

            if (numero === "" || capacidade === "" || descricao === "" || valorDiaria === "" || status === "") {
                alert("Todos os campos são obrigatórios.");
                return false;
            }

            let xmlhttp = new XMLHttpRequest();

            xmlhttp.onreadystatechange = function() {
                if (this.readyState == 4 && this.status == 200) {
                    document.getElementById("msg").innerHTML = this.responseText;
                }
                else if (this.readyState == 4) {
                    document.getElementById("msg").innerHTML = "Erro ao alterar quarto.";
                }
            };
            console.log("Enviando dados para o servidor...");

            xmlhttp.open("POST", "http://localhost/DAW/exercicios/AV2/admin/quarto/alterarQuartoFinal.php", true);
            xmlhttp.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
            xmlhttp.send(
                "codQua=" + encodeURIComponent(codQua) +
                "&numero=" + encodeURIComponent(numero) +
                "&capacidade=" + encodeURIComponent(capacidade) +
                "&descricao=" + encodeURIComponent(descricao) +
                "&valorDiaria=" + encodeURIComponent(valorDiaria) +
                "&status=" + encodeURIComponent(status)
            );
        }

        function excluirQuarto(){
            let codQua = document.getElementById("codQua").value;

            if(codQua == ""){
                alert("Informe o código do quarto.");
                return false;
            }

            let xmlhttp = new XMLHttpRequest();
            xmlhttp.onreadystatechange = function() {
                if (this.readyState == 4 && this.status == 200) {
                    document.getElementById("msg").innerHTML = JSON.parse(this.responseText);
                }
                else if (this.readyState == 4) {
                    document.getElementById("msg").innerHTML = "Erro ao excluir quarto.";
                }
            };
            xmlhttp.open("POST", "http://localhost/DAW/AV2/admin/quarto/excluirQuarto.php", true);
            xmlhttp.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
            xmlhttp.send("codQua=" + encodeURIComponent(codQua));
        }

        function IncluirQuarto() {
            let numero = document.getElementById("numero").value;
            let capacidade = document.getElementById("capacidade").value;
            let descricao = document.getElementById("descricao").value;
            let valorDiaria = document.getElementById("valorDiaria").value;

            if (numero === "" || valorDiaria === "" || numero <= 0 || valorDiaria <= 0) {
                die("Preencha os campos corretamente!");
            }

            let xmlhttp = new XMLHttpRequest();

            xmlhttp.onreadystatechange = function() {
                if (this.readyState == 4 && this.status == 200) {
                    // Converte o JSON e exibe a mensagem
                    let resp = JSON.parse(this.responseText);
                    document.getElementById("msg").textContent = resp;

                } else if (this.readyState == 4) {
                    document.getElementById("msg").textContent = "Erro na requisição.";
                }
            };

            // envia os dados para o próprio arquivo
            xmlhttp.open("POST", "http://localhost/DAW/exercicios/AV2/admin/quarto/incluirQuarto.php", true);

            xmlhttp.setRequestHeader("Content-type", "application/x-www-form-urlencoded");

            // envia os valores preenchidos
            xmlhttp.send(
                "numero=" + encodeURIComponent(numero) +
                "&capacidade=" + encodeURIComponent(capacidade) +
                "&descricao=" + encodeURIComponent(descricao) +
                "&valorDiaria=" + encodeURIComponent(valorDiaria)
            );
        }
    </script>

    <h1>Camas</h1>
    <input type="button" value="Incluir Cama" onclick="incluirCama()">
    <input type="button" value="Excluir Cama" onclick="excluirCama()">
    <input type="button" value="Alterar Cama" onclick="alterarCama()">
    <input type="button" value="Listar Cama" onclick="listarCama()">
    <br>

    <h1>Quartos</h1>
    <input type="button" value="Incluir Quartos" onclick="incluirQuarto()">
    <br>
    <input type="button" value="Alterar um Quarto" onclick="alterarQuarto()">
    <br>
    <input type="button" value="Listar um Quarto" onclick="listarQuarto()">
    <br>
    <input type="button" value="Excluir um Quarto" onclick="excluirQuarto()">
    <br>

    <h1>Reservas</h1>
    <a href="incluirReserva.php">Incluir Reserva</a>
    <br>
    <a href="pedeReserva.html">Alterar uma Reserva</a>
    <br>
    <a href="listarReserva.php">Listar uma Reserva</a>
    <br>
    <a href="excluirReserva.php">Excluir uma Reserva</a>
    <br>
</body>
</html>