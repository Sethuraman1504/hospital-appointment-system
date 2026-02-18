<?php
session_start();
include 'db_connect.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Handle review submission
if (isset($_POST['rating'], $_POST['comment'])) {
    $rating = intval($_POST['rating']);
    $comment = trim($_POST['comment']);

    if ($rating >= 1 && $rating <= 5 && $comment !== "") {
        $stmt = $conn->prepare("INSERT INTO reviews (user_id, rating, comment) VALUES (?, ?, ?)");
        $stmt->bind_param("iis", $user_id, $rating, $comment);
        $stmt->execute();
        $stmt->close();
        header("Location: reviews.php");
        exit();
    }
}

// Handle deletion of review
if (isset($_GET['delete_review'])) {
    $review_id = intval($_GET['delete_review']);
    $stmt = $conn->prepare("DELETE FROM reviews WHERE id=? AND user_id=?");
    $stmt->bind_param("ii", $review_id, $user_id);
    $stmt->execute();
    $stmt->close();
    header("Location: reviews.php");
    exit();
}

// Fetch user-added reviews
$reviews = [];
$result = $conn->query("SELECT r.id, u.username, r.user_id, r.rating, r.comment, r.created_at 
                        FROM reviews r 
                        JOIN users u ON r.user_id = u.id 
                        ORDER BY r.created_at DESC");
while ($row = $result->fetch_assoc()) {
    $reviews[] = $row;
}

// Default/sample reviews
$default_reviews = [
    ["username" => "Anita Sharma", "rating" => 5, "comment" => "Booking was very smooth and confirmation was instant."],
    ["username" => "Rahul Mehta", "rating" => 4, "comment" => "Good service, got reminders for my appointment."],
    ["username" => "Priya Singh", "rating" => 5, "comment" => "Very user-friendly system, easy to book appointments."],
    ["username" => "Vikram Patel", "rating" => 3, "comment" => "Service is okay but the response time could be faster."],
    ["username" => "Kavita Reddy", "rating" => 5, "comment" => "Helpful staff, quick response and smooth process."],
    ["username" => "Arjun Das", "rating" => 4, "comment" => "Clean interface and easy to use for booking appointments."]
];

// Pick 3 random default reviews
shuffle($default_reviews);
$default_reviews = array_slice($default_reviews, 0, 3);

// Merge default reviews with user-added reviews
$all_reviews = array_merge($default_reviews, $reviews);

// Compute common keywords from **all reviews** (user + default)
$common_keywords = [];
if (!empty($all_reviews)) {
    $all_comments = implode(" ", array_column($all_reviews, 'comment'));
    $words = str_word_count(strtolower($all_comments), 1);
    $stopwords = ["the","is","and","to","a","of","in","for","on","at","was","with","this","it"];
    foreach ($words as $word) {
        if (!in_array($word, $stopwords)) {
            $common_keywords[$word] = ($common_keywords[$word] ?? 0) + 1;
        }
    }
    arsort($common_keywords);
    $common_keywords = array_slice($common_keywords, 0, 5);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Service Reviews</title>
<style>
body { font-family: Arial, sans-serif; background:#f4f6f9; padding:20px; }
body { background: url('assets/hospital.Bg.jpg') no-repeat center center fixed; background-size: cover; scroll-behavior:smooth; }
h1 { color:#2c3e50; }
.review-box { background:#fff; padding:15px; margin:10px 0; border-radius:8px; box-shadow:0 2px 5px rgba(0,0,0,0.1); position:relative; }
.review-box h3 { margin:0; color:#34495e; }
.rating { color:#f39c12; }
form { margin-top:20px; background:#fff; padding:20px; border-radius:8px; box-shadow:0 2px 5px rgba(0,0,0,0.1); }
textarea { width:100%; height:80px; margin-top:10px; }
.stars span { font-size:24px; cursor:pointer; color:#ccc; }
.stars span.active { color:#f39c12; }
button { margin-top:10px; padding:10px 20px; background:#3498db; color:#fff; border:none; border-radius:5px; cursor:pointer; }
.delete-btn { position:absolute; top:10px; right:10px; background:#e74c3c; color:#fff; border:none; padding:5px 10px; border-radius:5px; cursor:pointer; }
.highlight { background:#eaf7ff; }
</style>
<script>
function rate(n) {
    document.getElementById("rating").value = n;
    const stars = document.querySelectorAll(".stars span");
    stars.forEach((s,i)=>s.classList.toggle("active", i<n));
}
function confirmDelete(url){
    if(confirm("Are you sure you want to delete this review?")){
        window.location = url;
    }
}
</script>
</head>
<body>
<?php include 'header.php'; ?>

<h1>Service Reviews</h1>

<form method="POST">
    <h3>Leave a Review</h3>
    <div class="stars">
        <span onclick="rate(1)">★</span>
        <span onclick="rate(2)">★</span>
        <span onclick="rate(3)">★</span>
        <span onclick="rate(4)">★</span>
        <span onclick="rate(5)">★</span>
    </div>
    <input type="hidden" name="rating" id="rating" value="0">
    <textarea name="comment" placeholder="Write your review here..." required></textarea>
    <button type="submit">Submit</button>
</form>

<h2>All Reviews</h2>
<?php 
foreach ($all_reviews as $rev):
    $is_default = !isset($rev['user_id']); // default reviews have no user_id
?>
    <div class="review-box <?= $is_default ? 'highlight' : '' ?>">
        <h3><?= htmlspecialchars($rev['username']); ?><?= $is_default ? " (Sample)" : "" ?></h3>
        <p class="rating"><?= str_repeat("⭐", $rev['rating']); ?></p>
        <p><?= htmlspecialchars($rev['comment']); ?></p>
        <?php if(!$is_default): ?>
            <small><?= $rev['created_at']; ?></small>
            <?php if($rev['user_id'] == $user_id): ?>
                <button class="delete-btn" onclick="confirmDelete('reviews.php?delete_review=<?= $rev['id'] ?>')">Delete</button>
            <?php endif; ?>
        <?php else: ?>
            <small>Default review</small>
        <?php endif; ?>
    </div>
<?php endforeach; ?>

<h2>🌟 Common Feedback</h2>
<?php if (!empty($common_keywords)): ?>
    <?php foreach ($common_keywords as $word => $count): ?>
        <div class="review-box highlight">
            <p>"<?= htmlspecialchars($word); ?>"</p>
            <small>Appeared <?= $count ?> times</small>
        </div>
    <?php endforeach; ?>
<?php endif; ?>
</body>
</html>
