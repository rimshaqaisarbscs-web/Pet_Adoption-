<?php
session_start();
include 'db.php'; // DB connection

// Check if admin is logged in
if(!isset($_SESSION['admin_id'])){
    die("❌ Please login as admin.");
}

// Handle Accept/Reject actions
if(isset($_GET['action'], $_GET['id'])){
    $id = intval($_GET['id']);
    if($_GET['action'] == 'accept'){
        mysqli_query($conn, "UPDATE adoption_requests SET status='Approved' WHERE id=$id");
    } elseif($_GET['action'] == 'reject'){
        mysqli_query($conn, "UPDATE adoption_requests SET status='Rejected' WHERE id=$id");
    }
    header("Location: admin_dashboard.php");
    exit();
}

// Handle answering user questions
if(isset($_POST['answer_submit'])){
    $q_id = intval($_POST['question_id']);
    $answer = mysqli_real_escape_string($conn, $_POST['answer']);
    mysqli_query($conn, "UPDATE user_questions SET answer='$answer' WHERE id=$q_id");
    header("Location: admin_dashboard.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Pet Haven Admin Dashboard</title>
<link href="https://fonts.googleapis.com/css2?family=Pacifico&family=Roboto:wght@400;700&display=swap" rel="stylesheet">
<style>
body { font-family: 'Roboto', sans-serif; background: #f7f7f7; padding: 20px; }
h1, h2 { color: #ff6f61; font-family: 'Pacifico', cursive; text-align: center; margin-bottom: 20px; }
table { width: 100%; border-collapse: collapse; margin-bottom: 40px; background: #fff; border-radius: 10px; overflow: hidden; box-shadow: 0 4px 12px rgba(0,0,0,0.1); }
th, td { padding: 12px; text-align: left; border-bottom: 1px solid #ddd; }
th { background: #ff6f61; color: #fff; }
tr:hover { background: #f1f1f1; }
a.button { padding: 6px 12px; color: #fff; text-decoration: none; border-radius: 6px; margin-right: 5px; }
a.button.accept { background: green; }
a.button.reject { background: red; }
form textarea { width: 100%; padding: 8px; border-radius: 6px; border: 1px solid #ccc; resize: vertical; }
form button { padding: 8px 16px; background: #28a745; color: #fff; border: none; border-radius: 6px; cursor: pointer; margin-top: 5px; }
</style>
</head>
<body>

<h1>Admin Dashboard - Pet Haven</h1>

<!-- Pending Adoption Applications -->
<h2>Pending Adoption Applications</h2>
<table>
<tr>
    <th>ID</th>
    <th>User ID</th>
    <th>Name</th>
    <th>Email</th>
    <th>Phone</th>
    <th>Address</th>
    <th>Preferred Pet</th>
    <th>Reason</th>
    <th>Action</th>
</tr>
<?php
$pending_sql = "SELECT ar.*, u.username, u.email 
                FROM adoption_requests ar
                JOIN users u ON ar.user_id = u.ID
                WHERE ar.status='Pending'
                ORDER BY ar.submitted_at DESC";
$pending_result = mysqli_query($conn, $pending_sql);

if(mysqli_num_rows($pending_result) > 0){
    while($row = mysqli_fetch_assoc($pending_result)){
        echo "<tr>
            <td>{$row['id']}</td>
            <td>{$row['user_id']}</td>
            <td>{$row['username']}</td>
            <td>{$row['email']}</td>
            <td>{$row['phone']}</td>
            <td>{$row['address']}</td>
            <td>{$row['preferred_pet']}</td>
            <td>{$row['reason']}</td>
            <td>
                <a href='?action=accept&id={$row['id']}' class='button accept'>Accept</a>
                <a href='?action=reject&id={$row['id']}' class='button reject'>Reject</a>
            </td>
        </tr>";
    }
}else{
    echo "<tr><td colspan='9' style='text-align:center'>No pending applications</td></tr>";
}
?>
</table>

<!-- All Users -->
<h2>All Users</h2>
<table>
<tr>
    <th>ID</th>
    <th>Username</th>
    <th>Email</th>
</tr>
<?php
$user_sql = "SELECT * FROM users ORDER BY ID ASC";
$user_result = mysqli_query($conn, $user_sql);
while($user = mysqli_fetch_assoc($user_result)){
    echo "<tr>
        <td>{$user['ID']}</td>
        <td>{$user['username']}</td>
        <td>{$user['email']}</td>
    </tr>";
}
?>
</table>

<!-- User Questions -->
<h2>User Questions</h2>
<table>
<tr>
    <th>ID</th>
    <th>User ID</th>
    <th>Question</th>
    <th>Answer</th>
    <th>Action</th>
</tr>
<?php
$questions_sql = "SELECT * FROM user_questions ORDER BY submitted_at DESC";
$questions_result = mysqli_query($conn, $questions_sql);
while($q = mysqli_fetch_assoc($questions_result)){
    echo "<tr>
        <td>{$q['id']}</td>
        <td>{$q['user_id']}</td>
        <td>{$q['question']}</td>
        <td>".($q['answer'] ?? 'Not answered yet')."</td>
        <td>
            <form method='POST'>
                <input type='hidden' name='question_id' value='{$q['id']}'>
                <textarea name='answer' placeholder='Type answer...' required></textarea>
                <button type='submit' name='answer_submit'>Answer</button>
            </form>
        </td>
    </tr>";
}
?>
</table>

</body>
</html>
