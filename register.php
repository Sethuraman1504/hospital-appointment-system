<?php
$servername = "localhost";
$username = "root"; 
$password = "";     
$dbname = "user_auth";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) { 
    die("Connection failed: " . $conn->connect_error); 
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user = $_POST['username'];
    $email = $_POST['email'];
    $pass = password_hash($_POST['password'], PASSWORD_DEFAULT);

    // Check if username or email already exists
    $check_sql = "SELECT * FROM users WHERE username=? OR email=?";
    $stmt = $conn->prepare($check_sql);
    $stmt->bind_param("ss", $user, $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if($result->num_rows > 0){
        // Styled error message
        echo '
        <!DOCTYPE html>
        <html lang="en">
        <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Registration Error</title>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
        <style>
        body, html {
            margin: 0;
            height: 100%;
            font-family: "Inter", sans-serif;
            background: linear-gradient(135deg, #f44336 0%, #ff7961 100%);
            display: flex;
            justify-content: center;
            align-items: center;
            color: #fff;
        }
        .message-box {
            background: #ffffffdd;
            color: #222;
            padding: 40px 30px;
            border-radius: 16px;
            text-align: center;
            box-shadow: 0 15px 30px rgba(0,0,0,0.2);
            max-width: 400px;
            width: 90%;
        }
        .message-box h1 {
            font-size: 28px;
            margin-bottom: 15px;
        }
        .message-box p {
            font-size: 16px;
            margin-bottom: 25px;
        }
        .message-box a {
            text-decoration: none;
            color: #fff;
            background: #f44336;
            padding: 12px 25px;
            border-radius: 8px;
            font-weight: 600;
            transition: 0.3s;
        }
        .message-box a:hover {
            background: #d32f2f;
        }
        </style>
        </head>
        <body>
            <div class="message-box">
                <h1>Registration Failed!</h1>
                <p>Username or Email already exists. Please try a different one.</p>
                <a href="register.html">Go Back</a>
            </div>
        </body>
        </html>
        ';
    } else {
        // Insert new user
        $sql = "INSERT INTO users (username, email, password) VALUES (?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sss", $user, $email, $pass);

        if ($stmt->execute()) {
            echo '
            <!DOCTYPE html>
            <html lang="en">
            <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>Registration Successful</title>
            <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
            <style>
            body, html {
                margin: 0;
                height: 100%;
                font-family: "Inter", sans-serif;
                background: linear-gradient(135deg, #4caf50 0%, #2196f3 100%);
                display: flex;
                justify-content: center;
                align-items: center;
                color: #fff;
            }
            .message-box {
                background: #ffffffdd;
                color: #222;
                padding: 40px 30px;
                border-radius: 16px;
                text-align: center;
                box-shadow: 0 15px 30px rgba(0,0,0,0.2);
                max-width: 400px;
                width: 90%;
            }
            .message-box h1 {
                font-size: 28px;
                margin-bottom: 15px;
            }
            .message-box p {
                font-size: 16px;
                margin-bottom: 25px;
            }
            .message-box a {
                text-decoration: none;
                color: #fff;
                background: #4caf50;
                padding: 12px 25px;
                border-radius: 8px;
                font-weight: 600;
                transition: 0.3s;
            }
            .message-box a:hover {
                background: #2196f3;
            }
            </style>
            </head>
            <body>
                <div class="message-box">
                    <h1>Registration Successful!</h1>
                    <p>Welcome, '.$user.'! Your account has been created successfully.</p>
                    <a href="login.html">Login Now</a>
                </div>
            </body>
            </html>
            ';
        } else {
            echo "Error: " . $stmt->error;
        }
    }
}

$conn->close();
?>
