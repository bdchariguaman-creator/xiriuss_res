<?php
include 'conn.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = $_POST["nombre"];
    $correo = $_POST["correo"];
    $telefono = !empty($_POST["telefono"]) ? $_POST["telefono"] : null;
    $mensaje = $_POST["mensaje"];

    // Prepare and bind
    $stmt = $conn->prepare("INSERT INTO clientes (cli_nombre, cli_correo, cli_telefono, cli_mensaje) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $nombre, $correo, $telefono, $mensaje);

    // Execute the statement
    if ($stmt->execute()) {
       header("Location: gracias.html");
        exit();
    } else {
        echo "Error: " . $stmt->error;
    }

    // Close the statement and connection
    $stmt->close();
    $conn->close();
}
?>