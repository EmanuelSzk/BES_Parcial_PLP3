<?php

include "includes/BES_conexion.php";

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/BES_estilos.css?v=1.4s">
    <title>Parcial - PLP3</title>
</head>

<body>
    <header>
        <h2 class="logo"> foodExpress</h2>
    </header>

    <main>  
        <div class="presentacion">
            <p>Ofertas</p>
            <h3>¡Prueba nuestros productos!</h3>
        </div>
        <div class="productos">
            <?php
            $consulta = "SELECT * FROM productos;";
            $resultado = $con->query($consulta);
            if ($resultado->num_rows > 0) {
                while ($row = $resultado->fetch_assoc()) {
                    echo "<div class='card'>
                <img src=" . $row["url"] . ">
                <h3 class='producto'> " . $row["nombre"] . " </h3>
                <p class='descripcion'> " . $row["descripcion"] . " </p>
                <p class='precio'> Precio: " . $row["precio"] . "$ </p>
                </div>
                ";
                }
            }
            ?> </div>
    </main>
    <script src="js/script.js"></script>
</body>

</html>