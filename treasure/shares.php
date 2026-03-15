<?php 
session_start();
require "../config/db.php";

$members = mysqli_query($conn, "SELECT
                                 shares.*,
                                 members.name,
                                 members.phone,
                                 members.n_id
                                 FROM shares
                                 JOIN members ON member_id = members.id
                                 WHERE members.status='active'
                                 ");
$results = mysqli_fetch_all($members, MYSQLI_ASSOC);

if (!isset($_SESSION['user_id'])){
    header("Location: ../login.php");
    exit();
}
$active = "active";
?>
<?php require "inc/header.php"?>


    <div class="container mt-5">
        <h2>Shares</h2><br><br>
        <a href="shares_add.php" class="btn btn-primary">Add Shares</a>
        <table class="table table-striped mt-3" id="myTable">
            <thead class="">
                <tr>
                    <th>Date</th>
                    <th>Member Name</th>
                    <th>National ID number</th>
                    <th>Phone</th>
                    <th>Amount</th>
                </tr>
            </thead>
            <tbody>
                <?php if(!empty($results)): ?>
                    <?php foreach($results as $result): ?>
                        <tr>
                            <td><?= date('d/m/Y ', strtotime($result['created_at'])) ?></td>
                            <td><?= $result['name']?></td>
                            <td><?= $result['n_id']?></td>
                            <td>0<?= $result['phone']?></td>
                            <td>Mwk <?= number_format($result['amount'])?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

<script src="../assets/js/jquery-3.7.1.min.js"></script>
<script src="../assets/js/dataTables.min.js"></script>
<script>
    new DataTable('#myTable')
</script>