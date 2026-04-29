<?php
session_start();
include 'db.php';

// FORCE ADMIN ACCESS
$_SESSION['admin_id'] = 1; 

// HANDLE APPLICATION ACCEPT/REJECT
if (isset($_GET['action'], $_GET['id'])) {
    $id = intval($_GET['id']);
    $action = $_GET['action'];
    if ($action == 'accept') { mysqli_query($conn, "UPDATE adoption_requests SET status='accepted' WHERE id=$id"); } 
    elseif ($action == 'reject') { mysqli_query($conn, "UPDATE adoption_requests SET status='rejected' WHERE id=$id"); }
    header("Location: Admindashboard.php");
    exit;
}

// HANDLE ADMIN REPLY
if (isset($_POST['send_reply'])) {
    $qid = intval($_POST['question_id']);
    $reply = mysqli_real_escape_string($conn, $_POST['reply']);
    mysqli_query($conn, "UPDATE questions SET admin_reply='$reply' WHERE id=$qid");
    header("Location: Admindashboard.php");
    exit;
}

$pending = mysqli_query($conn, "SELECT * FROM adoption_requests WHERE status='pending'");
$questions = mysqli_query($conn, "SELECT * FROM questions ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pet Haven - Admin Control Panel</title>
    <link href="https://fonts.googleapis.com/css2?family=Pacifico&family=Roboto:wght@400;700&display=swap" rel="stylesheet">
    <style>
        body { margin: 0; font-family: 'Roboto', sans-serif; color: #fff; overflow-x: hidden; }

        /* Slideshow Background */
        .slideshow-container {
            position: fixed; top: 0; left: 0; width: 100%; height: 100vh;
            z-index: -2; overflow: hidden;
        }
        .slide {
            position: absolute; width: 100%; height: 100%;
            background-size: cover; background-position: center;
            opacity: 0; transition: opacity 1s ease-in-out;
        }
        .slide.active { opacity: 1; }
        .overlay {
            position: fixed; top: 0; left: 0; width: 100%; height: 100vh;
            background-color: rgba(0,0,0,0.4); z-index: -1;
        }

        /* Sidebar Green Glassy */
        .sidebar {
            width: 260px; height: 100vh;
            background: rgba(60, 176, 67, 0.7); 
            backdrop-filter: blur(15px);
            position: fixed; left: 0; top: 0;
            color: white; padding-top: 20px; z-index: 100;
            border-right: 1px solid rgba(255,255,255,0.2);
        }
        .sidebar h2 { font-family: 'Pacifico', cursive; text-align: center; color: #ff6f61; font-size: 28px; }
        .sidebar a { display: block; color: white; padding: 15px 25px; text-decoration: none; font-weight: 500; transition: 0.3s; }
        .sidebar a:hover { background: rgba(255, 111, 97, 0.8); padding-left: 35px; }

        /* Main Content */
        .main-content { margin-left: 260px; padding: 40px; }

        .top-nav {
            background: rgba(60, 176, 67, 0.6); 
            backdrop-filter: blur(10px);
            padding: 15px; border-radius: 12px;
            text-align: center; color: white; margin-bottom: 30px;
            border: 1px solid rgba(255,255,255,0.2);
        }

        /* ✨ Glassmorphism Section (The portion you wanted) */
        .content-section {
            background: rgba(255, 255, 255, 0.15); /* Transparent white */
            backdrop-filter: blur(12px); /* Blur effect */
            -webkit-backdrop-filter: blur(12px);
            padding: 30px; border-radius: 20px;
            box-shadow: 0 8px 32px 0 rgba(0, 0, 0, 0.37);
            border: 1px solid rgba(255, 255, 255, 0.18); /* Glass border */
            margin-bottom: 40px;
        }

        h2 { font-family: 'Pacifico', cursive; color: #ff6f61; margin-top: 0; text-shadow: 2px 2px 4px rgba(0,0,0,0.3); }

        /* Glassy Tables */
        table { width: 100%; border-collapse: collapse; margin-top: 15px; color: #fff; }
        th { background: rgba(255, 111, 97, 0.8); color: white; padding: 15px; text-align: left; border-radius: 10px 10px 0 0; }
        td { padding: 15px; border-bottom: 1px solid rgba(255,255,255,0.1); background: rgba(0,0,0,0.1); }
        tr:last-child td { border-bottom: none; }

        /* Buttons */
        .btn { padding: 10px 20px; border-radius: 10px; text-decoration: none; font-weight: bold; transition: 0.3s; color: white; }
        .btn-accept { background: #3CB043; border: 1px solid rgba(255,255,255,0.3); }
        .btn-reject { background: #ff6f61; border: 1px solid rgba(255,255,255,0.3); margin-left: 10px; }
        .btn:hover { transform: translateY(-3px); box-shadow: 0 5px 15px rgba(0,0,0,0.3); filter: brightness(1.2); }

        /* Questions Glassy Box */
        .question-card {
            background: rgba(255, 255, 255, 0.1);
            padding: 20px; border-radius: 15px;
            border-left: 6px solid #3CB043; margin-bottom: 20px;
            backdrop-filter: blur(5px);
        }
        .reply-area {
            width: 100%; padding: 12px; border-radius: 10px; 
            border: 1px solid rgba(255,255,255,0.2);
            background: rgba(255,255,255,0.2); color: white;
            margin-top: 10px; outline: none;
        }
        .reply-area::placeholder { color: #ddd; }
        .reply-btn {
            background: #ff6f61; color: white; border: none; padding: 12px 25px;
            border-radius: 10px; cursor: pointer; margin-top: 10px; font-weight: bold;
            box-shadow: 0 4px 10px rgba(0,0,0,0.2);
        }

        footer { text-align: center; padding: 20px; color: rgba(255,255,255,0.7); }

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

    <div class="sidebar">
        <h2>Pet Haven</h2>
        <a href="#">📋 Dashboard</a>
        <a href="#">🐾 Adoption List</a>
        <a href="#">💬 Messages</a>
        <a href="index.php" style="margin-top: 100px; color: #ffccbc;">🚪 Logout</a>
    </div>

    <div class="main-content">
        <div class="top-nav">
            <h1 style="margin:0; font-family: 'Pacifico'; font-size: 35px;">Admin Control Center</h1>
        </div>

        <!-- 🚀 THIS IS THE GLASSY SECTION NOW -->
        <section class="content-section">
            <h2>Pending Applications</h2>
            <?php if (mysqli_num_rows($pending) > 0) { ?>
            <table>
                <thead>
                    <tr>
                        <th>User ID</th>
                        <th>Pet Type</th>
                        <th>Reason</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($app = mysqli_fetch_assoc($pending)) { ?>
                    <tr>
                        <td>#<?= $app['user_id'] ?></td>
                        <td><strong><?= $app['preferred_pet'] ?></strong></td>
                        <td><?= $app['reason'] ?></td>
                        <td>
                            <a href="Admindashboard.php?action=accept&id=<?= $app['id'] ?>" class="btn btn-accept">Accept</a>
                            <a href="Admindashboard.php?action=reject&id=<?= $app['id'] ?>" class="btn btn-reject">Reject</a>
                        </td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
            <?php } else { echo "<p style='text-align:center;'>No pending requests. Rest time! ☕</p>"; } ?>
        </section>

        <section class="content-section">
            <h2>User Inquiries</h2>
            <?php while ($q = mysqli_fetch_assoc($questions)) { ?>
            <div class="question-card">
                <p><strong>From:</strong> <?= $q['user_email'] ?></p>
                <p><strong>Q:</strong> <?= $q['question'] ?></p>
                <div style="background: rgba(60, 176, 67, 0.2); padding: 15px; border-radius: 10px; margin: 10px 0; border: 1px solid rgba(255,255,255,0.1);">
                    <strong>Current Reply:</strong> <?= $q['admin_reply'] ? $q['admin_reply'] : "<i>Waiting for response...</i>" ?>
                </div>
                <form method="POST">
                    <textarea class="reply-area" name="reply" rows="2" placeholder="Write your answer..."><?= $q['admin_reply'] ?></textarea>
                    <input type="hidden" name="question_id" value="<?= $q['id'] ?>">
                    <button name="send_reply" class="reply-btn">Update Reply</button>
                </form>
            </div>
            <?php } ?>
        </section>

        <footer>
            <p>&copy; 2025 Pet Haven Admin | Designed with ❤️</p>
        </footer>
    </div>

    <script>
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