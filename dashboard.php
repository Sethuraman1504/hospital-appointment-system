<?php
session_start();
// Check user session
if (!isset($_SESSION['username']) || !isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>HealthyLife Hospital Dashboard</title>
<link rel="stylesheet" href="header.css">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

<style>
/* ---------- BASE STYLES ---------- */
* { margin:0; padding:0; box-sizing:border-box; font-family:'Inter', sans-serif; }
body { background: url('assets/hospital-bg.png') no-repeat center center fixed; background-size: cover; scroll-behavior:smooth; }
body::before { content:''; position: fixed; top:0; left:0; width:100%; height:100%; background: rgba(11, 10, 10, 0.8); z-index: -1; }
a { text-decoration:none; color:inherit; }
h1,h2,h3,h4,h5,h6 { font-weight:600; }


/* ---------- HEADER ---------- */
/*  */

/* ---------- MAIN CONTAINER ---------- */
.main { display:flex; flex-direction:column; gap:60px; margin:40px auto; max-width:1200px; padding:0 20px; }

/* ---------- HERO + SERVICES ---------- */
.hero-section { display:flex; flex-wrap:wrap; gap:40px; align-items:center; }
.hero-img { flex:1; min-width:300px; border-radius:25px; overflow:hidden; box-shadow:0 10px 30px rgba(0,0,0,0.2); }
.hero-img img { width:100%; max-height:400px; object-fit:cover; border-radius:25px; transition:transform 0.5s; }
.hero-img img:hover { transform:scale(1.05); }

.services { flex:1; min-width:280px; display:grid; grid-template-columns:1fr; gap:20px; }
.service-card {
    display:flex; gap:18px; padding:22px; border-radius:20px; background:rgba(255,255,255,0.85);
    backdrop-filter:blur(12px); box-shadow:0 8px 25px rgba(0,0,0,0.08); align-items:center;
    transition:0.4s ease; opacity:0; transform:translateY(25px); animation:fadeIn 0.8s forwards;
}
.service-card span { font-size:36px; animation:heartbeat 1.5s infinite; }
.service-card div h4 { margin:0; color:#2d89ef; font-size:20px; }
.service-card div p { margin:4px 0 0; font-size:14px; color:#555; line-height:1.5; }
.service-card:hover { transform:translateY(-5px) scale(1.03); box-shadow:0 12px 30px rgba(0,0,0,0.15); }

/* ---------- STATS ---------- */
.stats { display:grid; grid-template-columns:repeat(auto-fit,minmax(180px,1fr)); gap:25px; }
.stat-box {
    padding:25px; border-radius:20px; background:rgba(255,255,255,0.85); backdrop-filter:blur(12px);
    text-align:center; box-shadow:0 8px 25px rgba(0,0,0,0.08); transition:0.3s; opacity:0; transform:translateY(25px); animation:fadeIn 0.8s forwards;
}
.stat-box:hover { transform:translateY(-5px) scale(1.03); box-shadow:0 12px 30px rgba(0,0,0,0.12); }
.stat-box h2 { color:#2d89ef; font-size:28px; margin-bottom:8px; }
.stat-box p { font-size:14px; color:#444; }

/* ---------- APPOINTMENT FORM (MULTI-STEP) ---------- */
.appointment-section { display:flex; flex-wrap:wrap; gap:40px; align-items:center; }
.img-box { flex:1; min-width:300px; max-height:400px; border-radius:20px; overflow:hidden; }
.img-box img { width:100%; max-height:100%; object-fit:cover; filter:brightness(85%); transition:0.4s; border-radius:20px; }
.img-box img:hover { transform:scale(1.05); }

.form-box { flex:1; min-width:300px; max-width:500px; margin:auto; background: rgba(255,255,255,0.85); padding:35px; border-radius:25px; backdrop-filter:blur(12px); box-shadow:0 10px 30px rgba(0,0,0,0.12); }
.form-box h2 { color:#2d89ef; margin-bottom:25px; font-size:22px; font-weight:600; text-align:center; }
.form-step { display:none; flex-direction:column; gap:15px; }
.form-step.active { display:flex; }
button.next, button.prev { background:#2d89ef; color:#fff; border:none; padding:12px; border-radius:10px; cursor:pointer; transition:0.3s; }
button.next:hover, button.prev:hover { background:#1e5db3; }
.steps-indicator { display:flex; justify-content:space-between; margin-bottom:20px; }
.steps-indicator div { width:30px; height:30px; border-radius:50%; background:#ccc; display:flex; align-items:center; justify-content:center; color:white; font-weight:bold; }
.steps-indicator div.active { background:#2d89ef; }
.form-box input, .form-box select { width:100%; padding:15px; margin:12px 0; border-radius:12px; border:1px solid #ccc; font-size:15px; transition:0.3s; }
.form-box input:focus, .form-box select:focus { outline:none; border-color:#2d89ef; box-shadow:0 0 12px rgba(45,137,239,0.3); }

/* ---------- FOOTER REVIEWS ---------- */
footer { margin:50px auto 30px; padding:35px; border-radius:25px; background:rgba(255,255,255,0.85); backdrop-filter:blur(12px); box-shadow:0 10px 30px rgba(0,0,0,0.12); max-width:1200px; }
footer h3 { color:#2d89ef; margin-bottom:18px; font-size:20px; font-weight:600; text-align:center; }
.review-slider { display:flex; overflow-x:auto; gap:20px; padding-bottom:10px; scroll-behavior:smooth; }
.review-card { min-width:250px; padding:18px; border-radius:18px; background:rgba(227,242,253,0.6); box-shadow:0 6px 15px rgba(0,0,0,0.08); flex-shrink:0; transition:0.3s; }
.review-card:hover { transform:translateY(-3px) scale(1.02); box-shadow:0 10px 20px rgba(0,0,0,0.15); }
.review-slider::-webkit-scrollbar { display:none; }

/* ---------- BOOK APPOINTMENT BUTTON (Unique Design) ---------- */
button[type="submit"] {
  background: linear-gradient(135deg, #2d89ef, #00c6ff);
  color: #fff;
  border: none;
  padding: 14px 20px;
  border-radius: 12px;
  cursor: pointer;
  font-size: 16px;
  font-weight: 600;
  letter-spacing: 0.5px;
  box-shadow: 0 8px 20px rgba(45, 137, 239, 0.35);
  transition: all 0.4s ease;
  position: relative;
  overflow: hidden;
  isolation: isolate;
}

/* Floating shine animation on hover */
button[type="submit"]::before {
  content: "";
  position: absolute;
  top: 0;
  left: -75%;
  width: 50%;
  height: 100%;
  background: rgba(255, 255, 255, 0.4);
  transform: skewX(-25deg);
  transition: left 0.6s ease;
  z-index: 0;
}

/* Glow ring behind the button */
button[type="submit"]::after {
  content: "";
  position: absolute;
  inset: 0;
  border-radius: 12px;
  background: linear-gradient(45deg, #2d89ef, #00f2fe, #2d89ef);
  opacity: 0.3;
  filter: blur(8px);
  z-index: -1;
  animation: glowPulse 2.5s infinite ease-in-out;
}

/* Hover animation */
button[type="submit"]:hover {
  transform: translateY(-4px);
  box-shadow: 0 12px 25px rgba(0, 198, 255, 0.4);
  background: linear-gradient(135deg, #00c6ff, #2d89ef);
}

button[type="submit"]:hover::before {
  left: 130%;
}

/* Subtle glowing pulse animation */
@keyframes glowPulse {
  0%, 100% { opacity: 0.3; transform: scale(1); }
  50% { opacity: 0.6; transform: scale(1.05); }
}



/* ---------- ANIMATIONS ---------- */
@keyframes fadeIn { from {opacity:0; transform:translateY(25px);} to{opacity:1; transform:translateY(0);} }
@media(max-width:900px){ .hero-section,.appointment-section,.stats,.services{ flex-direction:column; } }
</style>
</head>
<body>


<!-- ---------- HEADER ---------- -->
<?php include 'header.php'; ?>

<!-- ---------- MAIN CONTENT ---------- -->
<div class="main">

    <!-- HERO + SERVICES -->
    <div class="hero-section">
        <div class="services">
            <div class="service-card"><span>❤️</span><div><h4>General Checkup</h4><p>Routine exams to keep you healthy.</p></div></div>
            <div class="service-card"><span>💉</span><div><h4>Specialist Consultation</h4><p>Consult experienced specialists accurately.</p></div></div>
            <div class="service-card"><span>🏥</span><div><h4>Emergency Services</h4><p>Rapid response 24/7 emergency care.</p></div></div>
            <div class="service-card"><span>🧪</span><div><h4>Lab & Diagnostics</h4><p>Advanced testing for precise results.</p></div></div>
            <div class="service-card"><span>💊</span><div><h4>Pharmacy</h4><p>Quick access to medicines and essentials.</p></div></div>
        </div>
        <div class="hero-img">
            <img src="assets/Free Photo _ Medium shot nurse and doctor checking….jpeg" alt="Hospital Hero">
        </div>
    </div>

    <!-- STATS -->
    <div class="stats">
        <div class="stat-box"><h2>500+</h2><p>Patients Served</p></div>
        <div class="stat-box"><h2>50+</h2><p>Expert Doctors</p></div>
        <div class="stat-box"><h2>24/7</h2><p>Emergency Support</p></div>
        <div class="stat-box"><h2>98%</h2><p>Happy Patients</p></div>
    </div>

    <!-- APPOINTMENT FORM (MULTI-STEP) -->
    <div class="appointment-section">
        <div class="img-box">
            <img src="assets/Education is key to recovery….jpeg" alt="Doctor Image">
        </div>
        <div class="form-box">
            <h2>Book Your Appointment</h2>
            <div class="steps-indicator">
                <div class="active">1</div>
                <div>2</div>
                <div>3</div>
            </div>
            <form id="appointmentForm" action="book_appointment.php" method="POST">
                <!-- Step 1 -->
                <div class="form-step active">
                    <input type="text" name="fullname" placeholder="Full Name" value="<?php echo $_SESSION['username']; ?>" required>
                    <input type="email" name="email" placeholder="Email" value="<?php echo $_SESSION['email']; ?>" required>
                    <button type="button" class="next">Next</button>
                </div>
                <!-- Step 2 -->
                <div class="form-step">
                    <input type="text" name="phone" placeholder="Phone Number" value="<?php echo isset($_SESSION['phone']) ? htmlspecialchars($_SESSION['phone']) : ''; ?>" required>
                    <select name="service" required>
                        <option value="">-- Select Service --</option>
                        <option value="General Checkup">General Checkup</option>
                        <option value="Specialist Consultation">Specialist Consultation</option>
                        <option value="Emergency Services">Emergency Services</option>
                        <option value="Lab Tests & Diagnostics">Lab Tests & Diagnostics</option>
                    </select>
                    <select name="specialization" id="specialization" required>
                        <option value="">-- Select Specialization --</option>
                        <option value="Dentist">Dentist</option>
                        <option value="Cardiologist">Cardiologist</option>
                        <option value="Neurologist">Neurologist</option>
                        <option value="Orthopedic">Orthopedic</option>
                        <option value="Pediatrician">Pediatrician</option>
                        <option value="Child Specialist">Child Specialist</option>
                        <option value="Dermatologist">Dermatologist</option>
                        <option value="ENT Specialist">ENT Specialist</option>
                        <option value="Gastroenterologist">Gastroenterologist</option>
                        <option value="Psychiatrist">Psychiatrist</option>
                        <option value="Ophthalmologist">Ophthalmologist</option>
                    </select>
                    <select name="doctor" id="doctor" required>
                        <option value="">-- Select Doctor --</option>
                    </select>
                    <button type="button" class="prev">Previous</button>
                    <button type="button" class="next">Next</button>
                </div>
                <!-- Step 3 -->
                <div class="form-step">
                    <input type="date" name="date" required>
                    <input type="time" name="time" required>
                    <label><input type="checkbox" name="wheelchair"> Require Wheelchair Assistance</label>
                    <input type="hidden" name="latitude" id="latitude">
                    <input type="hidden" name="longitude" id="longitude">
                    <input type="text" name="hospital" id="hospital" placeholder="Hospital will auto-fill" readonly required>
                    <input type="hidden" name="hospital_id" id="hospital_id">
                    <button type="button" class="prev">Previous</button>
                    <button type="submit">Book Appointment</button>
                </div>
            </form>
        </div>
    </div>

    <!-- FOOTER REVIEWS -->
    <footer>
        <h3>Patient Reviews</h3>
        <div class="review-slider">
            <div class="review-card">"Excellent care and friendly staff!" - John D.</div>
            <div class="review-card">"Highly professional doctors." - Mary P.</div>
            <div class="review-card">"Quick appointments and great service." - Ahmed S.</div>
            <div class="review-card">"Clean and modern hospital." - Priya R.</div>
        </div>
    </footer>
</div>

<!-- ---------- SCRIPT ---------- -->
<script>
// ---------- Multi-step form ----------
const steps = document.querySelectorAll('.form-step');
const nextBtns = document.querySelectorAll('.next');
const prevBtns = document.querySelectorAll('.prev');
const indicators = document.querySelectorAll('.steps-indicator div');
let currentStep = 0;

function showStep(step){
    steps.forEach((s,i)=> s.classList.toggle('active', i===step));
    indicators.forEach((ind,i)=> ind.classList.toggle('active', i===step));
}

nextBtns.forEach(btn=> btn.addEventListener('click', ()=>{ if(currentStep<steps.length-1){currentStep++; showStep(currentStep);} }));
prevBtns.forEach(btn=> btn.addEventListener('click', ()=>{ if(currentStep>0){currentStep--; showStep(currentStep);} }));

// ---------- Geolocation ----------
if(navigator.geolocation){
    navigator.geolocation.getCurrentPosition((pos)=>{
        document.getElementById('latitude').value = pos.coords.latitude;
        document.getElementById('longitude').value = pos.coords.longitude;
    });
}

// ---------- Fetch doctors dynamically ----------
document.getElementById('specialization').addEventListener('change', function(){
    let spec = this.value;
    let doctorSelect = document.getElementById('doctor');
    let hospitalSelect = document.getElementById('hospital');
    doctorSelect.innerHTML = '<option value="">-- Select Doctor --</option>';
    hospitalSelect.value = '';
    if(spec === '') return;
    fetch('get_doctors.php?specialization=' + encodeURIComponent(spec))
        .then(res => res.json())
        .then(data => {
            if(data.length === 0){ doctorSelect.innerHTML='<option value="">No doctors found</option>'; }
            else { data.forEach(doc => { let opt=document.createElement('option'); opt.value=doc.id; opt.textContent=doc.name; doctorSelect.appendChild(opt); }); }
        })
        .catch(err => console.error('Error fetching doctors:', err));
});

// ---------- Fetch hospitals dynamically ----------
document.getElementById('doctor').addEventListener('change', function(){
    let doctorId = this.value;
    let hospitalInput = document.getElementById('hospital');
    let hospitalIdInput = document.getElementById('hospital_id');
    hospitalInput.value = '';
    hospitalIdInput.value = '';
    if(doctorId === '') return;

    fetch('get_hospitals.php?doctor_id=' + doctorId)
        .then(res => res.json())
        .then(data => {
            if(data.length === 0) hospitalInput.value='No hospital found';
            else { hospitalInput.value=data[0].name; hospitalIdInput.value=data[0].id; }
        })
        .catch(err => { console.error('Error fetching hospital:', err); hospitalInput.value='Error loading hospital'; });
});
</script>

</body>
</html>
