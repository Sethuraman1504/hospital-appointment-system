<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
include 'db_connect.php';
$user_id = $_SESSION['user_id'];

// Fetch user info
$stmt = $conn->prepare("SELECT username,email,phone,profile_image,dob,address FROM users WHERE id=?");
$stmt->bind_param("i",$user_id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
$stmt->close();

if ($user['profile_image'] && !file_exists('uploads/'.$user['profile_image'])) {
    $user['profile_image'] = null;
}

// Fetch appointments
$stmt2 = $conn->prepare("SELECT appointment_date,appointment_time,service,doctor_id,status FROM appointments WHERE user_id=? ORDER BY appointment_date ASC");
$stmt2->bind_param("i",$user_id);
$stmt2->execute();
$appointments = $stmt2->get_result()->fetch_all(MYSQLI_ASSOC);
$totalAppointments = count($appointments);
$stmt2->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Patient Dashboard</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<style>
*{box-sizing:border-box;margin:0;padding:0;font-family:'Inter',sans-serif;}
body{
    background: url('assets/image 2.jpg') no-repeat center center fixed;
    background-size: cover;
    color:#333;
    min-height:100vh;
}
body::before{
    content:'';
    position:fixed;
    top:0; left:0;
    width:100%; height:100%;
    background: rgba(11,10,10,0.8);
    z-index:-1;
}

/* ---------- PAGE ---------- */
h1{ text-align:center; color:#2d89ef; margin-top:20px; font-family:'Inter',sans-serif; }
.container{ max-width:1200px; margin:40px auto; padding:0 20px; display:flex; flex-wrap:wrap; gap:30px; justify-content:center;}

/* ---------- PROFILE CARD ---------- */
.profile-card{background:#fff;border-radius:25px;padding:30px;display:flex;gap:30px;flex:1;min-width:300px;box-shadow:0 10px 30px rgba(0,0,0,0.08);transition:0.3s;}
.profile-card:hover{box-shadow:0 15px 40px rgba(0,0,0,0.15);}
.profile-left{display:flex;flex-direction:column;align-items:center;gap:15px;position:relative;}
.profile-left img{width:150px;height:150px;border-radius:50%;object-fit:cover;border:4px solid #2d89ef;transition:0.3s;cursor:pointer;}
.profile-left img:hover{transform:scale(1.05);}
.edit-icon{position:absolute;bottom:0;right:0;background:#2d89ef;color:#fff;width:40px;height:40px;display:flex;align-items:center;justify-content:center;border-radius:50%;cursor:pointer;font-size:18px;box-shadow:0 5px 15px rgba(0,0,0,0.2);}
.edit-icon:hover{background:#1b5bbf;transform:scale(1.1);}
.profile-right{flex:1;display:flex;flex-direction:column;gap:15px;}
.info-field{display:flex;align-items:center;gap:10px;background:#f8f9fc;padding:10px 15px;border-radius:12px;transition:0.3s;}
.info-field:hover{background:#e6f0ff;}
.info-field strong{color:#2d89ef;width:100px;}
.info-field span{flex:1;}
.info-field input{flex:1;display:none;padding:8px;border-radius:8px;border:1px solid #ccc;}
.save-btn{margin-top:15px;background:#2d89ef;color:#fff;padding:12px 25px;border:none;border-radius:12px;font-size:15px;cursor:pointer;display:none;align-self:flex-end;transition:0.3s;}
.save-btn:hover{background:#1b5bbf;}
.total-appointments{margin-top:20px;font-weight:600;color:#2d89ef;font-size:16px;text-align:center;}

/* ---------- TABS ---------- */
.tabs{display:flex;gap:20px;justify-content:center;flex-wrap:wrap;margin:20px 0;}
.tab-btn{flex:0 0 150px;text-align:center;padding:10px 0;font-size:14px;border-radius:15px;border:2px solid #2d89ef;background:#fff;color:#2d89ef;font-weight:600;cursor:pointer;transition:0.3s all;}
.tab-btn.active{background: linear-gradient(135deg,#2d89ef,#1b5bbf);color:#fff;transform: scale(1.05);box-shadow:0 6px 15px rgba(45,137,239,0.3);}
.tab-btn:hover{background: linear-gradient(135deg,#2d89ef,#1b5bbf);color:#fff;transform: scale(1.05);}

/* ---------- APPOINTMENTS ---------- */
.appointments-container{display:flex;flex-wrap:wrap;justify-content:center;gap:20px;margin-bottom:40px;opacity:0;transform:translateY(20px);transition:all 0.5s ease;}
.appointments-container.show{opacity:1;transform:translateY(0);}
.appointment-card{background: linear-gradient(135deg,#ffffff,#f0f4ff);padding:20px;border-radius:20px;display:flex;flex-direction:column;align-items:center;text-align:center;box-shadow:0 6px 20px rgba(0,0,0,0.08);transition: transform 0.3s ease, box-shadow 0.3s ease, background 0.3s ease;}
.appointment-card:hover{transform: translateY(-10px) rotateZ(-1deg);box-shadow:0 15px 35px rgba(0,0,0,0.15);background: linear-gradient(135deg,#e6f0ff,#d0e2ff);}
.appointment-card .service-icon{font-size:40px;margin-bottom:10px;color:#2d89ef;}
.appointment-card h4{margin:5px 0;font-size:16px;color:#2d89ef;}
.appointment-card p{margin:3px 0;font-size:14px;}
.status{padding:6px 14px;border-radius:20px;font-weight:600;color:#fff;font-size:13px;margin-top:8px;}
.status-Pending{background:#f39c12;}
.status-Confirmed{background:#27ae60;}
.status-Cancelled{background:#c0392b;}

@media(max-width:900px){.container{flex-direction:column;align-items:center;}.profile-card{flex-direction:column;align-items:center;}}
</style>
</head>
<body>

<!-- ---------- HEADER ---------- -->
<?php include 'header.php'; ?>

<h1>Profile</h1>
<div class="container">
    <div class="profile-card">
        <div class="profile-left">
            <img src="<?= $user['profile_image'] ? 'uploads/'.$user['profile_image'] : 'uploads/default.png'; ?>" id="profileImage">
            <div class="edit-icon" id="profileEdit">&#9998;</div>
            <input type="file" id="profileUpload" accept="image/*" style="display:none;">
        </div>
        <div class="profile-right">
            <div class="info-field"><strong>Name</strong><span id="usernameText"><?= htmlspecialchars($user['username']); ?></span><input type="text" id="usernameInput" value="<?= htmlspecialchars($user['username']); ?>"></div>
            <div class="info-field"><strong>DOB</strong><span id="dobText"><?= $user['dob']; ?></span><input type="date" id="dobInput" value="<?= $user['dob']; ?>"></div>
            <div class="info-field"><strong>Email</strong><span id="emailText"><?= htmlspecialchars($user['email']); ?></span><input type="email" id="emailInput" value="<?= htmlspecialchars($user['email']); ?>"></div>
            <div class="info-field"><strong>Address</strong><span id="addressText"><?= htmlspecialchars($user['address']); ?></span><input type="text" id="addressInput" value="<?= htmlspecialchars($user['address']); ?>"></div>
            <div class="info-field"><strong>Contact</strong><span id="phoneText"><?= htmlspecialchars($user['phone']); ?></span><input type="text" id="phoneInput" value="<?= htmlspecialchars($user['phone']); ?>"></div>
            <button class="save-btn" id="saveBtn">Save Changes</button>
            <div class="total-appointments">Total Appointments: <?= $totalAppointments; ?></div>
        </div>
    </div>
</div>

<!-- Tabs & Appointments -->
<div class="tabs">
    <button class="tab-btn active" data-tab="future">Future Visits (<span id="futureCount"><?= $totalAppointments ? count(array_filter($appointments,function($a){ return $a['appointment_date']>=date('Y-m-d'); })) : 0; ?></span>)</button>
    <button class="tab-btn" data-tab="past">Past Visits (<span id="pastCount"><?= $totalAppointments ? count(array_filter($appointments,function($a){ return $a['appointment_date']<date('Y-m-d'); })) : 0; ?></span>)</button>
</div>

<div class="appointments-container" id="appointmentsContainer">
<?php
$today = date('Y-m-d');
foreach($appointments as $appt){
    $tab = ($appt['appointment_date'] >= $today) ? 'future' : 'past';
    $stmt3 = $conn->prepare("SELECT name FROM doctors WHERE id=?");
    $stmt3->bind_param("i",$appt['doctor_id']); 
    $stmt3->execute();
    $doc_name = $stmt3->get_result()->fetch_assoc()['name']; 
    $stmt3->close();
?>
    <div class="appointment-card" data-tab="<?= $tab;?>">
        <div class="service-icon">🩺</div>
        <h4><?= htmlspecialchars($appt['service']); ?></h4>
        <p>Doctor: <?= htmlspecialchars($doc_name); ?></p>
        <p><span>📅</span> <?= date('d M, Y', strtotime($appt['appointment_date'])); ?> | <span>⏰</span> <?= $appt['appointment_time']; ?></p>
        <span class="status status-<?= $appt['status']; ?>"><?= $appt['status']; ?></span>
    </div>
<?php } ?>
</div>

<script>
/* Tabs & Appointments Filtering */
const tabs = document.querySelectorAll('.tab-btn');
const cards = document.querySelectorAll('.appointment-card');
window.addEventListener('load', () => {
    document.getElementById('appointmentsContainer').classList.add('show');
});
tabs.forEach(tab=>{
    tab.addEventListener('click',()=>{
        tabs.forEach(t=>t.classList.remove('active'));
        tab.classList.add('active');
        const activeTab = tab.dataset.tab;
        cards.forEach(c=>{
            c.style.display = (c.dataset.tab === activeTab) ? 'flex' : 'none';
        });
    });
});

/* Profile Edit & Save */
const profileEdit = document.getElementById('profileEdit');
const profileUpload = document.getElementById('profileUpload');
const profileImage = document.getElementById('profileImage');
const saveBtn = document.getElementById('saveBtn');
const fields = ['username','dob','email','address','phone'];

profileEdit.addEventListener('click', ()=>{
    fields.forEach(f=>{
        document.getElementById(f+'Text').style.display='none';
        document.getElementById(f+'Input').style.display='inline-block';
    });
    saveBtn.style.display='inline-block';
});
profileUpload.addEventListener('change', ()=>{
    const file = profileUpload.files[0];
    if(file){
        const reader = new FileReader();
        reader.onload = e => profileImage.src = e.target.result;
        reader.readAsDataURL(file);
    }
});
profileImage.addEventListener('dblclick', ()=> profileUpload.click());

saveBtn.addEventListener('click', ()=>{
    const formData = new FormData();
    fields.forEach(f => formData.append(f,document.getElementById(f+'Input').value));
    if(profileUpload.files[0]) formData.append('profile_image',profileUpload.files[0]);
    fetch('update_profile.php',{method:'POST',body:formData})
    .then(res=>res.json())
    .then(data=>{
        if(data.status==='success'){
            fields.forEach(f=>{
                const val = document.getElementById(f+'Input').value;
                document.getElementById(f+'Text').innerText = val;
                document.getElementById(f+'Text').style.display='inline-block';
                document.getElementById(f+'Input').style.display='none';
            });
            if(data.profile_image) profileImage.src = data.profile_image;
            saveBtn.style.display='none';
            alert('Profile updated successfully');
        } else alert(data.message||'Error updating profile');
    }).catch(()=>alert('AJAX error'));
});
</script>

</body>
</html>

<?php $conn->close(); ?>
