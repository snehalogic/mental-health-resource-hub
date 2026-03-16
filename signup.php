<?php
include 'db_connect.php'; 
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $full_name = $_POST['full_name'];
    $email = $_POST['email'];
    $contact_number = $_POST['contact_number'];
    $mental_health = $_POST['mental_health'];
    $emergency_name = $_POST['emergency_name'];
    $emergency_phone = $_POST['emergency_phone'];

    $sql = "INSERT INTO users (username, password, full_name, email, contact_number, mental_health_issue, emergency_contact_name, emergency_contact_phone)
            VALUES ('$username', '$password', '$full_name', '$email', '$contact_number', '$mental_health', '$emergency_name', '$emergency_phone')";

    if ($conn->query($sql) === TRUE) {
        echo "New record created successfully";
        header("Location: login.html"); 
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }

    $conn->close();
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Signup</title>
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 110vh;
            background: #F8F9FA;
            color: #333;
            margin-bottom: 5px;
        }
        
        html, body {
            height: 100%;
            overflow: hidden; /* Prevents scrolling */
        }

        .form-container {
            background: white;
            padding: 45px;
            border-radius: 30px;
            box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.2);
            width: 600px; 
            text-align: center;
            border: 3px solid #FFD700;
        }

        h2 {
            color: #0057B7;
            margin-bottom: 10px;
        }

        input, select, button {
            width: 100%;
            padding: 10px;
            margin: 4px 0;
            border: none;
            border-radius: 8px;
            font-size: 14px;
        }

        input, select {
            background: #FFF;
            border: 1px solid #ccc;
        }

        /* Scrollable Dropdown */
        select {
            height: 45px;
            overflow-y: auto;
            appearance: none;
            background-color: white;
            width: 620px;
        }

        /* Button Styling */
        button {
            background: #0057B7;
            color: white;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s ease;
        }

        button:hover {
            background: #FFD700;
            color: #0057B7;
        }

        a {
            color: #0057B7;
            font-weight: bold;
            text-decoration: none;
        }

        a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="form-container">
        <h2>Sign Up</h2>
        <form id="signupForm" action="signup.php" method="POST">
    <input type="text" id="signupName" name="full_name" placeholder="Full Name" required>
    <input type="email" id="signupEmail" name="email" placeholder="Email ID" required>
    <input type="password" id="signupPassword" name="password" placeholder="Password" required>
    <input type="text" id="signupContact" name="contact_number" placeholder="Contact Number" required>

    <select id="mentalHealth" name="mental_health" required>
        <option value="">Select an option</option>
        <option value="Depression">Depression</option>
        <option value="Anxiety">Anxiety</option>
        <option value="PTSD">PTSD</option>
        <option value="Borderline Personality Disorder">Borderline Personality Disorder</option>
        <option value="Autism">Autism</option>
        <option value="Obsessive-Compulsive Disorder">Obsessive-Compulsive Disorder</option>
        <option value="Bipolar Disorder">Bipolar Disorder</option>
        <option value="Schizophrenia">Schizophrenia</option>
        <option value="ADHD">Attention-Deficit/Hyperactivity Disorder</option>
        <option value="Substance Use Disorders">Substance Use Disorders(Alcohol Use/Drug Addiction)</option>
        <option value="None">None</option>
    </select>

    <input type="text" id="emergencyName" name="emergency_name" placeholder="Emergency Contact Name" required>
    <input type="text" id="emergencyPhone" name="emergency_phone" placeholder="Emergency Contact Number" required>

    <input type="text" name="username" placeholder="Username" required> 
    
    <button type="submit">Sign Up</button>

    <h3>Or <a href="login.html">Login Here</a></h3>
</form>

    </div>
</body>
</html>
