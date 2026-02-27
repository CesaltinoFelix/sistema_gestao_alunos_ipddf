<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    //pegando o nome do arquivo e o local onde sera salvo.
    $destino = "uploads/" . $_FILES["arquivo"]["name"];
    // usando a funcao move_uploaded_file pra dizer qual arquivo pretendemos guardar e onde pretendemos guardar.
    if (move_uploaded_file($_FILES["arquivo"]["tmp_name"], $destino)) {
        echo "upload feito com sucesso!";
    } else {
        echo "falha no upload";
    }
}
