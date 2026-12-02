<?php

//comment out the following 2 lines of code in production - this tells PHP: show all errors instead of hiding them
error_reporting(E_ALL);
ini_set('display_errors', 1);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $full_name = trim($_POST['full_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $message = trim($_POST['message'] ?? '');

    //Validate the data
    if(empty($full_name) || empty($email)) {
        die("Please complete all required fields.");
    }

    //Sanitize the Data
    $full_name = strip_tags($full_name);
    $email = strip_tags($email);
    $message = strip_tags($message);

    //connects to our database
    include 'db_connect.php';

    $sql = "INSERT INTO volunteers_t (full_name, email, message) VALUES (:full_name, :email, :message)";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        ':full_name' => $full_name,
        ':email' => $email,
        ':message' => $message
    ]);

    echo "Thank you. Your volunteer form has been submitted successfully.";

} else {
    echo "No form data submitted.";
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Submission Received</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 700px;
            margin: 40px auto;
            padding: 20px;
        }

        h1 {
            color: #333;
        }

        .output {
            background: #f4f4f4;
            padding: 20px;
            border-radius: 8px;
        }

        p {
            margin: 10px 0;
        }
    </style>
</head>
<body>

    <h1>Form Submission Received</h1>

    <div class="output">
        <p><strong>Full Name:</strong> <?php echo htmlspecialchars($full_name); ?></p>
        <p><strong>Email:</strong> <?php echo htmlspecialchars($email); ?></p>
        <p><strong>Message:</strong> <?php echo nl2br(htmlspecialchars($message)); ?></p>
    </div>

</body>
</html>