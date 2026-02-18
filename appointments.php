<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

include 'db_connect.php';

// Prevent browser caching
header("Cache-Control: no-cache, must-revalidate");
header("Expires: 0");

$user_id = $_SESSION['user_id'];

// Handle Clear History or Delete Selected
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['clear_history'])) {
        $sql = "DELETE FROM appointments 
                WHERE user_id=? 
                  AND (appointment_date < ? OR status='Cancelled')";
        $stmt = $conn->prepare($sql);
        $today = date('Y-m-d');
        $stmt->bind_param("is", $user_id, $today);
        $stmt->execute();
        $stmt->close();
    }

    if (isset($_POST['delete_selected']) && !empty($_POST['selected_ids'])) {
        $ids = $_POST['selected_ids'];
        $placeholders = implode(',', array_fill(0, count($ids), '?'));
        $types = str_repeat('i', count($ids)) . 'i';
        $params = array_merge($ids, [$user_id]);

        $stmt = $conn->prepare("DELETE FROM appointments WHERE id IN ($placeholders) AND user_id=?");
        $stmt->bind_param($types, ...$params);
        $stmt->execute();
        $stmt->close();
    }
}

// Fetch all appointments
$sql = "SELECT a.id, a.appointment_date, a.appointment_time, a.status, 
               a.fullname, a.email, a.phone, a.service, a.specialization, 
               d.name AS doctor_name, h.name AS hospital_name
        FROM appointments a
        JOIN doctors d ON a.doctor_id = d.id
        LEFT JOIN hospitals h ON d.hospital_id = h.id
        WHERE a.user_id = ?
        ORDER BY a.appointment_date DESC, a.appointment_time DESC";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

$today = date('Y-m-d');
$now   = date('H:i:s');
$appointments = $result->fetch_all(MYSQLI_ASSOC);
$stmt->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>My Appointments</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
<style>
/* ---------- BODY & BACKGROUND ---------- */
body {
    font-family: 'Inter', sans-serif; 
    margin: 0; 
    background: url('assets/dashboard.jpg') no-repeat center center fixed;
    background-size: cover; 
    color: #333;
}
body::before {
    content:'';
    position: fixed; top:0; left:0; width:100%; height:100%;
    background: rgba(11, 10, 10, 0.8); /* light overlay */
    z-index: -1;
}

/* ---------- HEADER ---------- */


