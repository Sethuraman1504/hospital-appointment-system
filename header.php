<?php
// header.php
// No session_start() here, assume the main page already started the session
?>

<style>
/* ---------- HEADER STYLES ---------- */

header {
    display: flex
;
    align-items: center;
    justify-content: space-around;
    padding: 0px 50px;
       background: linear-gradient(261deg, #8ed79f, #809fbe);
    /* background-image: url(assets/medical-icons-bg.png); */
    box-shadow: 20px -7px 20px rgba(0, 0, 0, 0.12);
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}

.logo-container {
    display: flex;
    align-items: center;
    gap: 15px;
}

.logo-icon {
    width: 100px; /* Increased size to medium-big */
    height: auto;
    border-radius: 12px;
    box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    transition: transform 0.3s ease;
}

.logo-icon:hover {
    transform: scale(1.05);
}

.logo-text-row {
    display: flex;
    font-family: "Lucida Console", "Courier New", monospace;
    gap: 8px;
    font-weight: 900;
    font-size: 32px;
    user-select: none;
}

.logo-text-care {
    color: #3d8b3d; /* Green */
    font-weight: 900;
    letter-spacing: 1.1px;
}

.logo-text-connect {
    color: #1a55d1; /* Blue */
    font-weight: 900;
    letter-spacing: 1.1px;
}

nav {
    display: flex;
    align-items: center;
    gap: 30px;
    flex-grow: 1;
    justify-content: flex-end;
}

nav a {
    font-weight: 600;
    font-size: 16px;
    color: #222222;
    text-decoration: none;
    padding: 8px 12px;
    border-radius: 8px;
    transition: background-color 0.3s ease, color 0.25s ease;
}

nav a:hover, nav a:focus {
    color: #1a55d1; /* Blue on hover */
    background-color: rgba(26, 85, 209, 0.12);
    outline: none;
}

/* Fixed "profile" text capitalization */
nav a.profile-link {
    text-transform: capitalize;
}

.login-btn {
    padding: 10px 24px;
    background-color: #222222;
    color: white;
    border-radius: 30px;
    font-weight: 700;
    font-size: 14px;
    cursor: pointer;
    border: none;
    display: flex;
    align-items: center;
    gap: 8px;
    text-transform: uppercase;
    transition: background-color 0.3s ease;
    user-select: none;
}

.login-btn:hover {
    background-color: #1a55d1;
}

.login-btn svg {
    width: 16px;
    height: 16px;
    fill: white;
}

/* Responsive adjustments */
@media (max-width: 900px) {
    header {
        padding: 20px 30px;
        flex-wrap: wrap;
        justify-content: center;
    }

    .logo-container {
        margin-bottom: 12px;
        justify-content: center;
        width: 100%;
    }

    nav {
        flex-grow: 0;
        justify-content: center;
        flex-wrap: wrap;
        gap: 20px;
        width: 100%;
    }

    nav a, .login-btn {
        padding: 8px 16px;
        font-size: 14px;
    }
}
</style>

<header>
    <div class="logo-container">
        <img src="assets/logo off.png" alt="Care Connect Logo" class="logo-icon">
        <div class="logo-text-row" aria-label="Care Connect">
            <span class="logo-text-care">Care</span>
            <span class="logo-text-connect">Connect</span>
        </div>
    </div>
    <nav>
        <a href="dashboard.php">Dashboard</a>
        <a href="appointments.php">My Appointments</a>
        <a href="emergency.php">Emergency</a>
        <a href="reviews.php">Reviews</a>
        <a href="profile.php" class="profile-link">Profile</a>
        <a href="logout.php">Logout</a>
    </nav>
</header>