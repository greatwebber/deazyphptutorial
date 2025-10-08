<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Paycent Dashboard</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
  <style>
    body {
      background-color: #0f172a;
      color: #fff;
      font-family: 'Segoe UI', sans-serif;
    }
    .sidebar {
      width: 250px;
      position: fixed;
      height: 100vh;
      background-color: #1e293b;
      padding-top: 20px;
    }
    .sidebar a {
      color: #ccc;
      display: block;
      padding: 15px 20px;
      text-decoration: none;
    }
    .sidebar a.active, .sidebar a:hover {
      background-color: #2563eb;
      color: #fff;
    }
    .dashboard {
      margin-left: 250px;
      padding: 30px;
    }
    .card-box {
      background-color: #1e293b;
      padding: 20px;
      border-radius: 10px;
    }
    .card-amount {
      font-size: 1.5rem;
      font-weight: bold;
    }
    .chart-bar {
      height: 200px;
      background: repeating-linear-gradient(
        to top,
        #3b82f6,
        #3b82f6 20%,
        transparent 20%,
        transparent 25%
      );
    }
    .transaction-row {
      background-color: #1e293b;
      border-radius: 8px;
      padding: 10px;
      margin-bottom: 10px;
    }
    .expense-chart {
      background-color: #1e293b;
      padding: 20px;
      border-radius: 10px;
    }
    .credit-card {
      background: linear-gradient(to right, #6366f1, #9333ea);
      border-radius: 15px;
      padding: 20px;
      color: #fff;
    }
  </style>
</head>
<body>
  <div class="sidebar">
    <h4 class="text-center text-white">Paycent</h4>
    <a href="#" class="active">Home</a>
    <a href="#">Accounts</a>
    <a href="#">Transaction</a>
    <a href="#">Reports</a>
    <a href="#">Expenses</a>
    <a href="#">Notification <span class="text-danger">●</span></a>
    <a href="#">Message <span class="text-danger">●</span></a>
    <a href="#">Supports</a>
    <a href="#">Settings</a>
    <div class="p-3">
      <button class="btn btn-primary w-100">Update!</button>
    </div>
  </div>

  <div class="dashboard">
    <div class="d-flex justify-content-between align-items-center mb-4">
      <h3>Home</h3>
      <div class="d-flex align-items-center gap-3">
        <input type="text" placeholder="Search here" class="form-control">
        <div>
          <strong>Marvin McKinney</strong>
        </div>
      </div>
    </div>

    <div class="row g-3 mb-4">
      <div class="col-md-4">
        <div class="card-box">
          <div>Total Balance</div>
          <div class="card-amount">$10,250.00</div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card-box">
          <div>Debit</div>
          <div class="card-amount">$3,500.00</div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card-box">
          <div>Credit</div>
          <div class="card-amount">$4,200.00</div>
        </div>
      </div>
    </div>

    <div class="card-box mb-4">
      <h5>Transaction Reports</h5>
      <div class="chart-bar"></div>
    </div>

    <div class="row g-3">
      <div class="col-md-6">
        <h5>Recent Transactions</h5>
        <div class="transaction-row d-flex justify-content-between">
          <div>Figma Pro Plan</div>
          <div>$5,000 <span class="badge bg-success">Success</span></div>
        </div>
        <div class="transaction-row d-flex justify-content-between">
          <div>Youtube Pro Plan</div>
          <div>$2,500 <span class="badge bg-warning text-dark">Pending</span></div>
        </div>
      </div>
      <div class="col-md-6">
        <h5>My Cards</h5>
        <div class="credit-card mb-3">
          <div class="mb-2">6219 8610 2888 8075</div>
          <div class="d-flex justify-content-between">
            <div>Marvin McKinney</div>
            <div>12/2026</div>
          </div>
        </div>

        <div class="expense-chart">
          <h6>Expenses</h6>
          <p>Total: $1500</p>
          <ul class="list-unstyled">
            <li>Shopping - 30%</li>
            <li>Travel - 35%</li>
            <li>Food - 20%</li>
            <li>Health - 15%</li>
          </ul>
        </div>
      </div>
    </div>
  </div>
</body>
</html>
