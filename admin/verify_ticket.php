<?php
include('../db.php');
header('Content-Type: application/json');

$data = $_GET['data']?? '';
// Data format: TICKET:TKT-xxx|NAME:John|EVENT:Concert|DATE:2025-...|QTY:2
preg_match('/TICKET:(TKT-[A-Z0-9]+)/', $data, $matches);
$ticketCode = $matches[1]?? '';

if(!$ticketCode) die(json_encode(['status'=>'invalid', 'message'=>'Invalid QR Code']));

// Find booking
$stmt = $conn->prepare("SELECT b.*, e.EventName, c.FullName FROM bookings b
JOIN events e ON b.EventID=e.EventID
JOIN customers c ON b.CustomerID=c.CustomerID
WHERE b.Remarks LIKE? AND b.PaymentStatus='Verified'");
$stmt->bind_param("s", "%$ticketCode%");
$stmt->execute();
$b = $stmt->get_result()->fetch_assoc();

if(!$b) die(json_encode(['status'=>'invalid', 'message'=>'Ticket Not Found or Not Verified']));

// STEP 1: Check if already used
if(isset($b['IsUsed']) && $b['IsUsed'] == 1){
    die(json_encode([
        'status'=>'used',
        'message'=>'ALREADY USED',
        'name'=>$b['FullName'],
        'used_at'=>$b['UsedAt']
    ]));
}

// STEP 2: Mark as used
$update = $conn->prepare("UPDATE bookings SET IsUsed=1, UsedAt=NOW() WHERE BookingID=?");
$update->bind_param("i", $b['BookingID']);
$update->execute();

// STEP 3: Return valid
echo json_encode([
    'status'=>'valid',
    'message'=>'VALID TICKET',
    'name'=>$b['FullName'],
    'event'=>$b['EventName'],
    'qty'=>$b['Quantity']
]);
?>
