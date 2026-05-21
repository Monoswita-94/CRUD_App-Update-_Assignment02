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
            <h3 class="text-center">Edit User</h3>
        </div>

        <div class="card-body">
            <form action="update.php" method="POST">

                <input type="hidden" name="id" value="<?= $user['id'] ?>">

                <div class="mb-3">
                    <label>Name</label>
                    <input type="text" name="name" value="<?= $user['name'] ?>" class="form-control">
                </div>

                <div class="mb-3">
                    <label>Email</label>
                    <input type="email" name="email" value="<?= $user['email'] ?>" class="form-control">
                </div>

                <div class="mb-3">
                    <label>Phone</label>
                    <input type="text" name="phone" value="<?= $user['phone'] ?>" class="form-control">
                </div>

                <div class="mb-3">
                    <label>Description</label>
                    <textarea name="description" class="form-control"><?= $user['description'] ?></textarea>
                </div>

                <div class="mb-3">
                    <label>Experience</label>
                    <input type="text" name="experience" value="<?= $user['experience'] ?>" class="form-control">
                </div>

                <div class="mb-3">
                    <label>Project</label>
                    <input type="text" name="project" value="<?= $user['project'] ?>" class="form-control">
                </div>

                <button type="submit" name="update" class="btn btn-success">Update</button>
                <a href="allUser.php" class="btn btn-secondary">Back</a>

            </form>
        </div>
    </div>
</div>