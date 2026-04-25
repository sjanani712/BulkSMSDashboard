<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sender ID Management - Bulk SMS Dashboard</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        :root {
            --primary: #c81e1e;
            --secondary: #991b1b;
            --light-bg: #fef2f2;
            --card-bg: #FFFFFF;
            --text-dark: #1F2937;
            --text-light: #6B7280;
            --border: #E5E7EB;
            --success: #10B981;
            --warning: #F59E0B;
            --danger: #EF4444;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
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
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }

        .sidebar-header { padding: 24px 20px; border-bottom: 1px solid rgba(255,255,255,0.1); }
        .sidebar-title { font-size: 18px; font-weight: 600; }

        .sidebar-nav { flex: 1; padding: 20px 8px; display: flex; flex-direction: column; gap: 8px; }
        .nav-item {
            display: flex; align-items: center; gap: 12px; padding: 12px 20px;
            color: rgba(255,255,255,0.8); text-decoration: none; border-radius: 8px; font-size: 14px;
        }
        .nav-item:hover { background: rgba(255,255,255,0.1); color: white; }
        .nav-item.active { background: rgba(255,255,255,0.2); color: white; }

        /* Main Content */
        .main-content { flex: 1; display: flex; flex-direction: column; overflow: hidden; }
        .topbar { background: white; border-bottom: 1px solid var(--border); padding: 16px 24px; display: flex; justify-content: space-between; align-items: center; }
        .content { flex: 1; overflow-y: auto; padding: 24px; }

        .header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; }
        .btn {
            padding: 10px 20px; border-radius: 8px; font-weight: 600; cursor: pointer;
            display: inline-flex; align-items: center; gap: 8px; border: none; transition: all 0.3s;
        }
        .btn-primary { background: var(--primary); color: white; box-shadow: 0 4px 12px rgba(200, 30, 30, 0.2); }
        .btn-primary:hover { background: var(--secondary); transform: translateY(-1px); }
        .btn-secondary { background: #f1f5f9; color: var(--text-dark); }

        /* Stats Grid */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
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

        .stat-card.blue { background: linear-gradient(135deg, #3b82f6 0%, #2563eb 45%, #1e40af 100%); }
        .stat-card.green { background: linear-gradient(135deg, #10b981 0%, #059669 45%, #047857 100%); }
        .stat-card.orange { background: linear-gradient(135deg, #f59e0b 0%, #d97706 45%, #b45309 100%); }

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

        /* Success Message Banner */
        .success-banner {
            display: none;
            background: rgba(16, 185, 129, 0.1);
            border-left: 4px solid var(--success);
            padding: 16px;
            border-radius: 8px;
            color: #065f46;
            margin-bottom: 24px;
            align-items: center;
            gap: 12px;
            animation: slideIn 0.3s ease-out;
        }

        @keyframes slideIn {
            from { transform: translateY(-10px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }

        /* Card & Table */
        .card { background: white; border-radius: 12px; border: 1px solid var(--border); padding: 24px; }
        table { width: 100%; border-collapse: collapse; margin-top: 16px; }
        th { text-align: left; padding: 12px; font-size: 12px; color: var(--text-light); text-transform: uppercase; border-bottom: 2px solid var(--border); }
        td { padding: 16px 12px; border-bottom: 1px solid var(--border); font-size: 14px; }

        .status-badge {
            padding: 4px 12px; border-radius: 20px; font-size: 11px; font-weight: 700; text-transform: uppercase;
        }
        .status-approved { background: rgba(16, 185, 129, 0.1); color: #10B981; }
        .status-pending { background: rgba(245, 158, 11, 0.1); color: #F59E0B; }

        /* Modal Styles */
        .modal-overlay {
            display: none;
            position: fixed; top: 0; left: 0; width: 100%; height: 100%;
            background: rgba(15, 23, 42, 0.5); backdrop-filter: blur(4px);
            z-index: 1000; align-items: center; justify-content: center;
        }
        .modal {
            background: white; width: 500px; border-radius: 16px; padding: 32px;
            box-shadow: 0 20px 50px rgba(0,0,0,0.2);
        }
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
                <a href="/sender-id" class="nav-item active"><i class="fas fa-id-badge"></i><span>Sender ID</span></a>
                <a href="/templates" class="nav-item"><i class="fas fa-file-alt"></i><span>Templates</span></a>
                <a href="/reports" class="nav-item"><i class="fas fa-chart-bar"></i><span>Reports</span></a>
                <a href="/settings" class="nav-item"><i class="fas fa-cog"></i><span>Settings</span></a>
            </nav>
            <div class="sidebar-footer" style="padding: 20px; border-top: 1px solid rgba(255, 255, 255, 0.1);">
                <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 12px;">
                    <div style="width: 36px; height: 36px; background: rgba(255, 255, 255, 0.2); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 18px;">👤</div>
                    <div>
                        <div style="font-size: 13px; font-weight: 600;">Janani Suthan</div>
                        <div style="font-size: 11px; color: rgba(255, 255, 255, 0.7);">Administrator</div>
                    </div>
                </div>
                <div style="font-size: 12px; color: rgba(255, 255, 255, 0.7);">
                    <i class="fas fa-cloud-sun"></i> 92°F Partly sunny
                </div>
            </div>
        </aside>

        <!-- Main -->
        <div class="main-content">
            <div class="topbar">
                <h2 style="font-size: 20px; font-weight: 700;">Sender ID Management</h2>
                <div class="user"><i class="fas fa-user-circle" style="font-size: 24px; color: var(--primary);"></i></div>
            </div>

            <div class="content">
                <!-- Success Banner -->
                <div id="successBanner" class="success-banner">
                    <i class="fas fa-check-circle" style="font-size: 20px;"></i>
                    <span style="font-weight: 600;">sender id was created</span>
                </div>

                <div class="header">
                    <div>
                        <h1 style="font-size: 24px;">Your Verified Sender IDs</h1>
                        <p style="color: var(--text-light); font-size: 14px;">Manage and request your messaging identities.</p>
                    </div>
                    <button class="btn btn-primary" onclick="openModal()"><i class="fas fa-plus"></i> Request Sender ID</button>
                </div>

                <!-- Stats Grid -->
                <div class="stats-grid">
                    <div class="stat-card blue">
                        <div class="card-circle"></div>
                        <div class="card-circle-2"></div>
                        <div class="card-circle-3"></div>
                        <i class="fas fa-id-badge stat-icon"></i>
                        <div class="stat-title">Total IDs</div>
                        <div class="stat-value" id="totalCount">2</div>
                    </div>
                    <div class="stat-card green">
                        <div class="card-circle"></div>
                        <div class="card-circle-2"></div>
                        <div class="card-circle-3"></div>
                        <i class="fas fa-check-circle stat-icon"></i>
                        <div class="stat-title">Approved</div>
                        <div class="stat-value" id="approvedCount">2</div>
                    </div>
                    <div class="stat-card orange">
                        <div class="card-circle"></div>
                        <div class="card-circle-2"></div>
                        <div class="card-circle-3"></div>
                        <i class="fas fa-clock stat-icon"></i>
                        <div class="stat-title">Pending</div>
                        <div class="stat-value" id="pendingCount">0</div>
                    </div>
                </div>

                <div class="card">
                    <table id="senderTable">
                        <thead>
                            <tr>
                                <th>Sender ID</th>
                                <th>Type</th>
                                <th>Requested Date</th>
                                <th>Status</th>
                                <th style="text-align: right;">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td style="font-weight: 600;">DialogBiz</td>
                                <td>Promotional</td>
                                <td>Jan 12, 2024</td>
                                <td><span class="status-badge status-approved">Approved</span></td>
                                <td style="text-align: right;"><i class="fas fa-trash" style="color: var(--danger); cursor: pointer;"></i></td>
                            </tr>
                            <tr>
                                <td style="font-weight: 600;">DialogOTP</td>
                                <td>Transactional</td>
                                <td>Feb 05, 2024</td>
                                <td><span class="status-badge status-approved">Approved</span></td>
                                <td style="text-align: right;"><i class="fas fa-trash" style="color: var(--danger); cursor: pointer;"></i></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal -->
    <div id="requestModal" class="modal-overlay">
        <div class="modal">
            <div style="margin-bottom: 24px;">
                <h2 style="font-size: 20px; font-weight: 700;">Request New Sender ID</h2>
                <p style="color: var(--text-light); font-size: 13px;">IDs usually take 24-48 hours for approval.</p>
            </div>
            <div>
                <div style="margin-bottom: 20px;">
                    <label style="display: block; font-size: 14px; font-weight: 600; margin-bottom: 8px;">Desired Sender ID</label>
                    <input type="text" id="newSenderId" style="width: 100%; padding: 12px; border: 1px solid var(--border); border-radius: 8px;" placeholder="e.g. MyBrandSMS">
                </div>
                <div style="margin-bottom: 20px;">
                    <label style="display: block; font-size: 14px; font-weight: 600; margin-bottom: 8px;">Type</label>
                    <select id="newType" style="width: 100%; padding: 12px; border: 1px solid var(--border); border-radius: 8px;">
                        <option value="Promotional">Promotional</option>
                        <option value="Transactional">Transactional</option>
                    </select>
                </div>
                <div style="display: flex; gap: 12px; margin-top: 24px;">
                    <button type="button" class="btn btn-primary" style="flex: 1; justify-content: center;" onclick="handleRequestDirect()">Submit Request</button>
                    <button type="button" class="btn btn-secondary" onclick="closeModal()">Cancel</button>
                </div>
            </div>
        </div>
    </div>

    <script>
        function openModal() { 
            document.getElementById('requestModal').style.display = 'flex'; 
        }

        function closeModal() { 
            document.getElementById('requestModal').style.display = 'none'; 
        }

        function addIdToTable(id, type, date, status) {
            var tableBody = document.getElementById('senderTable').getElementsByTagName('tbody')[0];
            var newRow = tableBody.insertRow(-1); 
            
            var statusClass = status === 'Approved' ? 'status-approved' : 'status-pending';
            var iconClass = status === 'Approved' ? 'fa-trash' : 'fa-clock';
            var iconColor = status === 'Approved' ? 'var(--danger)' : 'var(--warning)';

            newRow.innerHTML = '<td><strong>' + id + '</strong></td>' +
                               '<td>' + type + '</td>' +
                               '<td>' + date + '</td>' +
                               '<td><span class="status-badge ' + statusClass + '">' + status + '</span></td>' +
                               '<td style="text-align: right;"><i class="fas ' + iconClass + '" style="color: ' + iconColor + ';"></i></td>';
        }

        function handleRequestDirect() {
            try {
                var idInput = document.getElementById('newSenderId');
                var typeInput = document.getElementById('newType');
                var idValue = idInput.value;
                var typeValue = typeInput.value;
                
                if (!idValue) {
                    alert("Please enter a Sender ID");
                    return;
                }

                var today = "Apr 22, 2024";

                // 1. Add to Table
                addIdToTable(idValue, typeValue, today, 'Pending');

                // 2. Save to Memory
                var saved = localStorage.getItem('senderIds');
                var idsArray = saved ? JSON.parse(saved) : [];
                idsArray.push({ id: idValue, type: typeValue, date: today, status: 'Pending' });
                localStorage.setItem('senderIds', JSON.stringify(idsArray));

                // 3. UI Cleanup
                closeModal();
                refreshStats(); // Update Cards
                
                var banner = document.getElementById('successBanner');
                if (banner) {
                    banner.style.display = 'flex';
                    setTimeout(function() { banner.style.display = 'none'; }, 4000);
                }
                idInput.value = "";
                
            } catch (err) {
                alert("Error: " + err.message);
            }
        }

        function refreshStats() {
            var defaultIds = [
                { status: 'Approved' },
                { status: 'Approved' }
            ];
            var saved = localStorage.getItem('senderIds');
            var customIds = saved ? JSON.parse(saved) : [];
            var allIds = defaultIds.concat(customIds);

            var total = allIds.length;
            var approved = 0;
            var pending = 0;

            for (var i = 0; i < allIds.length; i++) {
                if (allIds[i].status === 'Approved') approved++;
                else pending++;
            }

            document.getElementById('totalCount').innerText = total;
            document.getElementById('approvedCount').innerText = approved;
            document.getElementById('pendingCount').innerText = pending;
        }

        // LOAD SAVED ON START
        window.onload = function() {
            try {
                refreshStats();
                var saved = localStorage.getItem('senderIds');
                if (saved) {
                    var ids = JSON.parse(saved);
                    for (var i = 0; i < ids.length; i++) {
                        addIdToTable(ids[i].id, ids[i].type, ids[i].date, ids[i].status);
                    }
                }
            } catch (err) {
                console.log("Memory load error");
            }
        };

        window.onclick = function(event) {
            var modal = document.getElementById('requestModal');
            if (event.target == modal) { closeModal(); }
        }
    </script>
</body>
</html>
