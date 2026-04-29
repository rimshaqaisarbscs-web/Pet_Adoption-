<?php
session_start();
include 'db.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$message = '';
$success = false;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get form data
    $user_id = $_SESSION['user_id'];
    $applicant_name = $_POST['applicant_name'] ?? '';
    $email = $_POST['email'] ?? '';
    $phone = $_POST['phone'] ?? '';
    $address = $_POST['address'] ?? '';
    $pet_type = $_POST['pet_type'] ?? '';
    $pet_name = $_POST['pet_name'] ?? '';
    $experience = $_POST['experience'] ?? '';
    $reason = $_POST['reason'] ?? '';
    $housing_type = $_POST['housing_type'] ?? '';
    $has_other_pets = $_POST['has_other_pets'] ?? '';

    // Validate required fields
    if (empty($applicant_name) || empty($email) || empty($phone) || empty($address) || empty($pet_type) || empty($reason)) {
        $message = "❌ Please fill in all required fields!";
    } else {
        // Insert into applications table
        $sql = "INSERT INTO applications (user_id, applicant_name, email, phone, address, pet_type, pet_name, experience, reason, housing_type, has_other_pets, status) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'pending')";
        
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("issssssssss", $user_id, $applicant_name, $email, $phone, $address, $pet_type, $pet_name, $experience, $reason, $housing_type, $has_other_pets);
        
        if ($stmt->execute()) {
            $message = "✅ Your adoption application has been submitted successfully! We will contact you soon.";
            $success = true;
        } else {
            $message = "❌ Error submitting application: " . $conn->error;
        }
        $stmt->close();
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Submit Application - Pet Haven</title>
    <link href="https://fonts.googleapis.com/css2?family=Pacifico&family=Roboto:wght@400;700&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Roboto', sans-serif;
            min-height: 100vh;
            color: #333;
            position: relative;
            padding: 40px 0;
        }

        /* Background Slideshow */
        .slideshow {
            position: fixed;
            top: 0;
            left: 0;
            height: 100%;
            width: 100%;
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
            transition: opacity 1.5s ease-in-out;
        }

        .slide.active {
            opacity: 1;
        }

        /* Overlay */
        .overlay {
            position: fixed;
            top: 0;
            left: 0;
            height: 100%;
            width: 100%;
            background-color: rgba(0, 0, 0, 0.4);
            z-index: -1;
        }

        /* Message Styling */
        .message {
            text-align: center;
            padding: 15px;
            margin: 20px auto;
            max-width: 600px;
            border-radius: 8px;
            font-weight: bold;
        }

        .success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .error {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        /* Form Container */
        .form-container {
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(12px);
            padding: 30px;
            border-radius: 16px;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.2);
            width: 90%;
            max-width: 700px;
            margin: 20px auto;
        }

        .form-container h2 {
            text-align: center;
            font-family: 'Pacifico', cursive;
            color: #ff6f61;
            margin-bottom: 20px;
            font-size: 2rem;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            color: #fff;
            font-weight: bold;
        }

        input, select, textarea {
            width: 100%;
            padding: 12px;
            border-radius: 8px;
            border: 1px solid #ddd;
            font-size: 16px;
            background: rgba(255, 255, 255, 0.9);
        }

        textarea {
            resize: vertical;
            min-height: 100px;
        }

        .form-row {
            display: flex;
            gap: 15px;
        }

        .form-row .form-group {
            flex: 1;
        }

        button {
            width: 100%;
            padding: 15px;
            background-color: #ff6f61;
            color: white;
            font-size: 18px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            transition: background-color 0.3s ease;
            font-weight: bold;
        }

        button:hover {
            background-color: #e5534b;
        }

        .back-btn {
            display: inline-block;
            width: auto;
            padding: 10px 20px;
            background-color: #6c757d;
            margin-top: 10px;
            text-decoration: none;
            text-align: center;
        }

        .back-btn:hover {
            background-color: #545b62;
        }

        @media (max-width: 768px) {
            .form-row {
                flex-direction: column;
                gap: 0;
            }
            
            .form-container {
                padding: 20px;
            }
        }
    </style>
