<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Send SMS - BulkSMS Dashboard</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --primary: #2563EB;
            --secondary: #1E40AF;
            --light-bg: #F1F5F9;
            --card-bg: #FFFFFF;
            --accent: #38BDF8;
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
            padding: 20px 0;
            overflow-y: auto;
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
            margin: 4px 8px;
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
            border-left: 3px solid var(--accent);
            padding-left: 17px;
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
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
        }

        .topbar-left {
            display: flex;
            align-items: center;
            gap: 16px;
            flex: 1;
        }

        .topbar-title {
            font-size: 18px;
            font-weight: 600;
            color: var(--text-dark);
        }

        .menu-toggle {
            display: none;
            background: none;
            border: none;
            color: var(--primary);
            font-size: 20px;
            cursor: pointer;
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

        /* Cards */
        .card {
            background: var(--card-bg);
            border-radius: 12px;
            padding: 24px;
            border: 1px solid var(--border);
            margin-bottom: 24px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
            transition: all 0.3s ease;
        }

        .card:hover {
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.1);
        }

        /* Form */
        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 8px;
            color: var(--text-dark);
        }

        input[type="text"],
        input[type="tel"],
        input[type="file"],
        select,
        textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid var(--border);
            border-radius: 8px;
            font-size: 14px;
            font-family: inherit;
            transition: all 0.3s ease;
            background: var(--card-bg);
            color: var(--text-dark);
        }

        input[type="text"]:focus,
        input[type="tel"]:focus,
        select:focus,
        textarea:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
        }

        textarea {
            min-height: 140px;
            resize: vertical;
            font-family: inherit;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .form-row-3 {
            display: grid;
            grid-template-columns: 1fr 1fr 1fr;
            gap: 20px;
        }

        .char-count {
            font-size: 12px;
            color: var(--text-light);
            margin-top: 6px;
            display: flex;
            justify-content: space-between;
        }

        .char-warning {
            color: var(--warning);
        }

        .char-danger {
            color: var(--danger);
        }

        /* File Upload */
        .file-upload-wrapper {
            position: relative;
        }

        .file-upload-btn {
            padding: 12px 16px;
            background: var(--light-bg);
            color: var(--text-dark);
            border: 2px dashed var(--primary);
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s ease;
            display: inline-block;
            font-weight: 500;
            width: 100%;
            text-align: center;
        }

        .file-upload-btn:hover {
            background: rgba(37, 99, 235, 0.05);
            border-color: var(--secondary);
        }

        .file-upload-btn i {
            margin-right: 8px;
        }

        input[type="file"] {
            display: none;
        }

        .file-list {
            margin-top: 12px;
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
        }

        .file-tag {
            background: var(--light-bg);
            border: 1px solid var(--border);
            padding: 6px 12px;
            border-radius: 6px;
            font-size: 12px;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .file-tag .remove {
            cursor: pointer;
            color: var(--danger);
            font-weight: 600;
        }

        /* Phone Input List */
        .phone-input-wrapper {
            display: flex;
            gap: 8px;
            margin-bottom: 12px;
        }

        .phone-input-wrapper input {
            flex: 1;
            margin-bottom: 0;
        }

        .btn-add-phone {
            padding: 12px 16px;
            background: var(--accent);
            color: white;
            border: none;
            border-radius: 8px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s ease;
            white-space: nowrap;
        }

        .btn-add-phone:hover {
            background: var(--primary);
            transform: translateY(-2px);
        }

        .phone-list {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-top: 12px;
        }

        .phone-tag {
            background: var(--primary);
            color: white;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 500;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .phone-tag .remove {
            cursor: pointer;
            opacity: 0.8;
        }

        .phone-tag .remove:hover {
            opacity: 1;
        }

        /* Toggle Switch */
        .toggle-group {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px;
            background: var(--light-bg);
            border-radius: 8px;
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

        .toggle-label {
            font-size: 14px;
            font-weight: 500;
            color: var(--text-dark);
        }

        /* Buttons */
        .form-actions {
            display: flex;
            gap: 12px;
            margin-top: 28px;
            padding-top: 20px;
            border-top: 1px solid var(--border);
        }

        .btn {
            padding: 12px 28px;
            border-radius: 8px;
            border: none;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-primary {
            background: var(--primary);
            color: white;
        }

        .btn-primary:hover {
            background: var(--secondary);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.3);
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

        /* Success Message */
        .success-message {
            background: rgba(16, 185, 129, 0.1);
            border-left: 4px solid var(--success);
            padding: 12px 16px;
            border-radius: 8px;
            color: var(--success);
            margin-bottom: 20px;
            display: none;
        }

        .success-message.show {
            display: block;
            animation: slideIn 0.3s ease;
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

        .card {
            animation: slideIn 0.3s ease;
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

            .topbar-title {
                font-size: 16px;
            }

            .form-row,
            .form-row-3 {
                grid-template-columns: 1fr;
            }

            .form-actions {
                flex-direction: column;
            }

            .btn {
                width: 100%;
                justify-content: center;
            }

            .content {
                padding: 16px;
            }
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

            input[type="text"],
            input[type="tel"],
            select,
            textarea {
                background: #1F2937;
                color: #F3F4F6;
            }

            .toggle-group {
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
                <a href="/dashboard" class="nav-item">
                    <i class="fas fa-chart-line"></i>
                    <span>Dashboard</span>
                </a>
                <a href="#" class="nav-item active">
                    <i class="fas fa-paper-plane"></i>
                    <span>Send SMS</span>
                </a>
                <a href="#" class="nav-item">
                    <i class="fas fa-bullhorn"></i>
                    <span>Campaigns</span>
                </a>
                <a href="#" class="nav-item">
                    <i class="fas fa-file-alt"></i>
                    <span>Templates</span>
                </a>
                <a href="#" class="nav-item">
                    <i class="fas fa-address-book"></i>
                    <span>Address Book</span>
                </a>
                <a href="#" class="nav-item">
                    <i class="fas fa-bar-chart"></i>
                    <span>Reports</span>
                </a>
                <a href="#" class="nav-item">
                    <i class="fas fa-cog"></i>
                    <span>Settings</span>
                </a>
            </nav>

            <div class="sidebar-footer">
                <div class="user-profile">
                    <div class="user-avatar">👤</div>
                    <div class="user-info">
                        <div class="user-name">John Admin</div>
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
                        <input type="text" placeholder="Search templates, contacts...">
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
                    <h1 class="header-title">Send SMS</h1>
                    <p class="header-subtitle">Create and send SMS messages instantly to your contacts.</p>
                </div>

                <div class="success-message" id="successMessage">
                    <i class="fas fa-check-circle"></i> SMS sent successfully!
                </div>

                <!-- Send SMS Form -->
                <div class="card">
                    <div class="card-title">
                        <i class="fas fa-pen-fancy"></i>
                        Compose Message
                    </div>

                    <div class="info-box">
                        <i class="fas fa-info-circle"></i> One SMS can contain up to 160 characters. Messages longer than 160 characters will be split into multiple SMS.
                    </div>

                    <form id="sendSmsForm" onsubmit="handleSubmit(event)">
                        <!-- Message Content -->
                        <div class="form-group">
                            <label for="message">Message Content *</label>
                            <textarea 
                                id="message" 
                                name="message" 
                                placeholder="Type your message here..."
                                onkeyup="updateCharCount()"
                                required></textarea>
                            <div class="char-count">
                                <span id="charCount">0</span> / 160 characters
                            </div>
                        </div>

                        <!-- Message Type -->
                        <div class="form-group">
                            <label for="messageType">Message Type *</label>
                            <select id="messageType" name="messageType" required>
                                <option value="">Select message type</option>
                                <option value="promotional">Promotional</option>
                                <option value="transactional">Transactional</option>
                                <option value="otp">OTP/Security</option>
                                <option value="notification">Notification</option>
                                <option value="marketing">Marketing</option>
                            </select>
                        </div>

                        <!-- Recipients Section -->
                        <div class="form-group">
                            <label for="recipientType">Recipients *</label>
                            <div class="recipient-section">
                                <div>
                                    <div style="margin-bottom: 8px;">
                                        <input 
                                            type="tel" 
                                            id="recipientPhone"
                                            name="recipientPhone" 
                                            placeholder="Enter phone number (e.g., +1234567890)"
                                        >
                                    </div>
                                    <button type="button" class="btn-add" onclick="addRecipient()">
                                        <i class="fas fa-plus"></i> Add Number
                                    </button>
                                </div>
                                <div>
                                    <label style="margin-bottom: 8px; display: block;">Recipients List</label>
                                    <div class="recipient-list" id="recipientList">
                                        <p style="color: var(--text-light); font-size: 13px;">No recipients added yet</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- OR Select Contact Group -->
                        <div class="form-group">
                            <label for="contactGroup">Or Select Contact Group</label>
                            <select id="contactGroup" name="contactGroup">
                                <option value="">-- Choose a group --</option>
                                <option value="vip">VIP Customers</option>
                                <option value="regular">Regular Customers</option>
                                <option value="newsletter">Newsletter Subscribers</option>
                                <option value="support">Support Team</option>
                            </select>
                        </div>

                        <!-- Schedule Section -->
                        <div class="form-group">
                            <label>Schedule Message</label>
                            <div class="schedule-toggle" onclick="toggleSchedule()">
                                <div class="toggle-switch" id="scheduleToggle"></div>
                                <span>Schedule for later</span>
                            </div>

                            <div class="schedule-options" id="scheduleOptions">
                                <div class="form-row">
                                    <div class="form-group">
                                        <label for="scheduleDate">Date *</label>
                                        <input type="date" id="scheduleDate" name="scheduleDate">
                                    </div>
                                    <div class="form-group">
                                        <label for="scheduleTime">Time *</label>
                                        <input type="time" id="scheduleTime" name="scheduleTime">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Sender ID -->
                        <div class="form-group">
                            <label for="senderId">Sender ID</label>
                            <input 
                                type="text" 
                                id="senderId" 
                                name="senderId" 
                                placeholder="e.g., MYCOMPANY (optional)"
                                maxlength="11"
                            >
                        </div>

                        <!-- Form Actions -->
                        <div class="form-actions">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-paper-plane"></i>
                                Send SMS
                            </button>
                            <button type="reset" class="btn btn-secondary">
                                <i class="fas fa-redo"></i>
                                Clear
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Statistics -->
                <div class="card">
                    <div class="card-title">
                        <i class="fas fa-chart-pie"></i>
                        Today's Statistics
                    </div>

                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 20px;">
                        <div style="text-align: center; padding: 16px; background: var(--light-bg); border-radius: 8px;">
                            <div style="font-size: 24px; font-weight: 700; color: var(--primary);">1,245</div>
                            <div style="font-size: 12px; color: var(--text-light); margin-top: 4px;">SMS Sent Today</div>
                        </div>
                        <div style="text-align: center; padding: 16px; background: var(--light-bg); border-radius: 8px;">
                            <div style="font-size: 24px; font-weight: 700; color: var(--success);">1,210</div>
                            <div style="font-size: 12px; color: var(--text-light); margin-top: 4px;">Successfully Delivered</div>
                        </div>
                        <div style="text-align: center; padding: 16px; background: var(--light-bg); border-radius: 8px;">
                            <div style="font-size: 24px; font-weight: 700; color: var(--warning);">25</div>
                            <div style="font-size: 12px; color: var(--text-light); margin-top: 4px;">Pending</div>
                        </div>
                        <div style="text-align: center; padding: 16px; background: var(--light-bg); border-radius: 8px;">
                            <div style="font-size: 24px; font-weight: 700; color: var(--danger);">10</div>
                            <div style="font-size: 12px; color: var(--text-light); margin-top: 4px;">Failed</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Character counter
        function updateCharCount() {
            const message = document.getElementById('message');
            const count = document.getElementById('charCount');
            const charCountDiv = count.parentElement;
            
            count.textContent = message.value.length;

            if (message.value.length > 160) {
                charCountDiv.classList.add('char-danger');
                charCountDiv.classList.remove('char-warning');
            } else if (message.value.length > 140) {
                charCountDiv.classList.add('char-warning');
                charCountDiv.classList.remove('char-danger');
            } else {
                charCountDiv.classList.remove('char-warning', 'char-danger');
            }
        }

        // Recipients management
        let recipients = [];

        function addRecipient() {
            const input = document.getElementById('recipientPhone');
            const phone = input.value.trim();

            if (!phone) {
                alert('Please enter a phone number');
                return;
            }

            if (recipients.includes(phone)) {
                alert('This number is already added');
                return;
            }

            recipients.push(phone);
            input.value = '';
            renderRecipients();
        }

        function removeRecipient(phone) {
            recipients = recipients.filter(r => r !== phone);
            renderRecipients();
        }

        function renderRecipients() {
            const list = document.getElementById('recipientList');

            if (recipients.length === 0) {
                list.innerHTML = '<p style="color: var(--text-light); font-size: 13px;">No recipients added yet</p>';
                return;
            }

            list.innerHTML = recipients.map(phone => 
                `<span class="recipient-tag">
                    ${phone}
                    <span class="remove" onclick="removeRecipient('${phone}')">×</span>
                </span>`
            ).join('');
        }

        // Allow Enter key to add recipient
        document.getElementById('recipientPhone')?.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                addRecipient();
            }
        });

        // Schedule toggle
        function toggleSchedule() {
            const toggle = document.getElementById('scheduleToggle');
            const options = document.getElementById('scheduleOptions');

            toggle.classList.toggle('active');
            options.classList.toggle('active');
        }

        // Form submission
        function handleSubmit(event) {
            event.preventDefault();

            const message = document.getElementById('message').value;
            const messageType = document.getElementById('messageType').value;
            const contactGroup = document.getElementById('contactGroup').value;

            if (!message) {
                alert('Please enter a message');
                return;
            }

            if (!messageType) {
                alert('Please select a message type');
                return;
            }

            if (recipients.length === 0 && !contactGroup) {
                alert('Please add recipients or select a contact group');
                return;
            }

            // Simulate sending
            console.log({
                message,
                messageType,
                recipients: recipients.length > 0 ? recipients : `Group: ${contactGroup}`,
                scheduled: document.getElementById('scheduleToggle').classList.contains('active')
            });

            // Show success message
            const successMsg = document.getElementById('successMessage');
            successMsg.classList.add('show');
            setTimeout(() => successMsg.classList.remove('show'), 3000);

            // Reset form
            document.getElementById('sendSmsForm').reset();
            recipients = [];
            renderRecipients();
            updateCharCount();
        }

        // Sidebar toggle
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
    </script>
</body>
</html>
