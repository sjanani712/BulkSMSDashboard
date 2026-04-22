<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Settings - BulkSMS Dashboard</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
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

        .container { display: flex; height: 100vh; overflow: hidden; }

        /* Sidebar */
        .sidebar {
            width: 280px;
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            color: white;
            display: flex;
            flex-direction: column;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        .sidebar-header { padding: 24px 20px; border-bottom: 1px solid rgba(255, 255, 255, 0.1); }
        .sidebar-title { font-size: 18px; font-weight: 600; }

        .sidebar-nav { flex: 1; padding: 20px 8px; display: flex; flex-direction: column; gap: 8px; }
        .nav-item {
            display: flex; align-items: center; gap: 12px; padding: 12px 20px;
            color: rgba(255, 255, 255, 0.8); text-decoration: none; border-radius: 8px; font-size: 14px;
        }
        .nav-item:hover { background: rgba(255, 255, 255, 0.1); color: white; }
        .nav-item.active { background: rgba(255, 255, 255, 0.2); color: white; }

        /* Main Content */
        .main-content { flex: 1; display: flex; flex-direction: column; overflow: hidden; }
        .topbar { background: white; border-bottom: 1px solid var(--border); padding: 16px 24px; display: flex; justify-content: space-between; align-items: center; }
        .content { flex: 1; overflow-y: auto; padding: 24px; }

        .header { margin-bottom: 28px; }
        .header-title { font-size: 28px; font-weight: 700; color: var(--text-dark); margin-bottom: 4px; }
        .header-subtitle { font-size: 14px; color: var(--text-light); }

        /* Settings specific styles */
        .settings-container { display: grid; grid-template-columns: 280px 1fr; gap: 32px; }
        .settings-menu { background: var(--card-bg); border-radius: 12px; border: 1px solid var(--border); overflow: hidden; height: fit-content; box-shadow: 0 2px 8px rgba(0,0,0,0.05); }
        .menu-item {
            padding: 16px 20px; border-bottom: 1px solid var(--border); cursor: pointer;
            display: flex; align-items: center; gap: 14px; color: var(--text-dark); text-decoration: none; font-size: 14px;
            width: 100%; text-align: left; background: none; border-left: 4px solid transparent;
        }
        .menu-item.active { background: linear-gradient(90deg, rgba(200, 30, 30, 0.1) 0%, transparent 100%); color: var(--primary); border-left-color: var(--primary); font-weight: 600; }
        .settings-content { background: var(--card-bg); border-radius: 12px; border: 1px solid var(--border); padding: 32px; box-shadow: 0 2px 8px rgba(0,0,0,0.05); min-height: 500px; }
        .section-title { font-size: 20px; font-weight: 700; margin-bottom: 28px; display: flex; align-items: center; gap: 12px; padding-bottom: 16px; border-bottom: 2px solid var(--light-bg); }
        .section-title i { color: var(--primary); }

        .form-group { margin-bottom: 24px; }
        label { display: block; font-size: 14px; font-weight: 600; margin-bottom: 10px; }
        input[type="text"], input[type="email"], input[type="password"], select, textarea {
            width: 100%; padding: 12px; border: 1px solid var(--border); border-radius: 8px; font-size: 14px;
        }
        .btn { padding: 12px 24px; border-radius: 8px; border: none; font-weight: 600; cursor: pointer; display: inline-flex; align-items: center; gap: 8px; }
        .btn-primary { background: var(--primary); color: white; }

        .toggle-switch {
            width: 50px; height: 26px; background: #E5E7EB; border-radius: 13px; position: relative; cursor: pointer; transition: 0.3s;
        }
        .toggle-switch.active { background: var(--success); }
        .toggle-switch::after {
            content: ''; position: absolute; width: 22px; height: 22px; background: white; border-radius: 50%; top: 2px; left: 2px; transition: 0.3s;
        }
        .toggle-switch.active::after { left: 26px; }

        .divider { height: 1px; background: var(--border); margin: 32px 0; }
    </style>
</head>
<body>
    <div class="container">
        <!-- Sidebar -->
        <aside class="sidebar">
            <div class="sidebar-header">
                <div class="sidebar-title">Bulk SMS</div>
            </div>
            <nav class="sidebar-nav">
                <a href="/dashboard" class="nav-item"><i class="fas fa-chart-line"></i><span>Dashboard</span></a>
                <a href="/send-sms" class="nav-item"><i class="fas fa-paper-plane"></i><span>Send SMS</span></a>
                <a href="/sender-id" class="nav-item"><i class="fas fa-id-badge"></i><span>Sender ID</span></a>
                <a href="/templates" class="nav-item"><i class="fas fa-file-alt"></i><span>Templates</span></a>
                <a href="/reports" class="nav-item"><i class="fas fa-chart-bar"></i><span>Reports</span></a>
                <a href="/settings" class="nav-item active"><i class="fas fa-cog"></i><span>Settings</span></a>
            </nav>
            <div class="sidebar-footer" style="padding: 20px; border-top: 1px solid rgba(255, 255, 255, 0.1);">
                <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 12px;">
                    <div style="width: 36px; height: 36px; background: rgba(255, 255, 255, 0.2); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 18px;">👤</div>
                    <div style="color: white;">
                        <div style="font-size: 13px; font-weight: 600;">Janani Suthan</div>
                        <div style="font-size: 11px; color: rgba(255, 255, 255, 0.7);">Administrator</div>
                    </div>
                </div>
                <div style="font-size: 12px; color: rgba(255, 255, 255, 0.7);">
                    <i class="fas fa-cloud-sun" style="color: white;"></i> 92°F Partly sunny
                </div>
            </div>
        </aside>

        <!-- Main Content -->
        <div class="main-content">
            <div class="topbar">
                <h2 style="font-size: 18px; font-weight: 700;">Settings</h2>
                <div class="user"><i class="fas fa-user-circle" style="font-size: 24px; color: var(--primary);"></i></div>
            </div>

            <div class="content">
                <div class="header">
                    <h1 class="header-title">Settings</h1>
                    <p class="header-subtitle">Manage your account and system preferences.</p>
                </div>

                <div class="settings-container">
                    <div class="settings-menu">
                        <button class="menu-item active" onclick="showSection('account', this)"><i class="fas fa-user-circle"></i><span>Account</span></button>
                        <button class="menu-item" onclick="showSection('sms-gateway', this)"><i class="fas fa-server"></i><span>SMS Gateway</span></button>
                        <button class="menu-item" onclick="showSection('notifications', this)"><i class="fas fa-bell"></i><span>Notifications</span></button>
                        <button class="menu-item" onclick="showSection('billing', this)"><i class="fas fa-credit-card"></i><span>Billing</span></button>
                        <button class="menu-item" onclick="showSection('security', this)"><i class="fas fa-lock"></i><span>Security</span></button>
                    </div>

                    <div class="settings-content">
                        <!-- Account Section -->
                        <div id="account" class="settings-section">
                            <div class="section-title"><i class="fas fa-user-circle"></i> Account Settings</div>
                            <form onsubmit="event.preventDefault(); alert('Account updated!');">
                                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 24px; margin-bottom: 24px;">
                                    <div class="form-group">
                                        <label>First Name</label>
                                        <input type="text" value="Janani">
                                    </div>
                                    <div class="form-group">
                                        <label>Last Name</label>
                                        <input type="text" value="Suthan">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label>Email Address</label>
                                    <input type="email" value="janani@example.com">
                                </div>
                                <div class="form-group">
                                    <label>Company Name</label>
                                    <input type="text" value="Future Mind">
                                </div>
                                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Save Changes</button>
                            </form>
                        </div>

                        <!-- SMS Gateway Section -->
                        <div id="sms-gateway" class="settings-section" style="display: none;">
                            <div class="section-title"><i class="fas fa-server"></i> SMS Gateway Configuration</div>
                            <form onsubmit="event.preventDefault(); alert('Gateway updated!');">
                                <div class="form-group">
                                    <label>Provider</label>
                                    <select><option>Twilio</option><option>AWS SNS</option><option>Nexmo</option></select>
                                </div>
                                <div class="form-group">
                                    <label>API Key</label>
                                    <input type="password" placeholder="••••••••••••••••">
                                </div>
                                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Save Configuration</button>
                            </form>
                        </div>

                        <!-- Notifications Section -->
                        <div id="notifications" class="settings-section" style="display: none;">
                            <div class="section-title"><i class="fas fa-bell"></i> Notification Preferences</div>
                            <div class="form-group" style="display: flex; justify-content: space-between; align-items: center;">
                                <label>Email Notifications</label>
                                <div class="toggle-switch active" onclick="this.classList.toggle('active')"></div>
                            </div>
                            <div class="form-group" style="display: flex; justify-content: space-between; align-items: center;">
                                <label>SMS Alerts</label>
                                <div class="toggle-switch active" onclick="this.classList.toggle('active')"></div>
                            </div>
                        </div>

                        <!-- Billing Section -->
                        <div id="billing" class="settings-section" style="display: none;">
                            <div class="section-title"><i class="fas fa-credit-card"></i> Billing Information</div>
                            <div class="form-group">
                                <label>Current Plan</label>
                                <p style="font-weight: 700; color: var(--primary);">Professional Plan ($29/mo)</p>
                            </div>
                            <button class="btn btn-primary">Update Billing</button>
                        </div>

                        <!-- Security Section -->
                        <div id="security" class="settings-section" style="display: none;">
                            <div class="section-title"><i class="fas fa-lock"></i> Security Settings</div>
                            <div class="form-group">
                                <label>Current Password</label>
                                <input type="password">
                            </div>
                            <div class="form-group">
                                <label>New Password</label>
                                <input type="password">
                            </div>
                            <button class="btn btn-primary">Update Password</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function showSection(sectionId, btn) {
            // Hide all sections
            var sections = document.getElementsByClassName('settings-section');
            for (var i = 0; i < sections.length; i++) {
                sections[i].style.display = 'none';
            }
            
            // Show target section
            document.getElementById(sectionId).style.display = 'block';
            
            // Handle active button state
            var buttons = document.getElementsByClassName('menu-item');
            for (var i = 0; i < buttons.length; i++) {
                buttons[i].classList.remove('active');
            }
            btn.classList.add('active');
        }
    </script>
</body>
</html>
