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
        /* Settings Layout Redesign - Horizontal Tabs */
        .settings-container { display: flex; flex-direction: column; gap: 24px; }
        .settings-menu { 
            background: var(--card-bg); 
            border-radius: 12px; 
            border: 1px solid var(--border); 
            display: flex; 
            overflow-x: auto; 
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
            padding: 0 10px;
        }
        .menu-item {
            padding: 18px 24px; 
            cursor: pointer;
            display: flex; 
            align-items: center; 
            gap: 10px; 
            color: var(--text-dark); 
            text-decoration: none; 
            font-size: 14px;
            background: none; 
            border: none;
            border-bottom: 3px solid transparent;
            white-space: nowrap;
            transition: all 0.3s ease;
            font-weight: 500;
        }
        .menu-item i { font-size: 16px; opacity: 0.7; }
        .menu-item:hover { color: var(--primary); background: rgba(200, 30, 30, 0.02); }
        .menu-item.active { 
            color: var(--primary); 
            border-bottom-color: var(--primary); 
            font-weight: 700;
            background: rgba(200, 30, 30, 0.05);
        }
        .menu-item.active i { opacity: 1; }

        .settings-content { 
            background: var(--card-bg); 
            border-radius: 12px; 
            border: 1px solid var(--border); 
            padding: 40px; 
            box-shadow: 0 4px 12px rgba(0,0,0,0.03); 
            min-height: 500px; 
        }
        .section-title { 
            font-size: 22px; 
            font-weight: 700; 
            margin-bottom: 32px; 
            display: flex; 
            align-items: center; 
            gap: 12px; 
            padding-bottom: 16px; 
            border-bottom: 1px solid var(--border); 
        }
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

        /* Profile Upload */
        .profile-upload { display: flex; align-items: center; gap: 20px; margin-bottom: 32px; padding: 20px; background: var(--light-bg); border-radius: 12px; }
        .profile-preview { width: 80px; height: 80px; background: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 32px; border: 2px solid var(--border); }
        .upload-btn { font-size: 13px; color: var(--primary); font-weight: 600; cursor: pointer; text-decoration: underline; }

        /* API Keys */
        .api-key-container { background: #1e293b; color: #cbd5e1; padding: 16px; border-radius: 8px; font-family: monospace; font-size: 13px; display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px; }
        .copy-btn { background: rgba(255,255,255,0.1); border: none; color: white; padding: 6px 10px; border-radius: 4px; cursor: pointer; font-size: 11px; }

        /* Billing Cards */
        .balance-card { background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%); color: white; padding: 32px; border-radius: 16px; display: flex; justify-content: space-between; align-items: center; margin-bottom: 32px; box-shadow: 0 10px 15px -3px rgba(200, 30, 30, 0.2); }
        
        .invoice-table { width: 100%; border-collapse: collapse; font-size: 13px; }
        .invoice-table th { text-align: left; padding: 12px 8px; color: var(--text-light); border-bottom: 1px solid var(--border); }
        .invoice-table td { padding: 12px 8px; border-bottom: 1px solid var(--border); }

        .divider { height: 1px; background: var(--border); margin: 32px 0; }
        .danger-zone { border: 1px solid #fee2e2; background: #fffafb; padding: 24px; border-radius: 12px; margin-top: 32px; }

        /* Custom Validation Styles */
        .input-error { border-color: var(--danger) !important; background-color: #fff5f5 !important; }
        .error-msg { color: var(--danger); font-size: 11px; margin-top: 4px; font-weight: 500; display: none; }
        .error-msg.show { display: block; }

        /* Profile Preview Image */
        .profile-preview img { width: 100%; height: 100%; object-fit: cover; border-radius: 50%; }

        /* Password Toggle */
        .password-wrapper { position: relative; display: flex; align-items: center; }
        .password-wrapper input { padding-right: 45px; }
        .password-toggle { position: absolute; right: 12px; color: var(--text-light); cursor: pointer; transition: 0.2s; padding: 4px; }
        .password-toggle:hover { color: var(--primary); }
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
                            
                            <div class="profile-upload">
                                <div class="profile-preview" id="profilePreview">👤</div>
                                <div>
                                    <div style="font-weight: 700; margin-bottom: 4px;">Profile Photo</div>
                                    <div style="font-size: 12px; color: var(--text-light); margin-bottom: 8px;">JPG, GIF or PNG. Max size of 800K</div>
                                    <input type="file" id="profileInput" style="display: none;" accept="image/*" onchange="handleProfileUpload(this)">
                                    <span class="upload-btn" onclick="document.getElementById('profileInput').click()">Change Photo</span>
                                </div>
                            </div>

                            <form id="accountForm" onsubmit="handleFormSubmit(event, 'Account updated!')">
                                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 24px; margin-bottom: 24px;">
                                    <div class="form-group">
                                        <label>First Name</label>
                                        <input type="text" id="firstName" value="Janani" required>
                                        <div class="error-msg">Please enter your first name</div>
                                    </div>
                                    <div class="form-group">
                                        <label>Last Name</label>
                                        <input type="text" id="lastName" value="Suthan" required>
                                        <div class="error-msg">Please enter your last name</div>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label>Email Address</label>
                                    <input type="email" id="email" value="janani@example.com" required>
                                    <div class="error-msg">Please enter a valid email address</div>
                                </div>
                                <div class="form-group">
                                    <label>Company Name</label>
                                    <input type="text" id="companyName" value="Future Mind" required>
                                    <div class="error-msg">Please enter your company name</div>
                                </div>
                                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Save Changes</button>
                            </form>

                            <div class="danger-zone">
                                <div style="color: #991b1b; font-weight: 700; margin-bottom: 8px;">Delete Account</div>
                                <p style="font-size: 13px; color: #6b7280; margin-bottom: 16px;">Once you delete your account, there is no going back. Please be certain.</p>
                                <button class="btn" style="background: #fee2e2; color: #991b1b;">Delete Account</button>
                            </div>
                        </div>

                        <!-- SMS Gateway Section -->
                        <div id="sms-gateway" class="settings-section" style="display: none;">
                            <div class="section-title"><i class="fas fa-server"></i> SMS Gateway & API</div>
                            
                            <div style="margin-bottom: 32px;">
                                <label>API Management</label>
                                <p style="font-size: 13px; color: var(--text-light); margin-bottom: 16px;">Use these keys to integrate BulkSMS into your application.</p>
                                
                                <div class="api-key-container">
                                    <span>sk_live_51MszL7SDFG234...</span>
                                    <button class="copy-btn" onclick="alert('Copied!')">Copy Key</button>
                                </div>
                                <div style="display: flex; gap: 12px;">
                                    <button class="btn" style="background: #f1f5f9; font-size: 13px;">Generate New Key</button>
                                    <button class="btn" style="background: #f1f5f9; font-size: 13px;">View Secret Keys</button>
                                </div>
                            </div>

                            <div class="divider"></div>

                            <form onsubmit="handleFormSubmit(event, 'Gateway configuration updated!')">
                                <div class="form-group">
                                    <label>Primary Gateway</label>
                                    <select required>
                                        <option value="twilio">Twilio (Default)</option>
                                        <option value="aws">AWS SNS</option>
                                        <option value="nexmo">Nexmo</option>
                                        <option value="custom">Custom HTTP</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label>Webhook URL</label>
                                    <input type="text" id="webhookUrl" placeholder="https://your-domain.com/sms/callback" required>
                                    <div class="error-msg">Please enter a valid webhook URL</div>
                                </div>
                                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Save Configuration</button>
                            </form>
                        </div>

                        <!-- Notifications Section -->
                        <div id="notifications" class="settings-section" style="display: none;">
                            <div class="section-title"><i class="fas fa-bell"></i> Notification Preferences</div>
                            
                            <div style="margin-bottom: 24px;">
                                <div style="font-weight: 600; margin-bottom: 16px; font-size: 15px;">System Alerts</div>
                                <div class="form-group" style="display: flex; justify-content: space-between; align-items: center;">
                                    <div>
                                        <div style="font-size: 14px;">Campaign Completion</div>
                                        <div style="font-size: 12px; color: var(--text-light);">Get notified when your SMS campaign finishes.</div>
                                    </div>
                                    <div class="toggle-switch active" onclick="this.classList.toggle('active')"></div>
                                </div>
                                <div class="form-group" style="display: flex; justify-content: space-between; align-items: center;">
                                    <div>
                                        <div style="font-size: 14px;">Low Balance Warning</div>
                                        <div style="font-size: 12px; color: var(--text-light);">Notify when credits fall below 500.</div>
                                    </div>
                                    <div class="toggle-switch active" onclick="this.classList.toggle('active')"></div>
                                </div>
                            </div>

                            <div class="divider"></div>

                            <div style="margin-bottom: 24px;">
                                <div style="font-weight: 600; margin-bottom: 16px; font-size: 15px;">Security Alerts</div>
                                <div class="form-group" style="display: flex; justify-content: space-between; align-items: center;">
                                    <div>
                                        <div style="font-size: 14px;">New Login Detected</div>
                                        <div style="font-size: 12px; color: var(--text-light);">Email alert for logins from new devices.</div>
                                    </div>
                                    <div class="toggle-switch active" onclick="this.classList.toggle('active')"></div>
                                </div>
                            </div>
                        </div>

                        <!-- Billing Section -->
                        <div id="billing" class="settings-section" style="display: none;">
                            <div class="section-title"><i class="fas fa-credit-card"></i> Billing & Subscriptions</div>
                            
                            <div class="balance-card">
                                <div>
                                    <div style="font-size: 13px; opacity: 0.8; margin-bottom: 4px;">Current Balance</div>
                                    <div style="font-size: 28px; font-weight: 800;">$1,245.50</div>
                                </div>
                                <button class="btn" style="background: var(--primary); color: white;">Top Up Now</button>
                            </div>

                            <div style="margin-bottom: 32px;">
                                <div style="font-weight: 600; margin-bottom: 16px;">Recent Invoices</div>
                                <table class="invoice-table">
                                    <thead>
                                        <tr>
                                            <th>Invoice ID</th>
                                            <th>Date</th>
                                            <th>Amount</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>#INV-2024-001</td>
                                            <td>Apr 01, 2024</td>
                                            <td>$29.00</td>
                                            <td><span style="color: #10b981; font-weight: 600;">Paid</span></td>
                                        </tr>
                                        <tr>
                                            <td>#INV-2024-002</td>
                                            <td>Mar 01, 2024</td>
                                            <td>$29.00</td>
                                            <td><span style="color: #10b981; font-weight: 600;">Paid</span></td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            
                            <button class="btn btn-primary">Update Plan</button>
                        </div>

                        <!-- Security Section -->
                        <div id="security" class="settings-section" style="display: none;">
                            <div class="section-title"><i class="fas fa-lock"></i> Security & Access</div>
                            
                            <div style="margin-bottom: 32px;">
                                <div style="font-weight: 600; margin-bottom: 12px;">Two-Factor Authentication</div>
                                <div style="display: flex; justify-content: space-between; align-items: center; background: #f8fafc; padding: 16px; border-radius: 8px;">
                                    <div>
                                        <div style="font-size: 14px; font-weight: 600;">Authenticator App</div>
                                        <div style="font-size: 12px; color: var(--text-light);">Use an app like Google Authenticator for better security.</div>
                                    </div>
                                    <div class="toggle-switch" onclick="this.classList.toggle('active')"></div>
                                </div>
                            </div>

                            <div class="divider"></div>

                            <form onsubmit="handleSecuritySubmit(event)">
                                <div class="form-group">
                                    <label>Current Password</label>
                                    <div class="password-wrapper">
                                        <input type="password" id="currentPass" required>
                                        <i class="fas fa-eye password-toggle" onclick="togglePassword('currentPass', this)"></i>
                                    </div>
                                    <div class="error-msg">Password is required</div>
                                </div>
                                <div class="form-group">
                                    <label>New Password</label>
                                    <div class="password-wrapper">
                                        <input type="password" id="newPass" required>
                                        <i class="fas fa-eye password-toggle" onclick="togglePassword('newPass', this)"></i>
                                    </div>
                                    <div class="error-msg">Password must be at least 8 characters</div>
                                </div>
                                <div class="form-group">
                                    <label>Confirm New Password</label>
                                    <div class="password-wrapper">
                                        <input type="password" id="confirmPass" required>
                                        <i class="fas fa-eye password-toggle" onclick="togglePassword('confirmPass', this)"></i>
                                    </div>
                                    <div class="error-msg">Passwords do not match</div>
                                </div>
                                <button type="submit" class="btn btn-primary">Update Password</button>
                            </form>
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

        function handleFormSubmit(event, successMsg) {
            event.preventDefault();
            const form = event.target;
            const inputs = form.querySelectorAll('input, select, textarea');
            let isValid = true;

            inputs.forEach(input => {
                if (!input.checkValidity()) {
                    showError(input);
                    isValid = false;
                } else {
                    clearError(input);
                }
            });
            
            if (isValid) {
                alert(successMsg);
            }
        }

        function handleSecuritySubmit(event) {
            event.preventDefault();
            const form = event.target;
            const newPass = document.getElementById('newPass');
            const confirmPass = document.getElementById('confirmPass');
            const currentPass = document.getElementById('currentPass');
            let isValid = true;

            // Basic required check
            [currentPass, newPass, confirmPass].forEach(input => {
                if (!input.value) {
                    showError(input, "This field is required");
                    isValid = false;
                } else {
                    clearError(input);
                }
            });

            // Length check
            if (newPass.value && newPass.value.length < 8) {
                showError(newPass, "Password must be at least 8 characters");
                isValid = false;
            }

            // Match check
            if (newPass.value && confirmPass.value && newPass.value !== confirmPass.value) {
                showError(confirmPass, "Passwords do not match");
                isValid = false;
            }

            if (isValid) {
                alert('Password updated successfully!');
                form.reset();
            }
        }

        function showError(input, message) {
            input.classList.add('input-error');
            const errorDiv = input.parentElement.querySelector('.error-msg');
            if (errorDiv) {
                if (message) errorDiv.textContent = message;
                errorDiv.classList.add('show');
            }
        }

        function clearError(input) {
            input.classList.remove('input-error');
            const errorDiv = input.parentElement.querySelector('.error-msg');
            if (errorDiv) errorDiv.classList.remove('show');
        }

        // Add real-time validation clearing
        document.addEventListener('input', function(e) {
            if (e.target.tagName === 'INPUT' || e.target.tagName === 'TEXTAREA') {
                clearError(e.target);
            }
        });

        function togglePassword(inputId, icon) {
            const input = document.getElementById(inputId);
            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        }

        function handleProfileUpload(input) {
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const preview = document.getElementById('profilePreview');
                    preview.innerHTML = `<img src="${e.target.result}" alt="Profile">`;
                    alert('Profile updated successfully!');
                };
                reader.readAsDataURL(input.files[0]);
            }
        }
    </script>
</body>
</html>
