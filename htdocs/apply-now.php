<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $fname = htmlspecialchars($_POST['fname']);
    $lname = htmlspecialchars($_POST['lname']);
    $email = htmlspecialchars($_POST['email']);
    $degree = htmlspecialchars($_POST['degree']);
    $studentid = htmlspecialchars($_POST['studentid']);
    $gender = htmlspecialchars($_POST['gender']);
} else {
    echo "<p>No form data submitted.</p>";
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Application Submitted</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #fff5f8;
            margin: 40px;
        }
        .container {
            background-color: #ffffff;
            border-radius: 10px;
            padding: 25px;
            max-width: 600px;
            margin: auto;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        h2 {
            color: #e36d98;
        }
        p {
            font-size: 16px;
        }
        .data {
            background-color: #ffe6ef;
            border: 1px solid #f3b6c4;
            padding: 15px;
            border-radius: 8px;
        }
        footer {
            text-align: center;
            margin-top: 30px;
            font-size: 14px;
            color: #b56b85;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Application Submitted Successfully!</h2>
        <div class="data">
            <p><strong>First Name:</strong> <?php echo $fname; ?></p>
            <p><strong>Last Name:</strong> <?php echo $lname; ?></p>
            <p><strong>Email:</strong> <?php echo $email; ?></p>
            <p><strong>Degree:</strong> <?php echo $degree; ?></p>
            <p><strong>Student ID:</strong> <?php echo $studentid; ?></p>
            <p><strong>Gender:</strong> <?php echo $gender; ?></p>
        </div>
    </div>

    <footer>
        Created by Najla Salem Al-Zahrani – 446005436
    </footer>
</body>
</html>
