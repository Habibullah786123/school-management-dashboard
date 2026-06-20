
<?php
$host = 'localhost';
$db_user = 'root';
$db_password = '';
$db_name = 'user_db';

$conn = new mysqli($host, $db_user, $db_password, $db_name);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if (isset($_POST['submit'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE username='$username'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        if (password_verify($password, $row['password'])) {
            echo "Sign In successful!";
        } else {

            echo "            <!DOCTYPE html>
            <html lang='en'>
            <head>
                <meta charset='UTF-8'>
                <meta name='viewport' content='width=device-width, initial-scale=1.0'>
                <link rel='stylesheet' href='home.css'>
                <title>Sign In</title>
            </head>
            <body>
                <div class='container'>
                <h2>Sign In</h2>
                <form action='signin.php' method='post'>
                    <input type='text' name='username' placeholder='Username' required><br>
                    
                    <input type='password' name='password' placeholder='Password' required><br>
            
                    <input type='submit' value='Sign In' name='submit'>
                    <h2>Invalid password</h2>
                </form>
                <p>Don't have an account?<a href='signup.html'>Sign Up</a></p>
            </div>
            </body>
            </html>";
        }
    } else {
        
        echo " User not found";
    }
}

$conn->close();
?>
