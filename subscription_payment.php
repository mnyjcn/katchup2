<?php
// Read chosen plan from query string
$plan_name  = isset($_GET['plan'])  ? htmlspecialchars($_GET['plan'])  : 'Start';
$plan_price = isset($_GET['price']) ? intval($_GET['price'])           : 99;

// Handle form submission (very simple demo)
$success_message = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $method = $_POST['payMethod'] ?? '';
    if ($method === 'gcash' || $method === 'maya') {
        $success_message = "Payment of ₱{$plan_price} via " . strtoupper($method) . " successful! (Demo only)";
    } else {
        $success_message = "Please choose a payment method.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Pay for Premium</title>
  <style>
    * { margin:0; padding:0; box-sizing:border-box; }
    body {
      font-family: 'Poppins', sans-serif;
      background: linear-gradient(180deg,#2d2145 0%,#1b1533 100%);
      color: #fff;
      display:flex;
      justify-content:center;
      align-items:flex-start;
      min-height:100vh;
      padding:20px;
    }
    .container {
      width:100%;
      max-width:430px;
    }
    .top-bar {
      display:flex;
      justify-content:space-between;
      align-items:center;
      margin-bottom:16px;
    }
    .back-btn {
      width:40px;height:40px;
      border-radius:15px;
      border:none;
      background:rgba(255,255,255,0.15);
      color:#fff;
      font-size:1.2rem;
      cursor:pointer;
    }
    h1 { font-size:1.6rem; }
    .card {
      background:rgba(255,255,255,0.10);
      border-radius:18px;
      padding:16px 18px;
      margin-top:10px;
    }
    .label { font-size:0.9rem; opacity:0.85; }
    .value { margin-top:4px; font-size:1.1rem; font-weight:700; }
    form { margin-top:18px; }
    select, button {
      width:100%;
      border:none;
      border-radius:999px;
      padding:0.8rem 1rem;
      font-size:0.9rem;
      font-family:inherit;
    }
    select {
      background:#3a2b5a;
      color:#fff;
      margin-bottom:12px;
    }
    button.pay-btn {
      background:#fff3a2;
      color:#1b1533;
      font-weight:600;
      cursor:pointer;
    }
    .msg {
      margin-top:10px;
      font-size:0.85rem;
      opacity:0.9;
    }
    .bottom-nav {
      margin-top:22px;
      display:flex;
      justify-content:space-between;
      gap:12px;
    }
    .nav {
      width:60px;height:60px;
      border-radius:22px;
      border:none;
      background:rgba(255,255,255,0.15);
      color:#fff;
      font-size:1.4rem;
      display:flex;
      justify-content:center;
      align-items:center;
      cursor:pointer;
    }
  </style>
</head>
<body>
  <div class="container">

    <div class="top-bar">
      <button class="back-btn" onclick="window.location.href='subscription.html'">←</button>
      <h1>Pay for Premium</h1>
    </div>

    <div class="card">
      <p class="label">Selected plan</p>
      <p class="value"><?php echo $plan_name; ?> – ₱<?php echo $plan_price; ?>/month</p>
    </div>

    <form method="POST">
      <div class="card">
        <p class="label">Choose payment method</p>
        <select name="payMethod">
          <option value="">Select method</option>
          <option value="gcash">GCash (₱<?php echo $plan_price; ?>)</option>
          <option value="maya">Maya (₱<?php echo $plan_price; ?>)</option>
        </select>
        <button type="submit" class="pay-btn">Confirm Payment</button>
        <?php if ($success_message): ?>
          <p class="msg"><?php echo $success_message; ?></p>
        <?php endif; ?>
      </div>
    </form>

    <div class="bottom-nav">
      <button class="nav" onclick="window.location.href='home.html'">⬜</button>
      <button class="nav" onclick="window.location.href='calendar.html'">📅</button>
      <button class="nav" onclick="window.location.href='stats.html'">📊</button>
      <button class="nav" onclick="window.location.href='settings.html'">⚙️</button>
    </div>
  </div>
</body>
</html>
