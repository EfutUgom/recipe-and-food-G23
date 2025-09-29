
<?php
// Database connection parameters
$servername = "localhost";
$username = "root";
$password = "";
$database = "foodRecipesUser";

// Create a new database if it doesn't exist
$conn = new mysqli($servername, $username, $password);
$conn->query("CREATE DATABASE IF NOT EXISTS $database");
$conn->select_db($database);

// Create a table if it doesn't exist
$sql = "CREATE TABLE IF NOT EXISTS users (
    id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50) NOT NULL,
    email VARCHAR(50) NOT NULL,
    password VARCHAR(255) NOT NULL
)";
$conn->query($sql);

// Function to validate email format
function validateEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

// Check if the form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST["name"];
    $email = $_POST["email"];
    $password = $_POST["password"];
    
    // Validate email format
    if (!validateEmail($email)) {
        echo "Invalid email format";
    } else {
        // Check if the email is already registered
        $query = "SELECT * FROM users WHERE email = '$email'";
        $result = $conn->query($query);
        
        if ($result->num_rows > 0) {
            echo "Email already registered";
        } else {
            // Insert data into the database
            $insertQuery = "INSERT INTO users (name, email, password) VALUES ('$name', '$email', '$password')";
            if ($conn->query($insertQuery) === TRUE) {
                header("Location:sucesspage.html");
            } else {
                echo "Error: " . $conn->error;
            }
        }
    }
}
?>
        