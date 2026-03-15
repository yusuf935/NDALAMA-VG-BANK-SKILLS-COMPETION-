<?php
session_start();
require "../config/db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

$error = "";
$success = "";


if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("Invalid member ID.");
}
$id = intval($_GET['id']);


$stmt = $conn->prepare("SELECT * FROM members WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$member = $result->fetch_assoc();

if (!$member) {
    die("Member not found.");
}


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $n_id = trim($_POST['n_id']);
    $phone = trim($_POST['phone']);
    $status = trim($_POST['status']);

    
    if (empty($name) || empty($n_id) || empty($phone) || empty($status)) {
        $error = "All fields are required.";
    } else {
        
        $check = $conn->prepare("SELECT id FROM members WHERE phone = ? AND id != ?");
        $check->bind_param('si', $phone, $id);
        $check->execute();
        $check->store_result();

        if ($check->num_rows > 0) {
            $error = "Phone number already in use by another member.";
        } else {
            
            $stmt = $conn->prepare("UPDATE members SET name = ?, n_id = ?, phone = ?, status = ? WHERE id = ?");
            $stmt->bind_param("ssssi", $name, $n_id, $phone, $status, $id);

            if ($stmt->execute()) {
                $success = "Member updated successfully.";

                
                $member['name'] = $name;
                $member['n_id'] = $n_id;
                $member['phone'] = $phone;
                $member['status'] = $status;
            } else {
                $error = "Error updating member.";
            }
        }
    }
}
?>

<?php require "inc/header.php"; ?>

<div class="container col-md-4 mt-5 bg-light rounded p-3">
    <h2>Edit Member</h2>

    <form method="post">
        <div class="mt-2">
            <label>Name</label>
            <input type="text" name="name" class="form-control" 
                   value="<?= htmlspecialchars($member['name']) ?>" required>
        </div>

        <div class="mt-2">
            <label>National ID</label>
            <input type="text" name="n_id" class="form-control" 
                   value="<?= htmlspecialchars($member['n_id']) ?>" required>
        </div>

        <div class="mt-2">
            <label>Phone</label>
            <input type="text" name="phone" class="form-control" 
                   value="<?= htmlspecialchars($member['phone']) ?>" required>
        </div>

        <div class="mt-2">
            <label>Status</label>
            <select name="status" class="form-control" required>
                <option value="">-- Select Status --</option>
                <option value="active" <?= $member['status'] === 'active' ? 'selected' : '' ?>>Active</option>
                <option value="inactive" <?= $member['status'] === 'inactive' ? 'selected' : '' ?>>Inactive</option>
            </select>
        </div>

        <button type="submit" class="btn btn-primary mt-3">Save Changes</button>

        <?php if (!empty($error)): ?>
            <div class="alert alert-danger mt-3"><?= htmlspecialchars($error) ?><a href="<?= base ?>/treasure/members.php">Get Back</a></div>
        <?php endif; ?>

        <?php if (!empty($success)): ?>
            <div class="alert alert-success mt-3"><?= htmlspecialchars($success) ?><a href="<?= base ?>/treasure/members.php">Get Back</a></div>
        <?php endif; ?>
    </form>
</div>

</body>
</html>
