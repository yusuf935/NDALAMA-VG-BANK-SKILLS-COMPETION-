<?php 
session_start();
require "../config/db.php";

$total_members = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM members"))[0];
$total_shares = mysqli_fetch_row(mysqli_query($conn, "SELECT SUM(amount) FROM shares"))[0];
$total_loans = mysqli_fetch_row(mysqli_query($conn, "SELECT SUM(Amount) FROM loan"))[0];


if (!isset($_SESSION['user_id'])) {
    header("Location: " . base . "/login.php");
    exit();
}
$active = "active";
?>
<?php require "inc/header.php" ?>
<div class="box-grid">
    <div class="box">
        <h1>Total Members</h1>
        <p><?= $total_members ?></p>
    </div>
    <div class="box">
        <h1>Total Shares</h1>

        <p>MWK <?= number_format($total_shares, 2) ?></p>
    </div>
    <div class="box">
        <h1>Total Loans</h1>
        <p>MWK <?= number_format($total_loans) ?></p>
    </div>
</div>
<?php require "inc/footer.php" ?>




