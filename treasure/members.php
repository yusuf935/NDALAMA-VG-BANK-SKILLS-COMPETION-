<?php 
session_start();
require "../config/db.php";

$members = mysqli_query($conn, "SELECT * FROM members");
$results = mysqli_fetch_all($members, MYSQLI_ASSOC);


if (!isset($_SESSION['user_id'])){
    header("Location: ../login.php");
    exit();
}
$active = "active";
?>
<?php require "inc/header.php"?>


    <div class="container mt-5 bg-light rounded p-3">
        <h2>Members</h2>
        <a href="members_add.php" class="btn btn-primary">Add Member</a>
        <br><br>
        <table class="table table-striped mt-3" id="myTable">
            <thead class="">
                <tr>
                    <th>Member Name</th>
                    <th>National ID number</th>
                    <th>Phone</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php if(!empty($results)): ?>
                    <?php foreach($results as $result): ?>
                        <tr>
                            <td><?= $result['name']?></td>
                            <td><?= $result['n_id']?></td>
                            <td>0<?= $result['phone']?></td>
                            <td><?= $result['status']?></td>
                            <td>
                                <a href="member_edit.php?id=<?= $result['id']?>" class="btn btn-primary">Edit</a>
                                <a href="member_del.php?id=<?= $result['id']?>" onclick="deleteFunc()" class="btn btn-warning">Delete</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p>no data found</p>
                <?php endif; ?>
            </tbody>
        </table>
        <?php if (!empty($error)): ?>
            <div class="alert alert-danger mt-3"><?= $error ?></div>
        <?php endif; ?>

        <?php if (!empty($success)): ?>
            <div class="alert alert-success mt-3"><?= $success ?></div>
        <?php endif; ?>
    </div>

<script src="../assets/js/jquery-3.7.1.min.js"></script>
<script src="../assets/js/dataTables.min.js"></script>
<script>
    new DataTable('#myTable')
</script>