<?php
session_start();
include('../db.php');

$booking_id = isset($_GET['booking_id'])? (int)$_GET['booking_id'] : 0;
if($booking_id == 0) die("<div style='color:red;text-align:center;padding:50px'>Error: No booking found.</div>");

$b = $conn->query("SELECT * FROM bookings WHERE BookingID=$booking_id")->fetch_assoc();
if(!$b) die("<div style='color:red;text-align:center;padding:50px'>Error: Booking ID $booking_id not found.</div>");

$e = $conn->query("SELECT * FROM events WHERE EventID=".$b['EventID'])->fetch_assoc();
$ec = $conn->query("SELECT * FROM event_categories WHERE CategoryID=".$b['CategoryID'])->fetch_assoc();
$c = $conn->query("SELECT * FROM customers WHERE CustomerID=".$b['CustomerID'])->fetch_assoc();

$total = $b['Quantity'] * $ec['Price'];

if(isset($_POST['confirm_payment'])){
    $conn->query("UPDATE bookings SET PaymentStatus='Paid' WHERE BookingID=$booking_id");
    header("Location: waiting.php?booking_id=$booking_id");
    exit;
}
?>
<!DOCTYPE html><html><head><title>Payment</title><meta name="viewport" content="width=device-width, initial-scale=1.0">
<style>
@import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap');
*{margin:0;padding:0;box-sizing:border-box}
body{background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);font-family: 'Poppins', sans-serif;min-height:100vh;display:flex;align-items:center;justify-content:center;padding:20px}
.card{background:white;max-width:500px;width:100%;border-radius:20px;padding:30px;box-shadow:0 15px 50px rgba(0,0,0,0.2);text-align:center}
h2{color:#11998e;margin-bottom:5px;font-weight:700;font-size:24px}
.subtitle{color:#666;font-size:14px;margin-bottom:20px}
.details{background:#f8f9fa;padding:18px;border-radius:12px;text-align:left;margin:15px 0;font-size:14px}
.row{display:flex;justify-content:space-between;margin-bottom:8px}
.row b{color:#333}
.amount{font-size:36px;font-weight:700;color:#ff6b6b;margin:15px 0}
.till{background:#333;color:#fff;padding:15px;border-radius:10px;font-size:20px;letter-spacing:3px;margin:15px 0;font-weight:700}
.btn{width:100%;padding:14px;border:none;border-radius:10px;background:linear-gradient(135deg, #11998e 0%, #38ef7d 100%);color:white;font-weight:600;font-size:16px;margin-top:20px;cursor:pointer}
</style></head><body>
<div class="card">
<h2>💳 Complete Payment</h2>
<p class="subtitle"><?php echo $e['EventName'];?> - <?php echo $ec['CategoryName'];?></p>

<div class="details">
    <div class="row"><b>Name:</b> <span><?php echo $c['FullName'];?></span></div>
    <div class="row"><b>Phone:</b> <span><?php echo $c['PhoneNumber'];?></span></div>
    <div class="row"><b>Venue:</b> <span><?php echo $e['Venue'];?></span></div>
    <div class="row"><b>Date:</b> <span><?php echo date('d M Y', strtotime($e['EventDate']));?></span></div>
    <div class="row"><b>Quantity:</b> <span><?php echo $b['Quantity'];?> Tickets</span></div>
    <div class="row"><b>Price:</b> <span>Ksh <?php echo number_format($ec['Price']);?></span></div>
    <div class="row"><b>Booking ID:</b> <span>#<?php echo $booking_id;?></span></div>
</div>

<p style="color:#666">Amount to Pay</p>
<p class="amount">Ksh <?php echo number_format($total);?></p>

<p>Send Money to M-Pesa Till Number:</p>
<div class="till">TILL: 123456</div>

<form method="POST">
    <button name="confirm_payment" class="btn">✅ I Have Paid - Get My Ticket</button>
</form>
</div></body></html>
