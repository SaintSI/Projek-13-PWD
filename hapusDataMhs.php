<?php
require "koneksi.php";

$id = $_GET["kode"];

$sql = "DELETE FROM table_mhs WHERE id = $id";


if (mysqli_query($conn, $sql)) {
    header("location:tampilDataMhs.php");
    exit;
} else {
    echo "Error menghapus record: " . mysqli_error($conn);
}

mysqli_close($conn);

?>