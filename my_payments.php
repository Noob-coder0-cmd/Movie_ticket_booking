<?php
session_start();
include "db.php";

$cust_id = $_SESSION['user_id'];

$result = mysqli_query($conn,
"SELECT * FROM transactions WHERE cust_id='$cust_id'");
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Payments</title>
</head>

<body style="
    font-family:Segoe UI;
    background: linear-gradient(135deg, #1f1c2c, #928dab);
    margin:0;
    padding:0;
">

<h2 style="
    text-align:center;
    color:white;
    margin-top:25px;
">
💳 My Payments
</h2>

<div style="
    max-width:900px;
    margin:30px auto;
    background:white;
    padding:20px;
    border-radius:15px;
    box-shadow:0 15px 40px rgba(0,0,0,0.4);
">

<table style="
    width:100%;
    border-collapse:collapse;
    text-align:center;
">

<tr style="background:#111;color:white;">
    <th style="padding:12px;">Trans ID</th>
    <th>Ticket ID</th>
    <th>Amount</th>
    <th>Status</th>
    <th>Action</th>
</tr>

<?php while($row = mysqli_fetch_assoc($result)) { ?>

<tr style="border-bottom:1px solid #eee;">
    
    <td style="padding:12px;"><?= $row['trans_no'] ?></td>
    <td><?= $row['ticket_id'] ?></td>
    <td style="font-weight:bold;color:#333;">
        ৳<?= $row['total_payment'] ?>
    </td>

    <!-- STATUS BADGE -->
    <td>
        <?php if($row['status'] == 'pending') { ?>
            <span style="
                background:orange;
                color:white;
                padding:5px 10px;
                border-radius:20px;
                font-size:12px;
            ">
                Pending
            </span>
        <?php } else { ?>
            <span style="
                background:green;
                color:white;
                padding:5px 10px;
                border-radius:20px;
                font-size:12px;
            ">
                Success
            </span>
        <?php } ?>
    </td>

    <!-- ACTION -->
    <td>
        <?php if($row['status'] == 'pending') { ?>
            
            <form action="pay.php" method="POST">
                <input type="hidden" name="trans_no" value="<?= $row['trans_no'] ?>">
                <input type="hidden" name="ticket_id" value="<?= $row['ticket_id'] ?>">

                <button style="
                    background:#ff4b2b;
                    color:white;
                    border:none;
                    padding:8px 14px;
                    border-radius:8px;
                    cursor:pointer;
                ">
                    Pay Now 💳
                </button>
            </form>

        <?php } else { ?>
            <span style="color:green;font-weight:bold;">✔ Paid</span>
        <?php } ?>
    </td>

</tr>

<?php } ?>

</table>

</div>

</body>
</html>