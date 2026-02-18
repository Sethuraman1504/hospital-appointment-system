<?php
session_start();
session_unset();
session_destroy();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta http-equiv="refresh" content="3;url=login.html"> <!-- Redirect after 3 seconds -->
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Logout Successful</title>
  <style>
    /* Background image */
    body {
      margin: 0;
      height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background: url('assets/image.png') no-repeat center center/cover; /* <-- replace with your own image */
      overflow: hidden;
    }

    /* Overlay for subtle dark tint */
    .overlay {
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background-color: rgba(0, 0, 0, 0.5);
      z-index: 1;
    }

    /* Message container */
    .message-box {
      position: relative;
      z-index: 2;
      background: rgba(255, 255, 255, 0.15);
      backdrop-filter: blur(10px);
      border-radius: 20px;
      padding: 40px 60px;
      text-align: center;
      color: #fff;
      animation: fadeInUp 1.5s ease-out, fadeOut 1s ease-in 2s forwards;
      box-shadow: 0 0 30px rgba(0, 0, 0, 0.3);
    }

    h2 {
      margin: 0;
      font-size: 1.8rem;
      letter-spacing: 1px;
    }

    p {
      margin-top: 10px;
      font-size: 1rem;
      opacity: 0.9;
    }

    /* Keyframe animations */
    @keyframes fadeInUp {
      0% {
        opacity: 0;
        transform: translateY(40px);
      }
      100% {
        opacity: 1;
        transform: translateY(0);
      }
    }

    @keyframes fadeOut {
      0% {
        opacity: 1;
      }
      100% {
        opacity: 0;
        transform: translateY(-20px);
      }
    }

    /* Floating animation for smooth effect */
    .message-box::after {
      content: '';
      position: absolute;
      top: -20px;
      left: -20px;
      right: -20px;
      bottom: -20px;
      border-radius: 25px;
      background: linear-gradient(45deg, #4facfe, #00f2fe);
      opacity: 0.2;
      filter: blur(30px);
      z-index: -1;
      animation: pulse 2s infinite alternate;
    }

    @keyframes pulse {
      from {
        transform: scale(1);
        opacity: 0.2;
      }
      to {
        transform: scale(1.05);
        opacity: 0.4;
      }
    }
  </style>
</head>
<body>
  <div class="overlay"></div>
  <div class="message-box">
    <h2>Logged Out Successfully</h2>
    <p>Redirecting automatically to the Login Portal...</p>
  </div>
</body>
</html>
