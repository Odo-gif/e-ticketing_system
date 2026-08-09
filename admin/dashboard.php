<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
include_once '../db.php';
if(!isset($_SESSION['admin_id'])) header("Location:../login.php");

$tab = $_GET['tab']?? 'overview';

// 1. VERIFY PAYMENT ACTION
if(isset($_GET['verify'])){
    $id = (int)$_GET['verify'];
    $conn->query("UPDATE bookings SET PaymentStatus='Verified' WHERE BookingID=$id");
    echo "<script>alert('Payment Verified!'); window.location='dashboard.php?tab=verify';</script>";
}

// 2. TOGGLE EVENT STATUS
if(isset($_GET['toggle_event'])){
    $id = (int)$_GET['toggle_event'];
    $conn->query("UPDATE events SET Status = IF(Status='Active','Inactive','Active') WHERE EventID=$id");
    echo "<script>window.location='dashboard.php?tab=events';</script>";
}

// 3. ADD EVENT + CATEGORIES
if(isset($_POST['add_event'])){
    $name = $_POST['name']; $type = $_POST['type']; $venue = $_POST['venue'];
    $desc = $_POST['desc']; $date = $_POST['date'];

    $image = '';
    if(isset($_FILES['image']) && $_FILES['image']['error'] == 0){
        if(!is_dir('../uploads/events')) mkdir('../uploads/events',0777,true);
        $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
        $image = 'event_'.time().'.'.$ext;
        move_uploaded_file($_FILES['image']['tmp_name'], '../uploads/events/'.$image);
    }

    $stmt=$conn->prepare("INSERT INTO events (EventName,EventType,Venue,Description,EventDate,Image,Status) VALUES (?,?,?,?,?,?,'Active')");
    $stmt->bind_param("ssssss", $name, $type, $venue, $desc, $date, $image);
    if($stmt->execute()){
        $event_id = $conn->insert_id;

        // Loop and add categories: VIP, VVIP, Regular, Free
        $cats = ['Regular','VIP','VVIP','Student','Children'];
        foreach($cats as $cat){
            if(!empty($_POST['price_'.$cat])){
                $price = (float)$_POST['price_'.$cat];
                $seats = (int)$_POST['seats_'.$cat];
                $stmt2=$conn->prepare("INSERT INTO event_categories (EventID,CategoryName,Price,AvailableSeats) VALUES (?,?,?,?)");
                $stmt2->bind_param("isdi", $event_id, $cat, $price, $seats);
                $stmt2->execute();
            }
        }
        $msg = "Event + Categories Added Successfully!";
    }
}

