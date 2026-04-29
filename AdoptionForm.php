<?php
session_start();
include 'db.php'; // Database connection

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    die("❌ Please login to submit an adoption request.");
}

$user_id = $_SESSION['user_id'];

// Fetch logged-in user data
$sql = "SELECT username, email FROM users WHERE ID = $user_id";
$result = mysqli_query($conn, $sql);
$user_data = mysqli_fetch_assoc($result);

if(isset($_POST['submit'])) {
    // Get form data
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $address = mysqli_real_escape_string($conn, $_POST['address']);
    $preferred_pet = mysqli_real_escape_string($conn, $_POST['pet']);
    $reason = mysqli_real_escape_string($conn, $_POST['reason']);

    // Updated SQL: include name and email for admin view
    $sql = "INSERT INTO adoption_requests (user_id, name, email, phone, address, preferred_pet, reason)
            VALUES ('$user_id', '$name', '$email', '$phone', '$address', '$preferred_pet', '$reason')";

    if (mysqli_query($conn, $sql)) {
        // ✅ FIXED: Changed 'userdashboard.php' to 'dashboard.php'
        echo "<script>alert('✅ Your adoption request has been submitted successfully!'); window.location.href='dashboard.php';</script>";
    } else {
        echo "<script>alert('❌ Error: " . addslashes(mysqli_error($conn)) . "');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Pet Haven - Adoption Form</title>
  <link href="https://fonts.googleapis.com/css2?family=Pacifico&family=Roboto:wght@400;700&display=swap" rel="stylesheet">
  <style>
    /* Design remains exactly as you had it */
    * {margin:0; padding:0; box-sizing:border-box;}
    body {font-family:'Roboto', sans-serif; min-height:100vh; padding:40px 0; color:#333; position:relative;}
    .slideshow {position:fixed; top:0; left:0; width:100%; height:100%; z-index:-2; overflow:hidden;}
    .slide {position:absolute; width:100%; height:100%; background-size:cover; background-position:center; opacity:0; transition: opacity 1.5s ease-in-out;}
    .slide.active {opacity:1;}
    .overlay {position:fixed; top:0; left:0; width:100%; height:100%; background-color:rgba(0,0,0,0.4); z-index:-1;}
    .quote-box {text-align:center; padding:20px 10px; margin-bottom:10px; color:#fff; font-size:1.8em; font-family:'Pacifico', cursive; text-shadow:2px 2px 6px rgba(0,0,0,0.6);}
    .form-container {background: rgba(255,255,255,0.15); backdrop-filter: blur(12px); padding:30px; border-radius:16px; box-shadow:0 8px 24px rgba(0,0,0,0.2); width:90%; max-width:600px; margin:0 auto;}
    .form-container h2 {text-align:center; font-family:'Pacifico', cursive; color:#ff6f61; margin-bottom:20px;}
    .form-group {margin-bottom:15px;}
    label {display:block; margin-bottom:6px; color:#fff;}
    input, select, textarea {width:100%; padding:12px; border-radius:8px; border:none; font-size:16px;}
    textarea {resize: vertical; min-height:80px;}
    button {width:100%; padding:12px; background-color:#ff6f61; color:white; font-size:16px; border:none; border-radius:8px; cursor:pointer; transition: background-color 0.3s ease;}
    button:hover {background-color:#e5534b;}
    @media (max-width:600px){.form-container{padding:20px;}.quote-box{font-size:1.4em;}}
  </style>
</head>
<body>

  <div class="slideshow">
    <div class="slide active" style="background-image: url('images/pet21.jpeg');"></div>
    <div class="slide" style="background-image: url('images/pet42.jpg');"></div>
    <div class="slide" style="background-image: url('images/pet20.jpeg');"></div>
    <div class="slide" style="background-image: url('images/best1.jpg');"></div>
  </div>
  <div class="overlay"></div>

  <div class="quote-box">
    "A pet is not just a friend, it's a family waiting to be loved. 🐾"
  </div>

  <div class="form-container">
    <h2>Adoption Application</h2>
    <form action="" method="POST">
      <div class="form-group">
        <label for="name">Full Name</label>
        <input type="text" name="name" id="name" required value="<?php echo htmlspecialchars($user_data['username'] ?? ''); ?>">
      </div>
      <div class="form-group">
        <label for="email">Email Address</label>
        <input type="email" name="email" id="email" required value="<?php echo htmlspecialchars($user_data['email'] ?? ''); ?>">
      </div>
      <div class="form-group">
        <label for="phone">Phone Number</label>
        <input type="tel" name="phone" id="phone" required placeholder="e.g. +1234567890">
      </div>
      <div class="form-group">
        <label for="address">Home Address</label>
        <textarea name="address" id="address" required placeholder="Your complete address"></textarea>
      </div>
      <div class="form-group">
        <label for="pet">Preferred Pet</label>
        <select name="pet" id="pet" required>
          <option value="">-- Select --</option>
          <option value="Dog">Dog</option>
          <option value="Cat">Cat</option>
          <option value="Parrot">Parrot</option>
          <option value="Others">Others</option>
        </select>
      </div>
      <div class="form-group">
        <label for="reason">Why do you want to adopt?</label>
        <textarea name="reason" id="reason" required placeholder="Tell us your motivation"></textarea>
      </div>
      <button type="submit" name="submit">Submit Application</button>
    </form>
  </div>

  <script>
    const slides = document.querySelectorAll('.slide');
    let current = 0;
    setInterval(() => {
      slides[current].classList.remove('active');
      current = (current + 1) % slides.length;
      slides[current].classList.add('active');
    }, 4000);
  </script>

</body>
</html>