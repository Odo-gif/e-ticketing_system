<?php
$booking_id = $_GET['booking_id'];
?>
<!DOCTYPE html><html><head><title>Waiting</title><meta name="viewport" content="width=device-width, initial-scale=1.0">
<style>
body{background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);font-family:Poppins,sans-serif;display:flex;align-items:center;justify-content:center;min-height:100vh;text-align:center;color:white}
.card{background:white;color:#333;padding:40px;border-radius:20px;max-width:400px}
.btn{display:inline-block;margin-top:15px;padding:12px 20px;background:#667eea;color:white;border-radius:8px;text-decoration:none}
</style></head><body>
<div class="card">
<h2>⏳ Payment Submitted!</h2>
<p>We are waiting for admin to verify your payment.</p>
<p>Booking ID: <b>#<?php echo $booking_id;?></b></p>
<a href="receipt.php?booking_id=<?php echo $booking_id;?>" class="btn">Check Ticket Status</a>
</div></body></html>
