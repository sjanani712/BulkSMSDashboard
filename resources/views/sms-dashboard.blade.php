<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bulk SMS Dashboard</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --primary: #c81e1e;
            --secondary: #991b1b;
            --light-bg: #fef2f2;
            --card-bg: #FFFFFF;
            --accent: #fca5a5;
            --text-dark: #1F2937;
            --text-light: #6B7280;
            --border: #E5E7EB;
            --success: #10B981;
            --warning: #F59E0B;
            --danger: #EF4444;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            background-color: var(--light-bg);
            color: var(--text-dark);
        }

        .container {
            display: flex;
            height: 100vh;
            overflow: hidden;
        }

        /* Sidebar */
        .sidebar {
            width: 280px;
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            color: white;
            display: flex;
            flex-direction: column;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease;
        }

        .sidebar-header {
            padding: 24px 20px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .logo {
            width: 40px;
            height: 40px;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            font-weight: bold;
        }

        .sidebar-title {
            font-size: 18px;
            font-weight: 600;
        }

        .sidebar-nav {
            flex: 1;
            padding: 20px 8px;
            overflow-y: auto;
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .nav-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 20px;
            color: rgba(255, 255, 255, 0.8);
            cursor: pointer;
            transition: all 0.3s ease;
            margin: 0;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 500;
            text-decoration: none;
        }

        .nav-item:hover {
            background: rgba(255, 255, 255, 0.1);
            color: white;
        }

        .nav-item.active {
            background: rgba(255, 255, 255, 0.2);
            color: white;
            box-shadow: inset 3px 0 0 var(--accent);
        }

        .sidebar-footer {
            padding: 16px 20px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
        }

        .user-profile {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .user-avatar {
            width: 36px;
            height: 36px;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
        }

        /* Top Bar */
        .topbar {
            background: white;
            border-bottom: 1px solid var(--border);
            padding: 16px 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .search-box {
            display: flex;
            align-items: center;
            gap: 8px;
            background: var(--light-bg);
            border-radius: 8px;
            padding: 8px 12px;
            flex: 1;
            max-width: 400px;
        }

        .search-box input {
            border: none;
            background: none;
            outline: none;
            font-size: 14px;
            flex: 1;
        }

        /* Content Area */
        .content {
            flex: 1;
            overflow-y: auto;
            padding: 24px;
        }

        .header {
            margin-bottom: 28px;
        }

        .header-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 8px;
        }

        .header-title {
            font-size: 28px;
            font-weight: 700;
        }

        .header-actions {
            display: flex;
            gap: 12px;
        }

        .btn {
            padding: 10px 20px;
            border-radius: 8px;
            border: none;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s ease;
        }

        .btn-primary { background: var(--danger); color: white; }
        .btn-secondary { background: white; border: 1px solid var(--border); }

        /* Stats Grid */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
            margin-bottom: 28px;
        }

        .stat-card {
            background: linear-gradient(135deg, #ef4444 0%, #dc2626 45%, #991b1b 100%);
            border-radius: 12px;
            padding: 24px;
            color: white;
            position: relative;
            overflow: hidden;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
            cursor: pointer;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 20px rgba(0, 0, 0, 0.15);
        }

        .stat-card.red { background: linear-gradient(135deg, #ef4444 0%, #dc2626 45%, #991b1b 100%); }
        .stat-card.blue { background: linear-gradient(135deg, #3b82f6 0%, #2563eb 45%, #1e40af 100%); }
        .stat-card.green { background: linear-gradient(135deg, #10b981 0%, #059669 45%, #047857 100%); }
        .stat-card.purple { background: linear-gradient(135deg, #8b5cf6 0%, #7c3aed 45%, #5b21b6 100%); }

        .stat-title {
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 12px;
            opacity: 0.9;
        }

        .stat-value {
            font-size: 32px;
            font-weight: 800;
            margin-bottom: 8px;
        }

        .stat-footer {
            font-size: 12px;
            opacity: 0.8;
        }

        .stat-icon {
            position: absolute;
            top: 20px;
            right: 20px;
            font-size: 40px;
            opacity: 0.2;
            z-index: 2;
        }

        /* Decorative Card Circles */
        .card-circle {
            position: absolute;
            width: 100px;
            height: 100px;
            background: rgba(255, 255, 255, 0.12);
            border-radius: 50%;
            top: -20px;
            right: -20px;
            z-index: 0;
        }

        .card-circle-2 {
            position: absolute;
            width: 70px;
            height: 70px;
            background: rgba(255, 255, 255, 0.08);
            border-radius: 50%;
            bottom: -15px;
            left: 20%;
            z-index: 0;
        }

        .card-circle-3 {
            position: absolute;
            width: 130px;
            height: 130px;
            background: rgba(255, 255, 255, 0.05);
            border-radius: 50%;
            bottom: -40px;
            right: 15%;
            z-index: 0;
        }

        /* Charts Grid */
        .charts-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin-bottom: 28px;
        }

        .chart-card {
            background: white;
            border-radius: 12px;
            padding: 20px;
            border: 1px solid var(--border);
            height: 380px;
            display: flex;
            flex-direction: column;
        }

        .chart-header {
            margin-bottom: 15px;
        }

        .chart-title {
            font-size: 13px;
            font-weight: 700;
            text-transform: uppercase;
            color: var(--text-light);
            letter-spacing: 0.5px;
        }

        .chart-container {
            flex: 1;
            position: relative;
        }

        /* Table Card */
        .table-card {
            background: white;
            border-radius: 12px;
            padding: 24px;
            border: 1px solid var(--border);
            margin-bottom: 28px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            text-align: left;
            padding: 12px;
            font-size: 12px;
            text-transform: uppercase;
            color: var(--text-light);
            border-bottom: 2px solid var(--border);
        }

        td {
            padding: 16px 12px;
            border-bottom: 1px solid var(--border);
            font-size: 14px;
        }

        .status-badge {
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
        }

        @media (max-width: 1200px) {
            .charts-grid { grid-template-columns: 1fr; }
            .stats-grid { grid-template-columns: repeat(2, 1fr); }
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Sidebar -->
        <aside class="sidebar">
            <div class="sidebar-header">
                <div class="logo">📱</div>
                <div class="sidebar-title">BulkSMS</div>
            </div>
            <nav class="sidebar-nav">
                <a href="/dashboard" class="nav-item active">
                    <i class="fas fa-chart-line"></i>
                    <span>Dashboard</span>
                </a>
                <a href="/send-sms" class="nav-item">
                    <i class="fas fa-paper-plane"></i>
                    <span>Send SMS</span>
                </a>
                <a href="/sender-id" class="nav-item">
                    <i class="fas fa-id-badge"></i>
                    <span>Sender ID</span>
                </a>
                <a href="/templates" class="nav-item">
                    <i class="fas fa-file-alt"></i>
                    <span>Templates</span>
                </a>
                <a href="/reports" class="nav-item">
                    <i class="fas fa-chart-bar"></i>
                    <span>Reports</span>
                </a>
                <a href="/settings" class="nav-item">
                    <i class="fas fa-cog"></i>
                    <span>Settings</span>
                </a>
            </nav>
            <div class="sidebar-footer">
                <div class="user-profile">
                    <div class="user-avatar">👤</div>
                    <div style="flex: 1;">
                        <div style="font-size: 13px; font-weight: 600;">Janani Suthan</div>
                        <div style="font-size: 11px; opacity: 0.7;">Administrator</div>
                    </div>
                </div>
            </div>
        </aside>

        <!-- Main Content -->
        <div style="flex: 1; display: flex; flex-direction: column; overflow: hidden;">
            <div class="topbar">
                <div class="search-box">
                    <i class="fas fa-search" style="color: var(--text-light)"></i>
                    <input type="text" placeholder="Search campaigns, templates...">
                </div>
                <div style="display: flex; gap: 20px; align-items: center;">
                    <div style="position: relative;">
                        <i class="fas fa-bell" style="color: var(--text-light); cursor: pointer;"></i>
                        <span style="position: absolute; top: -8px; right: -8px; background: var(--danger); color: white; font-size: 9px; padding: 2px 5px; border-radius: 10px;">3</span>
                    </div>
                    <div style="position: relative;">
                        <i class="fas fa-envelope" style="color: var(--text-light); cursor: pointer;"></i>
                        <span style="position: absolute; top: -8px; right: -8px; background: var(--danger); color: white; font-size: 9px; padding: 2px 5px; border-radius: 10px;">5</span>
                    </div>
                    <i class="fas fa-sliders-h" style="color: var(--text-light); cursor: pointer;"></i>
                </div>
            </div>

            <div class="content">
                <div class="header">
                    <div class="header-top">
                        <div>
                            <h1 class="header-title">Dashboard</h1>
                            <p style="color: var(--text-light);">Welcome back! Here's your SMS campaign overview.</p>
                        </div>
                        <div class="header-actions">
                            <button class="btn btn-secondary"><i class="fas fa-download"></i> Export</button>
                            <button class="btn btn-primary"><i class="fas fa-plus"></i> New Campaign</button>
                        </div>
                    </div>
                </div>

                <!-- Stats Grid -->
                <div class="stats-grid">
                    <div class="stat-card red">
                        <div class="card-circle"></div>
                        <div class="card-circle-2"></div>
                        <div class="card-circle-3"></div>
                        <i class="fas fa-paper-plane stat-icon"></i>
                        <div class="stat-title">Total SMS Sent</div>
                        <div class="stat-value">24,580</div>
                        <div class="stat-footer"><span style="color: #4ade80; font-weight: 700;">↑ 12.5%</span> vs last month</div>
                    </div>
                    <div class="stat-card blue">
                        <div class="card-circle"></div>
                        <div class="card-circle-2"></div>
                        <div class="card-circle-3"></div>
                        <i class="fas fa-check-circle stat-icon"></i>
                        <div class="stat-title">Delivery Rate</div>
                        <div class="stat-value">98.2%</div>
                        <div class="stat-footer"><span style="color: #4ade80; font-weight: 700;">↑ 2.1%</span> vs last month</div>
                    </div>
                    <div class="stat-card green">
                        <div class="card-circle"></div>
                        <div class="card-circle-2"></div>
                        <div class="card-circle-3"></div>
                        <i class="fas fa-mouse-pointer stat-icon"></i>
                        <div class="stat-title">Click Rate</div>
                        <div class="stat-value">34.5%</div>
                        <div class="stat-footer"><span style="color: #4ade80; font-weight: 700;">↑ 5.2%</span> vs last month</div>
                    </div>
                    <div class="stat-card purple">
                        <div class="card-circle"></div>
                        <div class="card-circle-2"></div>
                        <div class="card-circle-3"></div>
                        <i class="fas fa-coins stat-icon"></i>
                        <div class="stat-title">Credits Used</div>
                        <div class="stat-value">12,890</div>
                        <div class="stat-footer"><span style="color: #fca5a5; font-weight: 700;">↓ 8.3%</span> vs last month</div>
                    </div>
                </div>

                <!-- Charts Grid -->
                <div class="charts-grid">
                    <div class="chart-card">
                        <div class="chart-header"><h3 class="chart-title">SMS Delivery Trend</h3></div>
                        <div class="chart-container"><canvas id="lineChart"></canvas></div>
                    </div>
                    <div class="chart-card">
                        <div class="chart-header"><h3 class="chart-title">Delivery Status</h3></div>
                        <div class="chart-container"><canvas id="doughnutChart"></canvas></div>
                    </div>
                    <div class="chart-card">
                        <div class="chart-header"><h3 class="chart-title">Campaign Performance</h3></div>
                        <div class="chart-container"><canvas id="barChart"></canvas></div>
                    </div>
                </div>

                <!-- Recent Campaigns Table -->
                <div class="table-card">
                    <div class="chart-header">
                        <h3 class="chart-title">Recent Campaigns</h3>
                    </div>
                    <div style="overflow-x: auto; margin-top: 15px;">
                        <table>
                            <thead>
                                <tr>
                                    <th>Campaign Name</th>
                                    <th>Date</th>
                                    <th>Recipient Count</th>
                                    <th>Delivered</th>
                                    <th>Status</th>
                                    <th style="text-align: right;">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td style="font-weight: 600;">Spring Promo 2024</td>
                                    <td>Apr 20, 2024</td>
                                    <td>5,000</td>
                                    <td>4,800</td>
                                    <td><span class="status-badge" style="background: rgba(16, 185, 129, 0.1); color: #10b981;">Completed</span></td>
                                    <td style="text-align: right;"><i class="fas fa-ellipsis-h" style="color: var(--text-light); cursor: pointer;"></i></td>
                                </tr>
                                <tr>
                                    <td style="font-weight: 600;">Flash Sale Announcement</td>
                                    <td>Apr 18, 2024</td>
                                    <td>3,800</td>
                                    <td>3,700</td>
                                    <td><span class="status-badge" style="background: rgba(16, 185, 129, 0.1); color: #10b981;">Completed</span></td>
                                    <td style="text-align: right;"><i class="fas fa-ellipsis-h" style="color: var(--text-light); cursor: pointer;"></i></td>
                                </tr>
                                <tr>
                                    <td style="font-weight: 600;">Monthly Newsletter</td>
                                    <td>Apr 15, 2024</td>
                                    <td>8,800</td>
                                    <td>8,500</td>
                                    <td><span class="status-badge" style="background: rgba(16, 185, 129, 0.1); color: #10b981;">Completed</span></td>
                                    <td style="text-align: right;"><i class="fas fa-ellipsis-h" style="color: var(--text-light); cursor: pointer;"></i></td>
                                </tr>
                                <tr>
                                    <td style="font-weight: 600;">Customer Feedback Survey</td>
                                    <td>Apr 10, 2024</td>
                                    <td>2,000</td>
                                    <td>1,900</td>
                                    <td><span class="status-badge" style="background: rgba(245, 158, 11, 0.1); color: #f59e0b;">Processing</span></td>
                                    <td style="text-align: right;"><i class="fas fa-ellipsis-h" style="color: var(--text-light); cursor: pointer;"></i></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Line Chart
        const lineCtx = document.getElementById('lineChart').getContext('2d');
        
        // Create Gradients
        const redGradient = lineCtx.createLinearGradient(0, 0, 0, 400);
        redGradient.addColorStop(0, 'rgba(239, 68, 68, 0.4)');
        redGradient.addColorStop(1, 'rgba(239, 68, 68, 0.0)');

        const greenGradient = lineCtx.createLinearGradient(0, 0, 0, 400);
        greenGradient.addColorStop(0, 'rgba(16, 185, 129, 0.4)');
        greenGradient.addColorStop(1, 'rgba(16, 185, 129, 0.0)');

        new Chart(lineCtx, {
            type: 'line',
            data: {
                labels: ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'],
                datasets: [
                    { 
                        label: 'Sent', 
                        data: [3200, 3800, 3000, 4200, 4800, 3500, 2900], 
                        borderColor: '#ef4444', 
                        backgroundColor: redGradient, 
                        fill: true, 
                        tension: 0.4,
                        borderWidth: 3,
                        pointRadius: 4,
                        pointBackgroundColor: '#ef4444'
                    },
                    { 
                        label: 'Delivered', 
                        data: [3000, 3700, 2900, 4100, 4700, 3400, 2800], 
                        borderColor: '#10b981', 
                        backgroundColor: greenGradient, 
                        fill: true, 
                        tension: 0.4,
                        borderWidth: 3,
                        pointRadius: 4,
                        pointBackgroundColor: '#10b981'
                    }
                ]
            },
            options: { 
                responsive: true, 
                maintainAspectRatio: false, 
                plugins: { 
                    legend: { position: 'top', align: 'end' } 
                },
                scales: {
                    y: { beginAtZero: true, grid: { display: false } },
                    x: { grid: { display: false } }
                }
            }
        });

        // Doughnut Chart
        const doughnutCtx = document.getElementById('doughnutChart').getContext('2d');
        new Chart(doughnutCtx, {
            type: 'doughnut',
            data: {
                labels: ['Delivered', 'Failed', 'Pending'],
                datasets: [{ data: [75, 15, 10], backgroundColor: ['#10b981', '#ef4444', '#f59e0b'], borderWidth: 0, cutout: '55%' }]
            },
            options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { position: 'bottom' } } }
        });

        // Bar Chart
        const barCtx = document.getElementById('barChart').getContext('2d');
        new Chart(barCtx, {
            type: 'bar',
            data: {
                labels: ['Promo 1', 'Sale', 'News', 'Feedback', 'Launch'],
                datasets: [
                    { label: 'Sent', data: [5000, 3800, 8800, 2000, 6500], backgroundColor: '#ef4444' },
                    { label: 'Delivered', data: [4800, 3700, 8500, 1900, 6300], backgroundColor: '#10b981' }
                ]
            },
            options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { position: 'top', align: 'end' } } }
        });
    </script>
</body>
</html>
