<?php
session_start();
include('../db.php');

if(!isset($_SESSION['customer_id'])){
    header("Location: login.php");
    exit;
}

$customer_name = $_SESSION['customer_name'];
$customer_id = $_SESSION['customer_id']; // NEEDED FOR MY TICKETS

// 1. ONLY SHOW ACTIVE EVENTS
$events = $conn->query("SELECT * FROM events WHERE Status='Active' AND EventDate >= CURDATE() ORDER BY EventDate ASC");

if(!$events){
    die("SQL Error: ". $conn->error);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard - Event Ticketing</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', sans-serif; }
        body { background: #f8f9fa; }
       .navbar { background: linear-gradient(135deg, #ff6b6b 0%, #f06595 100%); padding: 18px 40px; display: flex; justify-content: space-between; align-items: center; color: white; box-shadow: 0 4px 15px rgba(240,101,149,0.3); position: sticky; top: 0; z-index:999 }
       .navbar.welcome { font-weight: 500; }
       .navbar.welcome span { font-weight: 700; }
       .btn-logout { background: rgba(255,255,255,0.2); color: white; padding: 8px 16px; border-radius: 8px; text-decoration: none; font-weight: 600; }
       .container { padding: 40px; max-width: 1200px; margin: auto; }
       .page-title h1 { color: #333; font-size: 28px; margin-bottom: 5px; }
       .page-title p {color:#666; margin-bottom:20px}
       .event-box { background: white; border-radius: 18px; padding: 0; margin-bottom: 30px; box-shadow: 0 8px 20px rgba(0,0,0,0.08); border-top: 4px solid #f06595; overflow: hidden; }
       .event-img { width: 100%; height: 220px; object-fit: cover; display: block; }
       .event-content { padding: 25px; }
       .event-box h2 { color: #f06595; margin-bottom: 8px; }
       .event-meta { color: #666; font-size: 14px; margin-bottom: 20px; }
       .categories-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(250px, 1fr)); gap: 15px; }
       .category-card { border: 2px solid #eee; border-radius: 12px; padding: 18px; transition: 0.3s; }
       .category-card:hover { border-color: #f06595; }
       .category-name { font-size: 18px; font-weight: 700; color: #333; }
       .category-price { font-size: 20px; font-weight: 700; color: #28a745; margin: 8px 0; }
       .seats-info { font-size: 13px; color: #555; margin-bottom: 12px; }
       .progress { background: #eee; height: 6px; border-radius: 5px; margin-bottom: 12px; }
       .progress-bar { background: #f06595; height: 6px; border-radius: 5px; }
       .btn-book { width: 100%; padding: 10px; background: linear-gradient(135deg, #ff6b6b 0%, #f06595 100%); color: white; border: none; border-radius: 8px; font-weight: 600; cursor: pointer; text-decoration: none; display: block; text-align: center; }
       .btn-soldout { width: 100%; padding: 10px; background: #ccc; color: white; border: none; border-radius: 8px; font-weight: 600; cursor: not-allowed; text-align: center; }
       .sold-badge { background: #dc3545; color: white; padding: 3px 8px; border-radius: 5px; font-size: 11px; float: right; }
       .no-events { text-align: center; padding: 50px; color: #999; background:white; border-radius:18px }
        @media(max-width:768px){.categories-grid{grid-template-columns:1fr}}
    </style>
</head>
<body>

    <div class="navbar">
        <div class="logo">🎟️ Event Ticketing</div>
        <div class="welcome">Welcome, <span><?php echo $customer_name;?></span></div>
        <a href="logout.php" class="btn-logout">Logout</a>
    </div>

    <div class="container">
        <div class="page-title">
            <h1>Upcoming Events</h1>
            <p>Choose your category and book tickets</p>
        </div>

        <?php if($events->num_rows == 0):?>
            <div class="no-events">No upcoming events found</div>
        <?php else:?>
            <?php while($event = $events->fetch_assoc()):
                $img =!empty($event['Image'])? "../uploads/events/".$event['Image'] : "https://via.placeholder.com/1200x220?text=Event+Image";
           ?>
            <div class="event-box">
                <img src="<?php echo $img;?>" class="event-img">
                <div class="event-content">
                    <h2><?php echo $event['EventName'];?></h2>
                    <div class="event-meta">
                        📅 <?php echo date('D, d M Y h:i A', strtotime($event['EventDate']));?> | 📍 <?php echo $event['Venue'];?>
                    </div>
                    <?php if(isset($event['Description'])):?>
                    <p style="color:#666; margin-bottom:20px;"><?php echo $event['Description'];?></p>
                    <?php endif;?>

                    <h3 style="margin-bottom:15px;">Ticket Categories</h3>
                    <div class="categories-grid">
                        <?php
                        $eventId = $event['EventID'];
                        $cats = $conn->query("SELECT * FROM event_categories WHERE EventID = $eventId");
                        if($cats->num_rows == 0){
                            echo "<p style='color:#999;'>No categories added for this event</p>";
                        }
                        while($cat = $cats->fetch_assoc()):
                            $seats_left = $cat['AvailableSeats'];
                            $total = $cat['AvailableSeats'] + 10;
                            $percent = $total > 0? round((($total - $seats_left) / $total) * 100) : 0;
                       ?>
                        <div class="category-card">
                            <div class="category-name">
                                <?php echo $cat['CategoryName'];?>
                                <?php if($seats_left <= 0):?><span class="sold-badge">SOLD OUT</span><?php endif;?>
                            </div>
                            <div class="category-price">
                                <?php echo $cat['Price'] == 0? 'FREE' : 'Ksh '.number_format($cat['Price']);?>
                            </div>
                            <div class="seats-info"><?php echo $seats_left;?> seats left</div>
                            <div class="progress"><div class="progress-bar" style="width:<?php echo $percent;?>%"></div></div>
                            <?php if($seats_left <= 0):?>
                                <div class="btn-soldout">SOLD OUT</div>
                            <?php else:?>
                                <a href="book.php?category_id=<?php echo $cat['CategoryID'];?>" class="btn-book">Book Now</a>
                            <?php endif;?>
                        </div>
                        <?php endwhile;?>
                    </div>
                </div>
            </div>
            <?php endwhile;?>
        <?php endif;?>

        <!-- ========== MY TICKETS SECTION START ========== -->
        <div class="page-title" style="margin-top:50px">
            <h1>🎫 My Tickets</h1>
            <p>Your purchased tickets and QR codes</p>
        </div>

        <?php
        $my_tickets = $conn->query("SELECT b.BookingID, b.Quantity, b.PaymentStatus, b.BookingDate, b.Remarks,
        e.EventName, e.EventDate, e.Venue, ec.CategoryName, ec.Price
        FROM bookings b
        JOIN events e ON b.EventID=e.EventID
        JOIN event_categories ec ON b.CategoryID=ec.CategoryID
        WHERE b.CustomerID = $customer_id
        ORDER BY b.BookingDate DESC");

        if($my_tickets->num_rows == 0):
            echo "<div class='no-events'>You have not booked any tickets yet</div>";
        else:
            while($t = $my_tickets->fetch_assoc()):
            $total = $t['Quantity'] * $t['Price'];
            preg_match('/Code:(TKT-[A-Z0-9]+)/', $t['Remarks'], $m); $code = $m[1]?? 'N/A';
            $status_color = $t['PaymentStatus']=='Verified'? '#28a745' : ($t['PaymentStatus']=='Paid'? '#007bff' : 'orange');
       ?>
        <div class="event-box" style="border-top-color:<?php echo $status_color;?>">
            <div class="event-content">
                <h2><?php echo $t['EventName'];?></h2>
                <div class="event-meta">
                    📅 <?php echo date('D, d M Y h:i A', strtotime($t['EventDate']));?> | 📍 <?php echo $t['Venue'];?>
                </div>
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:15px;margin-bottom:15px">
                    <div><b>Category:</b> <?php echo $t['CategoryName'];?></div>
                    <div><b>Qty:</b> <?php echo $t['Quantity'];?></div>
                    <div><b>Amount:</b> Ksh <?php echo number_format($total);?></div>
                    <div><b>Status:</b> <span style="color:<?php echo $status_color;?>;font-weight:600"><?php echo $t['PaymentStatus'];?></span></div>
                </div>
                <div style="background:#f8f9fa;padding:10px;border-radius:8px;margin-bottom:15px">
                    <b>Ticket Code:</b> <span style="font-family:monospace;color:#667eea;font-weight:700"><?php echo $code;?></span>
                </div>

                <?php if($t['PaymentStatus']=='Verified'):?>
                    <a href="receipt.php?booking_id=<?php echo $t['BookingID'];?>" class="btn-book">View E-Ticket & QR</a>
                <?php elseif($t['PaymentStatus']=='Paid'):?>
                    <div class="btn-soldout">Waiting Admin Verification</div>
                <?php else:?>
                    <a href="payment.php?booking_id=<?php echo $t['BookingID'];?>" class="btn-book">Complete Payment</a>
                <?php endif;?>
            </div>
        </div>
        <?php endwhile; endif;?>
        <!-- ========== MY TICKETS SECTION END ========== -->

    </div>
</body>
</html>
