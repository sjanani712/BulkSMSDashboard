<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reports - BulkSMS Dashboard</title>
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

        .nav-item i {
            font-size: 18px;
            width: 20px;
            text-align: center;
        }

        .sidebar-footer {
            padding: 20px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 12px;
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

        .user-details {
            flex: 1;
        }

        .user-name {
            font-size: 13px;
            font-weight: 600;
        }

        .user-role {
            font-size: 11px;
            color: rgba(255, 255, 255, 0.7);
        }

        .weather {
            font-size: 12px;
            color: rgba(255, 255, 255, 0.7);
        }

        /* Topbar */
        .topbar {
            background: white;
            border-bottom: 1px solid var(--border);
            padding: 16px 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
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

        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 28px;
        }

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

        .card-title {
            font-size: 12px;
            font-weight: 600;
            color: var(--text-light);
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 8px;
        }

        .card-value {
            font-size: 28px;
            font-weight: 700;
            color: var(--text-dark);
            margin-bottom: 8px;
        }

        .card.stat-card {
            border: none;
            color: white;
            position: relative;
            overflow: hidden;
            z-index: 1;
        }

        /* 4 Different Gradients */
        .stat-card-1 { background: linear-gradient(135deg, #ef4444 0%, #b91c1c 100%); } /* Red */
        .stat-card-2 { background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%); } /* Blue */
        .stat-card-3 { background: linear-gradient(135deg, #10b981 0%, #047857 100%); } /* Green */
        .stat-card-4 { background: linear-gradient(135deg, #8b5cf6 0%, #6d28d9 100%); } /* Purple */

        .card.stat-card .card-title {
            color: rgba(255, 255, 255, 0.9);
            position: relative;
            z-index: 2;
        }

        .card.stat-card .card-value {
            color: white;
            position: relative;
            z-index: 2;
        }

        /* Decorative Circles */
        .card-circle {
            position: absolute;
            width: 100px;
            height: 100px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            top: -20px;
            right: -20px;
            z-index: 0;
        }

        .card-circle-small {
            position: absolute;
            width: 60px;
            height: 60px;
            background: rgba(255, 255, 255, 0.05);
            border-radius: 50%;
            bottom: -10px;
            left: 20%;
            z-index: 0;
        }

        .card.stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 20px rgba(0, 0, 0, 0.2);
        }

        .chart-card {
            background: var(--card-bg);
            border-radius: 12px;
            padding: 16px;
            border: 1px solid var(--border);
            max-height: 350px;
            margin-bottom: 28px;
        }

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
            color: var(--text-dark);
            text-transform: uppercase;
            letter-spacing: 0.5px;
            border-bottom: 2px solid var(--border);
        }

        td {
            padding: 12px;
            border-bottom: 1px solid var(--border);
            font-size: 14px;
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

        .status-completed {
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

        @media (max-width: 1024px) {
            .sidebar {
                width: 200px;
            }

            .container {
                flex-direction: column;
            }

            .sidebar {
                width: 100%;
                height: auto;
                flex-direction: row;
                overflow-x: auto;
            }

            .sidebar-nav {
                flex-direction: row;
                padding: 10px 0;
                border-top: 1px solid rgba(255, 255, 255, 0.1);
            }

            .nav-item {
                margin: 0 4px;
            }

            .sidebar-footer {
                display: none;
            }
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
                <a href="/dashboard" class="nav-item">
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
                <a href="/reports" class="nav-item active">
                    <i class="fas fa-chart-bar"></i>
                    <span>Reports</span>
                </a>
                <a href="/settings" class="nav-item">
                    <i class="fas fa-cog"></i>
                    <span>Settings</span>
                </a>
            </nav>

            <div class="sidebar-footer">
                <div class="user-info">
                    <div class="user-avatar">👤</div>
                    <div class="user-details">
                        <div class="user-name">Janani Suthan</div>
                        <div class="user-role">Administrator</div>
                    </div>
                </div>
                <div class="weather">
                    <i class="fas fa-cloud-sun"></i> 92°F
                    Partly sunny
                </div>
            </div>
        </aside>

        <!-- Main Content -->
        <div style="display: flex; flex-direction: column; flex: 1; overflow: hidden;">
            <!-- Topbar -->
            <div class="topbar">
                <div class="search-box">
                    <i class="fas fa-search" style="color: var(--text-light);"></i>
                    <input type="text" placeholder="Search reports...">
                </div>
                <div class="topbar-right">
                    <button class="icon-btn">
                        <i class="fas fa-bell"></i>
                        <span class="badge">2</span>
                    </button>
                    <button class="icon-btn">
                        <i class="fas fa-bell"></i>
                        <span class="badge">3</span>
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
                            <h1 class="header-title">Reports</h1>
                            <p class="header-subtitle">View and analyze your SMS campaign reports.</p>
                        </div>
                        <div class="header-actions">
                            <button class="btn btn-secondary">
                                <i class="fas fa-download"></i>
                                Export
                            </button>
                            <button class="btn btn-primary" onclick="showFilterModal()">
                                <i class="fas fa-filter"></i>
                                Filter
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Report Stats -->
                <div class="grid">
                    <div class="card stat-card stat-card-1">
                        <div class="card-circle"></div>
                        <div class="card-circle-small"></div>
                        <div class="card-title">Total Campaigns</div>
                        <div class="card-value">156</div>
                    </div>
                    <div class="card stat-card stat-card-2">
                        <div class="card-circle"></div>
                        <div class="card-circle-small"></div>
                        <div class="card-title">Total SMS Sent</div>
                        <div class="card-value">1.2M</div>
                    </div>
                    <div class="card stat-card stat-card-3">
                        <div class="card-circle"></div>
                        <div class="card-circle-small"></div>
                        <div class="card-title">Average Delivery</div>
                        <div class="card-value">97.8%</div>
                    </div>
                    <div class="card stat-card stat-card-4">
                        <div class="card-circle"></div>
                        <div class="card-circle-small"></div>
                        <div class="card-title">Total Revenue</div>
                        <div class="card-value">$24,580</div>
                    </div>
                </div>

                <!-- Campaign Report Table -->
                <div class="table-card">
                    <div class="table-title">Campaign Report Details</div>
                    <div class="table-wrapper">
                        <table>
                            <thead>
                                <tr>
                                    <th>Campaign Name</th>
                                    <th>SMS Sent</th>
                                    <th>Delivered</th>
                                    <th>Failed</th>
                                    <th>Delivery Rate</th>
                                    <th>Revenue</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td><strong>Spring Promotion</strong></td>
                                    <td>45,230</td>
                                    <td>44,125</td>
                                    <td>1,105</td>
                                    <td>97.6%</td>
                                    <td>$452.30</td>
                                    <td><span class="status-badge status-completed">Completed</span></td>
                                </tr>
                                <tr>
                                    <td><strong>Summer Sale</strong></td>
                                    <td>52,180</td>
                                    <td>51,256</td>
                                    <td>924</td>
                                    <td>98.2%</td>
                                    <td>$521.80</td>
                                    <td><span class="status-badge status-completed">Completed</span></td>
                                </tr>
                                <tr>
                                    <td><strong>Holiday Offer</strong></td>
                                    <td>38,965</td>
                                    <td>37,854</td>
                                    <td>1,111</td>
                                    <td>97.1%</td>
                                    <td>$389.65</td>
                                    <td><span class="status-badge status-completed">Completed</span></td>
                                </tr>
                                <tr>
                                    <td><strong>Loyalty Program</strong></td>
                                    <td>28,450</td>
                                    <td>27,892</td>
                                    <td>558</td>
                                    <td>98.0%</td>
                                    <td>$284.50</td>
                                    <td><span class="status-badge status-pending">In Progress</span></td>
                                </tr>
                                <tr>
                                    <td><strong>Flash Deal</strong></td>
                                    <td>15,280</td>
                                    <td>14,956</td>
                                    <td>324</td>
                                    <td>97.9%</td>
                                    <td>$152.80</td>
                                    <td><span class="status-badge status-completed">Completed</span></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filter Modal -->
    <div id="filterModal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0, 0, 0, 0.5); z-index: 1000; align-items: center; justify-content: center;">
        <div style="background: white; padding: 30px; border-radius: 12px; box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2); max-width: 400px; width: 90%;">
            <h2 style="margin-bottom: 20px; font-size: 20px; color: #1F2937;">Filter Campaigns</h2>
            
            <div style="margin-bottom: 20px;">
                <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #6B7280;">Campaign Name</label>
                <input type="text" id="filterInput" placeholder="Search campaign name..." style="width: 100%; padding: 10px; border: 1px solid #E5E7EB; border-radius: 6px; font-size: 14px;">
            </div>

            <div style="margin-bottom: 20px;">
                <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #6B7280;">Status</label>
                <select id="filterStatus" style="width: 100%; padding: 10px; border: 1px solid #E5E7EB; border-radius: 6px; font-size: 14px;">
                    <option value="">All Status</option>
                    <option value="Completed">Completed</option>
                    <option value="In Progress">In Progress</option>
                </select>
            </div>

            <div style="display: flex; gap: 10px; justify-content: flex-end;">
                <button onclick="closeFilterModal()" style="padding: 10px 20px; border: 1px solid #E5E7EB; background: white; border-radius: 6px; cursor: pointer; font-weight: 600;">Cancel</button>
                <button onclick="applyFilter()" style="padding: 10px 20px; background: linear-gradient(135deg, #ef4444 0%, #dc2626 45%, #991b1b 100%); color: white; border: none; border-radius: 6px; cursor: pointer; font-weight: 600;">Apply Filter</button>
            </div>
        </div>
    </div>

    <script>
        function showFilterModal() {
            document.getElementById('filterModal').style.display = 'flex';
        }

        function closeFilterModal() {
            document.getElementById('filterModal').style.display = 'none';
        }

        function applyFilter() {
            const searchTerm = document.getElementById('filterInput').value.toLowerCase();
            const statusFilter = document.getElementById('filterStatus').value;
            const tableRows = document.querySelectorAll('table tbody tr');
            let visibleCount = 0;

            tableRows.forEach(row => {
                const campaignName = row.cells[0].textContent.toLowerCase();
                const status = row.cells[6].textContent.trim();
                
                const nameMatch = campaignName.includes(searchTerm);
                const statusMatch = statusFilter === '' || status.includes(statusFilter);
                
                if (nameMatch && statusMatch) {
                    row.style.display = '';
                    visibleCount++;
                } else {
                    row.style.display = 'none';
                }
            });

            // Show message if no results
            if (visibleCount === 0) {
                alert('No campaigns found matching your filter criteria');
            } else {
                alert(`Found ${visibleCount} campaign(s) matching your criteria`);
            }

            closeFilterModal();
        }

        // Close modal when clicking outside
        document.getElementById('filterModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeFilterModal();
            }
        });
    </script>
</body>
</html>
