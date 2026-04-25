<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SMS Templates - Bulk SMS</title>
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
            --danger: #EF4444;
            --success: #10B981;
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

        .stat-card.blue { background: linear-gradient(135deg, #3b82f6 0%, #2563eb 45%, #1e40af 100%); }
        .stat-card.purple { background: linear-gradient(135deg, #8b5cf6 0%, #7c3aed 45%, #5b21b6 100%); }
        .stat-card.green { background: linear-gradient(135deg, #10b981 0%, #059669 45%, #047857 100%); }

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

        /* Banner */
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

        /* Template Grid */
        .template-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 20px; }
        .template-card {
            background: white; border-radius: 12px; border: 1px solid var(--border); padding: 20px;
            display: flex; flex-direction: column; gap: 12px; transition: all 0.3s;
        }
        .template-card:hover { transform: translateY(-4px); box-shadow: 0 10px 20px rgba(0,0,0,0.05); }

        .template-tag {
            font-size: 10px; font-weight: 700; text-transform: uppercase;
            padding: 4px 8px; border-radius: 4px; background: var(--light-bg); color: var(--primary); width: fit-content;
        }

        .template-content { font-size: 14px; color: var(--text-dark); line-height: 1.5; font-style: italic; }
        .template-footer { display: flex; justify-content: space-between; align-items: center; margin-top: auto; padding-top: 12px; border-top: 1px solid var(--border); }
        .template-actions { display: flex; gap: 12px; color: var(--text-light); }
        .template-actions i { cursor: pointer; transition: color 0.2s; }
        .template-actions i:hover { color: var(--primary); }
        .template-actions i.fa-trash:hover { color: var(--danger); }

        /* Modal Styles */
        .modal-overlay {
            display: none;
            position: fixed; top: 0; left: 0; width: 100%; height: 100%;
            background: rgba(15, 23, 42, 0.5); backdrop-filter: blur(4px);
            z-index: 1000; align-items: center; justify-content: center;
        }
        .modal {
            background: white; width: 550px; border-radius: 16px; padding: 32px;
            box-shadow: 0 20px 50px rgba(0,0,0,0.2);
        }

        /* Trash Styles */
        .trash-btn { background: #fee2e2; color: #991b1b; }
        .trash-btn:hover { background: #fecaca; }
        .trash-item {
            display: flex; justify-content: space-between; align-items: center;
            padding: 12px; border-bottom: 1px solid var(--border);
        }
        .trash-item:last-child { border-bottom: none; }
        .trash-info { flex: 1; }
        .trash-actions { display: flex; gap: 12px; color: var(--text-light); }
        .trash-actions i { cursor: pointer; transition: color 0.2s; }
        .trash-actions i:hover { color: var(--primary); }

        .trash-footer {
            margin-top: 40px;
            padding: 24px;
            display: flex;
            justify-content: center;
            border-top: 1px dashed var(--border);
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
                <a href="/sender-id" class="nav-item"><i class="fas fa-id-badge"></i><span>Sender ID</span></a>
                <a href="/templates" class="nav-item active"><i class="fas fa-file-alt"></i><span>Templates</span></a>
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
                <h2 style="font-size: 20px; font-weight: 700;">Message Templates</h2>
                <div class="user"><i class="fas fa-user-circle" style="font-size: 24px; color: var(--primary);"></i></div>
            </div>

            <div class="content">
                <!-- Success Banner -->
                <div id="successBanner" class="success-banner">
                    <i class="fas fa-check-circle" style="font-size: 20px;"></i>
                    <span id="bannerText" style="font-weight: 600;">Template has been saved successfully</span>
                </div>

                <div class="header">
                    <div>
                        <h1 style="font-size: 24px;">SMS Library</h1>
                        <p style="color: var(--text-light); font-size: 14px;">Save time by using pre-written message templates.</p>
                    </div>
                    <div style="display: flex; gap: 12px;">
                        <button class="btn btn-primary" onclick="openCreateModal()"><i class="fas fa-plus"></i> New Template</button>
                    </div>
                </div>

                <!-- Stats Grid -->
                <div class="stats-grid">
                    <div class="stat-card blue">
                        <div class="card-circle"></div>
                        <div class="card-circle-2"></div>
                        <div class="card-circle-3"></div>
                        <i class="fas fa-file-alt stat-icon"></i>
                        <div class="stat-title">Total Templates</div>
                        <div class="stat-value" id="totalTmpls">3</div>
                    </div>
                    <div class="stat-card purple">
                        <div class="card-circle"></div>
                        <div class="card-circle-2"></div>
                        <div class="card-circle-3"></div>
                        <i class="fas fa-bullhorn stat-icon"></i>
                        <div class="stat-title">Promotional</div>
                        <div class="stat-value" id="promoTmpls">1</div>
                    </div>
                    <div class="stat-card orange">
                        <div class="card-circle"></div>
                        <div class="card-circle-2"></div>
                        <div class="card-circle-3"></div>
                        <i class="fas fa-shield-alt stat-icon"></i>
                        <div class="stat-title">Security</div>
                        <div class="stat-value" id="securityTmpls">1</div>
                    </div>
                    <div class="stat-card green">
                        <div class="card-circle"></div>
                        <div class="card-circle-2"></div>
                        <div class="card-circle-3"></div>
                        <i class="fas fa-exchange-alt stat-icon"></i>
                        <div class="stat-title">Transactional</div>
                        <div class="stat-value" id="transTmpls">1</div>
                    </div>
                </div>

                <div class="template-grid" id="templateGrid">
                    <!-- Static Sample 1: Promotional -->
                    <div class="template-card">
                        <div class="template-tag">Promotional</div>
                        <h4 style="font-size: 16px;">Spring Sale Alert</h4>
                        <p class="template-content">"Don't miss out! Our Spring Sale is now live. Use code SPRING20 for 20% off your next purchase. Shop now: bit.ly/shop-spring"</p>
                        <div class="template-footer">
                            <span style="font-size: 11px; color: var(--text-light);">124 Characters</span>
                            <div class="template-actions">
                                <i class="fas fa-edit" onclick="alert('This is a protected sample template.')"></i>
                                <i class="fas fa-copy" onclick="handleCopy('Don\'t miss out! Our Spring Sale is now live. Use code SPRING20 for 20% off your next purchase. Shop now: bit.ly/shop-spring')"></i>
                                <i class="fas fa-trash" onclick="alert('This is a protected sample template.')"></i>
                            </div>
                        </div>
                    </div>

                    <!-- Static Sample 2: Security -->
                    <div class="template-card">
                        <div class="template-tag" style="background: rgba(139, 92, 246, 0.1); color: #8b5cf6;">Security</div>
                        <h4 style="font-size: 16px;">Verification Code (OTP)</h4>
                        <p class="template-content">"Your verification code is 452938. This code will expire in 5 minutes. Please do not share this code with anyone for security purposes."</p>
                        <div class="template-footer">
                            <span style="font-size: 11px; color: var(--text-light);">118 Characters</span>
                            <div class="template-actions">
                                <i class="fas fa-edit" onclick="alert('This is a protected sample template.')"></i>
                                <i class="fas fa-copy" onclick="handleCopy('Your verification code is 452938. This code will expire in 5 minutes. Please do not share this code with anyone for security purposes.')"></i>
                                <i class="fas fa-trash" onclick="alert('This is a protected sample template.')"></i>
                            </div>
                        </div>
                    </div>

                    <!-- Static Sample 3: Transactional -->
                    <div class="template-card">
                        <div class="template-tag" style="background: rgba(16, 185, 129, 0.1); color: #10b981;">Transactional</div>
                        <h4 style="font-size: 16px;">Order Shipped Update</h4>
                        <p class="template-content">"Great news! Your order #10294 has been shipped and is on its way. You can track your package here: bit.ly/track-order. Thank you!"</p>
                        <div class="template-footer">
                            <span style="font-size: 11px; color: var(--text-light);">122 Characters</span>
                            <div class="template-actions">
                                <i class="fas fa-edit" onclick="alert('This is a protected sample template.')"></i>
                                <i class="fas fa-copy" onclick="handleCopy('Great news! Your order #10294 has been shipped and is on its way. You can track your package here: bit.ly/track-order. Thank you!')"></i>
                                <i class="fas fa-trash" onclick="alert('This is a protected sample template.')"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="trash-footer">
                    <button class="btn trash-btn" onclick="openTrashModal()">
                        <i class="fas fa-trash-alt"></i> View Deleted Templates (Trash Bin)
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Template Modal -->
    <div id="templateModal" class="modal-overlay">
        <div class="modal">
            <div style="margin-bottom: 24px;">
                <h2 id="modalTitle" style="font-size: 20px; font-weight: 700;">Create New Template</h2>
                <p style="color: var(--text-light); font-size: 13px;">Save reusable messages for your future campaigns.</p>
            </div>
            <div>
                <input type="hidden" id="editIndex" value="-1">
                <div style="margin-bottom: 16px;">
                    <label style="display: block; font-size: 13px; font-weight: 600; margin-bottom: 6px;">Template Name</label>
                    <input type="text" id="tmplName" style="width: 100%; padding: 10px; border: 1px solid var(--border); border-radius: 8px;" placeholder="e.g. Flash Sale Promo">
                </div>
                <div style="margin-bottom: 16px;">
                    <label style="display: block; font-size: 13px; font-weight: 600; margin-bottom: 6px;">Category</label>
                    <select id="tmplCat" style="width: 100%; padding: 10px; border: 1px solid var(--border); border-radius: 8px;">
                        <option value="Promotional">Promotional</option>
                        <option value="Transactional">Transactional</option>
                        <option value="Security">Security</option>
                    </select>
                </div>
                <div style="margin-bottom: 20px;">
                    <label style="display: block; font-size: 13px; font-weight: 600; margin-bottom: 6px;">Message Content</label>
                    <textarea id="tmplContent" rows="4" style="width: 100%; padding: 10px; border: 1px solid var(--border); border-radius: 8px; font-family: inherit;" placeholder="Type your message here..."></textarea>
                </div>
                <div style="display: flex; gap: 12px;">
                    <button type="button" class="btn btn-primary" style="flex: 1; justify-content: center;" onclick="handleSaveTemplate()">Save Template</button>
                    <button type="button" class="btn btn-secondary" onclick="closeModal()">Cancel</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Trash Modal -->
    <div id="trashModal" class="modal-overlay">
        <div class="modal" style="width: 600px;">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px;">
                <div>
                    <h2 style="font-size: 20px; font-weight: 700;">Trash Bin</h2>
                    <p style="color: var(--text-light); font-size: 13px;">Restore deleted templates or remove them permanently.</p>
                </div>
                <button class="btn" onclick="closeTrashModal()"><i class="fas fa-times"></i></button>
            </div>
            <div id="trashList" style="max-height: 400px; overflow-y: auto; border: 1px solid var(--border); border-radius: 8px;">
                <!-- Deleted items will appear here -->
            </div>
            <div style="margin-top: 24px; text-align: right;">
                <button class="btn btn-secondary" onclick="closeTrashModal()">Close</button>
            </div>
        </div>
    </div>

    <script>
        function openCreateModal() {
            document.getElementById('modalTitle').innerText = 'Create New Template';
            document.getElementById('editIndex').value = '-1';
            document.getElementById('tmplName').value = '';
            document.getElementById('tmplContent').value = '';
            document.getElementById('templateModal').style.display = 'flex';
        }

        function openEditModal(index) {
            var saved = localStorage.getItem('smsTemplates');
            if (!saved) return;
            var tmpls = JSON.parse(saved);
            var item = tmpls[index];

            document.getElementById('modalTitle').innerText = 'Edit Template';
            document.getElementById('editIndex').value = index;
            document.getElementById('tmplName').value = item.name;
            document.getElementById('tmplCat').value = item.cat;
            document.getElementById('tmplContent').value = item.content;
            document.getElementById('templateModal').style.display = 'flex';
        }

        function closeModal() { document.getElementById('templateModal').style.display = 'none'; }

        function openTrashModal() {
            refreshTrashList();
            document.getElementById('trashModal').style.display = 'flex';
        }

        function closeTrashModal() {
            document.getElementById('trashModal').style.display = 'none';
        }

        function refreshTrashList() {
            var trashList = document.getElementById('trashList');
            var saved = localStorage.getItem('deletedTemplates');
            var deleted = saved ? JSON.parse(saved) : [];

            if (deleted.length === 0) {
                trashList.innerHTML = '<div style="padding: 40px; text-align: center; color: var(--text-light); font-size: 14px;">Trash is empty</div>';
                return;
            }

            trashList.innerHTML = deleted.map((item, index) => `
                <div class="trash-item">
                    <div class="trash-info">
                        <div style="font-weight: 600; font-size: 14px;">${item.name}</div>
                        <div style="font-size: 11px; color: var(--text-light);">${item.cat}</div>
                    </div>
                    <div class="trash-actions">
                        <i class="fas fa-undo-alt" title="Restore" onclick="handleRestore(${index})"></i>
                        <i class="fas fa-trash" title="Delete Permanently" onclick="handlePermanentDelete(${index})"></i>
                    </div>
                </div>
            `).join('');
        }

        function refreshGrid() {
            var grid = document.getElementById('templateGrid');
            
            // Collect static cards first
            var staticCards = '';
            var cards = grid.querySelectorAll('.template-card');
            // We know we have 3 static cards now
            for(var i=0; i<3; i++) {
                if(cards[i]) staticCards += cards[i].outerHTML;
            }
            grid.innerHTML = staticCards;

            var saved = localStorage.getItem('smsTemplates');
            var tmpls = saved ? JSON.parse(saved) : [];
            
            // Calculate Stats
            var total = 3 + tmpls.length; // Including 3 static samples
            var promo = 1; 
            var security = 1;
            var trans = 1;

            for (var i = 0; i < tmpls.length; i++) {
                addTemplateToGrid(tmpls[i].name, tmpls[i].cat, tmpls[i].content, i);
                if (tmpls[i].cat === 'Promotional') promo++;
                else if (tmpls[i].cat === 'Security') security++;
                else if (tmpls[i].cat === 'Transactional') trans++;
            }

            // Update Cards
            document.getElementById('totalTmpls').innerText = total;
            document.getElementById('promoTmpls').innerText = promo;
            document.getElementById('securityTmpls').innerText = security;
            document.getElementById('transTmpls').innerText = trans;
        }

        function handleSaveTemplate() {
            var name = document.getElementById('tmplName').value;
            var cat = document.getElementById('tmplCat').value;
            var content = document.getElementById('tmplContent').value;
            var editIndex = document.getElementById('editIndex').value;

            if (!name || !content) {
                alert('Please fill all fields');
                return;
            }

            var saved = localStorage.getItem('smsTemplates');
            var tmpls = saved ? JSON.parse(saved) : [];

            if (editIndex == '-1') {
                tmpls.push({ name: name, cat: cat, content: content });
            } else {
                tmpls[editIndex] = { name: name, cat: cat, content: content };
            }

            localStorage.setItem('smsTemplates', JSON.stringify(tmpls));
            closeModal();
            refreshGrid();
            showBanner('Template has been saved successfully');
        }

        function handleDelete(index) {
            if (!confirm('Move to trash bin?')) return;
            
            var saved = localStorage.getItem('smsTemplates');
            var tmpls = JSON.parse(saved);
            var item = tmpls[index];

            // Move to deletedTemplates
            var deletedSaved = localStorage.getItem('deletedTemplates');
            var deleted = deletedSaved ? JSON.parse(deletedSaved) : [];
            deleted.push(item);
            localStorage.setItem('deletedTemplates', JSON.stringify(deleted));

            // Remove from main templates
            tmpls.splice(index, 1);
            localStorage.setItem('smsTemplates', JSON.stringify(tmpls));
            
            refreshGrid();
            showBanner('Template moved to trash bin');
        }

        function handleRestore(index) {
            var deletedSaved = localStorage.getItem('deletedTemplates');
            var deleted = JSON.parse(deletedSaved);
            var item = deleted[index];

            // Move back to smsTemplates
            var saved = localStorage.getItem('smsTemplates');
            var tmpls = saved ? JSON.parse(saved) : [];
            tmpls.push(item);
            localStorage.setItem('smsTemplates', JSON.stringify(tmpls));

            // Remove from trash
            deleted.splice(index, 1);
            localStorage.setItem('deletedTemplates', JSON.stringify(deleted));

            refreshTrashList();
            refreshGrid();
            showBanner('Template restored successfully');
        }

        function handlePermanentDelete(index) {
            if (!confirm('This will permanently delete the template. Proceed?')) return;
            
            var deletedSaved = localStorage.getItem('deletedTemplates');
            var deleted = JSON.parse(deletedSaved);
            
            deleted.splice(index, 1);
            localStorage.setItem('deletedTemplates', JSON.stringify(deleted));
            
            refreshTrashList();
        }

        function handleCopy(text) {
            navigator.clipboard.writeText(text).then(function() {
                showBanner("Copied to clipboard!");
            }, function(err) {
                alert("Could not copy text: ", err);
            });
        }

        function showBanner(text) {
            var banner = document.getElementById('successBanner');
            document.getElementById('bannerText').innerText = text;
            banner.style.display = 'flex';
            setTimeout(function() { banner.style.display = 'none'; }, 3000);
        }

        function addTemplateToGrid(name, cat, content, index) {
            var grid = document.getElementById('templateGrid');
            var newCard = document.createElement('div');
            newCard.className = 'template-card';
            
            // Fix: Add Copy Icon functionality
            newCard.innerHTML = '<div class="template-tag">' + cat + '</div>' +
                                '<h4 style="font-size: 16px;">' + name + '</h4>' +
                                '<p class="template-content">"' + content + '"</p>' +
                                '<div class="template-footer">' +
                                    '<span style="font-size: 11px; color: var(--text-light);">' + content.length + ' Characters</span>' +
                                    '<div class="template-actions">' +
                                        '<i class="fas fa-edit" onclick="openEditModal(' + index + ')"></i>' +
                                        '<i class="fas fa-copy" onclick="handleCopy(\'' + content.replace(/'/g, "\\'") + '\')"></i>' +
                                        '<i class="fas fa-trash" onclick="handleDelete(' + index + ')"></i>' +
                                    '</div>' +
                                '</div>';
            
            grid.insertBefore(newCard, grid.children[1] || null);
        }

        window.onload = refreshGrid;

        window.onclick = function(event) {
            var modal = document.getElementById('templateModal');
            var trashModal = document.getElementById('trashModal');
            if (event.target == modal) { closeModal(); }
            if (event.target == trashModal) { closeTrashModal(); }
        }
    </script>
</body>
</html>