/* ---------- APPOINTMENTS ---------- */
h2 { text-align: center; color: #2d89ef; margin: 20px 0; }
.tabs { display: flex; justify-content: center; gap: 15px; margin-bottom: 25px; flex-wrap: wrap; }
.tabs button { padding: 10px 20px; border: none; background: #ddd; border-radius: 20px; cursor: pointer; font-weight: 500; transition: 0.3s; }
.tabs button.active { background: #2d89ef; color: white; }
.tabs button:hover:not(.active) { background: #bbb; color: white; }
.appointments-container { display: flex; flex-wrap: wrap; gap: 20px; justify-content: center; }
.appointment-card { background: #fff; border-radius: 15px; box-shadow: 0 8px 20px rgba(0,0,0,0.1); padding: 20px; width: 300px; position: relative; transition: transform 0.3s, box-shadow 0.3s; }
.appointment-card:hover { transform: translateY(-5px); box-shadow: 0 12px 25px rgba(0,0,0,0.15); }
.status { display:inline-block; padding:5px 10px; border-radius:12px; font-weight:600; font-size:13px; color:white; }
.status-pending { background: orange; }
.status-confirmed { background: green; }
.status-cancelled { background: red; }
.status-upcoming { background: #3498db; }
.past { opacity:0.6; }
.today { border: 2px solid #f1c40f; background:#fff9e6; }
a.cancel-btn { display:inline-block; margin-top:10px; padding:6px 12px; background:#ff4b5c; color:#fff; border-radius:8px; text-decoration:none; font-weight:500; }
a.cancel-btn:hover { background:#e03d4f; }
input[type=checkbox] { margin-right:5px; }
.actions { text-align:center; margin-bottom:20px; }
.actions button { margin:5px; padding:8px 15px; border-radius:12px; border:none; cursor:pointer; font-weight:500; }
#clearHistory { background:#ff4b5c; color:#fff; }
#deleteSelected { background:#2d89ef; color:#fff; }
.actions button:hover { opacity:0.85; }
@media(max-width:700px){ .appointments-container{flex-direction:column;align-items:center;} }
</style>
</head>
<body>

<!-- ---------- HEADER ---------- -->
<?php include 'header.php'; ?>

<h2>My Appointments ❤️</h2>

<div class="tabs">
    <button class="tab-btn active" data-tab="all">All</button>
    <button class="tab-btn" data-tab="upcoming">Upcoming</button>
    <button class="tab-btn" data-tab="past">Past</button>
    <button class="tab-btn" data-tab="cancelled">Cancelled</button>
</div>

<form method="POST" id="appointmentsForm">
    <div class="actions">
        <button type="submit" id="deleteSelected" name="delete_selected">🗑 Delete Selected</button>
        <button type="submit" id="clearHistory" name="clear_history">🧹 Clear History</button>
    </div>

    <div class="appointments-container">
    <?php if (!empty($appointments)) {
        foreach ($appointments as $row) {
            $status = $row['status'] ?: 'Pending';
            if ($status === 'Cancelled') { $tabClass='cancelled'; $cardClass=''; }
            elseif ($row['appointment_date']<$today || ($row['appointment_date']==$today && $row['appointment_time']<$now)) { $tabClass='past'; $cardClass='past'; }
            else { $tabClass='upcoming'; $cardClass='status-upcoming'; }
            if ($row['appointment_date']==$today) { $cardClass .= ' today'; }
    ?>
        <div class="appointment-card <?= $cardClass; ?>" data-tab="<?= $tabClass; ?>">
            <label><input type="checkbox" name="selected_ids[]" value="<?= $row['id']; ?>">Select</label>
            <h3><?= htmlspecialchars($row['doctor_name']); ?></h3>
            <p><strong>Specialization:</strong> <?= htmlspecialchars($row['specialization']); ?></p>
            <p><strong>Hospital:</strong> <?= htmlspecialchars($row['hospital_name']); ?></p>
            <p><strong>Service:</strong> <?= htmlspecialchars($row['service']); ?></p>
            <p><strong>Date:</strong> <?= htmlspecialchars($row['appointment_date']); ?></p>
            <p><strong>Time:</strong> <?= htmlspecialchars($row['appointment_time']); ?></p>
            <span class="status status-<?= strtolower($status); ?>"><?= htmlspecialchars($status); ?></span>
            <?php if ($tabClass === 'upcoming' && $status !== 'Cancelled') { ?>
                <br>
                <a href="cancel_appointment.php?id=<?= $row['id']; ?>" 
                   onclick="return confirm('Are you sure you want to cancel this appointment?');"
                   class="cancel-btn">Cancel</a>
            <?php } ?>
        </div>
    <?php } } else { ?>
        <p style="text-align:center;">No appointments found.</p>
    <?php } ?>
    </div>
</form>

<p style="text-align:center; margin-top:30px;">
    <a href="dashboard.php" style="color:#2d89ef; font-weight:600;">⬅ Back to Dashboard</a>
</p>

<script>
const tabs = document.querySelectorAll('.tab-btn');
const cards = document.querySelectorAll('.appointment-card');

tabs.forEach(tab=>{
    tab.addEventListener('click', ()=>{
        tabs.forEach(t=>t.classList.remove('active'));
        tab.classList.add('active');
        const filter = tab.dataset.tab;
        let visible=0;
        cards.forEach(card=>{
            if(filter==='all' || card.dataset.tab===filter){ card.style.display='block'; visible++; }
            else{ card.style.display='none'; }
        });
        if(visible===0){
            if(!document.querySelector('.empty-msg')){
                const msg=document.createElement('p');
                msg.textContent="No appointments in this category.";
                msg.classList.add('empty-msg');
                msg.style.textAlign="center";
                msg.style.width="100%";
                document.querySelector('.appointments-container').appendChild(msg);
            }
        } else { document.querySelectorAll('.empty-msg').forEach(m=>m.remove()); }
    });
});
</script>

</body>
</html>
<?php $conn->close(); ?>
