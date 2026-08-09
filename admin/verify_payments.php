<?php
session_start();
include('../db.php');

// Simple admin check. You can add login later
if(isset($_GET['verify'])){
    $id = (int)$_GET['verify'];
    $conn->query("UPDATE bookings SET PaymentStatus='Paid' WHERE BookingID=$id");
    echo "<script>alert('Payment Verified!'); window.location='verify_payments.php';</script>";
}

$result = $conn->query("SELECT b.BookingID, b.BookingDate, b.Quantity, b.PaymentStatus, b.Remarks, 
e.EventName, c.FullName, c.PhoneNumber, ec.CategoryName, ec.Price 
FROM bookings b 
JOIN events e ON b.EventID=e.EventID 
JOIN customers c ON b.CustomerID=c.CustomerID 
JOIN event_categories ec ON b.CategoryID=ec.CategoryID 
ORDER BY b.BookingDate DESC");
?>
<!DOCTYPE html><html><head><title>Verify Payments</title><meta name="viewport" content="width=device-width, initial-scale=1.0">
<style>
@import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap');
body{background:#f4f4f9;font-family:'Poppins',sans-serif;padding:20px}
h2{color:#333;margin-bottom:20px}
table{width:100%;background:white;border-collapse:collapse;border-radius:12px;overflow:hidden;box-shadow:0 5px 20px rgba(0,0,0,0.1)}
th{background:#667eea;color:white;padding:12px;text-align:left}
td{padding:12px;border-bottom:1px solid #eee}
.pending{color:orange;font-weight:600}
.paid{color:green;font-weight:600}
.btn{padding:8px 15px;border:none;border-radius:6px;background:#38ef7d;color:white;font-weight:600;cursor:pointer;text-decoration:none}
.btn:hover{background:#11998e}
</style></head><body>
<h2>📋 Verify Customer Payments</h2>
<table>
<tr><th>ID</th><th>Customer</th><th>Event</th><th>Amount</th><th>Reference</th><th>Status</th><th>Action</th></tr>
<?php while($r=$result->fetch_assoc()): 
$total = $r['Quantity'] * $r['Price'];
preg_match('/Code:(TKT-[A-Z0-9]+)/', $r['Remarks'], $m);
$code = $m[1]?? 'N/A';
?>
<tr>
    <td>#<?php echo $r['BookingID'];?></td>
    <td><?php echo $r['FullName'];?><br><small><?php echo $r['PhoneNumber'];?></small></td>
    <td><?php echo $r['EventName'];?><br><small><?php echo $r['CategoryName'];?></small></td>
    <td>Ksh <?php echo number_format($total);?></td>
    <td><?php echo $code;?></td>
    <td class="<?php echo strtolower($r['PaymentStatus']);?>"><?php echo $r['PaymentStatus'];?></td>
    <td>
        <?php if($r['PaymentStatus']=='Pending'):?>
            <a href="?verify=<?php echo $r['BookingID'];?>" class="btn" onclick="return confirm('Verify this payment?')">Verify</a>
        <?php else:?>
            <a href="../customer/receipt.php?booking_id=<?php echo $r['BookingID'];?>" class="btn" style="background:#667eea">View Ticket</a>
        <?php endif;?>
    </td>
</tr>
<?php endwhile;?>
</table>
</body></html>
