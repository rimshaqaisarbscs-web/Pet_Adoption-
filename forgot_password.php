<?php
$conn = new mysqli("localhost", "root", "", "pet_adoption");

// STEP 3: Handle password update
if (isset($_POST['new_password']) && isset($_POST['token'])) {
    $newPassword = password_hash($_POST['new_password'], PASSWORD_DEFAULT);
    $token = $_POST['token'];

    $stmt = $conn->prepare("SELECT email FROM password_resets WHERE token = ? AND expires_at > NOW()");
    $stmt->bind_param("s", $token);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($row = $result->fetch_assoc()) {
        $email = $row['email'];

        // Update user password
        $update = $conn->prepare("UPDATE users SET password = ? WHERE email = ?");
        $update->bind_param("ss", $newPassword, $email);
        $update->execute();

        // Clean up token
        $delete = $conn->prepare("DELETE FROM password_resets WHERE email = ?");
        $delete->bind_param("s", $email);
        $delete->execute();

        echo "✅ Password updated successfully!";
    } else {
        echo "❌ Invalid or expired token.";
    }
    exit;
}

// STEP 2: Handle email submission & show reset form
if (isset($_POST['email'])) {
    $email = $_POST['email'];
    $token = bin2hex(random_bytes(16));
    $expires = date("Y-m-d H:i:s", strtotime('+1 hour'));

    // Store token
    $stmt = $conn->prepare("INSERT INTO password_resets (email, token, expires_at) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $email, $token, $expires);
    $stmt->execute();

    // Display reset password form directly (instead of sending email)
    ?>
    <h2>Reset Your Password</h2>
    <form method="post">
        <input type="hidden" name="token" value="<?php echo $token; ?>">
        <label>New Password:</label><br>
        <input type="password" name="new_password" required><br><br>
        <button type="submit">Update Password</button>
    </form>
    <?php
    exit;
}

// STEP 1: Default form to enter email
?>


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Forgot Password - Pet Adoption & Care</title>
  <link rel="stylesheet" href="style.css">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
  <style>
    body, html {
      margin: 0;
      padding: 0;
      height: 100%;
      font-family: 'Poppins', sans-serif;
      background: url('images/pet24.jpeg') no-repeat center center fixed;
      background-size: cover;
    }

    .overlay {
      position: absolute;
      width: 100%;
      height: 100%;
      background: rgba(0, 0, 0, 0.5);
      top: 0;
      left: 0;
      z-index: 1;
    }

    .reset-box {
      position: absolute;
      top: 50%;
      left: 50%;
      transform: translate(-50%, -50%);
      background: rgba(255, 255, 255, 0.15);
      backdrop-filter: blur(10px);
      padding: 24px;
      width: 300px;
      border-radius: 12px;
      z-index: 2;
      text-align: center;
      color: white;
      box-shadow: 0 8px 32px rgba(0,0,0,0.2);
    }

    .reset-box input {
      width: 90%;
      padding: 8px;
      margin: 10px 0;
      border: none;
      border-radius: 5px;
    }

    .reset-box button {
      padding: 8px 16px;
      background-color: #ff6f61;
      color: white;
      border: none;
      border-radius: 5px;
      cursor: pointer;
    }

    .reset-box h2 {
      margin-bottom: 10px;
    }

    .reset-box p {
      font-size: 14px;
    }
  </style>
</head>
<body>
  <div class="overlay"></div>

  <div class="reset-box">
    <h2>Reset Password</h2>
    <p>Enter your email to receive reset instructions</p>
    <form action="send_reset.php" method="POST">
      <input type="email" name="email" placeholder="Your email" required><br>
      <button type="submit">Send Reset Link</button>
    </form>
  </div>
</body>
</html>
