<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include 'db.php';

// Start session to store user info
session_start();

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user_Name = $_POST['username'] ?? '';
    $email = $_POST['email'] ?? '';
    $raw_password = $_POST['password'] ?? '';

    if (empty($user_Name) || empty($email) || empty($raw_password)) {
        echo "Please fill in all fields.";
        exit;
    }

    $password = password_hash($raw_password, PASSWORD_DEFAULT);
    $role = 'user'; // default role

    $sql = "INSERT INTO users (username, email, password, role) VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    
    if (!$stmt) {
        echo "Database error: " . $conn->error;
        exit;
    }
    
    $stmt->bind_param("ssss", $user_Name, $email, $password, $role);
    
    if ($stmt->execute()) {
        // ✨ FIX: Signup successful, log the user in properly
        session_unset(); // Purana koi kachra session ho to clear kardein
        session_regenerate_id(true); // Security ke liye naya ID

        $_SESSION['user_id'] = $conn->insert_id; 
        $_SESSION['username'] = $user_Name; 
        $_SESSION['email'] = $email;    // ✅ AB DASHBOARD KO EMAIL MILEGI
        $_SESSION['role'] = $role;

        // Redirect to the dashboard
        header("Location: dashboard.php");
        exit(); 
    } else {
        echo "❌ Error: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Sign Up - Pet Adoption & Care</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
  <style>
    /* Global Reset */
    * { margin: 0; padding: 0; box-sizing: border-box; }

    body, html {
      height: 100%;
      font-family: 'Poppins', sans-serif;
      overflow: hidden;
      display: flex;
      justify-content: center;
      align-items: center;
      background-color: #f4f4f4;
      flex-direction: column;
      position: relative;
    }

    /* Slideshow Background */
    .slideshow {
      position: fixed; 
      top: 0; left: 0;
      width: 100vw; height: 100vh;
      z-index: 0; overflow: hidden;
    }

    .slide {
      position: absolute;
      top: 0; left: 0;
      width: 100vw; height: 100vh;
      background-size: cover;
      background-position: center center;
      background-repeat: no-repeat;
      opacity: 0;
      transition: opacity 1s ease-in-out;
    }

    .slide.active { opacity: 1; }

    .overlay {
      position: absolute;
      width: 100%; height: 100%;
      background: rgba(0, 0, 0, 0.5);
      z-index: 1;
    }

    /* Welcome Text */
    .welcome-text {
      position: relative;
      z-index: 2;
      text-align: center;
      color: #ffffff;
      margin-bottom: 20px;
      animation: fadeIn 2s ease;
    }

    .welcome-text h1 {
      font-size: 2.8rem;
      margin-bottom: 10px;
      background: linear-gradient(90deg, #ff6f61, #ff3b2e);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      letter-spacing: 2px;
      text-shadow: 2px 2px 8px rgba(0,0,0,0.6);
    }

    .welcome-text p {
      font-size: 1.2rem;
      color: #ffe4e1;
      font-style: italic;
      text-shadow: 1px 1px 5px rgba(0,0,0,0.5);
    }

    /* Signup Form */
    .signup-box {
      position: relative;
      z-index: 2;
      background: rgba(255, 255, 255, 0.1);
      padding: 40px;
      border-radius: 20px;
      backdrop-filter: blur(10px);
      box-shadow: 0 8px 32px rgba(0, 0, 0, 0.3);
      width: 100%;
      max-width: 400px;
      text-align: center;
    }

    .signup-box h2 { color: #fff; margin-bottom: 20px; font-size: 2rem; }

    .signup-box input {
      width: 100%;
      padding: 12px;
      margin: 10px 0;
      border: none;
      border-radius: 5px;
      background-color: #f4f4f4;
      font-size: 16px;
    }

    .signup-box button {
      width: 100%;
      padding: 12px;
      margin-top: 10px;
      background-color: #ff6f61;
      color: white;
      border: none;
      border-radius: 5px;
      font-size: 16px;
      cursor: pointer;
    }

    .signup-box button:hover { background-color: #ff3b2e; }

    .signup-text { margin-top: 15px; font-size: 14px; color: #fff; }
    .signup-text a { color: #ff6f61; text-decoration: none; }
    .signup-text a:hover { text-decoration: underline; }

    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(-30px); }
      to { opacity: 1; transform: translateY(0); }
    }
  </style>
</head>
<body>

  <!-- Slideshow -->
  <div class="slideshow">
    <div class="slide active" style="background-image: url('images/pet44.jpg');"></div>
    <div class="slide" style="background-image: url('images/pet20.jpeg');"></div>
    <div class="slide" style="background-image: url('images/pet21.jpeg');"></div>
    <div class="slide" style="background-image: url('images/pet24.jpeg');"></div>
    <div class="slide" style="background-image: url('images/pet26.jpeg');"></div>
    <div class="overlay"></div>
  </div>

  <!-- Welcome Text -->
  <div class="welcome-text">
    <h1>🐾 Register Yourself</h1>
    <p>Find your new best friend today!</p>
  </div>

  <!-- Signup Box -->
  <div class="signup-box">
    <h2>Sign Up</h2>
    <form action="signup.php" method="POST">
      <input type="text" name="username" placeholder="Username" required>
      <input type="email" name="email" placeholder="Email" required>
      <input type="password" name="password" placeholder="Password" required>
      <button type="submit">Sign Up</button>
    </form>
    <p class="signup-text">Already have an account? <a href="login.php">Login here</a></p>
  </div>

  <script>
    // Slideshow Script
    const slides = document.querySelectorAll(".slide");
    let currentSlide = 0;
    setInterval(() => {
      slides[currentSlide].classList.remove("active");
      currentSlide = (currentSlide + 1) % slides.length;
      slides[currentSlide].classList.add("active");
    }, 4000);
  </script>
</body>
</html>