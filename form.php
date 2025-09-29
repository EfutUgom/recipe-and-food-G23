<?php

// Set database credentials

$host = "localhost";
$username = "your_username";
$password = "your_password";
$database = "your_database";

// Create a new PDO instance
try {
    $pdo = new PDO("mysql:host=$host", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Create the database if it doesn't exist
    $createDbQuery = "CREATE DATABASE IF NOT EXISTS $database";
    $pdo->exec($createDbQuery);

    // Connect to the database
    $pdo = new PDO("mysql:host=$host; dbname = $database", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Create the users table if it doesn't exist
    $createTableQuery = "CREATE TABLE IF NOT EXISTS users (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(50) NOT NULL,
        email VARCHAR(100) NOT NULL,
        password VARCHAR(255) NOT NULL
    )";
    $pdo->exec($createTableQuery);

    // Handle form submission
    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        // Get form data
        $name = $_POST["name"];
        $email = $_POST["email"];
        $password = $_POST["password"];

        // Validate form data
        if (!empty($name) && !empty($email) && !empty($password)) {
            // Insert data into the database
            $insertQuery = "INSERT INTO users (name, email, password) VALUES (:name, :email, :password)";
            $statement = $pdo->prepare($insertQuery);
            $statement->bindParam(":name", $name);
            $statement->bindParam(":email", $email);
            $statement->bindParam(":password", $password);
            $statement->execute();

            // Display success message
            echo "User registered successfully!";
        } else {
            // Display error message
            echo "Please fill in all the fields.";
        }
    }
} catch (PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}
?>

<!-- HTML sign-up form -->
<!DOCTYPE html>
<html>
<head>
    <title>Sign Up Form</title>
</head>
<body>
    <h2>Sign Up</h2>
    <form method="POST" action="">
        <label for="name">Name:</label>
        <input type="text" name="name" id="name" required><br>

        <label for="email">Email:</label>
        <input type="email" name="email" id="email" required><br>

        <label for="password">Password:</label>
        <input type="password" name="password" id="password" required><br>

        <input type="submit" value="Sign Up">
    </form>
</body>
</html>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Colorful Signup Form</title>
  <link rel="stylesheet" href="asset/style/form.css">
</head>
<body>
  <div class="c1">
  <div class="container">
    <div class="image-container">
    </div>
    <div class="form-container">
      <h2>Sign Up</h2>
      <form id="signup-form">
        <input type="text" id="name" placeholder="Name" required>
        <input type="email" id="email" placeholder="Email" required>
        <input type="password" id="password" placeholder="Password" required>
        <button type="submit">Sign Up</button>
      </form>
    </div>
  </div>
  <div class="switch">
    <p class="signinBtn">></p>
    <p class="signinP">Sign in</p>
  </div>
</div>

<!-- sign in section of the code  -->

<div class="c2">
  <div class="switch">
    <p class="signupBtn"><</p>
    <p class="signinP">Sign up</p>
  </div>
  <div class="container">
    <div class="image-container">
    </div>
    <div class="form-container">
      <h2>Sign In</h2>
      <form id="signup-form">
        <input type="email" id="email" placeholder="Email" required>
        <input type="password" id="password" placeholder="Password" required>
        <button type="submit">Sign in</button>
      </form>
    </div>
  </div>
</div>
  <script src="asset/script/validation.js"></script>
</body>
</html>
