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

        .sidebar-nav::-webkit-scrollbar {
            width: 6px;
        }

        .sidebar-nav::-webkit-scrollbar-track {
            background: rgba(255, 255, 255, 0.1);
        }

        .sidebar-nav::-webkit-scrollbar-thumb {
            background: rgba(255, 255, 255, 0.3);
            border-radius: 3px;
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

        .nav-item i {
            width: 20px;
            text-align: center;
        }

        .sidebar-footer {
            padding: 16px 20px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
        }

        .user-profile {
            display: flex;
            align-items: center;
            gap: 12px;
            cursor: pointer;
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

        .user-info {
            flex: 1;
            min-width: 0;
        }

        .user-name {
            font-size: 13px;
            font-weight: 600;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .user-role {
            font-size: 11px;
            color: rgba(255, 255, 255, 0.7);
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        /* Main Content */
        .main-content {
            flex: 1;
            display: flex;
            flex-direction: column;
            overflow: hidden;
        }

        /* Top Bar */
        .topbar {
            background: var(--card-bg);
            border-bottom: 1px solid var(--border);
            padding: 16px 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
        }

        .topbar-left {
            display: flex;
            align-items: center;
            gap: 16px;
            flex: 1;
        }

        .menu-toggle {
            display: none;
            background: none;
            border: none;
            color: var(--primary);
            font-size: 20px;
            cursor: pointer;
        }

        .search-box {
            display: flex;
            align-items: center;
            gap: 8px;
            background: var(--light-bg);
            border-radius: 8px;
            padding: 8px 12px;
            flex: 1;
            max-width: 300px;
        }

        .search-box input {
            border: none;
            background: none;
            outline: none;
            font-size: 14px;
            flex: 1;
            color: var(--text-dark);
        }

        .search-box input::placeholder {
            color: var(--text-light);
        }

        .topbar-right {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .icon-btn {
            background: none;
            border: none;
            color: var(--text-light);
            font-size: 18px;
            cursor: pointer;
            transition: color 0.3s ease;
            position: relative;
        }

        .icon-btn:hover {
            color: var(--primary);
        }

        .badge {
            position: absolute;
            top: -8px;
            right: -8px;
            background: var(--danger);
            color: white;
            font-size: 10px;
            width: 20px;
            height: 20px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
        }

        /* Content Area */
        .content {
            flex: 1;
            overflow-y: auto;
            padding: 24px;
        }

        .content::-webkit-scrollbar {
            width: 8px;
        }

        .content::-webkit-scrollbar-track {
            background: var(--light-bg);
        }

        .content::-webkit-scrollbar-thumb {
            background: var(--border);
            border-radius: 4px;
        }

        .content::-webkit-scrollbar-thumb:hover {
            background: var(--text-light);
        }

        /* Header */
        .header {
            margin-bottom: 28px;
        }

        .header-top {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 20px;
        }

        .header-title {
            font-size: 28px;
            font-weight: 700;
            color: var(--text-dark);
            margin-bottom: 4px;
        }

        .header-subtitle {
            font-size: 14px;
            color: var(--text-light);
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
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-primary {
            background: linear-gradient(135deg, #ef4444 0%, #dc2626 45%, #991b1b 100%);
            color: white;
        }

        .btn-primary:hover {
            background: linear-gradient(135deg, #dc2626 0%, #b91c1c 45%, #7f1d1d 100%);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(185, 28, 28, 0.3);
        }

        .btn-secondary {
            background: var(--light-bg);
            color: var(--text-dark);
            border: 1px solid var(--border);
        }

        .btn-secondary:hover {
            background: white;
            border-color: var(--primary);
        }

        /* Grid */
        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 28px;
        }

        .grid-2 {
            grid-template-columns: repeat(3, 1fr);
        }

        /* Card */
        .card {
            background: var(--card-bg);
            border-radius: 12px;
            padding: 20px;
            border: 1px solid var(--border);
            transition: all 0.3s ease;
        }

        .card:hover {
            border-color: var(--primary);
            box-shadow: 0 4px 12px rgba(185, 28, 28, 0.12);
        }

        .card-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 12px;
        }

        .card-title {
            font-size: 12px;
            font-weight: 600;
            color: var(--text-light);
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .card-value {
            font-size: 28px;
            font-weight: 700;
            color: var(--text-dark);
            margin-bottom: 8px;
        }

        .card-footer {
            display: flex;
            align-items: center;
            gap: 6px;
            font-size: 12px;
            color: var(--text-light);
        }

        .card-icon {
            font-size: 32px;
            color: var(--primary);
            opacity: 0.1;
            margin-bottom: 8px;
        }

        .card.stat-card {
            background: linear-gradient(135deg, #ef4444 0%, #dc2626 45%, #991b1b 100%);
            border: none;
            color: white;
        }

        .card.stat-card .card-title {
            color: rgba(255, 255, 255, 0.9);
        }

        .card.stat-card .card-value {
            color: white;
        }

        .card.stat-card .card-footer {
            color: rgba(255, 255, 255, 0.8);
        }

        .card.stat-card .card-icon {
            color: white;
            opacity: 0.2;
        }

        .card.stat-card:hover {
            border-color: transparent;
            box-shadow: 0 8px 20px rgba(185, 28, 28, 0.3);
            background: linear-gradient(135deg, #dc2626 0%, #b91c1c 45%, #7f1d1d 100%);
        }

        .stat-change {
            color: var(--success);
            font-weight: 600;
        }

        .stat-change.negative {
            color: var(--danger);
        }

        /* Chart Card */
        .chart-card {
            background: var(--card-bg);
            border-radius: 12px;
            padding: 16px;
            border: 1px solid var(--border);
            grid-column: span 1;
            height: 400px;
            display: flex;
            flex-direction: column;
        }
        
        .chart-card canvas {
            flex: 1;
        }

        .chart-placeholder {
            height: 250px;
            background: linear-gradient(135deg, var(--light-bg) 0%, rgba(239, 68, 68, 0.08) 100%);
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--text-light);
            font-size: 14px;
        }

        /* Table */
        .table-card {
            background: var(--card-bg);
            border-radius: 12px;
            padding: 20px;
            border: 1px solid var(--border);
        }

        .table-title {
            font-size: 16px;
            font-weight: 600;
            margin-bottom: 16px;
            color: var(--text-dark);
        }

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            background: var(--light-bg);
            padding: 12px;
            text-align: left;
            font-size: 12px;
            font-weight: 600;
            color: var(--text-light);
            text-transform: uppercase;
            letter-spacing: 0.5px;
            border-bottom: 1px solid var(--border);
        }

        td {
            padding: 12px;
            border-bottom: 1px solid var(--border);
            font-size: 14px;
            color: var(--text-dark);
        }

        tr:hover {
            background: var(--light-bg);
        }

        .status-badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }

        .status-success {
            background: rgba(16, 185, 129, 0.1);
            color: var(--success);
        }

        .status-pending {
            background: rgba(245, 158, 11, 0.1);
            color: var(--warning);
        }

        .status-failed {
            background: rgba(239, 68, 68, 0.1);
            color: var(--danger);
        }

        /* Responsive */
        @media (max-width: 768px) {
            .sidebar {
                position: absolute;
                left: -280px;
                height: 100vh;
                z-index: 1000;
                transition: left 0.3s ease;
            }

            .sidebar.active {
                left: 0;
            }

            .menu-toggle {
                display: block;
            }

            .grid {
                grid-template-columns: 1fr;
            }

            .grid-2 {
                grid-template-columns: 1fr;
            }

            .chart-card {
                grid-column: span 1;
            }

            .header-top {
                flex-direction: column;
            }

            .header-actions {
                width: 100%;
                margin-top: 16px;
            }

            .header-actions .btn {
                flex: 1;
                justify-content: center;
            }

            .search-box {
                max-width: none;
            }

            .topbar-right {
                gap: 12px;
            }

            .topbar {
                padding: 12px 16px;
            }

            .content {
                padding: 16px;
            }

            .header-title {
                font-size: 22px;
            }
        }

        /* Animations */
        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .card, .chart-card, .table-card {
            animation: slideIn 0.3s ease;
        }

        /* Dark Mode Support */
        @media (prefers-color-scheme: dark) {
            :root {
                --light-bg: #1F2937;
                --card-bg: #111827;
                --text-dark: #F3F4F6;
                --text-light: #D1D5DB;
                --border: #374151;
            }

            .search-box {
                background: #374151;
            }

            .search-box input {
                color: #F3F4F6;
            }

            table tr:hover {
                background: #374151;
            }

            th {
                background: #374151;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Sidebar -->
        <aside class="sidebar" id="sidebar">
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
                    <div class="user-info">
                        <div class="user-name">Janani Suthan</div>
                        <div class="user-role">Administrator</div>
                    </div>
                </div>
            </div>
        </aside>

        <!-- Main Content -->
        <div class="main-content">
            <!-- Top Bar -->
            <div class="topbar">
                <div class="topbar-left">
                    <button class="menu-toggle" onclick="toggleSidebar()" id="menuToggle">
                        <i class="fas fa-bars"></i>
                    </button>
                    <div class="search-box">
                        <i class="fas fa-search" style="color: var(--text-light)"></i>
                        <input type="text" placeholder="Search campaigns, templates...">
                    </div>
                </div>
                <div class="topbar-right">
                    <button class="icon-btn" title="Notifications">
                        <i class="fas fa-bell"></i>
                        <span class="badge">3</span>
                    </button>
                    <button class="icon-btn" title="Messages">
                        <i class="fas fa-envelope"></i>
                        <span class="badge">5</span>
                    </button>
                    <button class="icon-btn" title="Settings">
                        <i class="fas fa-sliders-h"></i>
                    </button>
                </div>
            </div>

            <!-- Content Area -->
            <div class="content">
                <!-- Header -->
                <div class="header">
                    <div class="header-top">
                        <div>
                            <h1 class="header-title">Dashboard</h1>
                            <p class="header-subtitle">Welcome back! Here's your SMS campaign overview.</p>
                        </div>
                        <div class="header-actions">
                            <button class="btn btn-secondary">
                                <i class="fas fa-download"></i>
                                Export
                            </button>
                            <button class="btn btn-primary" onclick="window.location.href='/send-sms'">
                                <i class="fas fa-plus"></i>
                                New Campaign
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Stats Grid -->
                <div class="grid">
                    <div class="card stat-card">
                        <div class="card-icon"><i class="fas fa-paper-plane"></i></div>
                        <div class="card-title">Total SMS Sent</div>
                        <div class="card-value">24,580</div>
                        <div class="card-footer">
                            <span class="stat-change">↑ 12.5%</span>
                            <span>vs last month</span>
                        </div>
                    </div>

                    <div class="card stat-card">
                        <div class="card-icon"><i class="fas fa-check-circle"></i></div>
                        <div class="card-title">Delivery Rate</div>
                        <div class="card-value">98.2%</div>
                        <div class="card-footer">
                            <span class="stat-change">↑ 2.1%</span>
                            <span>vs last month</span>
                        </div>
                    </div>

                    <div class="card stat-card">
                        <div class="card-icon"><i class="fas fa-mouse-pointer"></i></div>
                        <div class="card-title">Click Rate</div>
                        <div class="card-value">34.5%</div>
                        <div class="card-footer">
                            <span class="stat-change">↑ 5.2%</span>
                            <span>vs last month</span>
                        </div>
                    </div>

                    <div class="card stat-card">
                        <div class="card-icon"><i class="fas fa-coins"></i></div>
                        <div class="card-title">Credits Used</div>
                        <div class="card-value">12,890</div>
                        <div class="card-footer">
                            <span class="stat-change negative">↓ 8.3%</span>
                            <span>vs last month</span>
                        </div>
                    </div>
                </div>

                <!-- Chart Section -->
                <div class="grid grid-2">
                    <div class="chart-card">
                        <div class="card-title" style="margin-bottom: 16px;">SMS Delivery Trend</div>
                        <canvas id="lineChart"></canvas>
                    </div>

                    <div class="chart-card" style="height: 340px;">
                        <div class="card-title" style="margin-bottom: 16px;">Delivery Status</div>
                        <canvas id="pieChart"></canvas>
                    </div>

                    <div class="chart-card">
                        <div class="card-title" style="margin-bottom: 16px;">Campaign Performance</div>
                        <canvas id="barChart"></canvas>
                    </div>
                </div>

                <!-- Recent Campaigns -->
                <div class="table-card">
                    <div class="table-title">Recent Campaigns</div>
                    <div class="table-wrapper">
                        <table>
                            <thead>
                                <tr>
                                    <th>Campaign Name</th>
                                    <th>Recipients</th>
                                    <th>Sent</th>
                                    <th>Delivered</th>
                                    <th>Status</th>
                                    <th>Created</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td><strong>Spring Promotion</strong></td>
                                    <td>5,200</td>
                                    <td>5,200</td>
                                    <td>5,112</td>
                                    <td><span class="status-badge status-success">Completed</span></td>
                                    <td>2024-04-10</td>
                                </tr>
                                <tr>
                                    <td><strong>Flash Sale Alert</strong></td>
                                    <td>3,800</td>
                                    <td>3,800</td>
                                    <td>3,724</td>
                                    <td><span class="status-badge status-success">Completed</span></td>
                                    <td>2024-04-09</td>
                                </tr>
                                <tr>
                                    <td><strong>Newsletter April</strong></td>
                                    <td>8,950</td>
                                    <td>8,950</td>
                                    <td>8,761</td>
                                    <td><span class="status-badge status-pending">In Progress</span></td>
                                    <td>2024-04-08</td>
                                </tr>
                                <tr>
                                    <td><strong>Customer Feedback</strong></td>
                                    <td>2,100</td>
                                    <td>2,100</td>
                                    <td>1,995</td>
                                    <td><span class="status-badge status-success">Completed</span></td>
                                    <td>2024-04-07</td>
                                </tr>
                                <tr>
                                    <td><strong>Product Launch</strong></td>
                                    <td>6,500</td>
                                    <td>0</td>
                                    <td>0</td>
                                    <td><span class="status-badge status-failed">Failed</span></td>
                                    <td>2024-04-06</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function setActive(element, page) {
            document.querySelectorAll('.nav-item').forEach(item => {
                item.classList.remove('active');
            });
            element.classList.add('active');
            
            const titles = {
                'dashboard': 'Dashboard',
                'campaigns': 'Campaigns',
                'templates': 'Templates',
                'address-book': 'Address Book',
                'reports': 'Reports',
                'settings': 'Settings'
            };
            document.querySelector('.header-title').textContent = titles[page] || 'Dashboard';
            closeSidebar();
        }

        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            sidebar.classList.toggle('active');
        }

        function closeSidebar() {
            const sidebar = document.getElementById('sidebar');
            sidebar.classList.remove('active');
        }

        document.addEventListener('click', function(event) {
            const sidebar = document.getElementById('sidebar');
            const menuToggle = document.getElementById('menuToggle');
            
            if (window.innerWidth <= 768) {
                if (!sidebar.contains(event.target) && !menuToggle.contains(event.target)) {
                    closeSidebar();
                }
            }
        });

        document.querySelectorAll('.nav-item').forEach(item => {
            item.addEventListener('mouseenter', function() {
                this.style.transform = 'translateX(4px)';
            });
            item.addEventListener('mouseleave', function() {
                this.style.transform = 'translateX(0)';
            });
        });

        // Initialize Charts
        document.addEventListener('DOMContentLoaded', function() {
            initializeLineChart();
            initializePieChart();
            initializeBarChart();
        });

        function initializeLineChart() {
            const ctx = document.getElementById('lineChart').getContext('2d');
            new Chart(ctx, {
                type: 'line',
                data: {
                    labels: ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'],
                    datasets: [
                        {
                            label: 'SMS Sent',
                            data: [3200, 3800, 3100, 4200, 4800, 3500, 2900],
                            borderColor: '#dc2626',
                            backgroundColor: 'rgba(220, 38, 38, 0.12)',
                            borderWidth: 3,
                            fill: true,
                            tension: 0.4,
                            pointRadius: 6,
                            pointBackgroundColor: '#dc2626',
                            pointBorderColor: '#fff',
                            pointBorderWidth: 2,
                            pointHoverRadius: 8,
                            pointHoverBackgroundColor: '#991b1b'
                        },
                        {
                            label: 'SMS Delivered',
                            data: [3100, 3680, 3020, 4100, 4680, 3400, 2800],
                            borderColor: '#10B981',
                            backgroundColor: 'rgba(16, 185, 129, 0.1)',
                            borderWidth: 3,
                            fill: false,
                            tension: 0.4,
                            pointRadius: 6,
                            pointBackgroundColor: '#10B981',
                            pointBorderColor: '#fff',
                            pointBorderWidth: 2,
                            pointHoverRadius: 8,
                            pointHoverBackgroundColor: '#059669'
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: true,
                    plugins: {
                        legend: {
                            position: 'top',
                            labels: {
                                font: { size: 10, weight: 'bold' },
                                color: '#6B7280',
                                padding: 15,
                                usePointStyle: true
                            }
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            max: 5000,
                            ticks: {
                                color: '#6B7280',
                                font: { size: 9 },
                                callback: function(value) {
                                    return value.toLocaleString();
                                }
                            },
                            grid: {
                                color: 'rgba(229, 231, 235, 0.5)',
                                drawBorder: false
                            }
                        },
                        x: {
                            ticks: {
                                color: '#6B7280',
                                font: { size: 9 }
                            },
                            grid: {
                                display: false,
                                drawBorder: false
                            }
                        }
                    }
                }
            });
        }

        function initializePieChart() {
            const ctx = document.getElementById('pieChart').getContext('2d');
            new Chart(ctx, {
                type: 'doughnut',
                data: {
                    labels: ['Delivered', 'Failed', 'Pending'],
                    datasets: [
                        {
                            data: [92, 5, 3],
                            backgroundColor: [
                                '#10B981',
                                '#EF4444',
                                '#F59E0B'
                            ],
                            borderColor: '#fff',
                            borderWidth: 2,
                            hoverBorderWidth: 3
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: {
                                font: { size: 10, weight: 'bold' },
                                color: '#6B7280',
                                padding: 15,
                                usePointStyle: true
                            }
                        }
                    }
                }
            });
        }

        function initializeBarChart() {
            const ctx = document.getElementById('barChart').getContext('2d');
            new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: ['Spring Promo', 'Flash Sale', 'Newsletter', 'Feedback', 'Product Launch'],
                    datasets: [
                        {
                            label: 'Sent',
                            data: [5200, 3800, 8950, 2100, 6500],
                            backgroundColor: '#dc2626',
                            borderColor: '#991b1b',
                            borderWidth: 1,
                            borderRadius: 8,
                            hoverBackgroundColor: '#991b1b'
                        },
                        {
                            label: 'Delivered',
                            data: [5112, 3724, 8761, 1995, 0],
                            backgroundColor: '#10B981',
                            borderColor: '#059669',
                            borderWidth: 1,
                            borderRadius: 8,
                            hoverBackgroundColor: '#059669'
                        },
                        {
                            label: 'Failed',
                            data: [88, 76, 189, 105, 6500],
                            backgroundColor: '#EF4444',
                            borderColor: '#DC2626',
                            borderWidth: 1,
                            borderRadius: 8,
                            hoverBackgroundColor: '#DC2626'
                        }
                    ]
                },
                options: {
                    indexAxis: 'x',
                    responsive: true,
                    maintainAspectRatio: true,
                    plugins: {
                        legend: {
                            position: 'top',
                            labels: {
                                font: { size: 10, weight: 'bold' },
                                color: '#6B7280',
                                padding: 15,
                                usePointStyle: true
                            }
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                color: '#6B7280',
                                font: { size: 9 },
                                callback: function(value) {
                                    return value.toLocaleString();
                                }
                            },
                            grid: {
                                color: 'rgba(229, 231, 235, 0.5)',
                                drawBorder: false
                            }
                        },
                        x: {
                            ticks: {
                                color: '#6B7280',
                                font: { size: 9 }
                            },
                            grid: {
                                display: false,
                                drawBorder: false
                            }
                        }
                    }
                }
            });
        }
    </script>
</body>
</html>
