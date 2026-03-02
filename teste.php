<?php
    if(isset($_FILES['arquivo']["name"])) {
        if(!is_dir("felix")) {
            mkdir("felix");
        }
        $destino  = "felix/".$_FILES['arquivo']["name"];
        move_uploaded_file($_FILES['arquivo']["tmp_name"], $destino);
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form method="post" enctype="multipart/form-data">
        <input type="file" name="arquivo">
        <button type="submit">Enviar</button>
    </form>
</body>
</html>