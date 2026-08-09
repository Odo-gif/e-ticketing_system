<?php
session_start();
include('../db.php');
error_reporting(E_ALL);
ini_set('display_errors', 1);

if(!isset($_SESSION['customer_id'])){
    header("Location: login.php");
    exit;
}

$customer_id = $_SESSION['customer_id'];
$category_id = isset($_GET['category_id'])? (int)$_GET['category_id'] : 0;

// JOIN event_categories NOT ticket_categories
$sql = "SELECT ec.*, e.EventName, e.EventDate, e.Venue 
        FROM event_categories ec 
        JOIN events e ON ec.EventID = e.EventID 
        WHERE ec.CategoryID = $category_id";
$cat = $conn->query($sql)->fetch_assoc();

if(!$cat){ die("Invalid category. Go back to dashboard."); }

$event_id = $cat['EventID'];
$error = '';
$success = '';

if(isset($_POST['book'])){
    $qty = (int)$_POST['quantity'];
    $total_price = $qty * $cat['Price'];
    $ticketCode = 'TKT-'. strtoupper(uniqid());

    if($qty < 1){
        $error = "Quantity must be at least 1";
    } elseif($qty > $cat['AvailableSeats']){
        $error = "Sorry, only ".$cat['AvailableSeats']." seats left";
    } else {
        // INSERT WITH NOW() FOR BookingDate
        $remarks = "Code:$ticketCode | Qty:$qty | Total:Ksh $total_price | ".$cat['CategoryName'];
        $sql_insert = "INSERT INTO bookings (CustomerID, EventID, CategoryID, Quantity, BookingDate, BookingStatus, PaymentStatus, Remarks) 
                       VALUES ($customer_id, $event_id, $category_id, $qty, NOW(), 'Confirmed', 'Pending', '$remarks')";
        
        if($conn->query($sql_insert) === TRUE){
            $booking_id = $conn->insert_id;

            // REDUCE SEATS
            $conn->query("UPDATE event_categories SET AvailableSeats = AvailableSeats - $qty WHERE CategoryID = $category_id");

            header("Location: payment.php?booking_id=$booking_id");
            exit;
        } else {
            $error = "INSERT FAILED: " . $conn->error;
        }
    }
}
?>
<!DOCTYPE html><html><head><title>Book Ticket</title><meta name="viewport" content="width=device-width, initial-scale=1.0">
<style>
@import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap');
*{margin:0;padding:0;box-sizing:border-box}
body{background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);font-family: 'Poppins', sans-serif;min-height:100vh;display:flex;align-items:center;justify-content:center;padding:20px}
.card{background:white;max-width:500px;width:100%;border-radius:20px;padding:30px;box-shadow:0 15px 50px rgba(0,0,0,0.2)}
h2{color:#333;margin-bottom:10px;font-weight:700;font-size:24px}
.event-name{color:#667eea;font-size:18px;margin-bottom:20px}
.info-grid{display:grid;grid-template-columns:1fr 1fr;gap:15px;margin:20px 0}
.info-box{background:#f8f9fa;padding:12px;border-radius:12px;font-size:14px}
.info-box b{display:block;color:#666;font-size:12px}
label{display:block;margin:15px 0 8px;font-weight:600;font-size:14px;color:#333}
input[type=number]{width:100%;padding:12px;border:2px solid #ddd;border-radius:10px;font-size:16px;font-family:'Poppins'}
input[type=number]:focus{border-color:#667eea;outline:none}
.btn{width:100%;padding:14px;border:none;border-radius:10px;background:linear-gradient(135deg, #667eea 0%, #764ba2 100%);color:white;font-weight:600;font-size:16px;margin-top:20px;cursor:pointer;transition:0.3s}
.btn:hover{transform:translateY(-2px);box-shadow:0 5px 15px rgba(102,126,234,0.4)}
.error{background:#ffdddd;color:#d8000c;padding:12px;border-radius:8px;margin:15px 0;font-weight:600;border-left:4px solid #d8000c}
.success{background:#d4edda;color:#155724;padding:12px;border-radius:8px;margin:15px 0;font-weight:600;border-left:4px solid #155724}
</style></head><body>
<div class="card">
<h2>🎟️ Book Ticket</h2>
<p class="event-name"><?php echo $cat['EventName'];?></p>

<div class="info-grid">
    <div class="info-box"><b>CATEGORY</b><?php echo $cat['CategoryName'];?></div>
    <div class="info-box"><b>PRICE</b>Ksh <?php echo number_format($cat['Price']);?></div>
    <div class="info-box"><b>DATE</b><?php echo date('d M Y', strtotime($cat['EventDate']));?></div>
    <div class="info-box"><b>SEATS LEFT</b><?php echo $cat['AvailableSeats'];?></div>
</div>

<?php if($error) echo "<div class='error'>$error</div>";?>
<?php if($success) echo "<div class='success'>$success</div>";?>

<form method="POST">
    <label>Quantity</label>
    <input type="number" name="quantity" value="1" min="1" max="<?php echo $cat['AvailableSeats'];?>" required>
    <button name="book" class="btn">Book Now & Proceed to Payment →</button>
</form>
</div></body></html>
