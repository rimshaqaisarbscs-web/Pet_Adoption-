<?php
session_start();
include 'db.php'; 

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Check if user is logged in
    if (!isset($_SESSION['email'])) {
        echo "<script>alert('Pehle login karein!'); window.location.href='login.php';</script>";
        exit();
    }

    // ✨ Yahan session se login user ki asli email uthayi ja rahi hai
    $user_email = $_SESSION['email']; 
    $question = trim($_POST['question']);

    if (!empty($question)) {
        // Prepared statement for security
        $stmt = $conn->prepare("INSERT INTO questions(user_email, question, submitted_at) VALUES (?, ?, NOW())");
        $stmt->bind_param("ss", $user_email, $question);

        if ($stmt->execute()) {
            echo "<script>alert('Sawal bhej diya gaya hai!'); window.location.href='index.php';</script>";
        } else {
            echo "Error: " . $stmt->error;
        }
        $stmt->close();
    } else {
        echo "<script>alert('Kuch toh likhein!'); window.history.back();</script>";
    }
}
?>