<?php

$conn = mysqli_connect("localhost", "root", "", "cinediario");

if (!$conn) {
    die("Falha na conexão: " . mysqli_connect_error());
}

?>
