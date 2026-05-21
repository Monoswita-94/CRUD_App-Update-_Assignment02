<?php
include('./config/db.php');

if (isset($_POST['update'])) {

    $id = $_POST['id'];
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $description = $_POST['description'];
    $experience = $_POST['experience'];
    $project = $_POST['project'];

    $stmt = $con->prepare("UPDATE users SET name=?, email=?, phone=?, description=?, experience=?, project=? WHERE id=?");

    $stmt->bind_param("ssssssi", $name, $email, $phone, $description, $experience, $project, $id);

    if ($stmt->execute()) {
        header("Location: allUser.php");
        exit;
    } else {
        echo "Update failed";
    }
}
?>