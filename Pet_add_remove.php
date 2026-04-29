<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include 'db.php';
session_start();

// Check if admin is logged in
if ($_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

$message = '';

// Handle add pet form submission
if (isset($_POST['add_pet'])) {
    $pet_name = $_POST['pet_name'] ?? '';
    $pet_type = $_POST['pet_type'] ?? '';
    $pet_age = $_POST['pet_age'] ?? '';
    $pet_image = $_FILES['pet_image']['name'] ?? '';
    $target_dir = "images/pets/";

    if (empty($pet_name) || empty($pet_type) || empty($pet_age) || empty($pet_image)) {
        $message = "Please fill all the fields!";
    } else {
        // Save the image
        $target_file = $target_dir . basename($pet_image);
        if (move_uploaded_file($_FILES['pet_image']['tmp_name'], $target_file)) {
            // Insert pet data into the database
            $query = "INSERT INTO pets (name, type, age, image) VALUES (?, ?, ?, ?)";
            $stmt = $conn->prepare($query);
            $stmt->bind_param("ssis", $pet_name, $pet_type, $pet_age, $pet_image);
            if ($stmt->execute()) {
                $message = "Pet added successfully!";
            } else {
                $message = "Error adding pet!";
            }
            $stmt->close();
        } else {
            $message = "Error uploading image!";
        }
    }
}

// Handle remove pet action
if (isset($_GET['remove_pet'])) {
    $pet_id = $_GET['remove_pet'];
    // Delete pet from the database
    $query = "DELETE FROM pets WHERE id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $pet_id);
    if ($stmt->execute()) {
        $message = "Pet removed successfully!";
    } else {
        $message = "Error removing pet!";
    }
    $stmt->close();
}

// Fetch all pets
$query = "SELECT * FROM pets";
$result = $conn->query($query);
$pets = [];
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $pets[] = $row;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pet Haven - Add/Remove Pet</title>
    <link href="https://fonts.googleapis.com/css2?family=Pacifico&family=Roboto:wght@400;700&display=swap" rel="stylesheet">
    <style>
        /* Same styles as admin dashboard */
        body {
            margin: 0;
            font-family: 'Roboto', sans-serif;
            color: #333;
            position: relative;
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
            width: 100%; height: 100vh;
            background-color: rgba(0,0,0,0.5);
            z-index: -1;
        }
        .navbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 30px;
            background-color: #3CB043;
            position: sticky;
            top: 0;
            z-index: 10;
        }
        .logo {
            display: flex;
            align-items: center;
        }
        .logo-img {
            height: 40px;
            margin-right: 10px;
        }
        .logo-text {
            font-family: 'Pacifico', cursive;
            font-size: 24px;
            color: #ff6f61;
        }
        .nav-links {
            list-style: none;
            display: flex;
            gap: 20px;
        }
        .nav-links li a {
            text-decoration: none;
            color: #333;
            font-weight: 500;
            padding: 6px 12px;
            border-radius: 6px;
        }
        .nav-links li a:hover,
        .nav-links li a.active {
            background-color: #ff6f61;
            color: white;
        }
        .content-section {
            background-color: rgba(255, 255, 255, 0.5);
            backdrop-filter: blur(1px);
            max-width: 900px;
            margin: 40px auto;
            padding: 30px 20px;
            border-radius: 12px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
        }
        footer {
            text-align: center;
            padding: 20px;
            background-color: #ff6f61;
            color: white;
            margin-top: 40px;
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

    <!-- Navbar -->
    <header class="navbar">
        <div class="logo">
            <img src="images/logodog.png" alt="Logo" class="logo-img">
            <span class="logo-text">Pet Haven</span>
        </div>
        <nav>
            <ul class="nav-links">
                <li><a href="admin_dashboard.php">Dashboard</a></li>
                <li><a href="add_remove_pet.php" class="active">Add/Remove Pet</a></li>
            </ul>
        </nav>
    </header>

    <!-- Add/Remove Pet Form -->
    <section class="content-section">
        <h2>Add a New Pet</h2>

        <!-- Display success or error messages -->
        <?php if (!empty($message)): ?>
            <p style="color: yellow; font-weight: bold;"><?php echo $message; ?></p>
        <?php endif; ?>

        <form action="add_remove_pet.php" method="POST" enctype="multipart/form-data">
            <label for="pet_name">Pet Name:</label>
            <input type="text" name="pet_name" id="pet_name" required><br><br>

            <label for="pet_type">Pet Type:</label>
            <input type="text" name="pet_type" id="pet_type" required><br><br>

            <label for="pet_age">Pet Age:</label>
            <input type="number" name="pet_age" id="pet_age" required><br><br>

            <label for="pet_image">Pet Image:</label>
            <input type="file" name="pet_image" id="pet_image" required><br><br>

            <button type="submit" name="add_pet">Add Pet</button>
        </form>

        <h2>Remove a Pet</h2>
        <ul>
            <?php foreach ($pets as $pet): ?>
                <li>
                    <?php echo htmlspecialchars($pet['name']); ?> (<?php echo htmlspecialchars($pet['type']); ?>)
                    <a href="add_remove_pet.php?remove_pet=<?php echo $pet['id']; ?>" style="color: red;">Remove</a>
                </li>
            <?php endforeach; ?>
        </ul>
    </section>

    <footer>
        <p>&copy; 2025 Pet Haven | Admin Dashboard</p>
    </footer>

</body>
</html>

<?php
$conn->close();
?>
