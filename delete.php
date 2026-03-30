<?php
include('db.php');
session_start();


if (isset($_GET['id'])) {

    $id = intval($_GET['id']);

   
    $stmt = $conn->prepare("DELETE FROM product WHERE id = ?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        header("Location: create.php");
        exit();
    } else {
        echo "Error deleting record.";
    }

} else {
    header("Location: create.php");
    exit();
}
?>
