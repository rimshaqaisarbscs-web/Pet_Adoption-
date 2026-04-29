<?php
session_start();
include 'db.php';

if(isset($_POST['submit'])){
    $pet_name = $_POST['pet_name'];
    $pet_age = $_POST['pet_age'];
    $pet_type = $_POST['pet_type'];
    $pet_gender = $_POST['pet_gender'];
    $pet_description = $_POST['pet_description'];

    $pet_image = $_FILES['pet_image']['name'];
    $target_dir = "uploads/pets/";
    $target_file = $target_dir . basename($pet_image);

    if (!file_exists($target_dir)) {
        mkdir($target_dir, 0777, true);
    }

    if (move_uploaded_file($_FILES['pet_image']['tmp_name'], $target_file)) {
        $sql = "INSERT INTO pets (pet_name, pet_age, pet_type, pet_gender, pet_image, pet_description) 
                VALUES ('$pet_name', '$pet_age', '$pet_type', '$pet_gender', '$target_file', '$pet_description')";
        if (mysqli_query($conn, $sql)) {
            echo "<script>alert('✅ Pet added successfully!'); window.location.href='AddPet.php';</script>";
        } else {
            echo "<script>alert('❌ Database error: " . mysqli_error($conn) . "');</script>";
        }
    } else {
        echo "<script>alert('❌ Error uploading image');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Add New Pet - Pet Haven</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link href="https://fonts.googleapis.com/css2?family=Pacifico&family=Roboto:wght@400;700&display=swap" rel="stylesheet">
  <style>
    body {
      margin: 0;
      font-family: 'Roboto', sans-serif;
      color: #333;
    }
    .slideshow-container {
      position: fixed;
      top: 0; left: 0;
      width: 100%; height: 100vh;
      z-index: -2;
      overflow: hidden;
    }
    .slide {
      position: absolute;
      width: 100%;
      height: 100%;
      background-size: cover;
      background-position: center;
      opacity: 0;
      transition: opacity 1s ease-in-out;
    }
    .slide.active {
      opacity: 1;
    }
    .overlay {
      position: fixed;
      top: 0; left: 0;
      width: 100%;
      height: 100vh;
      background-color: rgba(0,0,0,0.5);
      z-index: -1;
    }

    .form-container {
      max-width: 600px;
      margin: 80px auto;
      background-color: rgba(255, 255, 255, 0.6);
      padding: 30px 40px;
      border-radius: 15px;
      box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2);
      backdrop-filter: blur(3px);
    }

    h2 {
      text-align: center;
      color: #ff6f61;
      font-family: 'Pacifico', cursive;
    }

    label {
      display: block;
      margin-top: 15px;
      font-weight: bold;
      color: #333;
    }

    input[type="text"],
    input[type="number"],
    textarea,
    select {
      width: 100%;
      padding: 10px;
      margin-top: 6px;
      border-radius: 8px;
      border: 1px solid #ccc;
      font-size: 1rem;
      font-family: 'Roboto', sans-serif;
    }

    textarea {
      resize: vertical;
    }

    input[type="file"] {
      margin-top: 10px;
    }

    .submit-btn {
      background-color: #ff6f61;
      color: white;
      padding: 12px 25px;
      border: none;
      border-radius: 8px;
      margin-top: 20px;
      font-size: 1.1rem;
      cursor: pointer;
      transition: background-color 0.3s ease;
      display: block;
      width: 100%;
    }

    .submit-btn:hover {
      background-color: #ff3b2e;
    }

    @media (max-width: 768px) {
      .form-container {
        margin: 30px 15px;
        padding: 25px;
      }
    }
  </style>
</head>
<body>

  <!-- Slideshow Background -->
  <div class="slideshow-container">
    <div class="slide active" style="background-image: url('images/pet44.jpg');"></div>
    <div class="slide" style="background-image: url('images/pet8.jpeg');"></div>
    <div class="slide" style="background-image: url('images/pet4.jpg');"></div>
    <div class="slide" style="background-image: url('images/pet30.jpg');"></div>
  </div>
  <div class="overlay"></div>

  <!-- Add Pet Form -->
  <div class="form-container">
    <h2>Add New Pet</h2>
    <form method="POST" enctype="multipart/form-data">
      <label for="pet_name">Pet Name</label>
      <input type="text" name="pet_name" id="pet_name" required>

      <label for="pet_age">Pet Age</label>
      <input type="number" name="pet_age" id="pet_age" required>

      <label for="pet_type">Pet Type</label>
      <select name="pet_type" id="pet_type" required>
        <option value="">-- Select Type --</option>
        <option value="Dog">Dog</option>
        <option value="Cat">Cat</option>
        <option value="Bird">Bird</option>
        <option value="Other">Other</option>
      </select>

      <label for="pet_gender">Pet Gender</label>
      <select name="pet_gender" id="pet_gender" required>
        <option value="">-- Select Gender --</option>
        <option value="Male">Male</option>
        <option value="Female">Female</option>
      </select>

      <label for="pet_description">Description</label>
      <textarea name="pet_description" id="pet_description" rows="4" required></textarea>

      <label for="pet_image">Pet Image</label>
      <input type="file" name="pet_image" id="pet_image" accept="image/*" required>

      <button type="submit" name="submit" class="submit-btn">Add Pet</button>
    </form>
  </div>

  <!-- Slideshow Script -->
  <script>
    const slides = document.querySelectorAll(".slide");
    let currentSlide = 0;

    function showSlide(index) {
      slides.forEach((slide, i) => {
        slide.classList.remove("active");
        if (i === index) slide.classList.add("active");
      });
    }

    setInterval(() => {
      currentSlide = (currentSlide + 1) % slides.length;
      showSlide(currentSlide);
    }, 4000);
  </script>

</body>
</html>
