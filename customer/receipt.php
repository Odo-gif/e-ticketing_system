<?php
session_start();
include('../db.php');

$booking_id = isset($_GET['booking_id'])? (int)$_GET['booking_id'] : 0;
if($booking_id == 0) die("Error: No booking found.");

$stmt = $conn->prepare("SELECT b.*, e.EventName, e.EventDate, e.Venue, e.Image, ec.CategoryName, ec.Price, c.FullName, c.PhoneNumber
FROM bookings b JOIN events e ON b.EventID=e.EventID
JOIN event_categories ec ON b.CategoryID=ec.CategoryID
JOIN customers c ON b.CustomerID=c.CustomerID
WHERE b.BookingID=?");
$stmt->bind_param("i", $booking_id);
$stmt->execute();
$b = $stmt->get_result()->fetch_assoc();
if(!$b) die("Error: Booking not found.");

// Allow both Paid and Verified
if($b['PaymentStatus']!= 'Paid' && $b['PaymentStatus']!= 'Verified'){
    die("Error: Payment not completed yet. Please complete payment first.");
}

preg_match('/Code:(TKT-[A-Z0-9]+)/', $b['Remarks'], $matches);
$ticketCode = $matches[1]?? 'N/A';
$total = $b['Quantity'] * $b['Price'];

// ===== GENERATE QR OFFLINE - SAVE TO FILE VERSION =====
require_once __DIR__. '/qrlib.php'; // make sure qrlib.php is in /customer/ folder

$qrData = "TICKET:".$ticketCode."|NAME:".$b['FullName']."|EVENT:".$b['EventName']."|DATE:".$b['EventDate']."|QTY:".$b['Quantity'];

// 1. Create folder to save QRs
$qrFolder = __DIR__.'/qr_codes/';
if(!is_dir($qrFolder)){
    mkdir($qrFolder, 0777, true);
}

// 2. Generate and SAVE the QR image as PNG file
$qrFilePath = $qrFolder.$ticketCode.'.png';
QRcode::png($qrData, $qrFilePath, QR_ECLEVEL_L, 8, 2); // 8=size, 2=margin

// 3. Path to show in HTML
$qrImage = 'qr_codes/'.$ticketCode.'.png';
// =======================================================

$img =!empty($b['Image'])? "../uploads/events/".$b['Image'] : "https://via.placeholder.com/450x180?text=Event";
?>
<!DOCTYPE html>
<html>
<head>
<title>E-Ticket #<?php echo $ticketCode;?></title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<style>
@import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap');
*{margin:0;padding:0;box-sizing:border-box}
body{background: linear-gradient(135deg, #667eea 0%, #ff6b6b 100%);font-family: 'Poppins', sans-serif;padding: 30px 15px;min-height: 100vh;display: flex;align-items: center;justify-content: center;}
.ticket{background: white;max-width: 450px;width: 100%;border-radius: 25px;box-shadow: 0 20px 60px rgba(0,0,0,0.3);overflow: hidden;}
.ticket-header{background: linear-gradient(135deg, #f06595 0%, #ff6b6b 100%);color: white;text-align: center;padding: 25px}
.ticket-header h2{font-size:24px;margin-bottom:5px}
.ticket-img{width:100%;height:180px;object-fit:cover}
.ticket-body{padding:25px}
.event-name{font-size:22px;font-weight:700;color:#333;margin-bottom:15px;text-align:center}
.detail-row{display:flex;justify-content:space-between;margin-bottom:10px;font-size:14px;border-bottom:1px dashed #eee;padding-bottom:8px}
.detail-row b{color:#667eea}
.code-box{background:#667eea;color:#fff;padding:12px;border-radius:10px;text-align:center;font-size:18px;font-weight:700;letter-spacing:2px;margin:15px 0}
.qr-section{text-align: center;padding:20px;background:#f8f9fa;border-radius:15px;margin:15px 0}
.qr-section img{width: 200px;border: 4px solid #f06595;border-radius: 15px}
.btn{width:100%;padding: 14px;border: none;border-radius: 10px;background: linear-gradient(135deg, #667eea 0%, #ff6b6b 100%); color: white;margin-top:15px;cursor:pointer;font-weight:600;font-size:16px}
.status-badge{display:inline-block;padding:5px 12px;border-radius:20px;font-size:12px;font-weight:600}
.verified{background:#d1fae5;color:#065f46}
.paid{background:#dbeafe;color:#1e40af}
.pending{background:#fef3c7;color:#92400e}
@media print{.btn{display:none}body{background:white}}
</style>
</head>
<body>
<div class="ticket">
    <img src="<?php echo $img;?>" class="ticket-img">
    <div class="ticket-header">
        <h2>🎟️ E-TICKET</h2>
        <p>Status: <span class="status-badge <?php echo strtolower($b['PaymentStatus']);?>"><?php echo $b['PaymentStatus'];?></span></p>
    </div>
    <div class="ticket-body">
        <h3 class="event-name"><?php echo $b['EventName'];?></h3>

        <div class="code-box"><?php echo $ticketCode;?></div>

        <div class="detail-row"><b>Name:</b> <span><?php echo $b['FullName'];?></span></div>
        <div class="detail-row"><b>Phone:</b> <span><?php echo $b['PhoneNumber'];?></span></div>
        <div class="detail-row"><b>Category:</b> <span><?php echo $b['CategoryName'];?></span></div>
        <div class="detail-row"><b>Qty:</b> <span><?php echo $b['Quantity'];?></span></div>
        <div class="detail-row"><b>Venue:</b> <span><?php echo $b['Venue'];?></span></div>
        <div class="detail-row"><b>Date:</b> <span><?php echo date('D, d M Y h:i A', strtotime($b['EventDate']));?></span></div>
        <div class="detail-row"><b>Total Paid:</b> <span>Ksh <?php echo number_format($total);?></span></div>

        <div class="qr-section">
            <img src="<?php echo $qrImage;?>">
            <p style="margin-top:8px;font-weight:600">Scan this QR Code at Gate</p>
        </div>
        <button class="btn" onclick="window.print()">🖨️ Print Ticket</button>
    </div>
</div>
</body>
</html>
