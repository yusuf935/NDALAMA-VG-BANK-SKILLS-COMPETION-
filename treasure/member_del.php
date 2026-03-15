<?php
session_start();
require "../config/db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("Invalid member ID.");
}

$id = intval($_GET['id']);


$stmt = $conn->prepare("DELETE FROM members WHERE id = ?");
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    if ($stmt->affected_rows > 0) {
        $success = "Member deleted successfully.";
        header("Location: members.php");
        exit();
    } else {
        $error = "No member found with that ID.";
    }
} else {
    $error = "Error deleting member: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>