// STATS
$total_bookings = $conn->query("SELECT COUNT(*) FROM bookings")->fetch_row()[0];
$pending = $conn->query("SELECT COUNT(*) FROM bookings WHERE PaymentStatus IN ('Pending','Paid')")->fetch_row()[0];
$verified = $conn->query("SELECT COUNT(*) FROM bookings WHERE PaymentStatus='Verified'")->fetch_row()[0];
$revenue = $conn->query("SELECT SUM(b.Quantity * ec.Price) FROM bookings b JOIN event_categories ec ON b.CategoryID=ec.CategoryID WHERE b.PaymentStatus='Verified'")->fetch_row()[0]?? 0;
?>
<!DOCTYPE html>
<html>
<head>
<title>Admin Dashboard</title>
<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:'Segoe UI',sans-serif}
body{background:#f5f7fa;color:#333;padding:20px}
.container{max-width:1200px;margin:auto}
.navbar{background:linear-gradient(135deg,#ff6b6b 0%,#ee5a6f 100%);color:#fff;padding:15px 20px;border-radius:12px;margin-bottom:25px;display:flex;justify-content:space-between;align-items:center}
.navbar h2{font-size:22px}
.navbar a{color:#fff;text-decoration:none;background:rgba(255,255,255,0.2);padding:8px 15px;border-radius:8px}
.tabs{display:flex;gap:10px;margin-bottom:20px;flex-wrap:wrap}
.tab-btn{padding:12px 20px;background:#fff;border:2px solid #e3e8ee;border-radius:10px;text-decoration:none;color:#333;font-weight:600}
.tab-btn.active{background:linear-gradient(135deg,#ff6b6b 0%,#ee5a6f 100%);color:#fff;border-color:#ee5a6f}
.badge{background:red;color:white;padding:2px 8px;border-radius:10px;font-size:12px;margin-left:5px}
.card{background:#fff;padding:20px;border-radius:16px;box-shadow:0 4px 15px rgba(0,0,0,0.08);margin-bottom:20px}
.card h3{color:#ee5a6f;margin-bottom:15px}
input,textarea,select{width:100%;padding:12px;border:2px solid #e3e8ee;border-radius:10px;margin-bottom:12px;font-size:15px}
.btn{background:linear-gradient(135deg,#ff6b6b 0%,#ee5a6f 100%);color:#fff;border:none;padding:12px 20px;border-radius:10px;cursor:pointer;font-weight:600;width:100%}
.btn-sm{background:#38ef7d;color:#fff;padding:8px 15px;border-radius:8px;text-decoration:none;font-weight:600;margin-right:5px}
.btn-sm.red{background:#ff4757}
.btn-sm.blue{background:#667eea}
.btn-sm.gray{background:#a4b0be}
.alert{padding:12px;border-radius:10px;margin-bottom:15px;font-weight:500;background:#d1fae5;color:#065f46}
.table{width:100%;border-collapse:collapse;margin-top:10px}
.table th{background:#ee5a6f;color:#fff;padding:12px;text-align:left}
.table td{padding:12px;border-bottom:1px solid #eee}
.grid2{display:grid;grid-template-columns:1fr 1fr;gap:20px}
.stats{display:grid;grid-template-columns:repeat(4,1fr);gap:20px;margin-bottom:20px}
.stat-card{background:#fff;padding:20px;border-radius:12px;text-align:center}
.stat-card h4{color:#666;font-size:14px}
.stat-card h2{font-size:28px;color:#ee5a6f;margin-top:5px}
.pending{color:orange;font-weight:600}.paid{color:#007bff;font-weight:600}.verified{color:green;font-weight:600}
.cat-grid{display:grid;grid-template-columns:1fr 1fr 1fr;gap:10px}
.cat-box{border:2px dashed #e3e8ee;padding:10px;border-radius:10px}
.cat-box label{font-size:13px;font-weight:600;color:#555}
@media(max-width:768px){.grid2,.stats,.cat-grid{grid-template-columns:1fr}}
</style>
</head>
<body>
<div class="container">
<div class="navbar">
    <h2>🛠️ Admin Dashboard</h2>
    <a href="logout.php">Logout</a>
</div>

<?php if(isset($msg)) echo "<div class='alert'>$msg</div>";?>

<div class="tabs">
    <a href="?tab=overview" class="tab-btn <?php echo $tab=='overview'?'active':'';?>">📊 Overview</a>
    <a href="?tab=verify" class="tab-btn <?php echo $tab=='verify'?'active':'';?>">✅ Verify Payments <span class="badge"><?php echo $pending;?></span></a>
    <a href="?tab=events" class="tab-btn <?php echo $tab=='events'?'active':'';?>">🎤 Manage Events</a>
</div>

<?php if($tab=='overview'):?>
    <div class="stats">
        <div class="stat-card"><h4>Total Bookings</h4><h2><?php echo $total_bookings;?></h2></div>
        <div class="stat-card"><h4>Waiting Verify</h4><h2 style="color:#007bff"><?php echo $pending;?></h2></div>
        <div class="stat-card"><h4>Verified</h4><h2 style="color:green"><?php echo $verified;?></h2></div>
        <div class="stat-card"><h4>Revenue</h4><h2>Ksh <?php echo number_format($revenue);?></h2></div>
    </div>

<?php elseif($tab=='verify'):?>
    <div class="card">
    <h3>📋 Verify Customer Payments</h3>
    <table class="table">
    <tr><th>ID</th><th>Customer</th><th>Event</th><th>Qty</th><th>Amount</th><th>Ticket Code</th><th>Status</th><th>Action</th></tr> <!-- ADDED QTY + Ticket Code -->
    <?php
    $result = $conn->query("SELECT b.BookingID, b.Quantity, b.PaymentStatus, b.Remarks,
    e.EventName, c.FullName, c.PhoneNumber, ec.CategoryName, ec.Price
    FROM bookings b JOIN events e ON b.EventID=e.EventID
    JOIN customers c ON b.CustomerID=c.CustomerID
    JOIN event_categories ec ON b.CategoryID=ec.CategoryID
    ORDER BY b.BookingDate DESC");
    while($r=$result->fetch_assoc()):
    $total = $r['Quantity'] * $r['Price'];
    preg_match('/Code:(TKT-[A-Z0-9]+)/', $r['Remarks'], $m); $code = $m[1]?? 'N/A'; // EXTRACT CODE
?>
    <tr>
        <td>#<?php echo $r['BookingID'];?></td>
        <td><?php echo $r['FullName'];?><br><small><?php echo $r['PhoneNumber'];?></small></td>
        <td><?php echo $r['EventName'];?><br><small><?php echo $r['CategoryName'];?></small></td>
        <td><?php echo $r['Quantity'];?></td> <!-- SHOW QTY -->
        <td>Ksh <?php echo number_format($total);?></td>
        <td style="font-weight:700;color:#667eea;font-family:monospace"><?php echo $code;?></td> <!-- SHOW CODE -->
        <td class="<?php echo strtolower($r['PaymentStatus']);?>"><?php echo $r['PaymentStatus'];?></td>
        <td>
            <?php if($r['PaymentStatus']=='Pending' || $r['PaymentStatus']=='Paid'):?>
                <a href="?tab=verify&verify=<?php echo $r['BookingID'];?>" class="btn-sm" onclick="return confirm('Verify this payment?')">Verify</a>
            <?php elseif($r['PaymentStatus']=='Verified'):?>
                <a href="../customer/receipt.php?booking_id=<?php echo $r['BookingID'];?>" class="btn-sm blue">View Ticket</a>
            <?php endif;?>
        </td>
    </tr>
    <?php endwhile;?>
    </table>
    </div>

<?php elseif($tab=='events'):?>
    <div class="card">
    <h3>+ Add New Event + Ticket Prices</h3>
    <form method="POST" enctype="multipart/form-data">
        <input type="text" name="name" placeholder="Event Name" required>
        <input type="text" name="type" placeholder="Concert, Expo, Sports, Church" required>
        <input type="text" name="venue" placeholder="Venue" required>
        <textarea name="desc" placeholder="Event Description" rows="3" required></textarea>
        <input type="datetime-local" name="date" required>
        <label style="font-weight:600">Event Profile Picture:</label>
        <input type="file" name="image" accept="image/*" required>

        <h4 style="margin:15px 0 10px;color:#ee5a6f">Set Ticket Categories & Prices. Leave blank to skip</h4>
        <div class="cat-grid">
            <div class="cat-box"><label>Regular</label><input type="number" name="price_Regular" placeholder="Price Ksh" step="0.01"><input type="number" name="seats_Regular" placeholder="Seats"></div>
            <div class="cat-box"><label>VIP</label><input type="number" name="price_VIP" placeholder="Price Ksh" step="0.01"><input type="number" name="seats_VIP" placeholder="Seats"></div>
            <div class="cat-box"><label>VVIP</label><input type="number" name="price_VVIP" placeholder="Price Ksh" step="0.01"><input type="number" name="seats_VVIP" placeholder="Seats"></div> <!-- FIXED: was seats_VVVIP -->
            <div class="cat-box"><label>Student - Free</label><input type="number" name="price_Student" placeholder="0 for Free" step="0.01" value="0"><input type="number" name="seats_Student" placeholder="Seats"></div>
            <div class="cat-box"><label>Children - Free</label><input type="number" name="price_Children" placeholder="0 for Free" step="0.01" value="0"><input type="number" name="seats_Children" placeholder="Seats"></div>
        </div>
        <button type="submit" name="add_event" class="btn" style="margin-top:15px">Add Event</button>
    </form>
    </div>

    <div class="card">
    <h3>All Events</h3>
    <table class="table">
    <tr><th>Image</th><th>Event</th><th>Type</th><th>Venue</th><th>Date</th><th>Status</th><th>Action</th></tr>
    <?php
    $all=$conn->query("SELECT * FROM events ORDER BY EventDate DESC");
    while($a=$all->fetch_assoc()){
        $img = $a['Image']? "../uploads/events/".$a['Image'] : "https://via.placeholder.com/60";
        $btn_color = $a['Status']=='Active'? 'red' : 'gray';
        $btn_text = $a['Status']=='Active'? 'Deactivate' : 'Activate';
        echo "<tr>
            <td><img src='$img' style='width:60px;height:60px;object-fit:cover;border-radius:8px'></td>
            <td>{$a['EventName']}</td>
            <td>{$a['EventType']}</td>
            <td>{$a['Venue']}</td>
            <td>".date('d M Y h:i A', strtotime($a['EventDate']))."</td>
            <td>{$a['Status']}</td>
            <td><a href='?tab=events&toggle_event={$a['EventID']}' class='btn-sm $btn_color'>$btn_text</a></td>
        </tr>";
    }
?>
    </table>
    </div>
<?php endif;?>

</div>
</body>
</html>