</head>
<body>

    <!-- Background Slideshow -->
    <div class="slideshow">
        <div class="slide active" style="background-image: url('images/pet21.jpeg');"></div>
        <div class="slide" style="background-image: url('images/pet42.jpg');"></div>
        <div class="slide" style="background-image: url('images/pet20.jpeg');"></div>
        <div class="slide" style="background-image: url('images/best1.jpg');"></div>
    </div>
    <div class="overlay"></div>

    <!-- Message Display -->
    <?php if (!empty($message)): ?>
        <div class="message <?php echo $success ? 'success' : 'error'; ?>">
            <?php echo $message; ?>
            <?php if ($success): ?>
                <br><a href="dashboard.php" class="back-btn">Go to Dashboard</a>
            <?php endif; ?>
        </div>
    <?php endif; ?>

    <!-- Application Form -->
    <div class="form-container">
        <h2>🐾 Adoption Application Form</h2>
        
        <?php if (empty($message) || !$success): ?>
        <form action="submit_application.php" method="POST">
            <!-- Personal Information -->
            <div class="form-group">
                <label for="applicant_name">Full Name *</label>
                <input type="text" id="applicant_name" name="applicant_name" required 
                       value="<?php echo isset($_SESSION['username']) ? htmlspecialchars($_SESSION['username']) : ''; ?>">
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="email">Email Address *</label>
                    <input type="email" id="email" name="email" required
                           value="<?php echo isset($_SESSION['email']) ? htmlspecialchars($_SESSION['email']) : ''; ?>">
                </div>

                <div class="form-group">
                    <label for="phone">Phone Number *</label>
                    <input type="tel" id="phone" name="phone" required placeholder="+1234567890">
                </div>
            </div>

            <div class="form-group">
                <label for="address">Full Address *</label>
                <textarea id="address" name="address" required placeholder="Your complete address including city and postal code"></textarea>
            </div>

            <!-- Pet Information -->
            <div class="form-row">
                <div class="form-group">
                    <label for="pet_type">Preferred Pet Type *</label>
                    <select id="pet_type" name="pet_type" required>
                        <option value="">Select Pet Type</option>
                        <option value="dog">Dog</option>
                        <option value="cat">Cat</option>
                        <option value="bird">Bird</option>
                        <option value="rabbit">Rabbit</option>
                        <option value="other">Other</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="pet_name">Preferred Pet Name (if any)</label>
                    <input type="text" id="pet_name" name="pet_name" placeholder="e.g., Max, Luna">
                </div>
            </div>

            <!-- Living Situation -->
            <div class="form-row">
                <div class="form-group">
                    <label for="housing_type">Housing Type *</label>
                    <select id="housing_type" name="housing_type" required>
                        <option value="">Select Housing</option>
                        <option value="own_house">Own House</option>
                        <option value="rented_house">Rented House</option>
                        <option value="apartment">Apartment</option>
                        <option value="other">Other</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="has_other_pets">Do you have other pets?</label>
                    <select id="has_other_pets" name="has_other_pets">
                        <option value="no">No</option>
                        <option value="yes">Yes</option>
                    </select>
                </div>
            </div>

            <!-- Experience & Reason -->
            <div class="form-group">
                <label for="experience">Previous Pet Experience</label>
                <textarea id="experience" name="experience" placeholder="Tell us about your experience with pets"></textarea>
            </div>

            <div class="form-group">
                <label for="reason">Why do you want to adopt a pet? *</label>
                <textarea id="reason" name="reason" required placeholder="Please explain your motivation for adoption"></textarea>
            </div>

            <button type="submit">Submit Application</button>
        </form>
        <?php endif; ?>
    </div>

    <!-- Slideshow Script -->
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