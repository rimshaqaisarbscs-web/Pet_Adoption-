<?php
session_start();
include 'db.php';

// ✨ Redirect if not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// --- ✨ TIME-BASED GREETING LOGIC ✨ ---
$hour = date('H');
if ($hour < 12) {
    $greeting = "Good Morning";
} elseif ($hour < 17) {
    $greeting = "Good Afternoon";
} else {
    $greeting = "Good Evening";
}

// --- ✨ PROFILE UPDATE & DELETE LOGIC (ORIGINAL) ✨ ---
if (isset($_POST['update_profile'])) {
    $new_username = mysqli_real_escape_string($conn, trim($_POST['new_username'] ?? ''));
    if (strlen($new_username) >= 3) {
        $upd_stmt = $conn->prepare("UPDATE users SET username = ? WHERE ID = ?");
        $upd_stmt->bind_param("si", $new_username, $user_id);
        if ($upd_stmt->execute()) {
            $_SESSION['username'] = $new_username;
            echo "<script>alert('Profile successfully update ho gayi!'); window.location.href='dashboard.php';</script>";
            exit();
        }
    }
}

if (isset($_POST['delete_account'])) {
    $del_req = $conn->prepare("DELETE FROM adoption_requests WHERE user_id = ?");
    $del_req->bind_param("i", $user_id);
    $del_req->execute();
    $del_stmt = $conn->prepare("DELETE FROM users WHERE ID = ?");
    $del_stmt->bind_param("i", $user_id);
    if ($del_stmt->execute()) {
        session_destroy();
        header("Location: index.php");
        exit();
    }
}

// --- ✨ NEW: PET SEARCH LOGIC (AS PER IMAGE_8A39FE.JPG) ✨ ---
$search = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : '';
$filter = isset($_GET['filter']) ? mysqli_real_escape_string($conn, $_GET['filter']) : '';

$pet_query = "SELECT * FROM pets WHERE (pet_name LIKE '%$search%' OR pet_description LIKE '%$search%')";
if ($filter != '') { $pet_query .= " AND pet_type = '$filter'"; }
$pet_result = mysqli_query($conn, $pet_query);

