<?php
session_start();
require "../config/db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

$error = "";
$success = "";

$members_query = "SELECT id, name FROM members";
$result = $conn->query($members_query);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $member_id = trim($_POST['member_id']);
    $amount = trim($_POST['amount']);

    if (!empty($member_id) && !empty($amount)) {
        $stmt = $conn->prepare("INSERT INTO loan (member_id, amount) VALUES (?, ?)");
        $stmt->bind_param("ii", $member_id, $amount);

        if ($stmt->execute()) {
            $success = "Share Created Successfully.";
        } else {
            $error = "Something went wrong: " . $stmt->error;
        }

        $stmt->close();
    } else {
        $error = "Please fill in all fields.";
    }
}
$active = "active";
?>

<?php require "inc/header.php"; ?>
<div class="container mt-5 col-md-3 bg-light rounded p-3">
    <h2>Add Member Loan</h2>
    <br>
    <form action="loan_add.php" method="post">
        <div class="mb-3">
            <label for="member_id" class="form-label">Select Member</label>
            <select name="member_id" id="member_id" class="form-select" required>
                <option value="">-- Select Member --</option>
                <?php while ($row = $result->fetch_assoc()) { ?>
                    <option value="<?= htmlspecialchars($row['id']) ?>">
                        <?= htmlspecialchars($row['name']) ?>
                    </option>
                <?php } ?>
            </select>
        </div>

        <div class="mb-3">
            <label for="amount" class="form-label">Amount</label>
            <input type="number" name="amount" id="amount" class="form-control" placeholder="Enter share amount" required>
        </div>

        <button type="submit" class="btn btn-primary">Save</button>

        

        <?php if (!empty($error)): ?>
            <div class="alert alert-danger mt-3"><?= $error ?><a href="<?= base ?>/treasure/loans.php">Get Back</a></div>
        <?php endif; ?>

        <?php if (!empty($success)): ?>
            <div class="alert alert-success mt-3"><?= $success ?> <a href="<?= base ?>/treasure/loans.php">Get Back</a></div>
        <?php endif; ?>
    </form>
</div>
<?php require "inc/footer.php"; ?>
