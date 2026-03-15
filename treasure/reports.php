<?php 
session_start();
require "../config/db.php";

$shares = mysqli_query($conn, "SELECT
                                 shares.*,
                                 members.name,
                                 members.phone,
                                 members.n_id
                                 FROM shares
                                 JOIN members ON member_id = members.id");
$share_results = mysqli_fetch_all($shares, MYSQLI_ASSOC);

$loans = mysqli_query($conn, "SELECT
                                 loan.*,
                                 members.name,
                                 members.phone,
                                 members.n_id
                                 FROM loan
                                 JOIN members ON member_id = members.id");
$loan_results = mysqli_fetch_all($loans, MYSQLI_ASSOC);

if (!isset($_SESSION['user_id'])) {
    header("Location: " . base . "/login.php");
    exit();
}
$active = "active";
?>
<?php require "inc/header.php"?>


    <div class="container bg-light rounded p-3">
        <h2>Shares</h2><hr>
        <table class="table table-striped mt-3" id="myTable">
            <thead class="">
                <tr>
                    <th>Date</th>
                    <th>Member Name</th>
                    <th>National ID number</th>
                    <th>Phone</th>
                    <th>Payments(Shares)</th>
                </tr>
            </thead>
            <tbody>
                <?php if(!empty($share_results)): ?>
                    <?php foreach($share_results as $share_result): ?>
                        <tr>
                            <td><?= date('d/m/Y ', strtotime($share_result['created_at'])) ?></td>
                            <td><?= $share_result['name']?></td>
                            <td><?= $share_result['n_id']?></td>
                            <td>0<?= $share_result['phone']?></td>
                            <td>Mwk <?= number_format($share_result['amount'])?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p>no data found</p>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <div class="container bg-light p-5 rounded">
        <h2>loans</h2><hr>
        <table class="table table-striped mt-3" id="loanTable">
            <thead class="">
                <tr>
                    <th>Date</th>
                    <th>Member Name</th>
                    <th>National ID number</th>
                    <th>Phone</th>
                    <th>Payments(loan)</th>
                </tr>
            </thead>
            <tbody>
                <?php if(!empty($loan_results)): ?>
                    <?php foreach($loan_results as $loan_result): ?>
                        <tr>
                            <td><?= date('d/m/Y ', strtotime($loan_result['created_at'])) ?></td>
                            <td><?= $loan_result['name']?></td>
                            <td><?= $loan_result['n_id']?></td>
                            <td>0<?= $loan_result['phone']?></td>
                            <td>Mwk <?= number_format($loan_result['amount'])?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p>no data found</p>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

<script src="<?= base ?>/assets/js/jquery-3.7.1.min.js"></script>
<script src="<?= base ?>/assets/js/dataTables.min.js"></script>
<script>
    new DataTable('#myTable');
    new DataTable('#loanTable');
</script>