$username = isset($_SESSION['username']) ? $_SESSION['username'] : 'User';
$email = isset($_SESSION['email']) ? $_SESSION['email'] : 'Not Available';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Pet Haven - User Dashboard</title>
  <link href="https://fonts.googleapis.com/css2?family=Pacifico&family=Roboto:wght@400;700&display=swap" rel="stylesheet">
  <style>
    /* Aapka Original Design Bilkul Mehfooz Hy */
    body { margin: 0; font-family: 'Roboto', sans-serif; color: #fff; position: relative; overflow-x: hidden; }
    .slideshow-container { position: fixed; top: 0; left: 0; width: 100%; height: 100vh; z-index: -2; overflow: hidden; }
    .slide { position: absolute; width: 100%; height: 100%; background-size: cover; background-position: center; opacity: 0; transition: opacity 1s ease-in-out; }
    .slide.active { opacity: 1; }
    .overlay { position: fixed; top: 0; left: 0; width: 100%; height: 100vh; background-color: rgba(0,0,0,0.4); z-index: -1; }

    .navbar { display: flex; justify-content: space-between; align-items: center; padding: 15px 30px; background-color: #3CB043; position: sticky; top: 0; z-index: 10; }
    .logo-text { font-family: 'Pacifico', cursive; font-size: 24px; color: #ff6f61; }
    .nav-links { list-style: none; display: flex; gap: 20px; padding: 0; margin: 0; }
    .nav-links li a { text-decoration: none; color: #fff; font-weight: 500; padding: 6px 12px; border-radius: 6px; }
    .nav-links li a:hover { background-color: #ff6f61; }

    .welcome-section { text-align: center; margin-top: 50px; } 
    .welcome-section h1 { font-family: 'Pacifico', cursive; font-size: 3.5rem; color: #ff6f61; text-shadow: 2px 2px 10px rgba(0,0,0,0.5); }
    .hero-btn { background-color: #ff6f61; color: white; padding: 12px 25px; border-radius: 8px; text-decoration: none; display: inline-block; margin-top: 20px; font-weight: bold; }

    .content-section { 
      background: rgba(255, 255, 255, 0.15); backdrop-filter: blur(12px); 
      border: 1px solid rgba(255, 255, 255, 0.2); max-width: 900px; 
      margin: 30px auto; padding: 30px; border-radius: 20px; box-shadow: 0 8px 32px rgba(0,0,0,0.2);
    }
    .content-section h2 { color: #ff6f61; font-family: 'Pacifico', cursive; margin-top: 0; }

    /* ✨ SEARCH BOX & GRID STYLES ✨ */
    .search-container { display: flex; gap: 10px; margin-bottom: 25px; flex-wrap: wrap; }
    .search-input { flex: 1; padding: 12px; border-radius: 8px; border: none; min-width: 250px; }
    .filter-select { padding: 12px; border-radius: 8px; border: none; }
    .btn-search { background-color: #ff6f61; color: white; border: none; padding: 12px 25px; border-radius: 8px; cursor: pointer; font-weight: bold; }

    .pet-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(240px, 1fr)); gap: 20px; margin-top: 20px; }
    .pet-card { background: rgba(255,255,255,0.1); border-radius: 15px; padding: 15px; text-align: center; border: 1px solid rgba(255,255,255,0.1); }
    .pet-card img { width: 100%; height: 160px; object-fit: cover; border-radius: 10px; }
    .pet-card h3 { color: #ffecb3; margin: 10px 0; }
    .adopt-link { color: #b2ff59; text-decoration: none; font-weight: bold; }

    /* Buttons */
    .btn-edit { background-color: #3CB043; color: white; border: none; padding: 10px 20px; border-radius: 8px; cursor: pointer; font-weight: bold; }
    .btn-delete { background-color: #ff3b2e; color: white; border: none; padding: 10px 20px; border-radius: 8px; cursor: pointer; font-weight: bold; margin-left: 10px; }

    #editModal { display: none; position: fixed; z-index: 100; left: 0; top: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.8); }
    .modal-box { background: #fff; color: #333; width: 90%; max-width: 350px; margin: 15% auto; padding: 25px; border-radius: 15px; text-align: center; }
    .modal-box input { width: 90%; padding: 10px; margin: 15px 0; border: 1px solid #ccc; border-radius: 8px; }

    .question-form textarea { width: 100%; padding: 12px; border-radius: 10px; border: none; background: rgba(255,255,255,0.9); }
    .question-form button { background-color: #3CB043; color: white; padding: 10px 25px; border: none; border-radius: 8px; margin-top: 10px; cursor: pointer; font-weight: bold; }

    footer { text-align: center; padding: 20px; background-color: rgba(255,111,97,0.8); color: white; margin-top: 50px; }
  </style>
</head>
<body>

  <div class="slideshow-container">
    <div class="slide active" style="background-image: url('images/pet44.jpg');"></div>
    <div class="slide" style="background-image: url('images/pet8.jpeg');"></div>
    <div class="slide" style="background-image: url('images/pet4.jpg');"></div>
    <div class="slide" style="background-image: url('images/pet30.jpg');"></div>
  </div>
  <div class="overlay"></div>

  <header class="navbar">
    <div class="logo"><span class="logo-text">Pet Haven</span></div>
    <nav>
      <ul class="nav-links">
        <li><a href="#profile">Profile</a></li>
        <li><a href="#available-pets">Search Pets</a></li>
        <li><a href="#adopted-pets">Adopted</a></li>
        <li><a href="logout.php" style="background:#ff3b2e; padding: 5px 15px;">Logout</a></li>
      </ul>
    </nav>
  </header>

  <section class="welcome-section">
    <h1><?php echo $greeting . ", " . htmlspecialchars($username); ?>! 🐾</h1>
    <p>Hum umeed karte hain ke aaj aapko aapka naya behtareen dost mil jaye.</p>
    <a href="AdoptionForm.php" class="hero-btn">Fill Adoption Form</a>
  </section>

  <!-- ✨ PROFILE SECTION (AS IT WAS) ✨ -->
  <section id="profile" class="content-section">
    <h2>My Profile</h2>
    <p><strong>Username:</strong> <?php echo htmlspecialchars($username); ?></p>
    <p><strong>Email:</strong> <?php echo htmlspecialchars($email); ?></p>
    <button class="btn-edit" onclick="document.getElementById('editModal').style.display='block'">Edit Profile</button>
    <form method="POST" style="display:inline;" onsubmit="return confirm('Account delete?');">
        <button type="submit" name="delete_account" class="btn-delete">Delete Account</button>
    </form>
  </section>

  <!-- ✨ NEW SEARCH BOX (RIGHT AFTER PROFILE) ✨ -->
  <section id="available-pets" class="content-section">
    <h2>Find Your Perfect Pet</h2>
    <form method="GET" class="search-container">
        <input type="text" name="search" class="search-input" placeholder="Search by name..." value="<?php echo htmlspecialchars($search); ?>">
        <select name="filter" class="filter-select">
            <option value="">All Pets</option>
            <option value="Dog" <?php if($filter == 'Dog') echo 'selected'; ?>>Dogs</option>
            <option value="Cat" <?php if($filter == 'Cat') echo 'selected'; ?>>Cats</option>
            <option value="Bird" <?php if($filter == 'Bird') echo 'selected'; ?>>Birds</option>
        </select>
        <button type="submit" class="btn-search">Search</button>
    </form>

    <div class="pet-grid">
        <?php while($pet = mysqli_fetch_assoc($pet_result)): ?>
            <div class="pet-card">
                <img src="<?php echo htmlspecialchars($pet['pet_image']); ?>" alt="Pet">
                <h3><?php echo htmlspecialchars($pet['pet_name']); ?></h3>
                <p><?php echo htmlspecialchars($pet['pet_description']); ?></p>
                <a href="AdoptionForm.php?pet=<?php echo urlencode($pet['pet_name']); ?>" class="adopt-link">Adopt Me →</a>
            </div>
        <?php endwhile; ?>
    </div>
  </section>

  <!-- ✨ REST OF THE ORIGINAL SECTIONS ✨ -->
  <section id="adopted-pets" class="content-section">
    <h2>Adopted Pets</h2>
    <p style="opacity: 0.8; font-style: italic;">Aapne abhi tak koi pet adopt nahi kiya.</p>
  </section>

  <section id="question" class="content-section">
    <h2>Ask a Pet Care Question</h2>
    <form class="question-form" action="submit_question.php" method="POST">
      <textarea name="question" rows="3" placeholder="How can we help you?" required></textarea>
      <button type="submit">Submit Question</button>
    </form>
  </section>

  <div id="editModal">
    <div class="modal-box">
        <h3>Edit Username</h3>
        <form method="POST">
            <input type="text" name="new_username" value="<?php echo htmlspecialchars($username); ?>" required>
            <button type="submit" name="update_profile" class="btn-edit">Update</button>
            <button type="button" onclick="document.getElementById('editModal').style.display='none'" style="color:red; margin-top:10px; border:none; background:none; cursor:pointer;">Cancel</button>
        </form>
    </div>
  </div>

  <footer>
    <p>&copy; 2025 Pet Haven | Spreading Love to Every Paw 🐾</p>
  </footer>

  <script>
    const slides = document.querySelectorAll(".slide");
    let current = 0;
    setInterval(() => {
      slides[current].classList.remove("active");
      current = (current + 1) % slides.length;
      slides[current].classList.add("active");
    }, 4500);
  </script>
</body>
</html>