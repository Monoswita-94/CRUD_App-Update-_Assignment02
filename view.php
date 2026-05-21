<?php
include('./header.php');
include('./config/db.php');

$id = $_GET['id'];

$stmt = $con->prepare("SELECT * FROM users WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();

$result = $stmt->get_result();
$user = $result->fetch_assoc();

if (!$user) {
    echo "User not found";
    exit;
}
?>

<div class="container">
    <div class="card col-md-6 mx-auto mt-4">
        <div class="card-header">
            <h3 class="text-center">User Details</h3>
        </div>

        <div class="card-body text-center">

            <img src="<?= $user['image_url'] ?>" height="100" width="100" class="rounded-circle mb-3">

            <h4><?= $user['name'] ?></h4>

            <p><b>Email:</b> <?= $user['email'] ?></p>
            <p><b>Phone:</b> <?= $user['phone'] ?></p>
         <!--   <p><b>Description:</b> <?= $user['description'] ?></p>
            <p><b>Experience:</b> <?= $user['experience'] ?></p>
            <p><b>Project:</b> <?= $user['project'] ?></p>-->

            <a href="allUser.php" class="btn btn-secondary">Back</a>
        </div>
    </div>
</div>