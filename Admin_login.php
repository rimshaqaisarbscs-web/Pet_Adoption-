<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include 'db.php';
session_start();

$loginMessage = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    if (empty($email) || empty($password)) {
        $loginMessage = "Please fill in all fields.";
    } else {
        $query = "SELECT * FROM admin WHERE email = ?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result && $result->num_rows > 0) {
            $admin = $result->fetch_assoc();

            // Compare plaintext password
            if ($password === $admin['password']) {
                $_SESSION['Admin_id'] = $admin['Admin_id'];
                $_SESSION['name'] = $admin['name'];
                $_SESSION['email'] = $admin['email'];

                header("Location: Admindashboard.php");
                exit();
            } else {
                $loginMessage = "Incorrect password!";
            }
        } else {
            $loginMessage = "No admin found with this email.";
        }
        $stmt->close();
    }

    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin Login - Pet Adoption & Care</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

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

    .slideshow {
      position: fixed;
      top: 0;
      left: 0;
      width: 100vw;
      height: 100vh;
      z-index: 0;
      overflow: hidden;
    }

    .slide {
      position: absolute;
      top: 0;
      left: 0;
      width: 100vw;
      height: 100vh;
      background-size: cover;
      background-position: center center;
      background-repeat: no-repeat;
      opacity: 0;
      transition: opacity 1s ease-in-out;
    }

    .slide.active {
      opacity: 1;
    }

    .overlay {
      position: absolute;
      width: 100%;
      height: 100%;
      background: rgba(0, 0, 0, 0.5);
      z-index: 1;
    }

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

    .login-box {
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

    .login-box h2 {
      color: #fff;
      margin-bottom: 20px;
      font-size: 2rem;
    }

    .login-box input {
      width: 100%;
      padding: 12px;
      margin: 10px 0;
      border: none;
      border-radius: 5px;
      background-color: #f4f4f4;
      font-size: 16px;
    }

    .login-box button {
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

    .login-box button:hover {
      background-color: #ff3b2e;
    }

    .error-message {
      color: yellow;
      font-weight: bold;
      margin-bottom: 10px;
    }

    @keyframes fadeIn {
      from {
        opacity: 0;
        transform: translateY(-30px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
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
    <h1>🐾 Admin Login</h1>
    <p>Access your control panel securely</p>
  </div>

  <!-- Login Box -->
  <div class="login-box">
    <h2>Admin Login</h2>

    <?php if (!empty($loginMessage)): ?>
      <p class="error-message"><?php echo $loginMessage; ?></p>
    <?php endif; ?>

    <form action="Admin_login.php" method="POST">
      <input type="email" name="email" placeholder="Email" required>
      <input type="password" name="password" placeholder="Password" required>
      <button type="submit">Login</button>
    </form>
  </div>

  <script>
    const slides = document.querySelectorAll('.slide');
    let currentSlide = 0;

    function showNextSlide() {
      slides[currentSlide].classList.remove('active');
      currentSlide = (currentSlide + 1) % slides.length;
      slides[currentSlide].classList.add('active');
    }

    setInterval(showNextSlide, 4000);
  </script>
</body>
</html>
