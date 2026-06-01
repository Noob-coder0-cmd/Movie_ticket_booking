<?php
session_start();
include "db.php";

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != "admin"){
    header("Location: login.php");
    exit();
}

/* ===== ANALYTICS ===== */
$bookings = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) AS total FROM bookings"))['total'];

$transactions = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) AS total FROM transactions"))['total'];

$revenue = mysqli_fetch_assoc(mysqli_query($conn,"SELECT SUM(total_payment) AS total FROM transactions WHERE status='success'"))['total'];
if(!$revenue) $revenue = 0;

$pending = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) AS total FROM transactions WHERE status='pending'"))['total'];
?>

<!-- ================= CSS ================= -->
<style>
body{
    font-family: 'Segoe UI', sans-serif;
    background: linear-gradient(135deg,#0f2027,#203a43,#2c5364);
    color:white;
    margin:0;
    padding:20px;
}

h2{
    font-size:28px;
}

.card-container{
    display:grid;
    grid-template-columns: repeat(auto-fit, minmax(200px,1fr));
    gap:20px;
    margin-top:20px;
}

.card{
    padding:20px;
    border-radius:16px;
    background: rgba(255,255,255,0.1);
    backdrop-filter: blur(10px);
    box-shadow: 0 8px 20px rgba(0,0,0,0.3);
    border-left:5px solid transparent;
    transition:0.3s;
}

.card:hover{
    transform: translateY(-5px);
}

.blue{border-left-color:#3498db;}
.green{border-left-color:#2ecc71;}
.orange{border-left-color:#f39c12;}
.red{border-left-color:#e74c3c;}

h3{
    margin-top:25px;
    border-left:4px solid #00d4ff;
    padding-left:10px;
}

a{
    color:#00d4ff;
    text-decoration:none;
}

a:hover{
    text-decoration:underline;
}

table{
    width:100%;
    margin-top:10px;
    border-collapse:collapse;
    background:rgba(255,255,255,0.05);
    border-radius:10px;
    overflow:hidden;
}

th,td{
    padding:12px;
    text-align:left;
    border-bottom:1px solid rgba(255,255,255,0.1);
}

th{
    background:rgba(255,255,255,0.1);
}

tr:hover{
    background:rgba(255,255,255,0.08);
}
</style>

<!-- ================= HTML ================= -->

<h2>🎬 Admin Dashboard</h2>

<p>Welcome, <b><?php echo $_SESSION['name']; ?></b> 👋</p>

<hr>

<!-- 🔥 STATS -->
<div class="card-container">

    <div class="card blue">
        <h3>🎟 Bookings</h3>
        <h2><?= $bookings ?></h2>
    </div>

    <div class="card green">
        <h3>💳 Transactions</h3>
        <h2><?= $transactions ?></h2>
    </div>

    <div class="card orange">
        <h3>💰 Revenue</h3>
        <h2>৳<?= $revenue ?></h2>
    </div>

    <div class="card red">
        <h3>⏳ Pending</h3>
        <h2><?= $pending ?></h2>
    </div>

</div>

<hr>

<!-- ================= OLD MENU (UNCHANGED) ================= -->

<h3>🎥 Movie Management</h3>
<a href="add_movie.php">➕ Add Movie</a><br><br>

<h3>🎭 Actor Management</h3>
<a href="add_actor.php">➕ Add Actor</a><br><br>

<h3>🔗 Relations</h3>
<a href="Add_actor_movie.php">Link Movie-Actor</a><br><br>

<h3>🏛 Theatre</h3>
<a href="add_theatre.php">➕ Add Theatre</a><br><br>

<h3>🎬 Shows</h3>
<a href="add_show.php">➕ Add Show</a><br><br>

<hr>

<!-- ================= RECENT BOOKINGS ================= -->

<h3>📋 Latest Bookings</h3>

<table>
<tr>
    <th>ID</th>
    <th>Seat</th>
    <th>Show</th>
    <th>Status</th>
</tr>

<?php
$res = mysqli_query($conn,"SELECT * FROM bookings ORDER BY booking_id DESC LIMIT 5");

while($row = mysqli_fetch_assoc($res)){
?>

<tr>
    <td><?= $row['booking_id'] ?></td>
    <td><?= $row['seat_id'] ?></td>
    <td><?= $row['show_id'] ?></td>
    <td><?= $row['status'] ?></td>
</tr>

<?php } ?>

</table>

<hr>

<a href="logout.php">🚪 Logout</a>