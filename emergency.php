<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

include 'db_connect.php';

// Fetch all hospitals with contact numbers
$sql = "SELECT id, name, contact_number FROM hospitals ORDER BY name ASC";
$result = $conn->query($sql);
$hospitals = $result->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Emergency Hospitals</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
<style>
/* ---------- BODY & BACKGROUND ---------- */
body {
    font-family: 'Inter', sans-serif;
    margin: 0;
    background: url('assets/pexels-shvetsa-6291299.jpg') no-repeat center center fixed;
    background-size: cover;
    color: #333;
    overflow-x: hidden;
}
body::before {
    content: '';
    position: fixed;
    top:0; left:0; width:100%; height:100%;
  
    z-index: -1;
}

/* ---------- HEADER ---------- */
header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 18px 50px;
    background: linear-gradient(90deg,#2d89ef,#4aa0f6);
    color: white;
    position: sticky;
    top: 0;
    z-index: 100;
    box-shadow: 0 6px 20px rgba(0,0,0,0.15);
    border-bottom-left-radius: 15px;
    border-bottom-right-radius: 15px;
}
header .logo { display:flex; align-items:center; font-weight:700; font-size:22px; }
header .logo img { height:42px; margin-right:12px; animation:heartbeat 1.5s infinite; }
@keyframes heartbeat { 0%,100% { transform: scale(1); } 50% { transform: scale(1.25); } }
nav a { margin-left: 25px; font-weight:500; position: relative; transition:0.3s; color:white; }
nav a::after { content:''; position:absolute; bottom:-4px; left:0; width:0; height:2px; background:#ff6b6b; border-radius:2px; transition: width 0.3s; }
nav a:hover::after { width:100%; }
nav a:hover { color:#fff; }

/* ---------- PAGE STYLES ---------- */
h2 {
    text-align: center;
    color:#ababab;
    margin: 25px 0;
    text-shadow: 1px 1px 4px rgba(0,0,0,0.3);
}

/* Container fixed right side */
.container {
    position: fixed;
    top: 120px; /* below header */
    right: 20px;
    width: 320px;
    max-height: 80vh;
    overflow-y: auto;
    display: flex;
    flex-direction: column;
    gap: 15px;
    padding: 10px;
    z-index: 10;
}

/* Modern hospital card */
.hospital-card {
    background: linear-gradient(145deg,#ffffff,#e0f7fa);
    border-radius: 20px;
    box-shadow: 5px 5px 15px rgba(0,0,0,0.15);
    padding: 18px 20px;
    transition: transform 0.3s, box-shadow 0.3s, background 0.3s;
    display: flex;
    flex-direction: column;
    align-items: flex-start;
}
.hospital-card:hover {
    transform: translateX(-10px) scale(1.02);
    box-shadow: 8px 8px 25px rgba(0,0,0,0.2);
    background: linear-gradient(145deg,#e0f7fa,#ffffff);
}
.hospital-card h3 {
    margin: 0 0 10px 0;
    font-size: 18px;
    color: #2c3e50;
}
.call-btn {
    display: inline-block;
    padding: 8px 15px;
    background: #27ae60;
    color: #fff;
    border-radius: 12px;
    text-decoration: none;
    font-weight: 600;
    cursor: pointer;
    transition: 0.3s;
}
.call-btn:hover { background: #1e8449; }
.contact-card {
    display: none;
    margin-top: 8px;
    padding: 8px;
    border-radius: 12px;
    background: #eafaf1;
    font-weight: 600;
    width: 100%;
    text-align: center;
    box-shadow: inset 0 2px 4px rgba(0,0,0,0.1);
}

/* Scrollbar styling */
.container::-webkit-scrollbar {
    width: 8px;
}
.container::-webkit-scrollbar-thumb {
    background: #2d89ef;
    border-radius: 4px;
}
.container::-webkit-scrollbar-track {
    background: rgba(0,0,0,0.05);
}

@media(max-width: 900px){
    .container { position: static; width: 90%; margin: auto; max-height: none; top: auto; right: auto; }
    header { flex-direction: column; padding: 15px; }
    nav a { margin-left: 10px; margin-top: 8px; }
}
</style>
</head>
<body>

<!-- ---------- HEADER ---------- -->
<?php include 'header.php'; ?>

<h2>Emergency Hospitals Nearby 🚨</h2>

<div class="container">
<?php if (!empty($hospitals)) {
    foreach ($hospitals as $h) { ?>
        <div class="hospital-card">
            <h3><?= htmlspecialchars($h['name']); ?></h3>
            <button class="call-btn" data-number="<?= htmlspecialchars($h['contact_number']); ?>">Call Now</button>
            <div class="contact-card" id="contact-<?= $h['id']; ?>"></div>
        </div>
<?php }
} else { ?>
    <p style="text-align:center;">No hospitals found.</p>
<?php } ?>
</div>

<script>
// Toggle contact number display
const callButtons = document.querySelectorAll('.call-btn');
callButtons.forEach(btn => {
    btn.addEventListener('click', () => {
        const card = btn.nextElementSibling;
        if (card.style.display === "block") {
            card.style.display = "none";
        } else {
            card.textContent = "📞 " + btn.getAttribute('data-number');
            card.style.display = "block";
        }
    });
});
</script>

</body>
</html>

<?php $conn->close(); ?>
