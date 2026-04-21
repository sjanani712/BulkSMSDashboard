<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Settings - BulkSMS Dashboard</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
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

        .settings-container {
            display: grid;
            grid-template-columns: 280px 1fr;
            gap: 32px;
        }

        .settings-menu {
            background: var(--card-bg);
            border-radius: 12px;
            border: 1px solid var(--border);
            overflow: hidden;
            height: fit-content;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
        }

        .menu-item {
            padding: 16px 20px;
            border-bottom: 1px solid var(--border);
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 14px;
            color: var(--text-dark);
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            background: var(--card-bg);
        }

        .menu-item:last-child {
            border-bottom: none;
        }

        .menu-item:hover {
            background: linear-gradient(90deg, rgba(239, 68, 68, 0.08) 0%, transparent 100%);
            color: var(--primary);
            padding-left: 24px;
        }

        .menu-item.active {
            background: linear-gradient(90deg, var(--primary) 0%, rgba(239, 68, 68, 0.14) 100%);
            color: var(--primary);
            border-left: 4px solid var(--primary);
            padding-left: 16px;
            font-weight: 600;
        }

        .menu-item i {
            font-size: 18px;
            width: 20px;
            text-align: center;
        }

        .settings-content {
            background: var(--card-bg);
            border-radius: 12px;
            border: 1px solid var(--border);
            padding: 32px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
        }

        .settings-section {
            margin-bottom: 32px;
        }

        .settings-section:last-child {
            margin-bottom: 0;
        }

        .section-title {
            font-size: 20px;
            font-weight: 700;
            color: var(--text-dark);
            margin-bottom: 28px;
            display: flex;
            align-items: center;
            gap: 12px;
            padding-bottom: 16px;
            border-bottom: 2px solid var(--light-bg);
        }

        .section-title i {
            font-size: 24px;
            color: var(--primary);
            width: 28px;
            text-align: center;
        }

        .form-group {
            margin-bottom: 24px;
        }

        label {
            display: block;
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 10px;
            color: var(--text-dark);
        }

        input[type="text"],
        input[type="email"],
        input[type="password"],
        select,
        textarea {
            width: 100%;
            padding: 12px 14px;
            border: 1px solid var(--border);
            border-radius: 8px;
            font-size: 14px;
            font-family: inherit;
            transition: all 0.3s ease;
            background: var(--card-bg);
            color: var(--text-dark);
        }

        input[type="text"]:focus,
        input[type="email"]:focus,
        input[type="password"]:focus,
        select:focus,
        textarea:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(200, 30, 30, 0.12);
        }

        input[type="text"]:disabled {
            background: var(--light-bg);
            color: var(--text-light);
        }

        .toggle-switch {
            width: 50px;
            height: 28px;
            background: var(--border);
            border-radius: 14px;
            position: relative;
            transition: background 0.3s ease;
            cursor: pointer;
            flex-shrink: 0;
            border: none;
            display: inline-block;
        }

        .toggle-switch.active {
            background: var(--success);
        }

        .toggle-switch::after {
            content: '';
            position: absolute;
            width: 24px;
            height: 24px;
            background: white;
            border-radius: 50%;
            top: 2px;
            left: 2px;
            transition: left 0.3s ease;
        }

        .toggle-switch.active::after {
            left: 24px;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 24px;
        }

        .divider {
            height: 1px;
            background: var(--border);
            margin: 32px 0;
        }

        .form-actions {
            display: flex;
            gap: 12px;
            margin-top: 32px;
            padding-top: 24px;
            border-top: 2px solid var(--light-bg);
        }

        .form-actions .btn {
            padding: 12px 32px;
            font-weight: 600;
        }

        @media (max-width: 768px) {
            .settings-container {
                grid-template-columns: 1fr;
            }

            .settings-menu {
                display: flex;
                flex-direction: row;
                overflow-x: auto;
            }

            .menu-item {
                border-bottom: none;
                border-right: 1px solid var(--border);
            }

            .form-row {
                grid-template-columns: 1fr;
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
                <a href="/reports" class="nav-item">
                    <i class="fas fa-chart-bar"></i>
                    <span>Reports</span>
                </a>
                <a href="/settings" class="nav-item active">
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
                    <input type="text" placeholder="Search settings...">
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
                    <h1 class="header-title">Settings</h1>
                    <p class="header-subtitle">Manage your account and system preferences.</p>
                </div>

                <!-- Settings Container -->
                <div class="settings-container">
                    <!-- Settings Menu -->
                    <div class="settings-menu">
                        <button class="menu-item active" onclick="showSection('account')">
                            <i class="fas fa-user-circle"></i>
                            <span>Account</span>
                        </button>
                        <button class="menu-item" onclick="showSection('sms-gateway')">
                            <i class="fas fa-server"></i>
                            <span>SMS Gateway</span>
                        </button>
                        <button class="menu-item" onclick="showSection('notifications')">
                            <i class="fas fa-bell"></i>
                            <span>Notifications</span>
                        </button>
                        <button class="menu-item" onclick="showSection('billing')">
                            <i class="fas fa-credit-card"></i>
                            <span>Billing</span>
                        </button>
                        <button class="menu-item" onclick="showSection('security')">
                            <i class="fas fa-lock"></i>
                            <span>Security</span>
                        </button>
                    </div>

                    <!-- Settings Content -->
                    <div class="settings-content">
                        <!-- Account Settings -->
                        <div id="account" class="settings-section" style="display: block;">
                            <div class="section-title">
                                <i class="fas fa-user-circle"></i>
                                Account Settings
                            </div>
                            <form>
                                <div class="form-row">
                                    <div class="form-group">
                                        <label>First Name</label>
                                        <input type="text" placeholder="John" value="John">
                                    </div>
                                    <div class="form-group">
                                        <label>Last Name</label>
                                        <input type="text" placeholder="Admin" value="Admin">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label>Email Address</label>
                                    <input type="email" placeholder="john@example.com" value="john@example.com">
                                </div>
                                <div class="form-group">
                                    <label>Company Name</label>
                                    <input type="text" placeholder="Your Company" value="BulkSMS Inc">
                                </div>
                                <div class="divider"></div>
                                <div class="form-actions">
                                    <button type="submit" class="btn btn-primary" onclick="handleSaveChanges(event)">
                                        <i class="fas fa-save"></i>
                                        Save Changes
                                    </button>
                                </div>
                            </form>
                        </div>

                        <!-- SMS Gateway Settings -->
                        <div id="sms-gateway" class="settings-section" style="display: none;">
                            <div class="section-title">
                                <i class="fas fa-server"></i>
                                SMS Gateway Configuration
                            </div>
                            <form>
                                <div class="form-group">
                                    <label>Provider</label>
                                    <select>
                                        <option>Select SMS Provider</option>
                                        <option selected>Twilio</option>
                                        <option>AWS SNS</option>
                                        <option>Nexmo</option>
                                        <option>Telesign</option>
                                    </select>
                                </div>
                                <div class="form-row">
                                    <div class="form-group">
                                        <label>API Key</label>
                                        <input type="password" placeholder="Enter your API key">
                                    </div>
                                    <div class="form-group">
                                        <label>API Secret</label>
                                        <input type="password" placeholder="Enter your API secret">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label>Sender ID</label>
                                    <input type="text" placeholder="Your Business Name" value="BulkSMS">
                                </div>
                                <div class="divider"></div>
                                <div class="form-actions">
                                    <button type="submit" class="btn btn-primary" onclick="handleSaveConfiguration(event)">
                                        <i class="fas fa-save"></i>
                                        Save Configuration
                                    </button>
                                </div>
                            </form>
                        </div>

                        <!-- Notification Settings -->
                        <div id="notifications" class="settings-section" style="display: none;">
                            <div class="section-title">
                                <i class="fas fa-bell"></i>
                                Notification Preferences
                            </div>
                            <form>
                                <div class="form-group">
                                    <div style="display: flex; justify-content: space-between; align-items: center;">
                                        <label>Email Notifications</label>
                                        <button type="button" class="toggle-switch active" onclick="this.classList.toggle('active')"></button>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <div style="display: flex; justify-content: space-between; align-items: center;">
                                        <label>SMS Delivery Alerts</label>
                                        <button type="button" class="toggle-switch active" onclick="this.classList.toggle('active')"></button>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <div style="display: flex; justify-content: space-between; align-items: center;">
                                        <label>Campaign Reports</label>
                                        <button type="button" class="toggle-switch" onclick="this.classList.toggle('active')"></button>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <div style="display: flex; justify-content: space-between; align-items: center;">
                                        <label>Low Balance Alerts</label>
                                        <button type="button" class="toggle-switch active" onclick="this.classList.toggle('active')"></button>
                                    </div>
                                </div>
                                <div class="divider"></div>
                                <div class="form-actions">
                                    <button type="submit" class="btn btn-primary" onclick="handleSavePreferences(event)">
                                        <i class="fas fa-save"></i>
                                        Save Preferences
                                    </button>
                                </div>
                            </form>
                        </div>

                        <!-- Billing Settings -->
                        <div id="billing" class="settings-section" style="display: none;">
                            <div class="section-title">
                                <i class="fas fa-credit-card"></i>
                                Billing Information
                            </div>
                            <form>
                                <div class="form-group">
                                    <label>Billing Email</label>
                                    <input type="email" placeholder="billing@example.com" value="billing@example.com">
                                </div>
                                <div class="form-row">
                                    <div class="form-group">
                                        <label>Card Number</label>
                                        <input type="text" placeholder="•••• •••• •••• 1234" value="•••• •••• •••• 1234" disabled>
                                    </div>
                                    <div class="form-group">
                                        <label>Expiry Date</label>
                                        <input type="text" placeholder="MM/YY" value="12/26" disabled>
                                    </div>
                                </div>
                                <div class="divider"></div>
                                <div class="form-actions">
                                    <button type="button" class="btn btn-primary">
                                        <i class="fas fa-edit"></i>
                                        Update Payment Method
                                    </button>
                                </div>
                            </form>
                        </div>

                        <!-- Security Settings -->
                        <div id="security" class="settings-section" style="display: none;">
                            <div class="section-title">
                                <i class="fas fa-lock"></i>
                                Security Settings
                            </div>
                            <form>
                                <div class="form-group">
                                    <label>Current Password</label>
                                    <input type="password" placeholder="Enter your current password">
                                </div>
                                <div class="form-row">
                                    <div class="form-group">
                                        <label>New Password</label>
                                        <input type="password" placeholder="Enter new password">
                                    </div>
                                    <div class="form-group">
                                        <label>Confirm Password</label>
                                        <input type="password" placeholder="Confirm new password">
                                    </div>
                                </div>
                                <div class="divider"></div>
                                <div class="form-group">
                                    <div style="display: flex; justify-content: space-between; align-items: center;">
                                        <label>Two-Factor Authentication</label>
                                        <button type="button" class="toggle-switch" onclick="this.classList.toggle('active')"></button>
                                    </div>
                                </div>
                                <div class="divider"></div>
                                <div class="form-actions">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-save"></i>
                                        Update Security
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Success Message -->
    <div id="successMessage" style="position: fixed; top: 20px; right: 20px; background: #10B981; color: white; padding: 16px 24px; border-radius: 8px; box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15); display: none; z-index: 999; animation: slideIn 0.3s ease;">
        <i class="fas fa-check-circle"></i> <span id="successText">Changes updated successfully</span>
    </div>

    <style>
        @keyframes slideIn {
            from {
                transform: translateX(400px);
                opacity: 0;
            }
            to {
                transform: translateX(0);
                opacity: 1;
            }
        }
    </style>

    <script>
        function showSection(sectionId) {
            // Hide all sections
            document.querySelectorAll('.settings-section').forEach(section => {
                section.style.display = 'none';
            });

            // Remove active class from all menu items
            document.querySelectorAll('.menu-item').forEach(item => {
                item.classList.remove('active');
            });

            // Show selected section
            document.getElementById(sectionId).style.display = 'block';

            // Add active class to clicked menu item
            event.target.closest('.menu-item').classList.add('active');
        }

        function handleSaveChanges(event) {
            event.preventDefault();
            
            // Show success message
            const successMsg = document.getElementById('successMessage');
            const successText = document.getElementById('successText');
            
            successText.textContent = 'Changes updated successfully';
            successMsg.style.display = 'flex';
            successMsg.style.alignItems = 'center';
            successMsg.style.gap = '8px';
            
            // Hide after 3 seconds
            setTimeout(() => {
                successMsg.style.display = 'none';
            }, 3000);
        }

        function handleSaveConfiguration(event) {
            event.preventDefault();
            
            // Show success message
            const successMsg = document.getElementById('successMessage');
            const successText = document.getElementById('successText');
            
            successText.textContent = 'Configuration updated successfully';
            successMsg.style.display = 'flex';
            successMsg.style.alignItems = 'center';
            successMsg.style.gap = '8px';
            
            // Hide after 3 seconds
            setTimeout(() => {
                successMsg.style.display = 'none';
            }, 3000);
        }

        function handleSavePreferences(event) {
            event.preventDefault();
            
            // Show success message
            const successMsg = document.getElementById('successMessage');
            const successText = document.getElementById('successText');
            
            successText.textContent = 'Notification preferences saved successfully';
            successMsg.style.display = 'flex';
            successMsg.style.alignItems = 'center';
            successMsg.style.gap = '8px';
            
            // Hide after 3 seconds
            setTimeout(() => {
                successMsg.style.display = 'none';
            }, 3000);
        }
    </script>
</body>
</html>
