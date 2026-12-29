<?php
session_start();
include "db_conn.php";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $student_id = $_POST['student_id'];
    $fullname = $_POST['fullname'];
    $program = $_POST['program'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    if ($password !== $confirm_password) {
        $error = "Passwords do not match!";
    } else {
        $check = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");
        if (mysqli_num_rows($check) > 0) {
            $error = "Email already registered!";
        } else {
            $sql = "INSERT INTO users (student_id, full_name, program, email, password, role) 
                    VALUES ('$student_id', '$fullname', '$program', '$email', '$password', 'student')";
            
            if (mysqli_query($conn, $sql)) {
                header("Location: login.php?success=Account created successfully. Please login.");
                exit();
            } else {
                $error = "Database Error: " . mysqli_error($conn);
            }
        }
    }
}
?>

<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register Account</title>
    <link rel="stylesheet" href="register.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
</head>
<body>
    <div class="register-container">
        <div class="register-form-side">
            <h1 class="register-heading">CREATE ACCOUNT</h1>
            <p class="register-text">Join the student uniform portal now.</p>

            <?php if(isset($error)){ echo "<p style='color:red; text-align:center; font-weight:bold;'>$error</p>"; } ?>

            <form action="register.php" method="POST" class="registration-form">
                
                <div class="form-group">
                    <label>Official Student ID</label>
                    <input type="text" name="student_id" placeholder="e.g., 2024-12345" required>
                </div>
                
                <div class="form-group">
                    <label>Full Name</label>
                    <input type="text" name="fullname" placeholder="Enter your full name" required>
                </div>

                <div class="form-group">
                    <label>Program/Course</label>
                    <select name="program" required>
                        <option value="" disabled selected>Select your course</option>
                        <option value="BSIT">BS Information Technology</option>
                        <option value="BSCE">BS Computer Engineering</option>
                        <option value="BSE">BS Electronics Engineering</option>
                        <option value="BSIE">BS Industrial Engineering</option>
                        <option value="BSC">BS Criminology</option>
                        <option value="BACA">BA Communication</option>
                        <option value="BSN">BS Nursing</option>
                        <option value="BSP">BS Psychology</option>
                        <option value="BSA">BS Accountancy</option>
                        <option value="BSMA">BS Management Accountancy</option>
                        <option value="BSFM">BS Financial Management</option>
                        <option value="BSM">BS Marketing Management</option>
                        <option value="BSHM">BS Hospitality Management</option>
                        <option value="BSTM">BS Tourism Management</option>
                        </select>
                </div>

                <div class="form-group">
                    <label>Email Address</label>
                    <input type="email" name="email" placeholder="Enter your official school email" required>
                </div>

                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password" placeholder="Create a password" required>
                </div>

                <div class="form-group">
                    <label>Confirm Password</label>
                    <input type="password" name="confirm_password" placeholder="Re-enter password" required>
                </div>

                <button type="submit" class="register-btn">Register Account</button>
            </form>

            <p class="login-prompt">
                Already have an account? <a href="login.php" class="login-link">Sign In</a>
            </p>
        </div>

        <div class="image-side">
            <img src="register_pic.png" alt="Students in uniform">
        </div>
    </div>
</body> 
</html>