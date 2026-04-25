<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Send SMS - Dialog Messaging Dashboard</title>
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
            gap: 0;
        }

        .logo {
            display: none;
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
        }

        .user-role {
            font-size: 11px;
            color: rgba(255, 255, 255, 0.7);
        }

        .main-content {
            flex: 1;
            display: flex;
            flex-direction: column;
            overflow: hidden;
        }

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
            font-size: 24px;
            font-weight: 800;
            letter-spacing: 0.4px;
            text-transform: capitalize;
            font-family: Georgia, "Times New Roman", serif;
            background: linear-gradient(135deg, #ef4444 0%, #dc2626 45%, #991b1b 100%);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }

        .topbar-right {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .user-menu {
            position: relative;
        }

        .user-menu-toggle {
            display: flex;
            align-items: center;
            gap: 10px;
            background: #fff;
            border: 1px solid var(--border);
            border-radius: 999px;
            padding: 8px 14px;
            color: var(--text-dark);
        }

        .user-menu-toggle:hover {
            color: var(--primary);
            border-color: rgba(200, 30, 30, 0.25);
        }

        .topbar-user-name {
            font-size: 14px;
            font-weight: 600;
            color: var(--text-dark);
            white-space: nowrap;
        }

        .user-dropdown {
            position: absolute;
            top: calc(100% + 10px);
            right: 0;
            min-width: 180px;
            background: #fff;
            border: 1px solid var(--border);
            border-radius: 12px;
            box-shadow: 0 16px 30px rgba(15, 23, 42, 0.12);
            padding: 8px;
            display: none;
            z-index: 20;
        }

        .user-dropdown.show {
            display: block;
        }

        .user-dropdown-item {
            display: flex;
            align-items: center;
            gap: 10px;
            width: 100%;
            background: none;
            border: none;
            border-radius: 8px;
            padding: 10px 12px;
            color: var(--text-dark);
            font-size: 14px;
            cursor: pointer;
            text-align: left;
        }

        .user-dropdown-item:hover {
            background: var(--light-bg);
            color: var(--danger);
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

        .content {
            flex: 1;
            overflow-y: auto;
            padding: 24px;
        }

        .card {
            background: var(--card-bg);
            border-radius: 12px;
            padding: 16px; /* Reduced from 24px */
            border: 1px solid var(--border);
            margin-bottom: 16px; /* Reduced from 24px */
            box-shadow: 0 4px 12px rgba(15, 23, 42, 0.03);
            transition: all 0.3s ease;
        }

        .form-group {
            margin-bottom: 16px;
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
            background: linear-gradient(135deg, rgba(254, 242, 242, 0.98) 0%, rgba(252, 165, 165, 0.16) 100%);
            color: var(--text-dark);
        }

        input[type="text"]:focus,
        input[type="tel"]:focus,
        select:focus,
        textarea:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(200, 30, 30, 0.12);
        }

        textarea {
            min-height: 100px; /* Reduced from 140px */
            resize: vertical;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px; /* Reduced from 20px */
        }

        .char-count {
            font-size: 12px;
            color: var(--text-light);
            margin-top: 6px;
            display: flex;
            justify-content: space-between;
        }

        .char-danger {
            color: var(--danger);
        }

        .char-warning {
            color: var(--warning);
        }

        .file-upload-btn {
            padding: 12px 16px;
            background: var(--light-bg);
            color: var(--text-dark);
            border: 2px dashed var(--primary);
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s ease;
            display: block;
            text-align: center;
            font-weight: 500;
            width: 100%;
        }

        .file-upload-btn:hover {
            background: rgba(200, 30, 30, 0.06);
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

        .phone-input-wrapper {
            display: flex;
            gap: 8px;
            margin-bottom: 12px;
        }

        .phone-input-wrapper input {
            flex: 1;
        }

        .btn-add-phone {
            padding: 10px 16px;
            background: linear-gradient(135deg, #ef4444 0%, #b91c1c 100%);
            color: white;
            border: none;
            border-radius: 8px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s ease;
            white-space: nowrap;
        }

        .btn-add-phone:hover {
            background: linear-gradient(135deg, #dc2626 0%, #7f1d1d 100%);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(185, 28, 28, 0.3);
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
            background: linear-gradient(135deg, #dc2626 0%, #991b1b 100%);
            color: white;
            box-shadow: 0 2px 8px rgba(185, 28, 28, 0.22);
        }

        .btn-primary:hover {
            background: linear-gradient(135deg, #b91c1c 0%, #7f1d1d 100%);
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(185, 28, 28, 0.36);
        }

        .btn-secondary {
            background: white;
            color: var(--primary);
            border: 2px solid var(--primary);
        }

        .btn-secondary:hover {
            background: rgba(200, 30, 30, 0.06);
            border-color: var(--secondary);
            color: var(--secondary);
        }

        .btn-test {
            background: white;
            color: var(--primary);
            border: 2px solid var(--accent);
            padding: 10px 20px;
        }

        .btn-test:hover {
            background: rgba(252, 165, 165, 0.18);
            border-color: var(--primary);
        }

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
        }

        /* Content wrapper - Forced Side-by-Side */
        .form-preview-wrapper {
            display: flex !important;
            flex-wrap: nowrap !important;
            gap: 80px !important; /* Further increased gap */
            align-items: flex-start !important;
            margin: 0 !important;
        }

        .form-section {
            width: 700px !important; /* Spacious form as requested */
            flex-shrink: 0 !important;
        }

        /* iPhone Preview */
        .preview-section {
            position: sticky;
            top: 24px;
        }

        .iphone-mockup {
            background: #000;
            border-radius: 46px;
            padding: 12px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3), inset 0 0 0 4px #000;
            width: 300px !important; /* Fixed width to prevent resizing */
            flex-shrink: 0 !important;
            margin: 0;
            position: relative;
        }

        /* Simplified Progress Card - No Bar */
        .progress-modal {
            display: none;
            position: fixed !important;
            top: 0 !important;
            left: 0 !important;
            width: 100vw !important;
            height: 100vh !important;
            background: rgba(15, 23, 42, 0.5) !important;
            backdrop-filter: blur(4px) !important;
            z-index: 9999 !important;
            align-items: center !important;
            justify-content: center !important;
        }

        .progress-card {
            background: white;
            padding: 40px;
            border-radius: 24px;
            width: 400px;
            text-align: center;
            box-shadow: 0 20px 50px rgba(0,0,0,0.2);
        }

        .progress-icon {
            width: 80px;
            height: 80px;
            background: #dcfce7;
            color: #16a34a;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 32px;
            margin: 0 auto 24px;
        }

        .progress-title {
            font-size: 20px;
            font-weight: 700;
            color: #0f172a;
            margin-bottom: 12px;
        }

        .progress-status {
            color: #64748b;
            font-size: 14px;
        }

        .iphone-screen {
            background: white;
            border-radius: 30px;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            height: 580px;
            position: relative;
        }

        .iphone-notch {
            background: #000;
            width: 12px;
            height: 12px;
            border-radius: 50%;
            margin: 10px auto 6px;
            flex-shrink: 0;
        }

        .iphone-status-bar {
            background: #fff;
            padding: 6px 16px 4px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 11px;
            font-weight: 600;
            color: #000;
            flex-shrink: 0;
        }

        .status-left, .status-right {
            display: flex;
            gap: 6px;
            align-items: center;
        }

        .status-right .fa-signal {
            display: none;
        }

        .status-right .fa-battery-three-quarters {
            font-size: 12px;
        }

        .iphone-header {
            background: #fff;
            color: #666;
            padding: 12px 18px 8px;
            font-size: 9px;
            text-align: center;
            flex-shrink: 0;
        }

        .iphone-header-label {
            font-weight: 600;
            font-size: 10px;
            color: #1F2937;
            margin-bottom: 4px;
            letter-spacing: 0.6px;
        }

        .iphone-header-text {
            font-size: 9px;
            color: #6B7280;
        }

        .iphone-header-icon {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            margin: 0 auto 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #ef4444 0%, #dc2626 45%, #991b1b 100%);
            color: white;
            box-shadow: 0 8px 20px rgba(185, 28, 28, 0.2);
            font-size: 14px;
        }

        .iphone-header-info {
            width: 100%;
        }

        .iphone-header-name {
            font-size: 9px;
            font-weight: 600;
            margin: 0;
        }

        .iphone-content {
            flex: 1;
            overflow-y: auto;
            display: flex;
            flex-direction: column;
            align-items: flex-start;
            justify-content: flex-start;
            padding: 14px 20px 20px;
            background: #fff;
        }

        #messagePreview {
            width: 100%;
            display: flex;
            justify-content: flex-start;
            margin-top: 6px;
        }

        .message-bubble {
            background: linear-gradient(135deg, #ef4444 0%, #dc2626 45%, #991b1b 100%);
            color: white;
            padding: 16px 20px;
            border-radius: 32px;
            max-width: 82%;
            word-wrap: break-word;
            line-height: 1.5;
            font-size: 14px;
            text-align: left;
            box-shadow: 0 4px 12px rgba(185, 28, 28, 0.28);
            margin-right: auto;
        }

        .message-bubble.empty {
            background: linear-gradient(135deg, #ef4444 0%, #dc2626 45%, #991b1b 100%);
            color: white;
            font-style: normal;
            margin-right: auto;
        }

        .message-time {
            display: none;
        }

        .typing-indicator {
            display: flex;
            gap: 4px;
            margin-top: 12px;
            margin-bottom: 10px;
            align-self: flex-start;
            background: #fff;
            padding: 10px 14px;
            border-radius: 18px;
            box-shadow: 0 2px 8px rgba(15, 23, 42, 0.08);
        }

        .preview-send-area {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            margin: auto auto 8px;
            flex-shrink: 0;
        }

        .preview-send-outline {
            width: 260px;
            height: 42px;
            border-radius: 999px;
            background: linear-gradient(white, white) padding-box,
                        linear-gradient(135deg, #ef4444 0%, #dc2626 45%, #991b1b 100%) border-box;
            border: 2px solid transparent;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 5px 0 14px;
            transition: all 0.3s ease;
        }

        /* Remove gradient when typing/focused */
        .preview-send-outline:focus-within {
            background: #fff !important;
            background-image: none !important;
            border: 2px solid #dc2626 !important;
            box-shadow: 0 0 0 1px rgba(220, 38, 38, 0.1) !important;
        }

        .preview-send-plus {
            font-size: 18px;
            color: #dc2626;
        }

        .preview-send-text {
            font-size: 13px;
            color: var(--text-dark);
            flex: 1;
            margin-left: 12px;
            font-weight: 400;
            background: transparent !important;
            border: none !important;
            outline: none !important;
            box-shadow: none !important;
            width: 100%;
            padding: 0 !important;
        }

        .preview-send-text::placeholder {
            color: #94a3b8;
        }

        #schedule {
            background: linear-gradient(135deg, #fff 0%, #fff 60%, #fee2e2 100%);
            border: 1px solid #fca5a5;
            transition: all 0.3s ease;
        }

        #schedule:focus {
            border-color: #ef4444;
            box-shadow: 0 0 0 3px rgba(239, 68, 68, 0.1);
        }

        .input-hint {
            font-size: 11px;
            color: #6B7280;
            margin-top: 6px;
            font-weight: 500;
        }

        .input-hint span {
            color: #dc2626;
        }

        .preview-send-button {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            background: #fff;
            border: 1px solid #fee2e2;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.2s ease;
            cursor: pointer;
            box-shadow: 0 2px 6px rgba(185, 28, 28, 0.1);
        }

        .preview-send-button i {
            background: linear-gradient(135deg, #ef4444 0%, #dc2626 45%, #991b1b 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            font-size: 14px;
        }

        .preview-send-button:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 10px rgba(185, 28, 28, 0.2);
        }

        .typing-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: #999;
            animation: typing 1.4s infinite;
        }

        .typing-dot:nth-child(2) {
            animation-delay: 0.2s;
        }

        .typing-dot:nth-child(3) {
            animation-delay: 0.4s;
        }

        .file-btn-gradient {
            background: linear-gradient(135deg, #fff 0%, #fff 60%, #fee2e2 100%) !important;
            border: 1px solid #fca5a5 !important;
            color: #dc2626 !important;
            padding: 12px 16px;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s ease;
            display: block;
            text-align: center;
            font-weight: 600;
            width: 100%;
        }

        .file-btn-gradient:hover {
            border-color: #ef4444 !important;
            background: linear-gradient(135deg, #fff 0%, #fff 40%, #fee2e2 100%) !important;
            transform: translateY(-1px);
        }

        .download-link {
            color: #ef4444;
            margin-left: 10px;
            font-size: 14px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 4px;
            transition: opacity 0.2s;
            font-weight: 500;
        }

        .download-link:hover {
            opacity: 0.8;
            text-decoration: underline;
        }

        @keyframes bubbleSend {
            0% { transform: translateY(20px); opacity: 0; }
            100% { transform: translateY(0); opacity: 1; }
        }

        .bubble-anim {
            animation: bubbleSend 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }

        @keyframes typing {
            0%, 60%, 100% {
                opacity: 0.5;
                transform: translateY(0);
            }
            30% {
                opacity: 1;
                transform: translateY(-10px);
            }
        }

        .preview-label {
            text-align: center;
            font-size: 18px;
            margin-bottom: 18px;
            font-weight: 800;
            background: linear-gradient(135deg, #ef4444 0%, #dc2626 45%, #991b1b 100%);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            letter-spacing: 0.3px;
        }

        .preview-info {
            background: rgba(252, 165, 165, 0.18);
            border: 1px solid var(--accent);
            border-radius: 8px;
            padding: 12px;
            margin-top: 12px;
            font-size: 12px;
            color: var(--text-dark);
        }

        .preview-info-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 8px;
        }

        .preview-info-row:last-child {
            margin-bottom: 0;
        }

        @media (max-width: 720px) {
            .form-preview-wrapper {
                flex-wrap: wrap !important;
            }
            .form-section, .preview-section {
                width: 100% !important;
            }
        }

        @media (max-width: 768px) {
            .sidebar {
                position: absolute;
                left: -280px;
                height: 100vh;
                z-index: 1000;
            }

            .sidebar.active {
                left: 0;
            }

            .form-row {
                grid-template-columns: 1fr;
            }

            .form-actions {
                flex-direction: column;
            }

            }

            .progress-card {
                background: #fff;
                padding: 32px;
                border-radius: 20px;
                width: 100%;
                max-width: 400px;
                text-align: center;
                box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1);
            }

            .progress-icon {
                width: 60px;
                height: 60px;
                background: #dcfce7; /* Light green background */
                color: #16a34a; /* Green icon color */
                border-radius: 50%;
                display: flex;
                align-items: center;
                justify-content: center;
                font-size: 24px;
                margin: 0 auto 20px;
            }

            .progress-bar-container {
                width: 100%;
                height: 12px;
                background: #f1f5f9;
                border-radius: 999px;
                overflow: hidden;
                margin: 20px 0;
            }

            .progress-bar-fill {
                height: 100%;
                width: 0%;
                background: linear-gradient(135deg, #10b981 0%, #059669 100%); /* Green gradient */
                transition: width 0.1s linear;
            }

            .progress-status {
                font-size: 14px;
                font-weight: 600;
                color: #475569;
            }

            .progress-title {
                font-size: 18px;
                font-weight: 700;
                color: #1e293b;
                margin-bottom: 8px;
            }
                width: 100%;
                justify-content: center;
            }

            .content {
                padding: 16px;
            }

            .form-preview-wrapper {
                grid-template-columns: 1fr;
            }

            .iphone-mockup {
                max-width: 350px;
                margin: 0 auto;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <aside class="sidebar" id="sidebar">
            <div class="sidebar-header">
                <div class="logo">📱</div>
                <div class="sidebar-title">Dialog SMS</div>
            </div>

            <nav class="sidebar-nav">
                <a href="/dashboard" class="nav-item">
                    <i class="fas fa-chart-line"></i>
                    <span>Dashboard</span>
                </a>
                <a href="/send-sms" class="nav-item active">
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
                    <i class="fas fa-bar-chart"></i>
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

        <div class="main-content">
            <div class="topbar">
                <div class="topbar-left">
                    <button style="background: none; border: none; color: var(--primary); font-size: 20px; display: none;" id="menuToggle" onclick="toggleSidebar()">
                        <i class="fas fa-bars"></i>
                    </button>
                    <div class="topbar-title">
                        Send Dialog SMS
                    </div>
                </div>
                <div class="topbar-right">
                    <button class="icon-btn">
                        <i class="fas fa-bell"></i>
                        <span class="badge">3</span>
                    </button>
                    <div class="user-menu">
                        <button class="icon-btn user-menu-toggle" id="userMenuToggle" type="button" onclick="toggleUserMenu(event)">
                            <i class="fas fa-user-circle"></i>
                            <span class="topbar-user-name">Janani Sathiyasuthan</span>
                        </button>
                        <div class="user-dropdown" id="userDropdown">
                            <button class="user-dropdown-item" type="button" onclick="handleLogout()">
                                <i class="fas fa-sign-out-alt"></i>
                                <span>Logout</span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="content">
                <div class="success-message" id="successMessage">
                    <i class="fas fa-check-circle"></i> SMS sent successfully!
                </div>

                <div class="form-preview-wrapper">
                    <!-- Form Section -->
                    <div class="form-section">
                        <div class="card">
                            <form id="sendSmsForm" onsubmit="handleSubmit(event)">
                                <div class="form-row">
                                    <div class="form-group">
                                        <label for="campaignName">Campaign Name *</label>
                                        <input type="text" id="campaignName" name="campaignName" placeholder="e.g., Spring Sale 2024" required>
                                    </div>

                                    <div class="form-group">
                                        <label for="senderId">Sender ID *</label>
                                        <input type="text" id="senderId" name="senderId" list="senderSuggestions" placeholder="Enter or select Sender ID" required oninput="updateSenderPreview()">
                                        <datalist id="senderSuggestions">
                                            <option value="DialogBiz">
                                            <option value="DialogInfo">
                                            <option value="DialogOTP">
                                            <option value="DialogCare">
                                        </datalist>
                                    </div>
                                </div>

                                <div class="form-row">
                                    <div class="form-group">
                                        <label for="addressBook">Contact Group *</label>
                                        <select id="addressBook" name="addressBook" required>
                                            <option value="">-- Select Group --</option>
                                            <option value="vip">VIP Customers</option>
                                            <option value="regular">Regular Customers</option>
                                            <option value="newsletter">Newsletter Subscribers</option>
                                        </select>
                                    </div>

                                    <div class="form-group">
                                        <label for="schedule">Schedule Time</label>
                                        <input type="datetime-local" id="schedule" name="schedule">
                                    </div>
                                </div>

                                <div class="form-row">
                                    <div class="form-group">
                                        <label for="messageType">Message Type *</label>
                                        <select id="messageType" name="messageType" required>
                                            <option value="">-- Select Type --</option>
                                            <option value="promotional">Promotional</option>
                                            <option value="transactional">Transactional</option>
                                            <option value="otp">OTP/Security</option>
                                        </select>
                                    </div>
                                    <div class="form-group">
                                        <!-- Placeholder for symmetry -->
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label>Upload Contact List (CSV/Excel)</label>
                                    <div class="file-btn-gradient" onclick="document.getElementById('csvFile').click()">
                                        <i class="fas fa-cloud-upload-alt"></i> Select Contact List
                                    </div>
                                    <input type="file" id="csvFile" name="csvFile" accept=".csv,.xlsx,.xls" style="display: none;" onchange="handleFileUpload(this)">
                                    <p id="csvFileName" class="input-hint" style="font-weight: 400; display: flex; align-items: center;">No files chosen</p>
                                </div>

                                <div class="form-group">
                                    <label for="phoneInput">Add Phone Numbers Manually</label>
                                    <div class="phone-input-wrapper">
                                        <input type="text" id="phoneInput" name="phoneInput" placeholder="Ex: 947XXXXXXXX, 947YYYYYYYY" onkeypress="handlePhoneKeypress(event)">
                                        <button type="button" class="btn-add-phone" onclick="addPhone()">
                                            <i class="fas fa-plus"></i> Add
                                        </button>
                                    </div>
                                    <p class="input-hint">Use comma to separate numbers Ex: <span style="color: #dc2626; font-weight: 600;">947XXXXXXXX</span> (11 digits required)</p>
                                    <div class="phone-list" id="phoneList"></div>
                                </div>

                                <div class="form-row">
                                    <div class="form-group">
                                        <label for="message">SMS Content *</label>
                                        <textarea id="message" name="message" placeholder="Type your SMS message here..." onkeyup="updateCharCount()" required></textarea>
                                        <div class="char-count">
                                            <div><span id="charCount">0</span> / 160 characters</div>
                                            <div id="smsCount">1 SMS</div>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label for="blockFile">Block Number File</label>
                                        <div class="file-btn-gradient" onclick="document.getElementById('blockFile').click()">
                                            <i class="fas fa-ban"></i> Select Block List
                                        </div>
                                        <input type="file" id="blockFile" name="blockFile" accept=".csv,.xlsx,.xls" style="display: none;" onchange="updateBlockFileName(this)">
                                        <p id="blockFileName" class="input-hint" style="font-weight: 400; display: flex; align-items: center;">No files chosen</p>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label>Compliance & Settings</label>
                                    <div class="toggle-group">
                                        <div class="toggle-switch" id="optoutToggle" onclick="toggleOptout()"></div>
                                        <div style="font-size: 14px; font-weight: 500; color: var(--text-dark);">Enforce Opt-out (STOP compliance)</div>
                                    </div>
                                </div>

                                <div class="form-actions">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-paper-plane"></i> Send
                                    </button>
                                    <button type="button" class="btn btn-test" onclick="handleTestCampaign()">
                                        <i class="fas fa-vial"></i> Test Campaign
                                    </button>
                                    <button type="button" class="btn btn-secondary" onclick="clearMessageAndPhones()">
                                        <i class="fas fa-redo"></i> Clear
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>

                    <!-- SMS Preview Section -->
                    <div class="preview-section">
                        <div class="preview-label">📱 SMS Preview</div>
                        
                        <div class="iphone-mockup">
                            <div class="iphone-screen">
                                <div class="iphone-notch"></div>
                                <div class="iphone-status-bar">
                                    <div class="status-left">
                                        <span id="statusTime">15:02</span>
                                    </div>
                                    <div class="status-right">
                                        <span>5G</span>
                                        <i class="fas fa-battery-three-quarters"></i>
                                        <i class="fas fa-signal"></i>
                                    </div>
                                </div>
                                <div class="iphone-header">
                                    <div class="iphone-header-info">
                                        <div class="iphone-header-icon">
                                            <i class="fas fa-user"></i>
                                        </div>
                                        <div class="iphone-header-label" id="previewSenderId">DIALOG</div>
                                        <div class="iphone-header-text">Recipient number</div>
                                    </div>
                                </div>
                                <div class="iphone-content">
                                    <div id="messagePreview"></div>
                                    <div id="typingIndicator" class="typing-indicator" style="display: none;">
                                        <div class="typing-dot"></div>
                                        <div class="typing-dot"></div>
                                        <div class="typing-dot"></div>
                                    </div>
                                    <div class="preview-send-area">
                                        <div class="preview-send-outline">
                                            <i class="fas fa-plus preview-send-plus"></i>
                                            <input type="text" id="previewInput" class="preview-send-text" placeholder="Text Message" onkeyup="syncMessageFromPreview(this)">
                                            <div class="preview-send-button" onclick="sendPreviewMessage()">
                                                <i class="fas fa-arrow-up"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="preview-info">
                            <div class="preview-info-row">
                                <span><strong>Recipients:</strong></span>
                                <span id="recipientCount">0</span>
                            </div>
                            <div class="preview-info-row">
                                <span><strong>SMS Count:</strong></span>
                                <span id="smsCountInfo">1</span>
                            </div>
                            <div class="preview-info-row">
                                <span><strong>Estimated Cost:</strong></span>
                                <span id="estimatedCost">$0.00</span>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>

        <!-- Progress Modal -->
        <div id="progressModal" class="progress-modal">
            <div class="progress-card">
                <div class="progress-icon" id="modalIcon">
                    <i class="fas fa-paper-plane"></i>
                </div>
                <div class="progress-title" id="modalTitle">Sending Campaign...</div>
                <div class="progress-status" id="modalStatus">Please wait while we process your messages.</div>
                
                <div class="progress-bar-container">
                    <div id="progressBar" class="progress-bar-fill"></div>
                </div>
                
                <div class="progress-status">
                    <span id="sentCount">0</span> / <span id="totalCount">0</span> Sent
                </div>
            </div>
        </div>
    </div>

    <script>
        let uploadedFiles = [];
        let phoneNumbers = [];

        function updateSenderPreview() {
            const senderId = document.getElementById('senderId');
            const previewSenderId = document.getElementById('previewSenderId');

            if (!senderId || !previewSenderId) return;

            previewSenderId.textContent = senderId.value || 'DIALOG';
        }

        function updateCharCount() {
            const message = document.getElementById('message');
            const previewInput = document.getElementById('previewInput');
            const count = document.getElementById('charCount');
            const smsCount = document.getElementById('smsCount');
            const smsCountInfo = document.getElementById('smsCountInfo');
            const length = message.value.length;
            
            // Sync preview bar
            if (previewInput) {
                previewInput.value = message.value;
            }

            count.textContent = length;
            const smsParts = Math.ceil(length / 160) || 1;
            smsCount.textContent = smsParts + ' SMS';
            smsCountInfo.textContent = smsParts;

            // Update estimated cost (example: $0.01 per SMS)
            const cost = (smsParts * 0.01 * (phoneNumbers.length || 1)).toFixed(2);
            document.getElementById('estimatedCost').textContent = '$' + cost;

            // Update preview
            updateMessagePreview();
        }

        function updateMessagePreview() {
            const message = document.getElementById('message').value;
            const previewDiv = document.getElementById('messagePreview');
            const typingIndicator = document.getElementById('typingIndicator');

            if (!message) {
                previewDiv.innerHTML = '<div class="message-bubble empty">Your SMS preview will appear here as you type message content.</div>';
                typingIndicator.style.display = 'none';
            } else {
                previewDiv.innerHTML = `<div class="message-bubble">${message.replace(/\n/g, '<br>')}</div>`;
                typingIndicator.style.display = 'none';
            }

            // Update actual time
            updateStatusTime();
        }

        function syncMessageFromPreview(el) {
            const messageTextarea = document.getElementById('message');
            if (messageTextarea) {
                messageTextarea.value = el.value;
                updateCharCount();
            }
        }

        function sendPreviewMessage() {
            const previewInput = document.getElementById('previewInput');
            const previewDiv = document.getElementById('messagePreview');
            
            if (!previewInput || !previewInput.value.trim()) return;

            // Trigger animation on the bubble
            const bubble = previewDiv.querySelector('.message-bubble');
            if (bubble) {
                bubble.classList.remove('bubble-anim');
                void bubble.offsetWidth; // Trigger reflow
                bubble.classList.add('bubble-anim');
            }

            // Optional: Clear input after "sending" to mimic real app
            // previewInput.value = '';
            // document.getElementById('message').value = '';
            // updateCharCount();
        }

        function updateStatusTime() {
            const now = new Date();
            const hours = String(now.getHours()).padStart(2, '0');
            const mins = String(now.getMinutes()).padStart(2, '0');
            document.getElementById('statusTime').textContent = `${hours}:${mins}`;
        }

        function handleFileUpload(input) {
            const display = document.getElementById('csvFileName');
            if (input.files && input.files[0]) {
                const file = input.files[0];
                const url = URL.createObjectURL(file);
                display.innerHTML = `✓ ${file.name} <a href="${url}" download="${file.name}" class="download-link"><i class="fas fa-download"></i> Download</a>`;
                display.style.color = 'var(--success)';
                uploadedFiles = [file.name];
            } else {
                display.innerHTML = 'No files chosen';
                display.style.color = '#6B7280';
                uploadedFiles = [];
            }
        }

        function renderFileList() {
            const fileList = document.getElementById('fileList');
            fileList.innerHTML = uploadedFiles.map((file, index) => 
                `<div class="file-tag"><i class="fas fa-file"></i> ${file} <span class="remove" onclick="removeFile(${index})">×</span></div>`
            ).join('');
        }

        function removeFile(index) {
            uploadedFiles.splice(index, 1);
            renderFileList();
        }

        function addPhone() {
            const input = document.getElementById('phoneInput');
            let value = input.value.trim();
            if (!value) return;

            // Allow comma-separated multiple entries
            const inputs = value.split(',').map(v => v.trim()).filter(v => v !== '');
            
            let addedCount = 0;
            for (let phone of inputs) {
                // Strict Validation: Must be 11 digits and start with 94
                if (phone.length !== 11) {
                    alert(`Invalid length: ${phone}. Must be exactly 11 digits including 94.`);
                    continue;
                }
                if (!phone.startsWith('94')) {
                    alert(`Invalid format: ${phone}. Must start with 94.`);
                    continue;
                }
                if (!/^\d+$/.test(phone)) {
                    alert(`Invalid characters: ${phone}. Only digits are allowed.`);
                    continue;
                }

                if (!phoneNumbers.includes(phone)) {
                    phoneNumbers.push(phone);
                    addedCount++;
                }
            }
            
            input.value = '';
            renderPhoneList();
            updateRecipientCount();

            if (addedCount > 0) {
                const successMsg = document.getElementById('successMessage');
                successMsg.textContent = `✓ ${addedCount} number(s) added successfully`;
                successMsg.classList.add('show');
                setTimeout(() => successMsg.classList.remove('show'), 2000);
            }
        }

        function handlePhoneKeypress(event) {
            if (event.key === 'Enter') {
                event.preventDefault();
                addPhone();
            }
        }

        function removePhone(index) {
            phoneNumbers.splice(index, 1);
            renderPhoneList();
            updateRecipientCount();
        }

        function renderPhoneList() {
            const phoneList = document.getElementById('phoneList');
            phoneList.innerHTML = phoneNumbers.map((phone, index) => 
                `<div class="phone-tag">${phone} <span class="remove" onclick="removePhone(${index})">×</span></div>`
            ).join('');
        }

        function updateRecipientCount() {
            document.getElementById('recipientCount').textContent = phoneNumbers.length;
            updateCharCount();
        }

        function toggleOptout() {
            document.getElementById('optoutToggle').classList.toggle('active');
        }

        function handleTestCampaign() {
            const message = document.getElementById('message').value;
            if (!message) {
                alert('Please type a message to test');
                return;
            }

            const testPhonePrompt = prompt('Enter your phone number to send test SMS:\n(e.g., +1234567890)');
            if (!testPhonePrompt) return;

            const campaignName = document.getElementById('campaignName').value || 'Test Campaign';
            const senderId = document.getElementById('senderId').value || 'DialogBiz';

            const testConfirmMsg = `
📧 Test SMS Details

Campaign: ${campaignName}
Sender ID: ${senderId}
Test Number: ${testPhonePrompt}

Message:
"${message}"

Sending test SMS to ${testPhonePrompt}...
            `;

            alert(testConfirmMsg);
            
            // Show success message
            const successMsg = document.getElementById('successMessage');
            successMsg.textContent = '✓ Test SMS sent successfully to ' + testPhonePrompt;
            successMsg.classList.add('show');
            setTimeout(() => successMsg.classList.remove('show'), 4000);
        }

        async function handleSubmit(event) {
            event.preventDefault();
            const form = document.getElementById('sendSmsForm');
            if (!form.checkValidity()) {
                alert('Please fill in all required fields');
                return;
            }
            
            const recipients = phoneNumbers.length + (document.getElementById('csvFile').files.length ? 100 : 0);
            if (recipients === 0) {
                alert('Please add phone numbers or upload a contact list');
                return;
            }

            // Get form data
            const campaignName = document.getElementById('campaignName').value;
            const senderId = document.getElementById('senderId').value;
            const message = document.getElementById('message').value;
            const schedule = document.getElementById('schedule').value;

            // Show Progress Modal (No Bar)
            const modal = document.getElementById('progressModal');
            const sentCountLabel = document.getElementById('sentCount');
            const totalCountLabel = document.getElementById('totalCount');
            const modalTitle = document.getElementById('modalTitle');
            const modalIcon = document.getElementById('modalIcon');

            modal.style.display = 'flex';
            totalCountLabel.textContent = recipients;
            sentCountLabel.textContent = '0';
            modalTitle.textContent = 'Sending Campaign...';
            modalIcon.innerHTML = '<i class="fas fa-paper-plane"></i>';

            // Simulate Sending Progress
            let sent = 0;
            const step = Math.ceil(recipients / 50) || 1;
            
            const progressInterval = setInterval(() => {
                sent += step;
                if (sent >= recipients) {
                    sent = recipients;
                    clearInterval(progressInterval);
                    completeSubmission();
                }
                sentCountLabel.textContent = sent;
            }, 100);

            async function completeSubmission() {
                try {
                    const response = await fetch('/send-sms', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        body: JSON.stringify({
                            campaign_name: campaignName,
                            sender_id: senderId,
                            message: message,
                            recipients: recipients,
                            recipients_list: phoneNumbers.join(', '),
                            schedule: schedule
                        })
                    });

                    const result = await response.json();
                    
                    if (result.success) {
                        modalIcon.innerHTML = '<i class="fas fa-check"></i>';
                        modalIcon.style.background = '#dcfce7';
                        modalIcon.style.color = '#16a34a';
                        modalTitle.textContent = 'Campaign Successful!';
                        
                        setTimeout(() => {
                            modal.style.display = 'none';
                            // Reset icon for next time
                            modalIcon.innerHTML = '<i class="fas fa-paper-plane"></i>';
                            modalIcon.style.background = '#dcfce7';
                            modalIcon.style.color = '#16a34a';
                            resetForm();
                        }, 3000);
                    } else {
                        throw new Error(result.message);
                    }
                } catch (error) {
                    modal.style.display = 'none';
                    alert('Error: ' + error.message);
                }
            }
        }

        function resetFileDisplays() {
            // Reset Contact List display
            const csvDisplay = document.getElementById('csvFileName');
            if (csvDisplay) {
                csvDisplay.innerHTML = 'No files chosen';
                csvDisplay.style.color = '#6B7280';
            }
            
            // Reset Block List display
            const blockDisplay = document.getElementById('blockFileName');
            if (blockDisplay) {
                blockDisplay.innerHTML = 'No files chosen';
                blockDisplay.style.color = '#6B7280';
            }

            // Reset preview input
            const previewInput = document.getElementById('previewInput');
            if (previewInput) {
                previewInput.value = '';
            }
        }

        function resetForm() {
            document.getElementById('sendSmsForm').reset();
            uploadedFiles = [];
            phoneNumbers = [];
            resetFileDisplays();
            renderPhoneList();
            updateSenderPreview();
            updateCharCount();
            updateRecipientCount();
            updateMessagePreview();
            
            // Hide progress
            document.getElementById('inlineProgress').style.display = 'none';
        }

        function clearMessageAndPhones() {
            // Clear message, phones, and files
            document.getElementById('message').value = '';
            document.getElementById('phoneInput').value = '';
            document.getElementById('csvFile').value = '';
            document.getElementById('blockFile').value = '';
            
            phoneNumbers = [];
            uploadedFiles = [];
            
            // Update UI
            resetFileDisplays();
            renderPhoneList();
            updateCharCount();
            updateRecipientCount();
            updateMessagePreview();

            // Show confirmation
            const successMsg = document.getElementById('successMessage');
            successMsg.textContent = '✓ Clear successfully';
            successMsg.classList.add('show');
            setTimeout(() => successMsg.classList.remove('show'), 2000);
        }

        function toggleSidebar() {
            document.getElementById('sidebar').classList.toggle('active');
        }

        function toggleUserMenu(event) {
            event.stopPropagation();
            document.getElementById('userDropdown').classList.toggle('show');
        }

        function updateBlockFileName(input) {
            const display = document.getElementById('blockFileName');
            if (input.files && input.files[0]) {
                const file = input.files[0];
                const url = URL.createObjectURL(file);
                display.innerHTML = `✓ ${file.name} <a href="${url}" download="${file.name}" class="download-link"><i class="fas fa-download"></i> Download</a>`;
                display.style.color = 'var(--success)';
            } else {
                display.innerHTML = 'No files chosen';
                display.style.color = '#6B7280';
            }
        }

        function handleLogout() {
            alert('Logout');
            document.getElementById('userDropdown').classList.remove('show');
        }

        // Initialize preview
        document.addEventListener('DOMContentLoaded', function() {
            const previewLabel = document.querySelector('.preview-label');
            if (previewLabel) {
                previewLabel.textContent = 'Dialog SMS Preview';
            }

            const senderId = document.getElementById('senderId');
            if (senderId) {
                senderId.addEventListener('change', updateSenderPreview);
            }

            document.addEventListener('click', function(event) {
                const userMenu = document.querySelector('.user-menu');
                const userDropdown = document.getElementById('userDropdown');

                if (userMenu && userDropdown && !userMenu.contains(event.target)) {
                    userDropdown.classList.remove('show');
                }
            });

            updateSenderPreview();
            updateMessagePreview();
            updateStatusTime();
            // Update time every minute
            setInterval(updateStatusTime, 60000);
        });
    </script>
    <!-- Progress Modal (Restored without bar) -->
    <div id="progressModal" class="progress-modal">
        <div class="progress-card">
            <div class="progress-icon" id="modalIcon">
                <i class="fas fa-paper-plane"></i>
            </div>
            <div class="progress-title" id="modalTitle">Sending Campaign...</div>
            <div class="progress-status" id="modalStatus">Please wait while we process your messages.</div>
            <div style="margin-top: 15px; font-weight: 600; color: #16a34a;">
                <span id="sentCount">0</span> / <span id="totalCount">0</span> Sent
            </div>
        </div>
    </div>

</body>
</html>
