<?php
session_start();
require "../config/db.php";
$error = "";
$success = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST'){
    $name = trim($_POST['name']);
    $phone = trim($_POST['phone']);
    $n_id = trim($_POST['n_id']);
    
    $check = $conn->prepare("SELECT * FROM members WHERE phone = ?");
    $check->bind_param('i', $phone);
    $check->execute();
    $check->store_result();

    $stmt = $conn->prepare("INSERT INTO members (name, n_id, phone) VALUES (?, ?, ?)");
    $stmt->bind_param("sii", $name, $phone, $n_id);
            
    if ($stmt->execute()){
        $success = "Member Created Successfully";
    }else {
        $error = "something went wrong";
    }

}


if (!isset($_SESSION['user_id'])){
    header("Location: ../login.php");
    exit();
}
?>

<style>

</style>

<?php require "inc/header.php" ?>
    <div class="container col-md-4 mt-5 bg-light rounded p-3" >
        <h2>Add Member</h2>
        <br>
        <form class="form" action="members_add.php" method="post">
            <div class="mt-2">
                <input type="text" name="name" class="form-control" placeholder="Name" required>
            </div>
            <div class="mt-2">
                <input type="text" name="n_id" class="form-control" placeholder="Nation Id" required>
            </div>
            <div class="mt-2">
                <input type="text" name="phone" class="form-control" placeholder="Phone" required>
            </div>
            <button type="submit" class="btn btn-primary mt-2">Save</button>
            
        <?php if (!empty($error)): ?>
            <div class="alert alert-danger mt-3"><?= $error ?><a href="<?= base ?>/treasure/members.php">Get Back</a></div>
        <?php endif; ?>

        <?php if (!empty($success)): ?>
            <div class="alert alert-success mt-3"><?= $success ?><a href="<?= base ?>/treasure/members.php">Get Back</a></div>
        <?php endif; ?>
        </form>
    </div>
</body>
</html>