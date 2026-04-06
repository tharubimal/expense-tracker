<?php include '../Backend/auth.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Expense Tracker</title>
    <link rel="stylesheet" href="style.css">
</head>
<body id="mainBody">
    <div class="bg-orb orb-one"></div>
    <div class="bg-orb orb-two"></div>
    <div class="page-wrap">

    <header>
    <h2>Expense Tracker</h2>

    <div class="header-right">
        <button id="themeToggle">Toggle Dark / Light</button>
        <a href="../Backend/logout.php">Logout</a>
    </div>
</header>

    <section class="panel controls">
        <label>Month:
            <input type="month" id="filterMonth" value="<?=date('Y-m')?>">
        </label>
        <button onclick="loadExpenses()">Filter</button>
        <button onclick="exportCSV()">Export CSV</button>
    </section>

    <section class="stats-grid" id="statsGrid">
        <article class="stat-card">
            <p>Total Transactions</p>
            <h3 id="statCount">0</h3>
        </article>
        <article class="stat-card">
            <p>Total Amount</p>
            <h3 id="statAmount">0.00</h3>
        </article>
        <article class="stat-card">
            <p>Top Category</p>
            <h3 id="statCategory">-</h3>
        </article>
    </section>

    <form id="transactionForm" class="panel form-grid" action="../Backend/add.php" method="POST">
        <input type="text" id="title" name="title" placeholder="Title" required>
        <input type="number" id="amount" name="amount" placeholder="Amount" step="0.01" 
        required>
        
        <select id="currency" name="currency">
            <option value="NPR">NPR</option>
            <option value="USD">USD</option>
            <option value="INR">INR</option>
            <option value="EUR">EUR</option>
        </select>

        <select id="category" name="category">
            <option value="Food">Food</option>
            <option value="Salary">Salary</option>
            <option value="Transport">Transport</option>
            <option value="Shopping">Shopping</option>
            <option value="Others">Others</option>
        </select>

        <select id="type" name="type">
            <option value="Expense">Expense</option>
            <option value="Income">Income</option>
        </select>

        <input type="date" id="date" name="date" value="<?=date('Y-m-d')?>" required>
        <input type="hidden" id="expenseId" name="id">
        <button id="submitBtn" type="submit">Save Transaction</button>
    </form>

    <div class="panel table-panel">
    <table>
        <thead>
            <tr>
                <th>Title</th>
                <th>Amount</th>
                <th>Currency</th>
                <th>Category</th>
                <th>Date</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody id="expenseTable">
            </tbody>
    </table>
    </div>

    <div class="panel chart-wrap">
        <canvas id="chart"></canvas>
    </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js" onerror="this.onerror=null;
    this.src='https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.1/chart.umd.min.js';">
    </script>
    <script src="script.js"></script>
</body>
</html>