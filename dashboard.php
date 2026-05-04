<?php
// dashboard.php
$currentPage = 'dashboard';
require_once 'backend/admin_header.php';

// Fetch stats
$totalRevenueResult = $conn->query("SELECT SUM(total_amount) AS total FROM orders");
$totalRevenue = $totalRevenueResult->fetch_assoc()['total'] ?? 0;

$totalOrdersResult = $conn->query("SELECT COUNT(id) AS total FROM orders");
$totalOrders = $totalOrdersResult->fetch_assoc()['total'] ?? 0;

$totalCustomersResult = $conn->query("SELECT COUNT(id) AS total FROM users WHERE role = 'customer'");
$totalCustomers = $totalCustomersResult->fetch_assoc()['total'] ?? 0;

$newMessagesResult = $conn->query("SELECT COUNT(id) AS total FROM messages WHERE is_read = 0");
$newMessages = $newMessagesResult->fetch_assoc()['total'] ?? 0;

// Recent orders
$recentOrdersResult = $conn->query("SELECT id, customer_name, total_amount, status, order_date FROM orders ORDER BY order_date DESC LIMIT 5");

// Monthly revenue data for chart
$revenueData = [];
$months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
for ($i = 1; $i <= 12; $i++) {
    $month = str_pad($i, 2, '0', STR_PAD_LEFT);
    $result = $conn->query("SELECT SUM(total_amount) AS total FROM orders WHERE MONTH(order_date) = $i");
    $revenueData[] = $result->fetch_assoc()['total'] ?? 0;
}

// Top selling products
$topProductsResult = $conn->query("
    SELECT p.name, SUM(oi.quantity) AS total_sold 
    FROM order_items oi
    JOIN products p ON oi.product_id = p.id
    GROUP BY p.id
    ORDER BY total_sold DESC
    LIMIT 5
");
?>

<main class="dashboard-main">
    <header class="dashboard-header">
        <h1>Dashboard Overview</h1>
        <div class="header-actions">
            <button id="theme-toggle" title="Toggle Theme"><i class="fas fa-moon"></i></button>
            <button class="btn btn-sm" onclick="window.print()"><i class="fas fa-print"></i> Print Report</button>
        </div>
    </header>

    <section class="stat-cards">
        <div class="stat-card">
            <div class="icon"><i class="fas fa-dollar-sign"></i></div>
            <p class="value">Birr <?= number_format($totalRevenue, 2) ?></p>
            <p class="title">Total Revenue</p>
        </div>
        <div class="stat-card">
            <div class="icon"><i class="fas fa-shopping-cart"></i></div>
            <p class="value"><?= $totalOrders ?></p>
            <p class="title">Total Orders</p>
        </div>
        <div class="stat-card">
            <div class="icon"><i class="fas fa-users"></i></div>
            <p class="value"><?= $totalCustomers ?></p>
            <p class="title">Total Customers</p>
        </div>
        <div class="stat-card">
            <div class="icon"><i class="fas fa-envelope"></i></div>
            <p class="value"><?= $newMessages ?></p>
            <p class="title">New Messages</p>
        </div>
    </section>

    <div class="grid-2">
        <section class="chart-container">
            <h2>Monthly Revenue</h2>
            <canvas id="revenueChart"></canvas>
        </section>
        
        <section class="activity-grid">
            <div class="panel-header">
                <h2>Recent Orders</h2>
                <a href="orders.php" class="btn btn-sm">View All</a>
            </div>
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Order ID</th>
                        <th>Customer</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($recentOrdersResult && $recentOrdersResult->num_rows > 0): ?>
                        <?php while ($order = $recentOrdersResult->fetch_assoc()): ?>
                            <tr>
                                <td>#<?= $order['id'] ?></td>
                                <td><?= htmlspecialchars($order['customer_name']) ?></td>
                                <td>Birr <?= number_format($order['total_amount'], 2) ?></td>
                                <td><span class="status status-<?= strtolower($order['status']) ?>"><?= $order['status'] ?></span></td>
                                <td><?= date('M d, Y', strtotime($order['order_date'])) ?></td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="5" style="text-align:center;">No recent orders</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </section>
        
        <section class="activity-grid">
            <div class="panel-header">
                <h2>Top Selling Products</h2>
                <a href="products.php" class="btn btn-sm">Manage Products</a>
            </div>
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Units Sold</th>
                        <th>Popularity</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($topProductsResult && $topProductsResult->num_rows > 0): ?>
                        <?php while ($product = $topProductsResult->fetch_assoc()): ?>
                            <tr>
                                <td><?= htmlspecialchars($product['name']) ?></td>
                                <td><?= $product['total_sold'] ?></td>
                                <td>
                                    <div style="height: 8px; background: #eee; border-radius: 4px; overflow: hidden;">
                                        <div style="height: 100%; width: <?= min(100, $product['total_sold'] * 10) ?>%; background: var(--primary);"></div>
                                    </div>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="3" style="text-align:center;">No product data</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </section>
        
        <section class="activity-grid">
            <div class="panel-header">
                <h2>Quick Actions</h2>
            </div>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 1rem;">
                <a href="products.php?action=add" class="btn btn-outline">
                    <i class="fas fa-plus"></i> Add Product
                </a>
                <a href="orders.php" class="btn btn-outline">
                    <i class="fas fa-shopping-cart"></i> Process Orders
                </a>
                <a href="customers.php" class="btn btn-outline">
                    <i class="fas fa-user-plus"></i> Add Customer
                </a>
                <a href="reports.php" class="btn btn-outline">
                    <i class="fas fa-chart-pie"></i> View Reports
                </a>
            </div>
        </section>
    </div>
</main>

<script>
    // Revenue Chart
    const revenueCtx = document.getElementById('revenueChart').getContext('2d');
    const revenueChart = new Chart(revenueCtx, {
        type: 'bar',
        data: {
            labels: <?= json_encode($months) ?>,
            datasets: [{
                label: 'Monthly Revenue (Birr)',
                data: <?= json_encode($revenueData) ?>,
                backgroundColor: 'rgba(74, 144, 226, 0.5)',
                borderColor: 'rgba(74, 144, 226, 1)',
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: {
                    beginAtZero: true,
                    grid: {
                        color: 'rgba(0, 0, 0, 0.1)'
                    }
                },
                x: {
                    grid: {
                        display: false
                    }
                }
            },
            plugins: {
                legend: {
                    labels: {
                        color: '<?= $currentTheme === 'dark' ? '#ecf0f1' : '#333' ?>'
                    }
                }
            }
        }
    });

    // Theme toggle logic
    document.getElementById('theme-toggle').addEventListener('click', () => {
        const html = document.documentElement;
        const themeIcon = document.querySelector('#theme-toggle i');
        
        if (html.getAttribute('data-theme') === 'dark') {
            html.setAttribute('data-theme', 'light');
            localStorage.setItem('theme', 'light');
            themeIcon.className = 'fas fa-moon';
        } else {
            html.setAttribute('data-theme', 'dark');
            localStorage.setItem('theme', 'dark');
            themeIcon.className = 'fas fa-sun';
        }
    });

    // Load saved theme on page load
    document.addEventListener('DOMContentLoaded', () => {
        const savedTheme = localStorage.getItem('theme') || 'light';
        const themeIcon = document.querySelector('#theme-toggle i');
        
        document.documentElement.setAttribute('data-theme', savedTheme);
        themeIcon.className = savedTheme === 'dark' ? 'fas fa-sun' : 'fas fa-moon';
    });
</script>

<?php
require_once 'backend/admin_footer.php';
?>