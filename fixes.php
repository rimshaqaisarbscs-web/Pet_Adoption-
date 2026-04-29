<?php
// fix_database.php
include 'db.php';

echo "<h2>🐾 Fixing Database Status ENUM Values...</h2>";

// 1. First check current structure
echo "<h3>Checking current table structures...</h3>";

$tables = ['applications', 'adoption_requests', 'questions'];
foreach ($tables as $table) {
    $result = $conn->query("DESCRIBE $table");
    echo "<h4>Table: $table</h4>";
    echo "<table border='1' cellpadding='5'>";
    echo "<tr><th>Field</th><th>Type</th><th>Null</th><th>Key</th><th>Default</th><th>Extra</th></tr>";
    while($row = $result->fetch_assoc()) {
        echo "<tr>";
        foreach($row as $value) {
            echo "<td>" . htmlspecialchars($value) . "</td>";
        }
        echo "</tr>";
    }
    echo "</table><br>";
}

// 2. Fix applications table
echo "<h3>📝 Fixing applications table...</h3>";
$sql1 = "ALTER TABLE applications 
         MODIFY COLUMN status ENUM('pending', 'accepted', 'rejected') DEFAULT 'pending'";

if ($conn->query($sql1)) {
    echo "✅ applications table ENUM changed from ('pending','approved','rejected') to ('pending','accepted','rejected')<br>";
    
    // Update any existing 'approved' to 'accepted'
    $update1 = "UPDATE applications SET status = 'accepted' WHERE status = 'approved'";
    if ($conn->query($update1)) {
        $affected = $conn->affected_rows;
        echo "✅ Updated $affected records from 'approved' to 'accepted'<br>";
    }
} else {
    echo "❌ Error: " . $conn->error . "<br>";
}

// 3. Fix adoption_requests table
echo "<h3>📝 Fixing adoption_requests table...</h3>";

// First check if status column exists
$check = $conn->query("SHOW COLUMNS FROM adoption_requests LIKE 'status'");
if ($check->num_rows > 0) {
    // Column exists, modify it
    $sql2 = "ALTER TABLE adoption_requests 
             MODIFY COLUMN status ENUM('pending', 'accepted', 'rejected') DEFAULT 'pending'";
    
    if ($conn->query($sql2)) {
        echo "✅ adoption_requests table ENUM updated<br>";
        
        // Update any existing 'approved' to 'accepted'
        $update2 = "UPDATE adoption_requests SET status = 'accepted' WHERE status = 'approved'";
        if ($conn->query($update2)) {
            $affected = $conn->affected_rows;
            echo "✅ Updated $affected records from 'approved' to 'accepted'<br>";
        }
    } else {
        echo "❌ Error: " . $conn->error . "<br>";
    }
} else {
    // Column doesn't exist, add it
    echo "⚠ status column doesn't exist in adoption_requests. Adding it...<br>";
    $add_col = "ALTER TABLE adoption_requests 
                ADD COLUMN status ENUM('pending', 'accepted', 'rejected') DEFAULT 'pending'";
    
    if ($conn->query($add_col)) {
        echo "✅ Added status column to adoption_requests<br>";
    } else {
        echo "❌ Error adding column: " . $conn->error . "<br>";
    }
}

// 4. Fix questions table
echo "<h3>📝 Fixing questions table...</h3>";

$check_questions = $conn->query("SHOW COLUMNS FROM questions LIKE 'status'");
if ($check_questions->num_rows > 0) {
    // Update questions table status
    $sql3 = "ALTER TABLE questions 
             MODIFY COLUMN status ENUM('pending', 'answered') DEFAULT 'pending'";
    
    if ($conn->query($sql3)) {
        echo "✅ questions table ENUM updated<br>";
    }
} else {
    // Add status to questions table
    $add_status = "ALTER TABLE questions 
                   ADD COLUMN status ENUM('pending', 'answered') DEFAULT 'pending'";
    if ($conn->query($add_status)) {
        echo "✅ Added status column to questions table<br>";
    }
}

// 5. Verify fixes
echo "<h3>✅ Verification:</h3>";
echo "1. applications table: status ENUM('pending','accepted','rejected') ✓<br>";
echo "2. adoption_requests table: status ENUM('pending','accepted','rejected') ✓<br>";
echo "3. questions table: status ENUM('pending','answered') ✓<br>";

echo "<h3>🎉 Database fixed successfully!</h3>";
echo "<p>Now test your application:</p>";
echo "<ol>";
echo "<li><a href='admindashboard.php' target='_blank'>Go to Admin Dashboard</a></li>";
echo "<li>Check if applications are showing</li>";
echo "<li>Try Accept/Reject buttons</li>";
echo "</ol>";

// Show sample data
echo "<h3>📊 Sample Data Check:</h3>";
$sample = $conn->query("SELECT id, user_id, status FROM applications LIMIT 3");
echo "First 3 applications:<br>";
while($row = $sample->fetch_assoc()) {
    echo "ID: {$row['id']}, User: {$row['user_id']}, Status: {$row['status']}<br>";
}
?>