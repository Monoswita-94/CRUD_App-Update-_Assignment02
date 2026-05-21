<?php
include('./config/db.php');

$id = $_GET['id'];

$stmt = $con->prepare("DELETE FROM users WHERE id = ?");
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    header("Location: allUser.php");
    exit;
} else {
    echo "Delete failed";
}
?>