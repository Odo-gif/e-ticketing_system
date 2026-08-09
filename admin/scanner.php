<?php
session_start();
include('../db.php');
if(!isset($_SESSION['admin_id'])) header("Location: login.php");
?>
<!DOCTYPE html>
<html>
<head>
<title>QR Scanner - Gate</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<script src="https://unpkg.com/html5-qrcode" type="text/javascript"></script>
<style>
body{font-family: 'Poppins', sans-serif;background:#111;color:#fff;text-align:center;padding:20px}
#reader{width:100%;max-width:400px;margin:20px auto;border:4px solid #667eea;border-radius:15px;overflow:hidden}
.result{margin-top:20px;padding:20px;border-radius:15px;font-size:18px;font-weight:700}
.success{background:#065f46}
.error{background:#991b1b}
.info{background:#1e40af}
.btn{background:#667eea;color:#fff;padding:12px 25px;border:none;border-radius:10px;margin-top:15px;cursor:pointer;font-weight:600}
</style>
</head>
<body>
<h2>🎟️ Gate Scanner</h2>
<p>Scan Customer QR Code</p>
<div id="reader"></div>
<div id="result"></div>

<script>
function onScanSuccess(decodedText, decodedResult) {
    html5QrcodeScanner.clear(); // stop scanning
    document.getElementById('result').innerHTML = "<div class='info'>Checking ticket...</div>";

    // Send to verify.php
    fetch('verify_ticket.php?data=' + encodeURIComponent(decodedText))
   .then(res => res.json())
   .then(data => {
        if(data.status == 'valid'){
            document.getElementById('result').innerHTML = `<div class='result success'>✅ VALID<br>${data.name}<br>${data.event}<br>Qty: ${data.qty}</div>`;
        }else{
            document.getElementById('result').innerHTML = `<div class='result error'>❌ ${data.message}</div>`;
        }
        setTimeout(() => location.reload(), 3000); // auto restart scanner
    });
}

let html5QrcodeScanner = new Html5QrcodeScanner(
    "reader", { fps: 10, qrbox: 250 });
html5QrcodeScanner.render(onScanSuccess);
</script>
</body>
</html>
