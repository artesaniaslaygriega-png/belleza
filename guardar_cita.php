<?php
$servername = "localhost";
$username = "root"; // Usuario por defecto de XAMPP
$password = "";     // Sin contraseña por defecto
$dbname = "estetica_db";

// Crear conexión
$conn = new mysqli($servername, $username, $password, $dbname);

// Verificar conexión
if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}

// Obtener datos del formulario
$nombre = $_POST['nombre'];
$telefono = $_POST['telefono'];
$email = $_POST['email'];
$fecha = $_POST['fecha'];
$servicio = $_POST['servicio'];

// Insertar en la tabla
$sql = "INSERT INTO citas (nombre, telefono, email, fecha, servicio)
        VALUES ('$nombre', '$telefono', '$email', '$fecha', '$servicio')";

if ($conn->query($sql) === TRUE) {
    echo "<h2>✅ Cita registrada correctamente</h2>";
    echo "<a href='index.html'>Volver a la página</a>";
} else {
    echo "❌ Error: " . $sql . "<br>" . $conn->error;
}

$conn->close();
?>
