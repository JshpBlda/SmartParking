<?php
session_start();
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: admin_login.php');
    exit();
}
$role = $_SESSION['role'] ?? 'admin';
?>
<!-- Canvases moved to usage sections below -->
<!DOCTYPE html>
<html lang="en">
<head>
        <script>
        // Realtime updater for all dashboard sections
        function updateAllSections() {
            // Update dashboard stats
            fetch('php/dashboard_data.php')
                .then(response => response.json())
                .then(data => {
                    if (data && data.data) {
                        document.querySelector('#stat-total .stat-value').textContent = data.data.total ?? 0;
                        document.querySelector('#stat-available .stat-value').textContent = data.data.available ?? 0;
                        document.querySelector('#stat-occupied .stat-value').textContent = data.data.occupied ?? 0;
                        document.querySelector('#stat-reserved .stat-value').textContent = data.data.reserved ?? 0;
                        document.querySelector('#stat-daily .stat-value').textContent = data.data.daily_usage ?? 0;
                        if (document.querySelector('#stat-weekly .stat-value')) {
                            document.querySelector('#stat-weekly .stat-value').textContent = data.data.weekly_usage ?? 0;
                        }
                        if (document.querySelector('#stat-monthly .stat-value')) {
                            document.querySelector('#stat-monthly .stat-value').textContent = data.data.monthly_usage ?? 0;
                        }
                        document.querySelector('#stat-cancelled .stat-value').textContent = data.data.cancelled ?? 0;
                    }
                });

            // Update users table (SKIP if User Management section is visible)
            const sectionUsers = document.getElementById('section-users');
            if (!(sectionUsers && sectionUsers.style.display !== 'none')) {
                fetch('php/fetch_registered_users.php')
                    .then(res => res.json())
                    .then(data => {
                        const container = document.getElementById('users-table-container');
                        if (container && data.users) {
                            let html = '';
                            data.users.forEach(user => {
                                html += `<div style='background:#fff;padding:10px 18px;border-radius:8px;margin-bottom:8px;box-shadow:0 2px 8px #00808022;'>${user.user_id} - ${user.fname} ${user.lname} (${user.username})</div>`;
                            });
                            container.innerHTML = html;
                        }
                    });
            }

            // Update slots table (available) - SKIP if Available Parking Slots section is visible
            const sectionAvailable = document.getElementById('section-available-slots');
            if (!(sectionAvailable && sectionAvailable.style.display !== 'none')) {
                fetch('php/fetch_slots.php?status=available')
                    .then(res => res.json())
                    .then(slots => {
                        const container = document.getElementById('available-slots-table-container');
                        if (container && Array.isArray(slots)) {
                            let html = '';
                            slots.forEach(slot => {
                                html += `<div style='background:#fff;padding:10px 18px;border-radius:8px;margin-bottom:8px;box-shadow:0 2px 8px #00808022;'>${slot.slot_number} (${slot.status})</div>`;
                            });
                            container.innerHTML = html;
                        }
                    });
            }

            // Update slots table (occupied) - SKIP if Occupied Parking Slots section is visible
            const sectionOccupied = document.getElementById('section-occupied-slots');
            if (!(sectionOccupied && sectionOccupied.style.display !== 'none')) {
                fetch('php/fetch_slots.php?status=occupied')
                    .then(res => res.json())
                    .then(slots => {
                        const container = document.getElementById('occupied-slots-table-container');
                        if (container && Array.isArray(slots)) {
                            let html = '';
                            slots.forEach(slot => {
                                html += `<div style='background:#fff;padding:10px 18px;border-radius:8px;margin-bottom:8px;box-shadow:0 2px 8px #00808022;'>${slot.slot_number} (${slot.status})</div>`;
                            });
                            container.innerHTML = html;
                        }
                    });
            }

            // Update slots table (reserved) - SKIP if Reserved Parking Slots section is visible
            const sectionReserved = document.getElementById('section-reserved-slots');
            if (!(sectionReserved && sectionReserved.style.display !== 'none')) {
                fetch('php/fetch_slots.php?status=reserved')
                    .then(res => res.json())
                    .then(slots => {
                        const container = document.getElementById('reserved-slots-table-container');
                        if (container && Array.isArray(slots)) {
                            let html = '';
                            slots.forEach(slot => {
                                html += `<div style='background:#fff;padding:10px 18px;border-radius:8px;margin-bottom:8px;box-shadow:0 2px 8px #00808022;'>${slot.slot_number} (${slot.status})</div>`;
                            });
                            container.innerHTML = html;
                        }
                    });
            }

            // Update cancelled reservations - SKIP if Cancelled Reservations section is visible
            const sectionCancelled = document.getElementById('section-cancelled');
            if (!(sectionCancelled && sectionCancelled.style.display !== 'none')) {
                fetch('php/fetch_cancelled.php')
                    .then(res => res.json())
                    .then(cancelled => {
                        const container = document.getElementById('cancelled-table-content');
                        if (container && Array.isArray(cancelled)) {
                            let html = '<table style="width:100%;border-collapse:collapse;text-align:center;">';
                            html += '<tr style="background:#ffe0e0;font-weight:bold;"><th>User ID</th><th>Slot #</th><th>Date</th><th>Status</th></tr>';
                            cancelled.forEach(row => {
                                html += `<tr><td>${row.user_id}</td><td>${row.slot_number}</td><td>${row.date}</td><td>${row.status}</td></tr>`;
                            });
                            html += '</table>';
                            container.innerHTML = html;
                        }
                    });
            }

            // Update bookings table (today)
            // Update bookings table (today) - SKIP if Booking Management section is visible
            // Disabled global update for bookings-table-container to avoid overwriting Booking Management section

            // Update logs/audit trail
            fetch('php/fetch_admin_slot_logs.php')
                .then(res => res.json())
                .then(logs => {
                    const container = document.getElementById('logs-table-body');
                    if (container && Array.isArray(logs)) {
                        let html = '';
                        logs.forEach(log => {
                            html += `<tr><td>${log.log_time}</td><td>${log.admin}</td><td>${log.action}</td><td>${log.details}</td></tr>`;
                        });
                        container.innerHTML = html;
                    }
                });

            // Update chatbot users
            fetch('php/fetch_chat_users.php')
                .then(() => {
                    // Use the interactive renderer for chat user list
                    if (typeof renderChatUserList === 'function') renderChatUserList();
                });
        }
        window.addEventListener('DOMContentLoaded', function() {
            updateAllSections();
            setInterval(updateAllSections, 2000);
            // Initial render for chat user list (in case section is shown by default)
            if (typeof renderChatUserList === 'function') renderChatUserList();
        });
        </script>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - SmartParkMini-City</title>
    <link rel="stylesheet" href="style.css/style.css">
    <!-- Chart.js CDN -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <!-- Font Awesome CDN for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css">
    <style>
                #reserve-success-modal {
                    display: none;
                    position: fixed;
                    top: 0;
                    left: 0;
                    width: 100vw;
                    height: 100vh;
                    background: rgba(0,0,0,0.25);
                    align-items: center;
                    justify-content: center;
                    z-index: 10000;
                }
        body {
            background: #f4f6fa;
            margin: 0;
            font-family: 'Segoe UI', Arial, sans-serif;
        }
        .topbar {
            width: 100vw;
            height: 60px;
            background: #002D62;
            display: flex;
            align-items: center;
            box-shadow: 0 2px 8px #002D6233;
            position: relative;
            z-index: 10;
        }
        .topbar-title {
            color: #fff;
            font-size: 2.2em;
            font-weight: bold;
            letter-spacing: 2px;
            margin: 0 auto;
            display: block;
            text-align: center;
        }
        .dashboard-layout {
            display: flex;
            min-height: calc(100vh - 60px);
        }
        .sidebar {
            width: 240px;
            flex-shrink: 0;
            background: #fff;
            color: #111;
            display: flex;
            flex-direction: column;
            padding-top: 0;
            height: 100vh;
            box-shadow: 2px 0 8px rgba(0,0,0,0.07);
            overflow-y: auto;
        }
        .sidebar h2 {
            text-align: center;
            margin: 0;
            padding: 24px 0 16px 0;
            font-size: 2em;
            background: #fff;
            border-bottom: 1px solid #eee;
            color: #111;
            font-weight: bold;
        }
        .sidebar nav {
            flex: 1;
        }
        .sidebar ul {
            list-style: none;
            padding: 0;
            margin: 0;
        }
        .sidebar ul {
            display: flex;
            flex-direction: column;
            gap: 0;
            margin-top: 32px;
            padding: 0;
            width: 100%;
        }
        .sidebar ul li {
            margin: 0;
            padding: 0;
            width: 100%;
            display: flex;
            justify-content: center;
        }
        .sidebar ul li a {
            background: #f7f7f7;
            color: #111;
            font-weight: 600;
            border-radius: 8px;
            margin-bottom: 14px;
            box-shadow: 0 2px 8px rgba(0,45,98,0.08);
            border: 2px solid #008080;
            padding: 14px 0;
            text-align: center;
            font-size: 1.08em;
            letter-spacing: 1px;
            transition: background 0.2s, color 0.2s, border 0.2s, transform 0.2s;
            width: 90%;
            cursor: pointer;
            z-index: 1;
            position: relative;
            display: inline-block;
            outline: none;
        }
        .sidebar ul li a:active {
            outline: none;
        }
        .sidebar ul li a:hover, .sidebar ul li a.active {
            background: #008080;
            color: #fff;
            border-color: #002D62;
            transform: scale(1.04);
        }
        .main-content {
              flex: 1 1 0%;
              padding: 32px 40px;
              min-height: calc(100vh - 60px);
              box-sizing: border-box;
              max-width: 100vw;
              margin-left: 0;
        }
        #stats-cards {
              display: grid;
              grid-template-columns: repeat(4, 1fr);
              grid-template-rows: repeat(2, 1fr);
              gap: 32px;
              margin: 32px auto 24px auto;
              justify-items: center;
              align-items: center;
              max-width: 1200px;
              width: 100%;
              padding-left: 0;
        }
        .stat-card {
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 2px 12px rgba(0,45,98,0.10);
            padding: 28px 24px;
            width: 200px;
            height: 140px;
            text-align: center;
            flex: 0 0 200px;
            margin: 0;
            border-left: 6px solid #002D62;
            border-right: 6px solid #008080;
            transition: box-shadow 0.2s, transform 0.2s;
            cursor: pointer;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
        }
        /* Highlight Total Slots card */
        #stat-total {
            border-left: 2.5px solid #008080;
            border-right: 2.5px solid #008080;
            box-shadow: 0 2px 16px rgba(0,128,128,0.10);
        }
            /* No custom style for stat-value and stat-label in #stat-total to keep it consistent */
            #stat-total .stat-label {
                font-size: 0.95em;
                color: #008080;
                font-weight: bold;
                letter-spacing: 0.5px;
            }
            #stat-total .stat-value {
                font-size: 1.2em;
                color: #002D62;
                font-weight: bold;
                margin-top: 16px;
                letter-spacing: 2px;
        }
        .stat-card:hover {
              box-shadow: 0 6px 24px rgba(0,45,98,0.18);
              transform: translateY(-4px) scale(1.03);
        }
        .stat-label {
            font-size: 1.08em;
            color: #008080;
            margin-bottom: 8px;
            font-weight: 600;
            letter-spacing: 1px;
        }
        .stat-value {
            font-size: 2.1em;
            color: #002D62;
            font-weight: bold;
            margin-top: 6px;
            letter-spacing: 2px;
        }
        .stat-card {
            background: #fff;
            border-radius: 8px;
            box-shadow: 2px 2px 8px #c3d1e1;
            padding: 24px 32px;
            width: 100%;
            min-height: 80px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: box-shadow 0.2s;
        }
        .stat-card:hover {
            box-shadow: 2px 4px 16px #a3b1c1;
        }
        }
        .dashboard-header {
            font-size: 2em;
            color: #002D62;
            margin-bottom: 28px;
            font-weight: 700;
            letter-spacing: 2px;
            border-bottom: 2px solid #008080;
            padding-bottom: 10px;
        }
        /* Modern admin dashboard look */
        .stat-card {
            background: #fff;
            color: #002D62;
            border-radius: 14px;
            box-shadow: 0 2px 12px rgba(0,128,128,0.10);
            padding: 16px 0;
            min-width: 220px;
            min-height: 60px;
            max-width: 260px;
            text-align: center;
            font-size: 2em;
            font-weight: bold;
            letter-spacing: 1px;
            cursor: pointer;
            border: 2.5px solid #008080;
            margin: 0 18px;
            transition: box-shadow 0.2s, transform 0.2s, background 0.2s, border 0.2s;
        }
        .stat-card:hover {
            background: #e6f7f7;
            box-shadow: 0 6px 24px rgba(0,128,128,0.18);
            border-color: #002D62;
            transform: translateY(-4px) scale(1.04);
        }
        .stat-label {
            font-size: 0.95em;
            color: #008080;
            margin-bottom: 8px;
            font-weight: bold;
            letter-spacing: 1.5px;
            text-align: center;
        }
        .stat-value {
            font-size: 1.2em;
            color: #002D62;
            font-weight: bold;
            margin-top: 0;
            letter-spacing: 0.5px;
            text-align: center;
        }
        #stats-cards {
              justify-content: center;
        }
        /* Responsive */
        @media (max-width: 700px) {
            /* Removed sidebar width override to keep sidebar full width */
            .sidebar h2 { font-size: 1em; padding: 12px 0; }
            .sidebar ul li a { padding: 12px 10px; font-size: 0.9em; }
            .main-content { padding: 16px 8px; }
            #stats-cards {
                flex-direction: column;
                gap: 18px;
                max-width: 100vw;
            }
            .stat-card {
                width: 100%;
                min-width: 0;
                height: 120px;
            }
        }
    </style>
   <!-- Realtime stats update script -->
    <script>
    // Realtime dashboard stats update every 2 seconds
    function updateDashboardStats() {
        fetch('php/dashboard_data.php')
            .then(response => response.json())
            .then(data => {
                if (data && data.data) {
                    document.querySelector('#stat-total .stat-value').textContent = data.data.total ?? 0;
                    document.querySelector('#stat-available .stat-value').textContent = data.data.available ?? 0;
                    document.querySelector('#stat-occupied .stat-value').textContent = data.data.occupied ?? 0;
                    document.querySelector('#stat-reserved .stat-value').textContent = data.data.reserved ?? 0;
                    document.querySelector('#stat-daily .stat-value').textContent = data.data.daily_usage ?? 0;
                    if (document.querySelector('#stat-weekly .stat-value')) {
                        document.querySelector('#stat-weekly .stat-value').textContent = data.data.weekly_usage ?? 0;
                    }
                    if (document.querySelector('#stat-monthly .stat-value')) {
                        document.querySelector('#stat-monthly .stat-value').textContent = data.data.monthly_usage ?? 0;
                    }
                    document.querySelector('#stat-cancelled .stat-value').textContent = data.data.cancelled ?? 0;
                }
            });
    }
    window.addEventListener('DOMContentLoaded', function() {
        updateDashboardStats();
        setInterval(updateDashboardStats, 2000);
    });
    </script>
</head>
<body>
    <div class="topbar">
        <!-- Settings Icon in Blue Bar (left side) -->
        <span id="topbar-settings" style="position:absolute;top:50%;left:38px;transform:translateY(-50%);cursor:pointer;">
            <i class="fas fa-cog" style="font-size:2.1em;color:#fff;"></i>
        </span>
        <span class="topbar-title">SMARTPARKMINI-CITY</span>
    </div>
    <div style="width:100vw;background:#fff;text-align:center;padding:8px 0 0 0;font-size:1.5em;font-weight:bold;letter-spacing:2px;color:#008080;">ADMIN DASHBOARD</div>
    <div class="dashboard-layout">
        <div class="sidebar">
            <h2><?php echo ($role === 'admin') ? 'Admin' : 'Staff'; ?></h2>
            <?php
                $displayName = '';
                if (isset($_SESSION['full_name']) && $_SESSION['full_name']) {
                    $displayName = $_SESSION['full_name'];
                } elseif (isset($_SESSION['username']) && $_SESSION['username']) {
                    $displayName = $_SESSION['username'];
                } elseif (isset($_SESSION['admin_username']) && $_SESSION['admin_username']) {
                    $displayName = $_SESSION['admin_username'];
                }
                if ($displayName) {
                    echo '<div style="display:flex;flex-direction:column;align-items:center;gap:8px;margin-bottom:18px;background:#fff;padding:18px 0 12px 0;border-radius:0 0 12px 12px;width:100%;">'
                        .'<span style="display:flex;align-items:center;justify-content:center;width:54px;height:54px;background:#fff;border-radius:50%;box-shadow:none;margin-bottom:2px;">'
                        .'<i class="fas fa-user" style="font-size:2em;color:#008080;"></i>'
                        .'</span>'
                        .'<span style="font-size:1.13em;font-style:italic;font-weight:600;color:#111;letter-spacing:0.5px;">'.$displayName.'</span>'
                        .'</div>';
                }
            ?>
            <nav>
                <ul id="sidebar-nav">
                    <li><a href="#" onclick="showOverviewSection()"><i class="fas fa-chart-bar" style="margin-right:10px;"></i>Overview / Statistics</a></li>
                    <?php if ($role === 'admin'): ?>
                        <li><a href="#" onclick="showUsersSection()"><i class="fas fa-users" style="margin-right:10px;"></i>User Management</a></li>
                        <li><a href="#" onclick="showReportsSection()"><i class="fas fa-file-alt" style="margin-right:10px;"></i>Reports</a></li>
                    <?php endif; ?>
                    <li><a href="#" onclick="showSlotsSection()"><i class="fas fa-parking" style="margin-right:10px;"></i>Parking Slot Management</a></li>
                    <li><a href="#" onclick="showBookingsSection()"><i class="fas fa-calendar-check" style="margin-right:10px;"></i>Booking Management</a></li>
                    <li><a href="#" onclick="showCameraSection()"><i class="fas fa-car-side" style="margin-right:10px;"></i>Plate Entry Status</a></li>
                    <!-- Notification bell icon will be floating, not in sidebar -->
                    <div id="floating-bell" style="position:fixed;top:32px;right:38px;z-index:1001;cursor:pointer;box-shadow:0 2px 12px #ff980033;">
                        <span style="position:relative;display:inline-block;">
                            <i class="fas fa-bell" style="font-size:2.1em;color:#ff9800;background:#fff3cd;border-radius:50%;padding:13px 15px 13px 15px;box-shadow:0 2px 8px #ff980033;"></i>
                            <span id="notification-badge" style="display:none;position:absolute;top:8px;right:8px;background:#d32f2f;color:#fff;font-size:0.95em;font-weight:bold;padding:2px 7px;border-radius:50%;box-shadow:0 1px 4px #d32f2f55;z-index:2;">1</span>
                        </span>
                    </div>
                    <?php if ($role === 'admin'): ?>

                    <?php endif; ?>
                    <li><a href="#" onclick="showChatbotSection()"><i class="fas fa-robot" style="margin-right:10px;"></i>Chatbot / Support</a></li>
                    <li><a href="#" id="logout-link"><i class="fas fa-sign-out-alt" style="margin-right:10px;"></i>Logout</a></li>
                </ul>
            </nav>
        </div>
        <div class="main-content">
    <!-- plate entry status -->
    <div id="section-camera" class="dashboard-section" style="display:none;">
        <div class="dashboard-header" style="font-weight:bold; font-size:1.5em; letter-spacing:1.5px;">Plate Entry Status</div>
        <div id="section-plate-entry" style="margin-top:18px; background:#fff; border-radius:10px; box-shadow:0 2px 8px #00808022; padding:24px;">
            <table style="width:100%; border-collapse:collapse; background:#fff;">
                <thead>
                    <tr style="background:#008080; color:#fff; text-align:center;">
                        <th style="padding:12px 0; border-radius:8px 0 0 0; width:12%;">ID</th>
                        <th style="padding:12px 0; width:18%;">User ID</th>
                        <th style="padding:12px 0; width:25%;">Plate Number</th>
                        <th style="padding:12px 0; width:12%;">Slot</th>
                        <th style="padding:12px 0; width:15%;">Status</th>
                        <th style="padding:12px 0; border-radius:0 8px 0 0; width:30%;">Slot Status</th>
                    </tr>
                </thead>
                <tbody id="plate-entry-status-body">
                    <tr style="text-align:center;"><td colspan="6" style="padding:18px 0; color:#888;">Loading...</td></tr>
                </tbody>
            </table>
        </div>
    </div>
    <!-- end of plate entry status -->
    <script>
        // Fetch and display Plate Entry Status data
        function loadPlateEntryStatus() {
            const tbody = document.getElementById('plate-entry-status-body');
            tbody.innerHTML = '<tr style="text-align:center;"><td colspan="5" style="padding:18px 0; color:#888;">Loading...</td></tr>';
            fetch('php/plate_entry_status.php')
                .then(response => response.json())
                .then(data => {
                    if (data.data && data.data.length > 0) {
                        tbody.innerHTML = '';
                        data.data.forEach(row => {
                            let slotStatus = 'N/A';
                            if (row.slot_status === 'Tama ang Slot') {
                                slotStatus = '<span style="color:#43a047;font-weight:bold;">Tama ang Slot</span>';
                            } else if (row.slot_status === 'Mali ang Slot') {
                                slotStatus = '<span style="color:#d32f2f;font-weight:bold;">Mali ang Slot</span>';
                            } else {
                                slotStatus = '<span style="color:#888;">' + (row.slot_status || 'N/A') + '</span>';
                            }
                            tbody.innerHTML += `<tr style="background:#f4f6fa; color:#333; text-align:center;">
                                <td style="padding:14px 0;">${row.id ?? ''}</td>
                                <td style="padding:14px 0;">${row.user_id ?? ''}</td>
                                <td style="padding:14px 0;">${row.plate_number ?? ''}</td>
                                <td style="padding:14px 0;">${row.slot_number ?? (row.slot || '')}</td>
                                <td style="padding:14px 0; color:${row.status === 'reserved' ? '#43a047' : '#d32f2f'}; font-weight:bold;">${row.status ?? ''}</td>
                                <td style="padding:14px 0;">${slotStatus}</td>
                            </tr>`;
                        });
                    } else {
                        tbody.innerHTML = '<tr style="text-align:center;"><td colspan="5" style="padding:18px 0; color:#888;">No reservation entries found.</td></tr>';
                    }
                })
                .catch(() => {
                    tbody.innerHTML = '<tr style="text-align:center;"><td colspan="5" style="padding:18px 0; color:#d32f2f;">Error loading data.</td></tr>';
                });
        }
        window.addEventListener('DOMContentLoaded', loadPlateEntryStatus);
        setInterval(loadPlateEntryStatus, 2000);
    // Ensure all section switching functions are global and consistent
    function hideAllSections() {
        document.querySelectorAll('.dashboard-section').forEach(sec => sec.style.display = 'none');
    }
    function showCameraSection() {
        hideAllSections();
        document.getElementById('section-camera').style.display = 'block';
    }
    </script>
    <!-- USER MANAGEMENT SECTION START -->
    <div id="section-users" class="dashboard-section" style="display:none;">
        <div style="display:flex; align-items:center; margin-bottom:8px; gap:16px;">
            <span id="user-section-title" class="dashboard-header" style="font-weight:bold; font-size:1.25em; text-align:left;">Admin/Staff</span>
            <label style="display:flex;align-items:center;gap:6px;font-size:1em;cursor:pointer;">
                <span id="toggle-label">Show Total Registered User</span>
                <input type="checkbox" id="toggle-user-view" style="width:36px;height:20px;accent-color:#008080;cursor:pointer;">
            </label>
        </div>
        <div id="users-table-container" style="background:transparent; border:none; border-radius:0; padding:0; box-shadow:none; min-height:10px; display:flex; flex-wrap:wrap; gap:12px; justify-content:flex-start; max-width:100vw; margin-left:0; flex-direction:row;"></div>
        <div id="total-users-container" style="display:none;flex-direction:column;gap:12px;background:transparent;max-width:100vw;"></div>
    </div>
    <!-- USER MANAGEMENT SECTION END -->
    <div id="section-overview" class="dashboard-section" style="display:block;">
        <div class="dashboard-header" style="font-weight:bold; font-size:1.5em; letter-spacing:1.5px;">Dashboard Overview / Statistics</div>
        <div id="stats-cards" style="display:grid; grid-template-columns:repeat(4,1fr); grid-template-rows:repeat(2,1fr); gap:32px; max-width:1200px; margin:32px auto 0 auto; justify-items:center; align-items:center; width:100%;">
            <!--Clickable Function stats cards-->
            <div class="stat-card clickable" id="stat-total" onclick="showTotalSlotsSection()">
                <div class="stat-label"><i class="fas fa-car" style="color:#008080;margin-right:8px;"></i> Total Parking Slots</div>
                <div class="stat-value">0</div>
            </div>
            <div class="stat-card clickable" id="stat-available" onclick="showAvailableSlotsSection()">
                <div class="stat-label"><i class="fas fa-check-circle" style="color:#43a047;margin-right:8px;"></i> Available</div>
                <div class="stat-value">0</div>
            </div>
            <div class="stat-card clickable" id="stat-occupied" onclick="showOccupiedSlotsSection()">
                <div class="stat-label"><i class="fas fa-ban" style="color:#d32f2f;margin-right:8px;"></i> Occupied</div>
                <div class="stat-value">0</div>
            </div>
            <div class="stat-card clickable" id="stat-reserved" onclick="showReservedSlotsSection()">
                <div class="stat-label"><i class="fas fa-clock" style="color:#fbc02d;margin-right:8px;"></i> Reserved</div>
                <div class="stat-value">0</div>
            </div>
            <div class="stat-card clickable" id="stat-daily" onclick="showDailyUsageSection()">
                <div class="stat-label"><i class="fas fa-chart-line" style="color:#1976d2;margin-right:8px;"></i> Today's Usage</div>
                <div class="stat-value">0</div>
            </div>
            <?php if ($role === 'admin'): ?>
                <div class="stat-card clickable" id="stat-weekly" onclick="showWeeklyUsageSection()">
                    <div class="stat-label"><i class="fas fa-chart-line" style="color:#1976d2;margin-right:8px;"></i> Weekly Usage</div>
                    <div class="stat-value" id="stat-weekly-value">0</div>
                </div>
                <div class="stat-card clickable" id="stat-monthly" onclick="showMonthlyUsageSection()">
                    <div class="stat-label"><i class="fas fa-chart-line" style="color:#1976d2;margin-right:8px;"></i> Monthly Usage</div>
                    <div class="stat-value" id="stat-monthly-value">0</div>
                </div>
            <?php else: ?>
                <div class="stat-card stat-disabled" id="stat-weekly" style="cursor:not-allowed;opacity:0.6;pointer-events:none;">
                    <div class="stat-label"><i class="fas fa-chart-line" style="color:#1976d2;margin-right:8px;"></i> Weekly Usage</div>
                    <div class="stat-value" id="stat-weekly-value">-</div>
                </div>
                <div class="stat-card stat-disabled" id="stat-monthly" style="cursor:not-allowed;opacity:0.6;pointer-events:none;">
                    <div class="stat-label"><i class="fas fa-chart-line" style="color:#1976d2;margin-right:8px;"></i> Monthly Usage</div>
                    <div class="stat-value" id="stat-monthly-value">-</div>
                </div>
            <?php endif; ?>
            <div class="stat-card clickable" id="stat-cancelled" onclick="showCancelledSection()">
                <div class="stat-label"><i class="fas fa-times-circle" style="color:#d32f2f;margin-right:8px;"></i> Cancelled</div>
                <div class="stat-value">0</div>
            </div>

        </div>
    </div>
    <!--end of clickable function stats cards-->
    <!--start of function cards sections-->
            <div id="section-cancelled" class="dashboard-section" style="display:none;">
                <div style="display:flex; align-items:center; margin-bottom:8px;">
                    <button onclick="showOverviewSection()" style="margin-right:18px;padding:8px 18px;background:#008080;color:#fff;border:none;border-radius:6px;cursor:pointer;">&#8592; Back to Overview</button>
                    <div class="dashboard-header" style="font-weight:bold; font-size:1.25em; text-align:center; flex:1;">Cancelled Reservations</div>
                </div>
                <div id="cancelled-table-container" style="min-height:100px; background:#fffbe7; border:2px solid #ff9800; padding:10px; display:flex; flex-direction:column;">
                    <div id="cancelled-table-content"></div>
                </div>
            </div>

        <div id="section-total-slots" class="dashboard-section" style="display:none;">
            <div style="position:relative; margin-bottom:18px; min-height:56px;">
                <button onclick="showOverviewSection()" style="position:absolute; left:0; top:0; padding:10px 24px; background:#008080; color:#fff; border:none; border-radius:8px; font-size:1.1em; cursor:pointer;">← Back to Overview</button>
                <div style="display:flex; justify-content:center; align-items:center; height:56px;">
                    <span class="dashboard-header" style="font-weight:bold; font-size:1.35em; text-align:center;">Total Parking Slots</span>
                </div>
            </div>
            <div id="total-slots-table-container" style="margin: 0 auto; max-width: 1000px; width:100%; background:#fffbe7; border:2px solid #ff9800; border-radius:12px; padding:18px; box-shadow:0 2px 12px #ff980033;"></div>
        </div>

     <div id="section-available-slots" class="dashboard-section" style="display:none;">
                <div style="display:flex; justify-content:center; align-items:center; margin-bottom:8px;">
                    <span class="dashboard-header" style="font-weight:bold; font-size:1.25em; text-align:center;">Available Parking Slots</span>
                </div>
                <button onclick="showOverviewSection()" style="margin-bottom:18px;padding:8px 18px;background:#008080;color:#fff;border:none;border-radius:6px;cursor:pointer;">← Back to Overview</button>
                <div id="available-slots-table-container" style="background:#fffbe7; border:2px solid #ff9800; border-radius:12px; padding:18px; box-shadow:0 2px 12px #ff980033;"></div>
            </div>
            <div id="section-occupied-slots" class="dashboard-section" style="display:none;">
                <div style="display:flex; justify-content:center; align-items:center; margin-bottom:8px;">
                    <span class="dashboard-header" style="font-weight:bold; font-size:1.25em; text-align:center;">Occupied Parking Slots</span>
                </div>
                <button onclick="showOverviewSection()" style="margin-bottom:18px;padding:8px 18px;background:#008080;color:#fff;border:none;border-radius:6px;cursor:pointer;">← Back to Overview</button>
                <div id="occupied-slots-table-container" style="background:#fffbe7; border:2px solid #ff9800; border-radius:12px; padding:18px; box-shadow:0 2px 12px #ff980033;"></div>
            </div>
            <div id="section-reserved-slots" class="dashboard-section" style="display:none;">
                <div style="display:flex; justify-content:center; align-items:center; margin-bottom:8px;">
                    <span class="dashboard-header" style="font-weight:bold; font-size:1.25em; text-align:center;">Reserved Parking Slots</span>
                </div>
                <button onclick="showOverviewSection()" style="margin-bottom:18px;padding:8px 18px;background:#008080;color:#fff;border:none;border-radius:6px;cursor:pointer;">← Back to Overview</button>
                <div id="reserved-slots-table-container" style="background:#fffbe7; border:2px solid #ff9800; border-radius:12px; padding:18px; box-shadow:0 2px 12px #ff980033;"></div>
            </div>
            <div id="section-daily-usage" class="dashboard-section" style="display:none;">
                <div style="margin-bottom:8px;">
                    <button onclick="showOverviewSection()" style="padding:10px 24px;background:#009688;color:#fff;border:none;border-radius:8px;cursor:pointer;font-size:1.1em; font-weight:normal; box-shadow:none;">&#8592; Back to Overview</button>
                </div>
                <div style="text-align:center; margin-bottom:8px;">
                    <span style="font-size:2.3em; font-weight:900; color:#002D62; letter-spacing:1.5px;">Today's Usage</span>
                </div>
                <div style="display:flex; flex-direction:column; align-items:center; justify-content:center;">
                    <div style="background:#fff; border-radius:18px; box-shadow:0 6px 32px #00808022; padding:38px 32px 32px 32px; margin-top:8px; max-width:900px; width:100%; display:flex; flex-direction:column; align-items:center;">
                        <span style="font-weight:bold; color:#008080; font-size:1.25em; margin-bottom:22px; letter-spacing:0.5px;">Hourly Usage (Bar Graph)</span>
                        <canvas id="daily-usage-chart" style="margin-top:0; max-width:800px; min-height:340px; width:100%; background:#f8fafc; border-radius:12px; box-shadow:0 2px 12px #00808011; border:2px solid #00bcd4;"></canvas>
                    </div>
                </div>
            </div>
            <div id="section-weekly-usage" class="dashboard-section" style="display:none;">
                <div style="margin-bottom:8px;">
                    <button onclick="showOverviewSection()" style="padding:5px 14px;background:#008080;color:#fff;border:none;border-radius:6px;cursor:pointer;font-size:0.98em;box-shadow:0 1px 4px #00808022;transition:background 0.2s; font-weight:600; letter-spacing:0.5px;">← Back to Overview</button>
                </div>
                <div style="text-align:center; margin-bottom:8px;">
                    <span style="font-size:2.3em; font-weight:900; color:#002D62; letter-spacing:1.5px;">Weekly Usage</span>
                </div>
                <div style="display:flex; flex-direction:column; align-items:center; justify-content:center;">
                    <div style="background:#fff; border-radius:18px; box-shadow:0 6px 32px #00808022; padding:38px 32px 32px 32px; margin-top:8px; max-width:900px; width:100%; display:flex; flex-direction:column; align-items:center;">
                        <span style="font-weight:bold; color:#008080; font-size:1.25em; margin-bottom:22px; letter-spacing:0.5px;">Weekly Usage (Bar Graph)</span>
                        <canvas id="weekly-usage-chart" style="margin-top:0; max-width:800px; min-height:340px; width:100%; background:#f8fafc; border-radius:12px; box-shadow:0 2px 12px #00808011; border:2px solid #00bcd4;"></canvas>
                    </div>
                </div>
            </div>
            <div id="section-monthly-usage" class="dashboard-section" style="display:none;">
                <div style="margin-bottom:8px;">
                    <button onclick="showOverviewSection()" style="padding:5px 14px;background:#008080;color:#fff;border:none;border-radius:6px;cursor:pointer;font-size:0.98em;box-shadow:0 1px 4px #00808022;transition:background 0.2s; font-weight:600; letter-spacing:0.5px;">← Back to Overview</button>
                </div>
                <div style="text-align:center; margin-bottom:8px;">
                    <span style="font-size:2.3em; font-weight:900; color:#002D62; letter-spacing:1.5px;">Monthly Usage</span>
                </div>
                <div style="display:flex; flex-direction:column; align-items:center; justify-content:center;">
                    <div style="background:#fff; border-radius:18px; box-shadow:0 6px 32px #00808022; padding:38px 32px 32px 32px; margin-top:8px; max-width:900px; width:100%; display:flex; flex-direction:column; align-items:center;">
                        <span style="font-weight:bold; color:#008080; font-size:1.25em; margin-bottom:22px; letter-spacing:0.5px;">Monthly Usage (Bar Graph)</span>
                        <canvas id="monthly-usage-chart" style="margin-top:0; max-width:800px; min-height:340px; width:100%; background:#f8fafc; border-radius:12px; box-shadow:0 2px 12px #00808011; border:2px solid #00bcd4;"></canvas>
                    </div>
                <div id="section-cancelled" class="dashboard-section" style="display:none;">
                <div style="display:flex; justify-content:center; align-items:center; margin-bottom:8px;">
                    <div class="dashboard-header" style="font-weight:bold; font-size:1.25em; text-align:center; width:100%;">Cancelled Reservations</div>
                </div>
                <div id="cancelled-table-container" style="min-height:100px; background:#fffbe7; border:2px solid #ff9800; padding:10px; display:flex; flex-direction:column;">
                    <div id="cancelled-table-content"></div>
                 
                </div>
                <button onclick="showOverviewSection()" style="margin-bottom:18px;padding:8px 18px;background:#008080;color:#fff;border:none;border-radius:6px;cursor:pointer;">← Back to Overview</button>
                <div id="cancelled-table-container" style="min-height:100px; background:#fffbe7; border:2px solid #ff9800; padding:10px;">
                    <div id="cancelled-table-content">
                        <table style="width:100%;border-collapse:collapse;margin-top:16px;text-align:center;">
                            <tr style="background:#008080;color:#fff;"><th style="text-align:center;">User ID</th><th style="text-align:center;">Slot Number</th><th style="text-align:center;">Start Time</th><th style="text-align:center;">End Time</th><th style="text-align:center;">Date</th><th style="text-align:center;">Status</th></tr>
                            <tr><td colspan='6' style='text-align:center; color:#888; font-size:1.1em;'>No cancelled reservations found.</td></tr>
                        </table>
                    </div>
                </div>
            </div>    
                </div>
            </div>
            
            <!--end of function cards sections-->

            <!--start of parking slot management section-->
            <div id="section-slots-list" class="dashboard-section" style="display:none;">
                <div style="position:relative; margin-bottom:18px; min-height:56px;">
                    <div style="display:flex; justify-content:center; align-items:center; height:56px;">
                        <span class="dashboard-header" style="font-weight:bold; font-size:1.35em; text-align:center;">Parking Slot Management</span>
                    </div>
                </div>
                <div style="display:flex; justify-content:center; align-items:center; margin-bottom:18px;">
                    <label for="area-select" style="font-weight:bold; color:#008080; margin-right:12px;">Level/Section:</label>
                    <select id="area-select" style="padding:10px; font-size:1em; border-radius:6px; border:1.5px solid #008080; min-width:180px;"></select>
                </div>
                <div id="slots-table-container" style="margin: 0 auto; max-width: 1000px; width:100%; background:#fffbe7; border:2px solid #ff9800; border-radius:12px; padding:18px; box-shadow:0 2px 12px #ff980033;"></div>
                <div style="margin-top:32px; display:flex; flex-direction:column; align-items:center;">
                    <h3 style="margin-bottom:18px; font-size:1.3em; text-align:center;">Add New Slot</h3>
                    <form id="add-slot-form" style="display:flex; justify-content:center; align-items:center; gap:12px; max-width:600px; width:100%;">
                        <input type="text" name="slot_number" placeholder="Slot Number" required style="padding:10px; font-size:1em; border-radius:6px; border:1px solid #008080; flex:1;">
                        <select name="status" required style="padding:10px; font-size:1em; border-radius:6px; border:1px solid #008080;">
                            <option value="available">Available</option>
                            <option value="occupied">Occupied</option>
                            <option value="reserved">Reserved</option>
                        </select>
                        <select name="area_id" id="add-slot-area-select" required style="padding:10px; font-size:1em; border-radius:6px; border:1px solid #008080; min-width:180px;"></select>
                        <button type="submit" style="padding:10px 24px; background:#008080; color:#fff; border:none; border-radius:6px; font-size:1em;">Add Slot</button>
                    </form>
                    <div id="add-slot-msg" style="margin-top:12px; color:#008080; font-size:1em;"></div>
                </div>
            </div>
            <!--end of parking slot management section-->


        <!--booking management section-->
        <div id="section-bookings" class="dashboard-section" style="display:none;">
            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:18px;">
                <span class="dashboard-header" style="font-weight:bold; font-size:1.35em; text-align:left;">Booking Management</span>
                <button id="add-walkin-booking-btn" style="padding:7px 16px; background:#43a047; color:#fff; border:none; border-radius:50%; font-size:1.5em; margin-left:auto; cursor:pointer; width:40px; height:40px; display:flex; align-items:center; justify-content:center;" title="Add Walk-in Booking">+</button>
            </div>
            <div style="margin-bottom:16px;">
                <label for="booking-date" style="font-weight:bold; color:#008080; margin-right:12px;">Date:</label>
                <input type="date" id="booking-date" style="padding:4px 8px; font-size:0.95em; border-radius:6px; border:1.5px solid #008080; width:140px;">
                <button id="fetch-bookings-btn" style="padding:7px 16px; background:#008080; color:#fff; border:none; border-radius:6px; font-size:0.98em; margin-left:8px;">Search</button>
            </div>
            <div id="bookings-table-container" style="background:transparent; border:none; border-radius:0; padding:0; box-shadow:none; min-height:10px; display:flex; flex-wrap:wrap; gap:12px; justify-content:flex-start; max-width:100vw; margin-left:0; flex-direction:row;"></div>
        <!-- Reserve Success Modal (moved outside walk-in modal) -->
        <div id="reserve-success-modal" style="display:none;position:fixed;top:0;left:0;width:100vw;height:100vh;background:rgba(0,0,0,0.25);align-items:center;justify-content:center;z-index:10000;">
            <div style="background:#fff;padding:32px 38px;border-radius:16px;box-shadow:0 4px 24px #43a04733;min-width:320px;max-width:90vw;position:relative;text-align:center;">
                <div style="font-size:3em;color:#43a047;margin-bottom:12px;">&#10004;</div>
                <div style="font-size:1.25em;font-weight:600;color:#43a047;margin-bottom:18px;">Reserve Successfully!</div>
                <button id="close-reserve-success-modal" style="padding:10px 32px;background:#43a047;color:#fff;border:none;border-radius:6px;font-size:1.05em;cursor:pointer;">OK</button>
            </div>
        </div>
        <!-- Cancel Success Modal -->
        <div id="cancel-success-modal" style="display:none;position:fixed;top:0;left:0;width:100vw;height:100vh;background:rgba(0,0,0,0.25);align-items:center;justify-content:center;z-index:10000;">
            <div style="background:#fff;padding:32px 38px;border-radius:16px;box-shadow:0 4px 24px #388e3c33;min-width:320px;max-width:90vw;position:relative;text-align:center;">
                <div style="font-size:3em;color:#388e3c;margin-bottom:12px;">&#10004;</div>
                <div style="font-size:1.25em;font-weight:600;color:#388e3c;margin-bottom:18px;">Reservation cancelled successfully.</div>
                <button id="close-cancel-success-modal" style="padding:10px 32px;background:#388e3c;color:#fff;border:none;border-radius:6px;font-size:1.05em;cursor:pointer;">OK</button>
            </div>
        </div>
        <!-- Walk-in Booking Modal -->
        <div id="walkin-booking-modal" style="display:none;position:fixed;top:0;left:0;width:100vw;height:100vh;background:rgba(0,0,0,0.25);align-items:center;justify-content:center;z-index:9999;">
            <div style="background:#fff;padding:32px 38px;border-radius:16px;box-shadow:0 4px 24px #00808033;min-width:320px;max-width:90vw;position:relative;">
                <button id="close-walkin-booking-modal" style="position:absolute;top:10px;right:10px;background:#d32f2f;color:#fff;border:none;border-radius:50%;width:32px;height:32px;font-size:1.2em;cursor:pointer;">&times;</button>
                <form id="walkin-booking-form">
                    <h3 style="margin-bottom:18px; color:#008080;">Walk-in Booking</h3>
                            <div style="margin-bottom:12px;">
                                <label for="walkin-user-id" style="font-weight:bold;">User ID:</label><br>
                                <input type="text" id="walkin-user-id" name="user_id" required style="width:100%;padding:7px 10px;border-radius:6px;border:1.5px solid #008080;">
                            </div>
                            <div style="margin-bottom:12px;">
                                <label for="walkin-slot-id" style="font-weight:bold;">Slot ID:</label><br>
                                <input type="text" id="walkin-slot-id" name="slot_id" required style="width:100%;padding:7px 10px;border-radius:6px;border:1.5px solid #008080;">
                            </div>
                            <div style="margin-bottom:12px;">
                                <label for="walkin-date" style="font-weight:bold;">Date:</label><br>
                                <input type="date" id="walkin-date" name="date" required style="width:100%;padding:7px 10px;border-radius:6px;border:1.5px solid #008080;">
                            </div>
                            <div style="margin-bottom:18px; display:flex; gap:12px;">
                                <div style="flex:1;">
                                    <label for="walkin-start-time" style="font-weight:bold;">Start Time:</label><br>
                                    <input type="time" id="walkin-start-time" name="start_time" required style="width:100%;padding:7px 10px;border-radius:6px;border:1.5px solid #008080;">
                                </div>
                                <div style="flex:1;">
                                    <label for="walkin-end-time" style="font-weight:bold;">End Time:</label><br>
                                    <input type="time" id="walkin-end-time" name="end_time" required style="width:100%;padding:7px 10px;border-radius:6px;border:1.5px solid #008080;">
                                </div>
                            </div>
                            <button type="submit" style="padding:9px 22px;background:#008080;color:#fff;border:none;border-radius:6px;font-size:1.05em;">Reserve</button>
                        </form>
                    </div>
                </div>
        </div>
        <!--end of booking management section-->

        <!-- Booking View Modal -->
        <div id="booking-view-modal" style="display:none;position:fixed;top:0;left:0;width:100vw;height:100vh;background:rgba(0,0,0,0.25);align-items:center;justify-content:center;z-index:9999;">
            <div style="background:#fff;padding:32px 38px;border-radius:16px;box-shadow:0 4px 24px #00808033;min-width:320px;max-width:90vw;position:relative;">
                <button id="close-booking-modal" style="position:absolute;top:10px;right:10px;background:#d32f2f;color:#fff;border:none;border-radius:50%;width:32px;height:32px;font-size:1.2em;cursor:pointer;">&times;</button>
                <div id="booking-modal-content"></div>
            </div>
        </div>


        <!--report section-->
        <div id="section-reports" class="dashboard-section" style="display:none;">
            <div class="dashboard-header" style="font-weight:bold; font-size:1.5em; letter-spacing:1.5px;">Reports</div>
            <div style="margin-bottom: 24px; color: #555;">Summary and analytics for parking operations.</div>
            <div style="display: flex; flex-wrap: wrap; gap: 32px;">
                <div class="report-card" style="background:#fffde7; border-radius:10px; box-shadow:0 2px 12px #ff980033; border:2.5px solid #ff9800; padding:24px; min-width:260px; flex:1;">
                    <h3 style="color:#ff9800; margin-top:0;">Parking Slot Summary</h3>
                    <ul style="padding-left:18px; color:#333; list-style:none;">
                        <li><b>Total Slots:</b> <span id="report-total-slots">...</span></li>
                        <li><b>Available Slots:</b> <span id="report-available-slots">...</span></li>
                        <li><b>Occupied Slots:</b> <span id="report-occupied-slots">...</span></li>
                        <li><b>Reserved Slots:</b> <span id="report-reserved-slots">...</span></li>
                    </ul>
                </div>
                <div class="report-card" style="background:#fffde7; border-radius:10px; box-shadow:0 2px 12px #ff980033; border:2.5px solid #ff9800; padding:24px; min-width:260px; flex:1;">
                    <h3 style="color:#ff9800; margin-top:0;">Booking Reports</h3>
                    <ul style="padding-left:18px; color:#333; list-style:none;">
                        <li><b>Daily Bookings:</b> <span id="report-daily-bookings">...</span></li>
                        <li><b>Weekly Bookings:</b> <span id="report-weekly-bookings">...</span></li>
                        <li><b>Monthly Bookings:</b> <span id="report-monthly-bookings">...</span></li>
                        <li><b>Cancelled Bookings:</b> <span id="report-cancelled-bookings">...</span></li>
                    </ul>
                </div>
                <div class="report-card" style="background:#fffde7; border-radius:10px; box-shadow:0 2px 12px #ff980033; border:2.5px solid #ff9800; padding:24px; min-width:260px; flex:1;">
                    <h3 style="color:#ff9800; margin-top:0;">User Statistics</h3>
                    <ul style="padding-left:18px; color:#333; list-style:none;">
                        <li><b>Total Registered Users:</b> <span id="report-total-users">...</span></li>
                        <li><b>Active Users (last 7 days):</b> <span id="report-active-users">...</span></li>
                        <li><b>New Registrations (last 7 days):</b> <span id="report-new-users">...</span></li>
                    </ul>
                </div>
                <div class="report-card" style="background:#fffde7; border-radius:10px; box-shadow:0 2px 12px #ff980033; border:2.5px solid #ff9800; padding:24px; min-width:260px; flex:1;">
                    <h3 style="color:#ff9800; margin-top:0;">Parking Usage Report</h3>
                    <ul style="padding-left:18px; color:#333; list-style:none;">
                        <li><b>Total Usage Today:</b> <span id="report-usage-today">...</span></li>
                        <li><b>Total Parking Hours Used:</b> <span id="report-total-hours">...</span></li>
                        <li><b>Total Bookings:</b> <span id="report-total-bookings">...</span></li>
                        <li><b>Slot Utilization %:</b> <span id="report-utilization">...</span></li>
                        <li><b>Average Stay Duration:</b> <span id="report-avg-stay">...</span></li>
                    </ul>
                </div>
            </div>
            <!-- Graph containers -->
            <div style="display:flex; flex-wrap:wrap; gap:32px; margin-top:32px; justify-content:center;">
                <div style="background:#fff; border-radius:12px; box-shadow:0 2px 12px #00808022; padding:24px; min-width:320px; max-width:420px; flex:1;">
                    <h4 style="color:#008080; margin-top:0; margin-bottom:12px;">Bookings Overview</h4>
                    <canvas id="report-bookings-chart" style="width:100%;max-width:350px;min-height:180px;"></canvas>
                </div>
                <div style="background:#fff; border-radius:12px; box-shadow:0 2px 12px #00808022; padding:24px; min-width:320px; max-width:420px; flex:1;">
                    <h4 style="color:#008080; margin-top:0; margin-bottom:12px;">Parking Usage</h4>
                    <canvas id="report-usage-chart" style="width:100%;max-width:350px;min-height:180px;"></canvas>
                </div>
                <div style="background:#fff; border-radius:12px; box-shadow:0 2px 12px #00808022; padding:24px; min-width:320px; max-width:420px; flex:1;">
                    <h4 style="color:#008080; margin-top:0; margin-bottom:12px;">Utilization</h4>
                    <canvas id="report-utilization-chart" style="width:100%;max-width:350px;min-height:180px;"></canvas>
                </div>
            </div>
            <div style="margin-top:32px; color:#888; font-size:0.98em;">Select a report above to view details.</div>
        </div>
        <!--end of report section-->

        <!--notification section-->
        <div id="section-notifications" class="dashboard-section" style="display:none;">
            <div class="dashboard-header" style="font-weight:bold; font-size:1.25em; text-align:left;">Notifications</div>
            <div id="notifications-container" style="margin-top:24px;"></div>
        </div>
        <!--end of notification section-->

        <!--settings section-->
        <div id="section-settings" class="dashboard-section" style="display:none;">
            <div class="dashboard-header" style="font-weight:bold; font-size:1.5em; letter-spacing:1.5px;">Settings</div>
            <div style="margin-bottom:24px; color:#555;">Manage your account and system preferences.</div>
            <div style="display:flex; gap:24px; flex-wrap:wrap;">
                <div style="min-width:220px;">
                    <div id="settings-tabs" style="display:flex; flex-direction:column; gap:8px;">
                        <button class="settings-tab-btn active" data-tab="password" style="padding:10px 18px; border:none; border-radius:6px; background:#008080; color:#fff; font-weight:600; cursor:pointer;">Change Password</button>
                        <button class="settings-tab-btn" data-tab="system" style="padding:10px 18px; border:none; border-radius:6px; background:#e0e0e0; color:#222; font-weight:600; cursor:pointer;">System Settings</button>
                        <button class="settings-tab-btn" data-tab="theme" style="padding:10px 18px; border:none; border-radius:6px; background:#e0e0e0; color:#222; font-weight:600; cursor:pointer;">Theme</button>
                    </div>
                </div>
                <div id="settings-content" style="flex:1; min-width:260px; max-width:500px; background:#fffde7; border-radius:12px; box-shadow:0 2px 12px #00808022; padding:28px 32px; border:2.5px solid #ff9800;">
                    <!-- Change Password Tab -->
                    <div class="settings-tab-content" id="settings-tab-password" style="display:block;">
                        <h3 style="color:#008080; margin-top:0;">Change Password</h3>
                        <div id="change-password-success-modal" style="display:none;position:fixed;top:0;left:0;width:100vw;height:100vh;background:rgba(0,0,0,0.25);align-items:center;justify-content:center;z-index:10000;">
                            <div style="background:#fff;padding:32px 38px;border-radius:16px;box-shadow:0 4px 24px #43a04733;min-width:320px;max-width:90vw;position:relative;text-align:center;">
                                <div style="font-size:3em;color:#43a047;margin-bottom:12px;">&#10004;</div>
                                <div style="font-size:1.25em;font-weight:600;color:#43a047;margin-bottom:18px;">Password changed successfully!</div>
                                <button id="close-change-password-success-modal" style="padding:10px 32px;background:#43a047;color:#fff;border:none;border-radius:6px;font-size:1.05em;cursor:pointer;">OK</button>
                            </div>
                        </div>
                        <form id="change-password-form">
                            <label>Username:<br><input type="text" name="username" id="change-password-username" readonly value="<?php echo isset($_SESSION['username']) ? htmlspecialchars($_SESSION['username']) : (isset($_SESSION['admin_username']) ? htmlspecialchars($_SESSION['admin_username']) : ''); ?>" style="width:100%;padding:8px;margin-bottom:12px;border-radius:6px;border:1.5px solid #008080;background:#f5f5f5;"></label><br>
                            <label>User ID:<br><input type="text" name="admin_user_id" id="change-password-userid" readonly value="<?php echo isset($_SESSION['admin_user_id']) ? htmlspecialchars($_SESSION['admin_user_id']) : (isset($_SESSION['user_id']) ? htmlspecialchars($_SESSION['user_id']) : ''); ?>" style="width:100%;padding:8px;margin-bottom:12px;border-radius:6px;border:1.5px solid #008080;background:#f5f5f5;"></label><br>
                            <label>Current Password:<br><input type="password" name="current_password" required style="width:100%;padding:8px;margin-bottom:12px;border-radius:6px;border:1.5px solid #008080;"></label><br>
                            <label>New Password:<br><input type="password" name="new_password" required style="width:100%;padding:8px;margin-bottom:12px;border-radius:6px;border:1.5px solid #008080;"></label><br>
                            <label>Confirm New Password:<br><input type="password" name="confirm_password" required style="width:100%;padding:8px;margin-bottom:18px;border-radius:6px;border:1.5px solid #008080;"></label><br>
                            <button type="submit" style="padding:10px 28px;background:#008080;color:#fff;border:none;border-radius:6px;font-size:1em;font-weight:600;">Update Password</button>
                        </form>
                        <div id="change-password-msg" style="margin-top:12px;font-size:1em;"></div>
                    </div>
                    <!-- System Settings Tab -->
                    <div class="settings-tab-content" id="settings-tab-system" style="display:none;">
                        <h3 style="color:#008080; margin-top:0;">System Settings</h3>
                        <div id="current-operating-hours" style="margin-bottom:10px; color:#008080; font-weight:600;"></div>
                        <form id="system-settings-form">
                            <label>Date:<br>
                                <input type="date" name="operating_date" id="operating_date" style="padding:8px;border-radius:6px;border:1.5px solid #008080;margin-bottom:12px;">
                            </label><br>
                            <label>Operating Hours:<br>
                                <input type="time" name="open_time" id="open_time" style="padding:8px;border-radius:6px;border:1.5px solid #008080;"> to 
                                <input type="time" name="close_time" id="close_time" style="padding:8px;border-radius:6px;border:1.5px solid #008080;">
                            </label><br><br>
                            <button type="submit" style="padding:10px 28px;background:#008080;color:#fff;border:none;border-radius:6px;font-size:1em;font-weight:600;">Update Settings</button>
                        </form>
                        <div id="system-settings-msg" style="margin-top:12px;font-size:1em;"></div>
                        <div id="system-settings-modal" style="display:none;"></div>
                    </div>
                    <!-- Theme Tab -->
                    <div class="settings-tab-content" id="settings-tab-theme" style="display:none;">
                        <h3 style="color:#008080; margin-top:0;">Theme</h3>
                        <label><input type="radio" name="theme" value="light" checked> Light Mode</label><br>
                        <label><input type="radio" name="theme" value="dark"> Dark Mode</label><br><br>
                        <button id="apply-theme-btn" style="padding:10px 28px;background:#008080;color:#fff;border:none;border-radius:6px;font-size:1em;font-weight:600;">Apply Theme</button>
                        <div id="theme-settings-msg" style="margin-top:12px;font-size:1em;"></div>
                    </div>
                </div>
            </div>
        </div>
        <!--end of settings section-->

        <!--logs/audit section-->
        <div id="section-logs" class="dashboard-section" style="display:none;">
            <h2 style="color:#008080; margin-top:0;">Logs / Audit Trail</h2>
            <div style="margin-bottom:18px;">
                <input type="text" id="log-search" placeholder="Search logs..." style="padding:8px 16px; border-radius:6px; border:1px solid #ccc; width:260px; font-size:1em;">
                <select id="log-action-filter" style="padding:8px 12px; border-radius:6px; border:1px solid #ccc; font-size:1em; margin-left:12px;">
                    <option value="">All Actions</option>
                    <option value="add">Add Slot</option>
                    <option value="remove">Remove Slot</option>
                    <option value="reserve">Reserve</option>
                    <option value="cancel">Cancel Reservation</option>
                    <option value="update_hours">Update Hours</option>
                </select>
            </div>
            <div style="overflow-x:auto;">
                <table id="logs-table" style="width:100%; border-collapse:collapse; background:#fff; box-shadow:0 2px 12px #00808022;">
                    <thead>
                        <tr style="background:#008080; color:#fff;">
                            <th style="padding:10px 16px;">Date/Time</th>
                            <th style="padding:10px 16px;">Admin</th>
                            <th style="padding:10px 16px;">Action</th>
                            <th style="padding:10px 16px;">Details</th>
                        </tr>
                    </thead>
                    <tbody id="logs-table-body">
                        <tr><td colspan="4" style="text-align:center; padding:24px; color:#888;">Loading logs...</td></tr>
                    </tbody>
                </table>
            </div>
        </div>
        <!--end of logs/audit section-->
        
            <!--chatbot/support section-->
            <div id="section-chatbot" class="dashboard-section" style="display:none;">
                <div class="dashboard-header" style="font-size:1.5em;font-weight:bold;margin-bottom:18px;">Chat Support</div>
                <div style="display:flex;gap:24px;min-height:480px;">
                    <!-- User List -->
                    <div id="chat-user-list" style="width:260px;background:#f5f5f5;border-radius:10px;padding:18px 0;box-shadow:0 2px 8px #00808022;overflow-y:auto;max-height:520px;">
                        <div style="font-weight:bold;font-size:1.1em;color:#008080;text-align:center;margin-bottom:12px;">Users</div>
                        <div id="chat-users-container">
                            <!-- User items will be loaded here -->
                        </div>
                    </div>
                    <!-- Chatbox -->
                    <div id="chatbox-panel" style="flex:1;min-width:320px;max-width:700px;background:#fff;border-radius:10px;box-shadow:0 2px 8px #00808022;padding:0 0 0 0;display:flex;flex-direction:column;">
                        <div id="chatbox-header" style="padding:18px 24px;border-bottom:1px solid #eee;font-weight:bold;font-size:1.1em;color:#008080;display:none;align-items:center;gap:12px;">
                            <span id="chatbox-user-info"></span>
                            <button id="takeover-btn" style="margin-left:auto;padding:6px 16px;background:#d32f2f;color:#fff;border:none;border-radius:6px;font-weight:600;cursor:pointer;display:inline-block;">Take Over</button>
                            <button id="ai-takeover-btn" style="margin-left:8px;padding:6px 16px;background:#388e3c;color:#fff;border:2px solid #000;border-radius:6px;font-weight:600;cursor:pointer;z-index:99999;pointer-events:auto;position:relative;display:inline-block;">AI Takeover</button>
                        </div>
                        <div id="chatbox-messages" style="height:300px;max-height:300px;min-height:120px;padding:18px 24px;overflow-y:auto;display:none;background:#f9f9f9;border:1px solid #e0e0e0;border-radius:8px;"></div>
                        <div id="chatbox-input-panel" style="padding:16px 24px;border-top:1px solid #eee;display:none;">
                            <form id="chatbox-admin-form" style="display:flex;gap:12px;align-items:center;">
                                <input type="text" id="chatbox-admin-input" placeholder="Type your reply..." style="flex:1;padding:10px 14px;border-radius:6px;border:1.5px solid #ccc;font-size:1em;" autocomplete="off" />
                                <button type="submit" style="padding:10px 22px;background:#008080;color:#fff;border:none;border-radius:6px;font-weight:600;cursor:pointer;">Send</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <!--end of chatbot/support section-->
<script>
function showChatbotSection() {
    // Hide all dashboard sections
    document.querySelectorAll('.dashboard-section').forEach(sec => sec.style.display = 'none');
    // Show chatbot/support section
    document.getElementById('section-chatbot').style.display = 'block';
}
</script>
<script>
let chatUsers = [];
let selectedUser = null;

function renderChatUserList() {
    // Fetch users and unread counts in parallel
    Promise.all([
        fetch('php/fetch_chat_users.php').then(res => res.json()),
        fetch('php/fetch_unread_counts.php').then(res => res.json())
    ]).then(([usersData, unreadData]) => {
        chatUsers = usersData.users || [];
        const unreadCounts = unreadData.unread || {};
        window.chatUnreadCounts = unreadCounts; // for compatibility with other code
        const container = document.getElementById('chat-users-container');
        container.innerHTML = '';
        if (chatUsers.length === 0) {
            container.innerHTML = '<div style="color:#888;text-align:center;margin-top:40px;">No users yet.</div>';
            return;
        }
        chatUsers.forEach(user => {
            const div = document.createElement('div');
            div.className = 'chat-user-item';
            if (window.selectedUser && window.selectedUser.user_id === user.user_id) {
                div.classList.add('active');
            }
            div.onclick = () => selectChatUser(user);
            // User label
            const label = document.createElement('span');
            label.textContent = `User ID: ${user.user_id} | ${user.name}`;
            div.appendChild(label);
            // Badge
            const unread = unreadCounts[user.user_id] || 0;
            if (unread > 0) {
                const badge = document.createElement('span');
                badge.className = 'chat-user-badge';
                badge.textContent = unread;
                div.appendChild(badge);
            }
            container.appendChild(div);
        });
        // Load badge CSS
        const badgeCssHref = 'style.css/chat-badge.css';
        if (!document.querySelector(`link[href="${badgeCssHref}"]`)) {
            const link = document.createElement('link');
            link.rel = 'stylesheet';
            link.href = badgeCssHref;
            document.head.appendChild(link);
        }
    });
}

function selectChatUser(user) {
    selectedUser = user;
    document.getElementById('chatbox-header').style.display = 'flex';
    document.getElementById('chatbox-messages').style.display = 'block';
    document.getElementById('chatbox-input-panel').style.display = 'block';
    document.getElementById('chatbox-user-info').textContent = `User ID: ${user.user_id} | ${user.name}`;
    loadChatHistory(user.user_id);
    refreshAIStatus(user.user_id);

    // Reset unread badge for this user only (frontend only)
    if (!window.chatUnreadCounts) window.chatUnreadCounts = {};
    if (window.chatUnreadCounts[user.user_id] && window.chatUnreadCounts[user.user_id] > 0) {
        window.chatUnreadCounts[user.user_id] = 0;
        renderChatUserList();
    }

    // Start auto-refresh for chat history
    if (window.adminChatRefreshInterval) clearInterval(window.adminChatRefreshInterval);
    window.adminChatRefreshInterval = setInterval(function() {
        if (selectedUser) loadChatHistory(selectedUser.user_id);
    }, 3000);
}

function refreshAIStatus(user_id) {
    fetch('php/chat_ai_status.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: `user_id=${encodeURIComponent(user_id)}`
    })
    .then(res => res.json())
    .then(data => {
        const isAIActive = data.is_ai_active === 1;
        document.getElementById('takeover-btn').style.display = isAIActive ? 'inline-block' : 'none';
        document.getElementById('ai-takeover-btn').style.display = isAIActive ? 'none' : 'inline-block';
        // Show status in chat header
        let statusText = isAIActive ? '(AI is active)' : '(Admin takeover)';
        document.getElementById('chatbox-user-info').textContent += ` ${statusText}`;
        // Debug: log status to console
        console.log('AI status for user', user_id, ':', isAIActive ? 'AI active' : 'Admin takeover', data);
    });
    // Stop auto-refresh if no user is selected
    if (!selectedUser && window.adminChatRefreshInterval) {
        clearInterval(window.adminChatRefreshInterval);
        window.adminChatRefreshInterval = null;
    }
}
// Take Over button handler
// Robust event delegation for takeover buttons
document.addEventListener('click', function(e) {
    if (e.target && e.target.id === 'takeover-btn') {
        if (!selectedUser) return;
        fetch('php/chat_ai_status.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: `action=set&user_id=${encodeURIComponent(selectedUser.user_id)}&is_ai_active=0`
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                refreshAIStatus(selectedUser.user_id);
            }
        });
    }
    if (e.target && e.target.id === 'ai-takeover-btn') {
        // alert removed: AI Takeover button clicked! selectedUser=' + (selectedUser ? JSON.stringify(selectedUser) : 'null')
        if (!selectedUser) return;
        fetch('php/chat_ai_status.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: `action=set&user_id=${encodeURIComponent(selectedUser.user_id)}&is_ai_active=1`
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                refreshAIStatus(selectedUser.user_id);
            }
        });
    }
});

function loadChatHistory(user_id) {
    const messagesDiv = document.getElementById('chatbox-messages');
    messagesDiv.innerHTML = '<div style="color:#888;text-align:center;margin-top:40px;">Loading...</div>';
    fetch('php/fetch_chat_history.php?user_id=' + encodeURIComponent(user_id))
        .then(res => res.json())
        .then(data => {
            const messages = data.messages || [];
            if (messages.length === 0) {
                messagesDiv.innerHTML = '<div style="color:#888;text-align:center;margin-top:40px;">No chat history yet.</div>';
                return;
            }
            messagesDiv.innerHTML = '';
            messages.forEach(msg => {
                const msgDiv = document.createElement('div');
                msgDiv.style.margin = '10px 0';
                msgDiv.style.display = 'flex';
                msgDiv.style.flexDirection = 'column';
                if (msg.sender === 'user') {
                    msgDiv.innerHTML = `<span style='color:#1976d2;font-weight:600;'>User:</span><span style='background:#e3f2fd;padding:8px 14px;border-radius:8px;max-width:80%;display:inline-block;'>${msg.message}</span><span style='font-size:0.8em;color:#888;'>${msg.created_at}</span>`;
                } else if (msg.sender === 'ai') {
                    msgDiv.innerHTML = `<span style='color:#388e3c;font-weight:600;'>AI:</span><span style='background:#c8e6c9;padding:8px 14px;border-radius:8px;max-width:80%;display:inline-block;'>${msg.message}</span><span style='font-size:0.8em;color:#888;'>${msg.created_at}</span>`;
                } else if (msg.sender === 'admin') {
                    msgDiv.innerHTML = `<span style='color:#d32f2f;font-weight:600;'>Admin:</span><span style='background:#ffe0b2;padding:8px 14px;border-radius:8px;max-width:80%;display:inline-block;'>${msg.message}</span><span style='font-size:0.8em;color:#888;'>${msg.created_at}</span>`;
                }
                messagesDiv.appendChild(msgDiv);
            });
            messagesDiv.scrollTop = messagesDiv.scrollHeight;
        });
}

document.getElementById('chatbox-admin-form').addEventListener('submit', function(e) {
    e.preventDefault();
    const input = document.getElementById('chatbox-admin-input');
    const msg = input.value.trim();
    if (!msg || !selectedUser) return;
    fetch('php/save_admin_reply.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: `user_id=${encodeURIComponent(selectedUser.user_id)}&message=${encodeURIComponent(msg)}`
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            input.value = '';
            loadChatHistory(selectedUser.user_id);
        } else {
            alert('Failed to send message: ' + (data.error || 'Unknown error'));
        }
    });
});

// Initial render
document.addEventListener('DOMContentLoaded', renderChatUserList);
</script>

                        <script>
                        // Custom modal for success
                        function showSettingsSuccessModal(message) {
                            const modal = document.getElementById('system-settings-modal');
                            modal.innerHTML = `
                                <div style="position:fixed;top:0;left:0;width:100vw;height:100vh;background:rgba(0,0,0,0.25);z-index:99999;display:flex;align-items:center;justify-content:center;">
                                    <div style="background:#fff;padding:32px 38px;border-radius:16px;box-shadow:0 4px 24px #00808033;text-align:center;min-width:320px;max-width:90vw;">
                                        <div style='font-size:1.2em;color:#008080;font-weight:bold;margin-bottom:18px;'>` + message + `</div>
                                        <button id='close-settings-modal-btn' style='padding:10px 32px;background:#008080;color:#fff;border:none;border-radius:8px;font-size:1.1em;cursor:pointer;margin-top:18px;'>OK</button>
                                    </div>
                                </div>
                            `;
                            modal.style.display = 'block';
                            document.getElementById('close-settings-modal-btn').onclick = function() {
                                modal.style.display = 'none';
                            };
                        }
// Show custom modal for password change success
function showChangePasswordSuccessModal() {
    var modal = document.getElementById('change-password-success-modal');
    if (modal) {
        modal.style.display = 'flex';
        var btn = document.getElementById('close-change-password-success-modal');
        if (btn) {
            btn.onclick = function() {
                modal.style.display = 'none';
            };
        }
    }
}
// Stat card updater for dashboard
function loadDashboardStats() {
    fetch('php/dashboard_data.php')
        .then(res => res.json())
        .then(data => {
            try {
                document.querySelector('#stat-total .stat-value').textContent = data.total ?? '0';
                document.querySelector('#stat-available .stat-value').textContent = data.available ?? '0';
                document.querySelector('#stat-occupied .stat-value').textContent = data.occupied ?? '0';
                document.querySelector('#stat-reserved .stat-value').textContent = data.reserved ?? '0';
                document.querySelector('#stat-daily .stat-value').textContent = data.daily_usage ?? '0';
                document.querySelector('#stat-cancelled .stat-value').textContent = data.cancelled ?? '0';
                // Weekly/Monthly Usage: Only show numbers if admin, else '-'
                <?php if ($role === 'admin'): ?>
                document.getElementById('stat-weekly-value').textContent = data.weekly_usage ?? '0';
                document.getElementById('stat-monthly-value').textContent = data.monthly_usage ?? '0';
                <?php else: ?>
                document.getElementById('stat-weekly-value').textContent = '-';
                document.getElementById('stat-monthly-value').textContent = '-';
                <?php endif; ?>
            } catch (err) {
                // fallback: set all stat values to '-'
                document.querySelectorAll('.stat-value').forEach(el => el.textContent = '-');
            }
        })
        .catch(() => {
            document.querySelectorAll('.stat-value').forEach(el => el.textContent = '-');
        });
}
// Individual stat card loaders
function loadOccupiedStat() {
    fetch('php/dashboard_data.php')
        .then(res => res.json())
        .then(data => {
            document.querySelector('#stat-occupied .stat-value').textContent = data.occupied ?? '0';
        })
        .catch(() => {
            document.querySelector('#stat-occupied .stat-value').textContent = '-';
        });
}

function loadReservedStat() {
    fetch('php/dashboard_data.php')
        .then(res => res.json())
        .then(data => {
            document.querySelector('#stat-reserved .stat-value').textContent = data.reserved ?? '0';
        })
        .catch(() => {
            document.querySelector('#stat-reserved .stat-value').textContent = '-';
        });
}

function loadDailyUsageStat() {
    fetch('php/dashboard_data.php')
        .then(res => res.json())
        .then(data => {
            document.querySelector('#stat-daily .stat-value').textContent = data.daily_usage ?? '0';
        })
        .catch(() => {
            document.querySelector('#stat-daily .stat-value').textContent = '-';
        });
}

function loadWeeklyUsageStat() {
    fetch('php/dashboard_data.php')
        .then(res => res.json())
        .then(data => {
            document.querySelector('#stat-weekly .stat-value').textContent = data.weekly_usage ?? '0';
        })
        .catch(() => {
            document.querySelector('#stat-weekly .stat-value').textContent = '-';
        });
}

function loadMonthlyUsageStat() {
    fetch('php/dashboard_data.php')
        .then(res => res.json())
        .then(data => {
            document.querySelector('#stat-monthly .stat-value').textContent = data.monthly_usage ?? '0';
        })
        .catch(() => {
            document.querySelector('#stat-monthly .stat-value').textContent = '-';
        });
}

function loadCancelledStat() {
    // Update statcard value
    fetch('php/dashboard_data.php')
        .then(res => res.json())
        .then(data => {
            document.querySelector('#stat-cancelled .stat-value').textContent = data.cancelled ?? '0';
        })
        .catch(() => {
            document.querySelector('#stat-cancelled .stat-value').textContent = '-';
        });

    // Fetch and render cancelled reservations table
    fetch('php/fetch_cancelled.php')
        .then(res => res.json())
        .then(list => {
            let html = '';
            if (Array.isArray(list) && list.length > 0) {
                html += `<table style='width:100%;border-collapse:collapse;text-align:center;'>`;
                html += `<tr style='background:#ffe0e0;font-weight:bold;'>`;
                html += `<th style='padding:8px;'>User ID</th>`;
                html += `<th style='padding:8px;'>Slot #</th>`;
                html += `<th style='padding:8px;'>Date</th>`;
                html += `<th style='padding:8px;'>Start</th>`;
                html += `<th style='padding:8px;'>End</th>`;
                html += `<th style='padding:8px;'>Status</th>`;
                html += `</tr>`;
                list.forEach(row => {
                    html += `<tr style='border-bottom:1px solid #ffd6d6;'>`;
                    html += `<td style='padding:8px;'>${row.user_id}</td>`;
                    html += `<td style='padding:8px;'>${row.slot_number}</td>`;
                    html += `<td style='padding:8px;'>${row.date}</td>`;
                    html += `<td style='padding:8px;'>${row.start_time}</td>`;
                    html += `<td style='padding:8px;'>${row.end_time}</td>`;
                    html += `<td style='padding:8px;color:#d32f2f;font-weight:bold;'>${row.status}</td>`;
                    html += `</tr>`;
                });
                html += `</table>`;
            } else {
                html = `<div style='text-align:center; color:#888; font-size:1.1em;'>No cancelled reservations found.</div>`;
            }
            document.getElementById('cancelled-table-content').innerHTML = html;
        })
        .catch(() => {
            document.getElementById('cancelled-table-content').innerHTML = `<div style='text-align:center; color:#888; font-size:1.1em;'>Failed to load cancelled reservations.</div>`;
        });
}
// Settings Tab Switching Logic
function showCurrentOperatingHours(dateStr) {
    const dateParam = dateStr ? `?date=${dateStr}` : '';
    fetch('php/get_operating_hours.php' + dateParam)
        .then(res => res.json())
        .then(data => {
            // Display current hours above the form
            var display = document.getElementById('current-operating-hours');
            if (display) {
                var start = data.operating_start ? data.operating_start.substring(0,5) : '--:--';
                var end = data.operating_end ? data.operating_end.substring(0,5) : '--:--';
                display.textContent = `Operating Hours for Selected Date: ${start} to ${end}`;
            }
            // Set form values to current hours
            var openInput = document.getElementById('open_time');
            var closeInput = document.getElementById('close_time');
            if (openInput && data.operating_start) openInput.value = data.operating_start.substring(0,5);
            if (closeInput && data.operating_end) closeInput.value = data.operating_end.substring(0,5);
        });
}

document.addEventListener('DOMContentLoaded', function() {
    // THEME SWITCHER
    function applyTheme(theme) {
        if (theme === 'dark') {
            document.body.style.background = '#23272f';
            document.body.style.color = '#f4f6fa';
            document.querySelectorAll('.main-content, .settings-tab-content').forEach(e => {
                e.style.background = '#23272f';
                e.style.color = '#f4f6fa';
            });
            document.querySelectorAll('.sidebar').forEach(e => {
                e.style.background = '#111b22';
                e.style.color = '#fff';
            });
            // Set all table text and card text to white, and backgrounds to dark
            document.querySelectorAll('table, th, td, tr').forEach(e => {
                e.style.color = '#fff';
                e.style.background = 'transparent';
            });
            document.querySelectorAll('.user-card, .card, .settings-tab-content').forEach(e => {
                e.style.background = '#23272f';
                e.style.color = '#fff';
            });
            document.querySelectorAll('input, select, textarea').forEach(e => {
                e.style.background = '#222';
                e.style.color = '#fff';
                e.style.borderColor = '#555';
            });
            document.querySelectorAll('label').forEach(e => {
                e.style.color = '#fff';
            });
        } else {
            document.body.style.background = '#f4f6fa';
            document.body.style.color = '#222';
            document.querySelectorAll('.main-content, .settings-tab-content').forEach(e => {
                e.style.background = '#fffbe8';
                e.style.color = '#222';
            });
            document.querySelectorAll('.sidebar').forEach(e => {
                e.style.background = '#008080';
                e.style.color = '#fff';
            });
            // Revert table and card text/backgrounds to default
            document.querySelectorAll('table, th, td, tr').forEach(e => {
                e.style.color = '';
                e.style.background = '';
            });
            document.querySelectorAll('.user-card, .card, .settings-tab-content').forEach(e => {
                e.style.background = '';
                e.style.color = '';
            });
            document.querySelectorAll('input, select, textarea').forEach(e => {
                e.style.background = '';
                e.style.color = '';
                e.style.borderColor = '';
            });
            document.querySelectorAll('label').forEach(e => {
                e.style.color = '';
            });
        }
    }
    // Load theme from localStorage
    const savedTheme = localStorage.getItem('dashboard_theme');
    if (savedTheme) {
        const radio = document.querySelector(`input[name='theme'][value='${savedTheme}']`);
        if (radio) radio.checked = true;
        applyTheme(savedTheme);
    }
    // Theme button event
    const themeBtn = document.getElementById('apply-theme-btn');
    if (themeBtn) {
        themeBtn.onclick = function(e) {
            e.preventDefault();
            const selected = document.querySelector('input[name="theme"]:checked').value;
            localStorage.setItem('dashboard_theme', selected);
            applyTheme(selected);
            const msg = document.getElementById('theme-settings-msg');
            if (msg) {
                msg.style.color = '#43a047';
                msg.textContent = 'Theme applied!';
            }
        };
    }
    // System Settings Modal
    var systemSettingsForm = document.getElementById('system-settings-form');
    if (systemSettingsForm) {
        // Load current hours for today on page load
        var dateInput = document.getElementById('operating_date');
        var today = new Date().toISOString().slice(0,10);
        if (dateInput) {
            dateInput.value = today;
            showCurrentOperatingHours(today);
            dateInput.addEventListener('change', function() {
                showCurrentOperatingHours(this.value);
            });
        } else {
            showCurrentOperatingHours();
        }
        systemSettingsForm.onsubmit = function(e) {
            e.preventDefault();
            var operating_date = document.getElementById('operating_date');
            var open_time = document.getElementById('open_time');
            var close_time = document.getElementById('close_time');
            if (!operating_date || !open_time || !close_time) return;
            const fd = new FormData();
            fd.append('operating_date', operating_date.value);
            fd.append('operating_start', open_time.value);
            fd.append('operating_end', close_time.value);
            fetch('php/save_system_settings.php', {
                method: 'POST',
                body: fd
            })
            .then(res => res.json())
            .then(data => {
                var msg = document.getElementById('system-settings-msg');
                if(data.success) {
                    showSettingsSuccessModal('Operating hours updated successfully!');
                    showCurrentOperatingHours(operating_date.value);
                } else if (msg) {
                    msg.style.color = 'red';
                    msg.textContent = data.message || 'Failed to save settings.';
                }
            })
            .catch(() => {
                var msg = document.getElementById('system-settings-msg');
                if (msg) {
                    msg.style.color = 'red';
                    msg.textContent = 'Failed to save settings.';
                }
            });
        };
    }

    // Change Password Success Modal
    var changePasswordForm = document.getElementById('change-password-form');
    if (changePasswordForm) {
        changePasswordForm.onsubmit = function(e) {
            e.preventDefault();
            var formData = new FormData(this);
            fetch('php/change_admin_password.php', {
                method: 'POST',
                body: formData
            })
            .then(res => res.json())
            .then(function(data) {
                var msg = document.getElementById('change-password-msg');
                if (data.success) {
                    msg.style.color = '#43a047';
                    msg.textContent = 'Password changed successfully!';
                    showChangePasswordSuccessModal();
                    changePasswordForm.reset();
                } else {
                    msg.style.color = 'red';
                    msg.textContent = data.message || 'Failed to change password.';
                }
            })
            .catch(function() {
                var msg = document.getElementById('change-password-msg');
                msg.style.color = 'red';
                msg.textContent = 'Failed to change password.';
            });
        };
    }
    // Settings tab switching
    var tabBtns = document.querySelectorAll('.settings-tab-btn');
    var tabContents = document.querySelectorAll('.settings-tab-content');
    if (tabBtns.length && tabContents.length) {
        tabBtns.forEach(function(btn) {
            btn.addEventListener('click', function() {
                tabBtns.forEach(function(b) { b.classList.remove('active'); b.style.background = '#e0e0e0'; b.style.color = '#222'; });
                this.classList.add('active'); this.style.background = '#008080'; this.style.color = '#fff';
                tabContents.forEach(function(tc) { tc.style.display = 'none'; });
                var tab = document.getElementById('settings-tab-' + this.dataset.tab);
                if (tab) tab.style.display = 'block';
            });
        });
    }
    // Topbar settings icon click
    var topbarSettings = document.getElementById('topbar-settings');
    if (topbarSettings) {
        topbarSettings.onclick = function() {
            document.querySelectorAll('.dashboard-section').forEach(function(sec) { sec.style.display = 'none'; });
            var settingsSection = document.getElementById('section-settings');
            if (settingsSection) settingsSection.style.display = 'block';
        };
    }
    // Tanggalin ang sidebar JS event handler, hayaan ang HTML onclick na lang ang mag-switch ng section
    // Logout link
    var logoutLink = document.getElementById('logout-link');
    if (logoutLink) {
        logoutLink.addEventListener('click', function(e) {
            e.preventDefault();
            // Create custom modal
            if (document.getElementById('logoutModal')) return;
            var modal = document.createElement('div');
            modal.id = 'logoutModal';
            modal.innerHTML = `
                <div style="position:fixed;top:0;left:0;width:100vw;height:100vh;background:rgba(0,0,0,0.25);z-index:99999;display:flex;align-items:center;justify-content:center;">
                    <div style="background:#fff;padding:32px 28px 22px 28px;border-radius:14px;box-shadow:0 4px 24px rgba(0,0,0,0.18);min-width:320px;max-width:90vw;text-align:center;">
                        <div style='font-size:1.15em;font-weight:600;margin-bottom:18px;color:#b71c1c;'>Logout Confirmation</div>
                        <div id='logoutModalMsg' style='margin-bottom:22px;font-size:1.05em;'>Are you sure you want to log out?</div>
                        <div id='logoutSpinner' style='display:none;margin-bottom:18px;'>
                            <div style="margin:0 auto 8px auto;">
                                <span class="logout-spinner" style="display:inline-block;width:36px;height:36px;border:4px solid #e0eaff;border-top:4px solid #008080;border-radius:50%;animation:spin 1s linear infinite;"></span>
                            </div>
                            <span style="color:#002D62;font-weight:bold;">Logging out...</span>
                        </div>
                        <button id='logoutYesBtn' style='background:#b71c1c;color:#fff;border:none;border-radius:6px;padding:10px 28px;font-size:1em;font-weight:600;margin-right:12px;cursor:pointer;'>Yes, Logout</button>
                        <button id='logoutNoBtn' style='background:#e0e0e0;color:#222;border:none;border-radius:6px;padding:10px 22px;font-size:1em;font-weight:600;cursor:pointer;'>Cancel</button>
                    </div>
                </div>
                <style>
                @keyframes spin { 0% { transform: rotate(0deg); } 100% { transform: rotate(360deg); } }
                </style>
            `;
            document.body.appendChild(modal);
            document.getElementById('logoutNoBtn').onclick = function() {
                modal.remove();
            };
            document.getElementById('logoutYesBtn').onclick = function() {
                // Show spinner, hide buttons and message
                document.getElementById('logoutYesBtn').style.display = 'none';
                document.getElementById('logoutNoBtn').style.display = 'none';
                document.getElementById('logoutModalMsg').style.display = 'none';
                document.getElementById('logoutSpinner').style.display = 'block';
                setTimeout(function() {
                    window.location.href = 'admin_login.php';
                }, 5000);
            };
        });
    }
    // Initial stats/data loading
    if (typeof loadDashboardStats === 'function') {
        try {
            loadDashboardStats();
            setInterval(loadDashboardStats, 5000);
        } catch (e) {}
    }
    // Area dropdown for slots
    var areaSelect = document.getElementById('area-select');
    if (areaSelect) {
        loadAreasDropdown();
        areaSelect.addEventListener('change', function() {
            loadSlotsByArea(this.value);
        });
        setTimeout(function() {
            if (areaSelect && areaSelect.options.length > 1) {
                areaSelect.selectedIndex = 1;
                loadSlotsByArea(areaSelect.value);
            }
        }, 500);
    }
});
// NOTIFICATIONS: Show section and load notifications
function showNotificationsSection() {
    document.querySelectorAll('.dashboard-section').forEach(sec => sec.style.display = 'none');
    document.getElementById('section-notifications').style.display = 'block';
    loadNotifications();
}

// Auto-refresh notifications every 2 seconds
setInterval(loadNotifications, 2000);

// Load notifications (e.g., fully booked)
    // Show/hide notification section
    document.getElementById('floating-bell').onclick = function() {
        // Scroll to notification section and highlight
        const notifSection = document.getElementById('notifications-section');
        if (notifSection) {
            notifSection.scrollIntoView({behavior:'smooth', block:'center'});
            notifSection.style.boxShadow = '0 0 0 4px #ff980088';
            setTimeout(()=>{notifSection.style.boxShadow='';}, 1200);
        }
        showNotificationsSection();
    };

    function loadNotifications() {
    Promise.all([
        fetch('php/dashboard_data.php').then(res => res.json()),
        fetch('php/pending_reservations_today.php').then(res => res.json())
    ]).then(([data, pendingList]) => {
        let html = '';
        let hasNotif = false;
        // Fully Booked Message Box
        if (parseInt(data.total) > 0 && parseInt(data.occupied) + parseInt(data.reserved) >= parseInt(data.total)) {
            hasNotif = true;
            html += `<div style="display:flex;align-items:center;gap:18px;background:linear-gradient(90deg,#fffbe7 80%,#fff3cd 100%);border:2.5px solid #ff9800;color:#b26a00;padding:22px 32px;border-radius:16px;font-size:1.15em;font-weight:600;box-shadow:0 4px 18px #ff980033;margin-bottom:18px;max-width:600px;">
                <span style='display:flex;align-items:center;justify-content:center;width:48px;height:48px;background:#ff9800;border-radius:50%;box-shadow:0 2px 8px #ff980055;'><i class='fas fa-exclamation-triangle' style='color:#fff;font-size:2em;'></i></span>
                <span><b>Fully Booked!</b> <br>All parking slots are currently <b>occupied</b> or <b>reserved</b>. Please monitor for slot availability.</span>
            </div>`;
        }
        // Pending Reservation Message Boxes
        if (Array.isArray(pendingList) && pendingList.length > 0) {
            hasNotif = true;
            pendingList.forEach(function(res) {
                // Format time to 12-hour with AM/PM
                function to12hr(t) {
                    const [h, m] = t.split(":");
                    let hour = parseInt(h);
                    const ampm = hour >= 12 ? 'PM' : 'AM';
                    hour = hour % 12;
                    if (hour === 0) hour = 12;
                    return `${hour.toString().padStart(2, '0')}:${m} ${ampm}`;
                }
                let time = `${to12hr(res.start_time)} - ${to12hr(res.end_time)}`;
                let dateStr = new Date().toLocaleDateString('en-US', { month: 'long', day: 'numeric', year: 'numeric' });
                html += `<div style=\"display:flex;align-items:center;gap:16px;background:linear-gradient(90deg,#e3f2fd 80%,#bbdefb 100%);border:2.5px solid #1976d2;color:#0d47a1;padding:18px 28px;border-radius:14px;font-size:1.08em;font-weight:500;box-shadow:0 4px 18px #1976d233;margin-bottom:14px;max-width:600px;\">\n                    <span style='display:flex;align-items:center;justify-content:center;width:40px;height:40px;background:#1976d2;border-radius:50%;'><i class='fas fa-clock' style='color:#fff;font-size:1.3em;'></i></span>\n                    <span>User <b>${res.user_id}</b> booked <b>Slot ${res.slot_number}</b> <br>Date: <b>${dateStr}</b> <br>Time: <b>${time}</b></span>\n                </div>`;
            });
        }
        Promise.all([
            fetch('php/dashboard_data.php').then(res => res.json()),
            fetch('php/pending_reservations_today.php').then(res => res.json()),
            fetch('php/fetch_admin_slot_logs.php').then(res => res.json())
        ]).then(([data, pendingList, adminLogs]) => {
            let html = '';
            let hasNotif = false;
            // Fully Booked Message Box
            if (parseInt(data.total) > 0 && parseInt(data.occupied) + parseInt(data.reserved) >= parseInt(data.total)) {
                hasNotif = true;
                html += `<div style=\"display:flex;align-items:center;gap:18px;background:linear-gradient(90deg,#fffbe7 80%,#fff3cd 100%);border:2.5px solid #ff9800;color:#b26a00;padding:22px 32px;border-radius:16px;font-size:1.15em;font-weight:600;box-shadow:0 4px 18px #ff980033;margin-bottom:18px;max-width:600px;\">\n                <span style='display:flex;align-items:center;justify-content:center;width:48px;height:48px;background:#ff9800;border-radius:50%;box-shadow:0 2px 8px #ff980055;'><i class='fas fa-exclamation-triangle' style='color:#fff;font-size:2em;'></i></span>\n                <span><b>Fully Booked!</b> <br>All parking slots are currently <b>occupied</b> or <b>reserved</b>. Please monitor for slot availability.</span>\n            </div>`;
            }
            // Pending Reservation Message Boxes
            if (Array.isArray(pendingList) && pendingList.length > 0) {
                hasNotif = true;
                pendingList.forEach(function(res) {
                    // Format time to 12-hour with AM/PM
                    function to12hr(t) {
                        const [h, m] = t.split(":");
                        let hour = parseInt(h);
                        const ampm = hour >= 12 ? 'PM' : 'AM';
                        hour = hour % 12;
                        if (hour === 0) hour = 12;
                        return `${hour.toString().padStart(2, '0')}:${m} ${ampm}`;
                    }
                    let time = `${to12hr(res.start_time)} - ${to12hr(res.end_time)}`;
                    html += `<div style=\"display:flex;align-items:center;gap:16px;background:linear-gradient(90deg,#e3f2fd 80%,#bbdefb 100%);border:2.5px solid #1976d2;color:#0d47a1;padding:18px 28px;border-radius:14px;font-size:1.08em;font-weight:500;box-shadow:0 4px 18px #1976d233;margin-bottom:14px;max-width:600px;\">\n                    <span style='display:flex;align-items:center;justify-content:center;width:40px;height:40px;background:#1976d2;border-radius:50%;'><i class='fas fa-clock' style='color:#fff;font-size:1.3em;'></i></span>\n                    <span>User <b>${res.user_id}</b> reserved <b>Slot ${res.slot_number}</b> from <b>${time}</b></span>\n                </div>`;
                });
            }
            // Show ALL admin slot logs (add, remove, reserve, cancel, update_hours)
            if (Array.isArray(adminLogs) && adminLogs.length > 0) {
                hasNotif = true;
                adminLogs.forEach(function(log) {
                    let icon = 'fa-user-cog';
                    let bg = '#0288d1';
                    let border = '#0288d1';
                    let color = '#01579b';
                    let label = '';
                    if (log.action === 'add') {
                        icon = 'fa-plus-circle'; bg = '#43a047'; border = '#43a047'; color = '#256029'; label = 'Added';
                    } else if (log.action === 'remove') {
                        icon = 'fa-trash-alt'; bg = '#d32f2f'; border = '#d32f2f'; color = '#b71c1c'; label = 'Removed';
                    } else if (log.action === 'reserve') {
                        icon = 'fa-calendar-check'; bg = '#fbc02d'; border = '#fbc02d'; color = '#b26a00'; label = 'Reserved';
                    } else if (log.action === 'cancel') {
                        icon = 'fa-times-circle'; bg = '#d32f2f'; border = '#d32f2f'; color = '#b71c1c'; label = 'Cancelled';
                    } else if (log.action === 'update_hours') {
                        icon = 'fa-clock'; bg = '#008080'; border = '#008080'; color = '#004d4d'; label = 'Updated Hours';
                    }
                    html += `<div style=\"display:flex;align-items:center;gap:16px;background:linear-gradient(90deg,#e1f5fe 80%,#b3e5fc 100%);border:2.5px solid ${border};color:${color};padding:18px 28px;border-radius:14px;font-size:1.08em;font-weight:500;box-shadow:0 4px 18px ${border}33;margin-bottom:14px;max-width:600px;\">\n` +
                        `<span style='display:flex;align-items:center;justify-content:center;width:40px;height:40px;background:${bg};border-radius:50%;'><i class='fas ${icon}' style='color:#fff;font-size:1.3em;'></i></span>\n` +
                        `<span><b>${label}:</b> ${log.details} <br><span style='font-size:0.93em;color:#888;'>By: ${log.admin} | ${log.log_time}</span></span>\n` +
                    `</div>`;
                });
            }
            if (!hasNotif) {
                html += `<div style=\"display:flex;align-items:center;gap:14px;background:linear-gradient(90deg,#e8f5e9 80%,#b2dfdb 100%);border:2.5px solid #43a047;color:#256029;padding:18px 28px;border-radius:14px;font-size:1.08em;font-weight:500;box-shadow:0 2px 8px #43a04722;max-width:600px;\">\n                <span style='display:flex;align-items:center;justify-content:center;width:36px;height:36px;background:#43a047;border-radius:50%;'><i class='fas fa-check-circle' style='color:#fff;font-size:1.3em;'></i></span>\n                No critical notifications at the moment.\n            </div>`;
            }
            document.getElementById('notifications-container').innerHTML = html;
            // Badge logic
            const badge = document.getElementById('notification-badge');
            if (badge) {
                if (hasNotif) {
                    badge.style.display = 'inline-block';
                } else {
                    badge.style.display = 'none';
                }
            }
        }).catch(() => {
            document.getElementById('notifications-container').innerHTML = '<div style="color:red;">Error loading notifications.</div>';
            const badge = document.getElementById('notification-badge');
            if (badge) badge.style.display = 'none';
        });
            const now = new Date();
            const last7 = new Date(now.getFullYear(), now.getMonth(), now.getDate() - 7);
            let total = users.length;
            let active = 0;
            let newUsers = 0;
            users.forEach(u => {
                // Count active users (last_login within 7 days)
                if (u.last_login) {
                    const lastLogin = new Date(u.last_login);
                    if (!isNaN(lastLogin) && lastLogin >= last7) active++;
                }
                // Count new registrations (date_registered within 7 days)
                if (u.date_registered) {
                    const reg = new Date(u.date_registered);
                    if (!isNaN(reg) && reg >= last7) newUsers++;
                }
            });
            document.getElementById('report-total-users').textContent = total;
            document.getElementById('report-active-users').textContent = active;
            document.getElementById('report-new-users').textContent = newUsers;
        })
        .catch(() => {
            document.getElementById('report-total-users').textContent = '-';
            document.getElementById('report-active-users').textContent = '-';
            document.getElementById('report-new-users').textContent = '-';
        });
}
// REPORTS: Load Booking Reports
function loadBookingReports() {
    fetch('php/dashboard_data.php')
        .then(res => res.json())
        .then(data => {
            document.getElementById('report-daily-bookings').textContent = data.daily_usage ?? '0';
            document.getElementById('report-weekly-bookings').textContent = data.weekly_usage ?? '0';
            document.getElementById('report-monthly-bookings').textContent = data.monthly_usage ?? '0';
            document.getElementById('report-cancelled-bookings').textContent = data.cancelled ?? '0';
        })
        .catch(() => {
            document.getElementById('report-daily-bookings').textContent = '-';
            document.getElementById('report-weekly-bookings').textContent = '-';
            document.getElementById('report-monthly-bookings').textContent = '-';
            document.getElementById('report-cancelled-bookings').textContent = '-';
        });
}
// REPORTS: Load Parking Slot Summary
function loadParkingSlotSummary() {
    fetch('php/dashboard_data.php')
        .then(res => res.json())
        .then(data => {
            document.getElementById('report-total-slots').textContent = data.total ?? '0';
            document.getElementById('report-available-slots').textContent = data.available ?? '0';
            document.getElementById('report-occupied-slots').textContent = data.occupied ?? '0';
            document.getElementById('report-reserved-slots').textContent = data.reserved ?? '0';
        })
        .catch(() => {
            document.getElementById('report-total-slots').textContent = '-';
            document.getElementById('report-available-slots').textContent = '-';
            document.getElementById('report-occupied-slots').textContent = '-';
            document.getElementById('report-reserved-slots').textContent = '-';
        });
}

// Show Reports section and load data
function showReportsSection() {
    document.querySelectorAll('.dashboard-section').forEach(sec => sec.style.display = 'none');
    document.getElementById('section-reports').style.display = 'block';
    loadParkingSlotSummary();
    loadBookingReports();
    loadUserStatistics();
    loadParkingUsageReport();
}
// USER MANAGEMENT: Load users and display in boxes
function loadUsersTable() {
    fetch('php/fetch_users.php')
        .then(res => res.json())
        .then(function(data) {
            // Default: Admin/Staff view
            let html = '<div style="display:flex; flex-wrap:wrap; gap:24px; align-items:flex-start;">';
            if (!Array.isArray(data) || data.length === 0) {
                html += `<div style='text-align:center; color:#888; font-size:1.1em;'>No users found.</div>`;
            } else {
                data.filter(user => user.role === 'admin' || user.role === 'staff' || user.role === 'super admin').forEach(user => {
                    html += `<div style="display:flex; flex-direction:column; gap:7px; min-width:260px; max-width:320px; margin:0; padding:16px 14px 12px 14px; background:#fffbe7; box-shadow:0 2px 10px #00808022; border:2px solid #ff9800; border-radius:12px;">` +
                        `<div style='background:#e6f7f7; border-radius:6px; padding:7px 10px; margin-bottom:2px;'><b>User ID:</b> ${user.admin_user_id ?? ''}</div>` +
                        `<div style='background:#e6f7f7; border-radius:6px; padding:7px 10px; margin-bottom:2px;'><b>Username:</b> ${user.username ?? ''}</div>` +
                        `<div style='background:#e6f7f7; border-radius:6px; padding:7px 10px; margin-bottom:2px;'><b>Full Name:</b> ${user.full_name ?? ''}</div>` +
                        `<div style='background:#e6f7f7; border-radius:6px; padding:7px 10px; margin-bottom:2px;'><b>Email:</b> ${user.email ?? ''}</div>` +
                        `<div style='background:#e6f7f7; border-radius:6px; padding:7px 10px; margin-bottom:2px;'><b>Phone:</b> ${user.phone_number ?? ''}</div>` +
                        `<div style='background:#e6f7f7; border-radius:6px; padding:7px 10px; margin-bottom:2px;'><b>Role:</b> ${user.role ?? ''}</div>` +
                        `<div style='background:#e6f7f7; border-radius:6px; padding:7px 10px; margin-bottom:2px;'><b>Status:</b> ${user.account_status ?? ''}</div>` +
                        `<div style='background:#e6f7f7; border-radius:6px; padding:7px 10px; margin-bottom:2px;'><b>Date Registered:</b> ${user.date_registered ?? ''}</div>` +
                        `<div style='background:#e6f7f7; border-radius:6px; padding:7px 10px; margin-bottom:2px;'><b>Last Login:</b> ${user.last_login ?? ''}</div>` +
                        `<div style='display:flex; gap:8px; margin-top:8px;'>` +
                            `<button onclick="viewUser(${user.id})" style="padding:6px 14px;background:#1976d2;color:#fff;border:none;border-radius:6px;cursor:pointer;">View</button>` +
                            `<button onclick="editUser(${user.id})" style="padding:6px 14px;background:#43a047;color:#fff;border:none;border-radius:6px;cursor:pointer;">Edit</button>` +
                            `<button onclick="deleteUser(${user.id})" style="padding:6px 14px;background:#d9534f;color:#fff;border:none;border-radius:6px;cursor:pointer;">Delete</button>` +
                        `</div>` +
                    `</div>`;
                });
            }
            html += '</div>';
            document.getElementById('users-table-container').innerHTML = html;
        })
        .catch(function(error) {
            document.getElementById('users-table-container').innerHTML = '<div style="color:red;">Error loading users.</div>';
            console.error('Error fetching users:', error);
        });
}

function loadTotalUsersView() {
    fetch('php/fetch_registered_users.php')
        .then(res => res.json())
        .then(function(data) {
            const users = Array.isArray(data.users) ? data.users : [];
            let html = `<div style='font-size:1.2em;font-weight:bold;color:#008080;margin-bottom:10px;'>Total Registered Users: ${users.length}</div>`;
            if (users.length === 0) {
                html += `<div style='color:#888;'>No registered users found.</div>`;
            } else {
                html += `<div style='display:flex;flex-wrap:wrap;gap:18px;'>`;
                users.forEach(user => {
                    html += `<div style='background:#e6f7f7;border-radius:10px;padding:12px 16px;min-width:220px;max-width:300px;box-shadow:0 2px 8px #00808022;margin-bottom:8px;border:2.5px solid orange;'>` +
                        `<div><b>User ID:</b> ${user.user_id ?? ''}</div>` +
                        `<div><b>Username:</b> ${user.username ?? ''}</div>` +
                        `<div><b>First Name:</b> ${user.fname ?? ''}</div>` +
                        `<div><b>Last Name:</b> ${user.lname ?? ''}</div>` +
                        `<div><b>Email:</b> ${user.email ?? ''}</div>` +
                        `<div><b>PWD:</b> ${user.is_pwd == 1 ? 'Yes' : (user.is_pwd == 2 ? 'Pending' : 'No')}</div>` +
                        `<div><b>Date Registered:</b> ${user.created_at ?? ''}</div>` +
                    `</div>`;
                });
                html += `</div>`;
            }
            document.getElementById('total-users-container').innerHTML = html;
        })
        .catch(function(error) {
            document.getElementById('total-users-container').innerHTML = '<div style="color:red;">Error loading users.</div>';
            console.error('Error fetching users:', error);
        });
}

// Toggle logic
document.addEventListener('DOMContentLoaded', function() {
    const toggle = document.getElementById('toggle-user-view');
    const usersTable = document.getElementById('users-table-container');
    const totalUsers = document.getElementById('total-users-container');
    const title = document.getElementById('user-section-title');
    const label = document.getElementById('toggle-label');
    if (toggle && usersTable && totalUsers && title && label) {
        toggle.addEventListener('change', function() {
            if (toggle.checked) {
                usersTable.style.display = 'none';
                totalUsers.style.display = 'flex';
                title.textContent = 'Total Registered User';
                label.textContent = 'Show Admin/Staff';
                loadTotalUsersView();
            } else {
                usersTable.style.display = 'flex';
                totalUsers.style.display = 'none';
                title.textContent = 'Admin/Staff';
                label.textContent = 'Show Total Registered User';
                loadUsersTable();
            }
        });
    }
    // Default load
    loadUsersTable();
});

// Dummy functions for actions (to be implemented)
// Modal helpers
function showUserModal(content, onClose) {
    let modal = document.createElement('div');
    modal.style.position = 'fixed';
    modal.style.top = '0';
    modal.style.left = '0';
    modal.style.width = '100vw';
    modal.style.height = '100vh';
    modal.style.background = 'rgba(0,0,0,0.25)';
    modal.style.display = 'flex';
    modal.style.alignItems = 'center';
    modal.style.justifyContent = 'center';
    modal.style.zIndex = '9999';
    let box = document.createElement('div');
    box.style.background = '#fff';
    box.style.padding = '18px 18px 12px 18px';
    box.style.borderRadius = '16px';
    box.style.boxShadow = '0 4px 24px #00808033';
    box.style.textAlign = 'left';
    box.style.width = '100%';
    box.style.maxWidth = '340px';
    box.style.minWidth = '220px';
    box.style.maxHeight = '80vh';
    box.style.overflowY = 'auto';
    box.style.margin = '0 auto';
    box.style.display = 'flex';
    box.style.flexDirection = 'column';
    box.style.justifyContent = 'flex-start';
    box.style.alignItems = 'stretch';
    box.style.boxSizing = 'border-box';
    box.innerHTML = content;
    let btn = document.createElement('button');
    btn.textContent = 'Close';
    btn.style.padding = '10px 32px';
    btn.style.background = '#008080';
    btn.style.color = '#fff';
    btn.style.border = 'none';
    btn.style.borderRadius = '8px';
    btn.style.fontSize = '1.1em';
    btn.style.cursor = 'pointer';
    btn.style.marginTop = '18px';
    btn.onclick = function() {
        document.body.removeChild(modal);
        if (onClose) onClose();
    };
    box.appendChild(btn);
    modal.appendChild(box);
    document.body.appendChild(modal);
}

function viewUser(id) {
    fetch('php/fetch_users.php')
        .then(res => res.json())
        .then(function(users) {
            const user = users.find(u => u.id == id);
            if (!user) return alert('User not found.');
            let html = `<h2 style='color:#008080;'>User Details</h2>`;
            html += `<div><b>User ID:</b> ${user.id}</div>`;
            html += `<div><b>Full Name:</b> ${user.full_name}</div>`;
            html += `<div><b>Email/Username:</b> ${user.email}</div>`;
            html += `<div><b>Phone:</b> ${user.phone_number}</div>`;
            html += `<div><b>Role:</b> ${user.role}</div>`;
            html += `<div><b>Status:</b> ${user.account_status}</div>`;
            html += `<div><b>Date Registered:</b> ${user.date_registered}</div>`;
            html += `<div><b>Last Login:</b> ${user.last_login ?? ''}</div>`;
            showUserModal(html);
        });
}

function editUser(id) {
    fetch('php/fetch_users.php')
        .then(res => res.json())
        .then(function(users) {
            const user = users.find(u => u.id == id);
            if (!user) return alert('User not found.');
            let html = `<h2 style='color:#008080;'>Edit User</h2>`;
            html += `<form id='edit-user-form'>`;
            html += `<label>User ID:<br><input type='text' name='admin_user_id' value='${user.admin_user_id ?? ''}' readonly style='width:100%;padding:6px;background:#f5f5f5;'></label><br><br>`;
            html += `<label>Username:<br><input type='text' name='username' value='${user.username ?? ''}' required style='width:100%;padding:6px;'></label><br><br>`;
            html += `<label>Full Name:<br><input type='text' name='full_name' value='${user.full_name ?? ''}' required style='width:100%;padding:6px;'></label><br><br>`;
            html += `<label>Email:<br><input type='email' name='email' value='${user.email ?? ''}' required style='width:100%;padding:6px;'></label><br><br>`;
            html += `<label>Phone Number:<br><input type='text' name='phone_number' value='${user.phone_number ?? ''}' style='width:100%;padding:6px;'></label><br><br>`;
            html += `<label>Role:<br><select name='role' style='width:100%;padding:6px;'><option value='super admin' ${user.role==='super admin'?'selected':''}>super admin</option><option value='admin' ${user.role==='admin'?'selected':''}>admin</option><option value='staff' ${user.role==='staff'?'selected':''}>staff</option><option value='user' ${user.role==='user'?'selected':''}>user</option></select></label><br><br>`;
            html += `<label>Status:<br><select name='account_status' style='width:100%;padding:6px;'><option value='Active' ${user.account_status==='Active'?'selected':''}>Active</option><option value='Inactive' ${user.account_status==='Inactive'?'selected':''}>Inactive</option><option value='Banned' ${user.account_status==='Banned'?'selected':''}>Banned</option></select></label><br><br>`;
            html += `<label>Date Registered:<br><input type='text' value='${user.date_registered ?? ''}' readonly style='width:100%;padding:6px;background:#f5f5f5;'></label><br><br>`;
            html += `<label>Last Login:<br><input type='text' value='${user.last_login ?? ''}' readonly style='width:100%;padding:6px;background:#f5f5f5;'></label><br><br>`;
            html += `<button type='submit' style='padding:8px 24px;background:#43a047;color:#fff;border:none;border-radius:6px;font-size:1em;'>Save</button>`;
            html += `</form>`;
            showUserModal(html);
            document.getElementById('edit-user-form').onsubmit = function(e) {
                e.preventDefault();
                const formData = new FormData(this);
                formData.append('id', user.id);
                fetch('php/edit_user.php', {
                    method: 'POST',
                    body: formData
                })
                .then(res => res.json())
                .then(function(resp) {
                    showUserModal(`<div style='font-size:1.2em; color:#008080; font-weight:bold;'>${resp.message}</div>`, function() {
                        loadUsersTable();
                    });
                    // Close the edit modal if open
                    let modals = document.querySelectorAll('div[style*="position: fixed"]');
                    if (modals.length > 1) modals[0].remove();
                });
            };
        });
}

function deleteUser(id) {
    // Custom modal confirmation
    let modal = document.createElement('div');
    modal.style.position = 'fixed';
    modal.style.top = '0';
    modal.style.left = '0';
    modal.style.width = '100vw';
    modal.style.height = '100vh';
    modal.style.background = 'rgba(0,0,0,0.25)';
    modal.style.display = 'flex';
    modal.style.alignItems = 'center';
    modal.style.justifyContent = 'center';
    modal.style.zIndex = '9999';
    let box = document.createElement('div');
    box.style.background = '#fff';
    box.style.padding = '32px 38px';
    box.style.borderRadius = '16px';
    box.style.boxShadow = '0 4px 24px #00808033';
    box.style.textAlign = 'center';
    box.style.minWidth = '320px';
    box.style.maxWidth = '90vw';
    box.innerHTML = `<div style='font-size:1.2em; color:#d9534f; font-weight:bold; margin-bottom:18px;'>Are you sure you want to delete this user?</div>`;
    let btnYes = document.createElement('button');
    btnYes.textContent = 'Yes, Delete';
    btnYes.style.padding = '10px 32px';
    btnYes.style.background = '#d9534f';
    btnYes.style.color = '#fff';
    btnYes.style.border = 'none';
    btnYes.style.borderRadius = '8px';
    btnYes.style.fontSize = '1.1em';
    btnYes.style.cursor = 'pointer';
    btnYes.style.marginRight = '12px';
    btnYes.onclick = function() {
        fetch('php/delete_user.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: 'id=' + encodeURIComponent(id)
        })
        .then(res => res.json())
        .then(function(data) {
            document.body.removeChild(modal);
            showUserModal(`<div style='font-size:1.2em; color:#008080; font-weight:bold;'>${data.message}</div>`, function() {
                loadUsersTable();
            });
        });
    };
    let btnNo = document.createElement('button');
    btnNo.textContent = 'Cancel';
    btnNo.style.padding = '10px 32px';
    btnNo.style.background = '#008080';
    btnNo.style.color = '#fff';
    btnNo.style.border = 'none';
    btnNo.style.borderRadius = '8px';
    btnNo.style.fontSize = '1.1em';
    btnNo.style.cursor = 'pointer';
    btnNo.onclick = function() {
        document.body.removeChild(modal);
    };
    box.appendChild(btnYes);
    box.appendChild(btnNo);
    modal.appendChild(box);
    document.body.appendChild(modal);
}

document.addEventListener('DOMContentLoaded', function() {
    loadDashboardStats();
    setInterval(loadDashboardStats, 5000);
    document.querySelectorAll('#sidebar-nav a[data-section]').forEach(function(link) {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            document.querySelectorAll('#sidebar-nav a[data-section]').forEach(function(l) {
                l.classList.remove('active');
            });
            this.classList.add('active');
            document.querySelectorAll('.dashboard-section').forEach(function(sec) {
                sec.style.display = 'none';
            });
            var sectionId = 'section-' + this.getAttribute('data-section');
            var section = document.getElementById(sectionId);
            if (section) {
                section.style.display = 'block';
            }
        });
    });
    // (Removed duplicate confirm logout handler; custom modal is now used)
});
function loadSlotsTable() {
    fetch('php/fetch_slots.php')
        .then(res => res.json())
        .then(function(data) {
            let html = '<table style="width:100%;border-collapse:collapse;margin-top:16px;text-align:center;">';
            html += '<tr style="background:#008080;color:#fff;"><th style="text-align:center;">ID</th><th style="text-align:center;">Slot Number</th><th style="text-align:center;">Status</th><th style="text-align:center;">Actions</th></tr>';
            data.forEach(slot => {
                html += `<tr>
                    <td style='text-align:center;'>${slot.id}</td>
                    <td style='text-align:center;' id='slotnum-${slot.id}'>${slot.slot_number}</td>
                    <td style='text-align:center;' id='slotstatus-${slot.id}'>${slot.status}</td>
                    <td style='text-align:center;'>
                        <button onclick="editSlot(${slot.id}, '${slot.slot_number}', '${slot.status}')" style="padding:4px 10px;background:#43a047;color:#fff;border:none;border-radius:4px;cursor:pointer;margin-right:6px;">Edit</button>
                        <button onclick="deleteSlot(${slot.id})" style="padding:4px 10px;background:#d9534f;color:#fff;border:none;border-radius:4px;cursor:pointer;">Delete</button>
                    </td>
                </tr>`;
            });
            html += '</table>';
            document.getElementById('slots-table-container').innerHTML = html;
        });
}
function loadAvailableSlotsTable() {
    const container = document.getElementById('available-slots-table-container');
    container.innerHTML = '';
    fetch('php/fetch_slots.php?status=available')
        .then(res => res.json())
        .then(function(data) {
            if (!Array.isArray(data) || data.length === 0) {
                container.innerHTML = '<div style="color:red;">[DEBUG] No available slots found.</div>';
                return;
            }
            let html = '<table style="width:100%;border-collapse:collapse;margin-top:16px;text-align:center;">';
            html += '<tr style="background:#008080;color:#fff;"><th style="text-align:center;">ID</th><th style="text-align:center;">Slot Number</th></tr>';
            data.forEach(slot => {
                html += `<tr><td style='text-align:center;'>${slot.id}</td><td style='text-align:center;'>${slot.slot_number}</td></tr>`;
            });
            html += '</table>';
            container.innerHTML = html;
        })
        .catch(function(error) {
            container.innerHTML = `<div style='color:red;'>[DEBUG] Error loading slots: ${error}</div>`;
        });
}
function loadOccupiedSlotsTable() {
    fetch('php/fetch_occupied_with_overtime.php')
        .then(res => res.json())
        .then(function(list) {
            let html = '';
            if (Array.isArray(list) && list.length > 0) {
                html += `<table style='width:100%;border-collapse:collapse;text-align:center;background:transparent;'>`;
                html += `<tr style='background:#008080;font-weight:bold;color:#fff;'>`;
                html += `<th style='padding:8px;background:#008080;color:#fff;'>User ID</th>`;
                html += `<th style='padding:8px;background:#008080;color:#fff;'>Slot #</th>`;
                html += `<th style='padding:8px;background:#008080;color:#fff;'>Date</th>`;
                html += `<th style='padding:8px;background:#008080;color:#fff;'>Start</th>`;
                html += `<th style='padding:8px;background:#008080;color:#fff;'>End</th>`;
                html += `<th style='padding:8px;background:#008080;color:#fff;'>Status</th>`;
                html += `<th style='padding:8px;background:#008080;color:#fff;'>Extra Charge</th>`;
                html += `</tr>`;
                list.forEach(row => {
                    function formatTimeAMPM(timeStr) {
                        if (!timeStr) return '';
                        let [h, m] = timeStr.split(':');
                        h = parseInt(h, 10);
                        let ampm = h >= 12 ? 'PM' : 'AM';
                        h = h % 12;
                        h = h ? h : 12;
                        return h + ':' + m.padStart(2, '0') + ' ' + ampm;
                    }
                    html += `<tr style='border-bottom:1px solid #ffd6a0;'>`;
                    html += `<td style='padding:8px;'>${row.user_id}</td>`;
                    html += `<td style='padding:8px;'>${row.slot_number}</td>`;
                    html += `<td style='padding:8px;'>${row.date}</td>`;
                    html += `<td style='padding:8px;'>${formatTimeAMPM(row.start_time)}</td>`;
                    html += `<td style='padding:8px;'>${formatTimeAMPM(row.end_time)}</td>`;
                    html += `<td style='padding:8px;color:#d32f2f;font-weight:bold;'>${row.status}</td>`;
                    html += `<td style='padding:8px;color:#d32f2f;font-weight:bold;'>₱${row.extra_charge}</td>`;
                    html += `</tr>`;
                });
                html += `</table>`;
            } else {
                html = `<div style='color:#b26a00;padding:22px 32px;border-radius:16px;font-size:1.15em;font-weight:600;box-shadow:0 4px 18px #ff980033;margin-bottom:18px;max-width:600px;'>No occupied slots found.</div>`;
            }
            document.getElementById('occupied-slots-table-container').innerHTML = html;
        });
}
function loadReservedSlotsTable() {
    fetch('php/fetch_reserved.php')
        .then(res => res.json())
        .then(function(list) {
            let html = '';
            if (Array.isArray(list) && list.length > 0) {
                html += `<div style="min-height:100px; background:#fffbe7; border:2px solid orange; border-radius:12px; padding:10px; display:flex; flex-direction:column;">`;
                html += `<table style='width:100%;border-collapse:collapse;text-align:center;background:transparent;'>`;
                html += `<tr style='background:#008080;font-weight:bold;color:#fff;'>`;
                html += `<th style='padding:8px;background:#008080;color:#fff;'>User ID</th>`;
                html += `<th style='padding:8px;background:#008080;color:#fff;'>Slot #</th>`;
                html += `<th style='padding:8px;background:#008080;color:#fff;'>Date</th>`;
                html += `<th style='padding:8px;background:#008080;color:#fff;'>Start</th>`;
                html += `<th style='padding:8px;background:#008080;color:#fff;'>End</th>`;
                html += `<th style='padding:8px;background:#008080;color:#fff;'>Status</th>`;
                html += `</tr>`;
                list.forEach(row => {
                    function formatTimeAMPM(timeStr) {
                        if (!timeStr) return '';
                        let [h, m] = timeStr.split(':');
                        h = parseInt(h, 10);
                        let ampm = h >= 12 ? 'PM' : 'AM';
                        h = h % 12;
                        h = h ? h : 12;
                        return h + ':' + m.padStart(2, '0') + ' ' + ampm;
                    }
                    html += `<tr style='border-bottom:1px solid #ffd6a0;'>`;
                    html += `<td style='padding:8px;'>${row.user_id}</td>`;
                    html += `<td style='padding:8px;'>${row.slot_number}</td>`;
                    html += `<td style='padding:8px;'>${row.date}</td>`;
                    html += `<td style='padding:8px;'>${formatTimeAMPM(row.start_time)}</td>`;
                    html += `<td style='padding:8px;'>${formatTimeAMPM(row.end_time)}</td>`;
                    html += `<td style='padding:8px;color:#1976d2;font-weight:bold;'>${row.status}</td>`;
                    html += `</tr>`;
                });
                html += `</table>`;
                html += `</div>`;
            } else {
                html = `<div style='text-align:center; color:#888; font-size:1.1em;'>No reserved slots found.</div>`;
            }
            const container = document.getElementById('reserved-slots-table-container');
            container.removeAttribute('style');
            container.innerHTML = html;
        });
// Modal function for reservation details
function showReservationModal(slot) {
    let modal = document.createElement('div');
    modal.style.position = 'fixed';
    modal.style.top = '0';
    modal.style.left = '0';
    modal.style.width = '100vw';
    modal.style.height = '100vh';
    modal.style.background = 'rgba(0,0,0,0.25)';
    modal.style.display = 'flex';
    modal.style.alignItems = 'center';
    modal.style.justifyContent = 'center';
    modal.style.zIndex = '9999';
    let box = document.createElement('div');
    box.style.background = '#fff';
    box.style.padding = '32px 38px';
    box.style.borderRadius = '16px';
    box.style.boxShadow = '0 4px 24px #00808033';
    box.style.textAlign = 'left';
    box.style.minWidth = '320px';
    box.style.maxWidth = '90vw';
    box.innerHTML = `<h2 style='color:#008080;'>Reservation Details</h2>` +
        `<div><b>Reservation ID:</b> ${slot.id ?? ''}</div>` +
        `<div><b>Slot Number:</b> ${slot.slot_number ?? ''}</div>` +
        `<div><b>User ID:</b> ${slot.user_id ?? ''}</div>` +
        `<div><b>Date:</b> ${slot.reservation_date ?? ''}</div>` +
        `<div><b>Start Time:</b> ${formatTimeAMPM(slot.start_time) ?? ''}</div>` +
        `<div><b>End Time:</b> ${formatTimeAMPM(slot.end_time) ?? ''}</div>` +
        `<div><b>Status:</b> ${slot.status ?? ''}</div>`;
    let btn = document.createElement('button');
    btn.textContent = 'Close';
    btn.style.padding = '10px 32px';
    btn.style.background = '#008080';
    btn.style.color = '#fff';
    btn.style.border = 'none';
    btn.style.borderRadius = '8px';
    btn.style.fontSize = '1.1em';
    btn.style.cursor = 'pointer';
    btn.style.marginTop = '18px';
    btn.onclick = function() {
        document.body.removeChild(modal);
    };
    box.appendChild(btn);
    modal.appendChild(box);
    document.body.appendChild(modal);
}
}
function deleteSlot(id) {
    // Custom modal confirmation for slot delete
    let modal = document.createElement('div');
    modal.style.position = 'fixed';
    modal.style.top = '0';
    modal.style.left = '0';
    modal.style.width = '100vw';
    modal.style.height = '100vh';
    modal.style.background = 'rgba(0,0,0,0.25)';
    modal.style.display = 'flex';
    modal.style.alignItems = 'center';
    modal.style.justifyContent = 'center';
    modal.style.zIndex = '9999';
    let box = document.createElement('div');
    box.style.background = '#fff';
    box.style.padding = '32px 38px';
    box.style.borderRadius = '16px';
    box.style.boxShadow = '0 4px 24px #00808033';
    box.style.textAlign = 'center';
    box.style.minWidth = '320px';
    box.style.maxWidth = '90vw';
    box.innerHTML = `<div style='font-size:1.2em; color:#d9534f; font-weight:bold; margin-bottom:18px;'>Are you sure you want to delete this slot?</div>`;
    let btnYes = document.createElement('button');
    btnYes.textContent = 'Yes, Delete';
    btnYes.style.padding = '10px 32px';
    btnYes.style.background = '#d9534f';
    btnYes.style.color = '#fff';
    btnYes.style.border = 'none';
    btnYes.style.borderRadius = '8px';
    btnYes.style.fontSize = '1.1em';
    btnYes.style.cursor = 'pointer';
    btnYes.style.marginRight = '12px';
    btnYes.onclick = function() {
        fetch('php/delete_slot.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: 'id=' + encodeURIComponent(id)
        })
        .then(res => res.json())
        .then(function(data) {
            document.body.removeChild(modal);
            showCustomDialog(data.message, function() {
                loadSlotsTable();
            });
        });
    };
    let btnNo = document.createElement('button');
    btnNo.textContent = 'Cancel';
    btnNo.style.padding = '10px 32px';
    btnNo.style.background = '#008080';
    btnNo.style.color = '#fff';
    btnNo.style.border = 'none';
    btnNo.style.borderRadius = '8px';
    btnNo.style.fontSize = '1.1em';
    btnNo.style.cursor = 'pointer';
    btnNo.onclick = function() {
        document.body.removeChild(modal);
    };
    box.appendChild(btnYes);
    box.appendChild(btnNo);
    modal.appendChild(box);
    document.body.appendChild(modal);
}
document.addEventListener('DOMContentLoaded', function() {
    var addSlotForm = document.getElementById('add-slot-form');
    var addSlotAreaSelect = document.getElementById('add-slot-area-select');
    if (addSlotForm && addSlotAreaSelect) {
        // Populate Add Slot area dropdown
        fetch('php/fetch_areas.php')
            .then(res => res.json())
            .then(function(areas) {
                addSlotAreaSelect.innerHTML = '';
                areas.forEach(function(area) {
                    var opt = document.createElement('option');
                    opt.value = area.id;
                    opt.textContent = area.name;
                    addSlotAreaSelect.appendChild(opt);
                });
            });
        addSlotForm.addEventListener('submit', function(e) {
            e.preventDefault();
            const formData = new FormData(this);
            // Hanapin ang value ng area select
            const areaSelect = document.getElementById('add-slot-area-select');
            let areaName = '';
            let areaId = '';
            if (areaSelect) {
                areaName = areaSelect.options[areaSelect.selectedIndex].text.trim().toLowerCase();
                areaId = areaSelect.value;
            }
            // Kung areaId == 6 (Motorcycle), set vehicle_type
            if (areaName === 'motorcycle' || areaId == '6') {
                formData.append('vehicle_type', 'motorcycle');
            } else {
                formData.append('vehicle_type', 'car');
            }
            fetch('php/add_slot.php', {
                method: 'POST',
                body: formData
            })
            .then(res => res.json())
            .then(function(data) {
                document.getElementById('add-slot-msg').textContent = data.message;
                loadSlotsTable();
            });
            this.reset();
        });
    }
});
function editSlot(id, slot_number, status) {
    const slotNumTd = document.getElementById('slotnum-' + id);
    const slotStatusTd = document.getElementById('slotstatus-' + id);
    slotNumTd.innerHTML = `<input type='text' id='edit-slotnum-${id}' value='${slot_number}' style='width:80px;'>`;
    slotStatusTd.innerHTML = `<select id='edit-slotstatus-${id}'><option value='available' ${status==='available'?'selected':''}>Available</option><option value='occupied' ${status==='occupied'?'selected':''}>Occupied</option><option value='reserved' ${status==='reserved'?'selected':''}>Reserved</option></select>`;
    slotStatusTd.parentElement.querySelector('td:last-child').innerHTML = `<button onclick='saveSlot(${id})' style='padding:4px 10px;background:#5cb85c;color:#fff;border:none;border-radius:4px;cursor:pointer;'>Save</button> <button onclick='cancelEdit(${id}, \"${slot_number}\", \"${status}\")' style='padding:4px 10px;background:#f0ad4e;color:#fff;border:none;border-radius:4px;cursor:pointer;'>Cancel</button>`;
}
function saveSlot(id) {
    const newSlotNum = document.getElementById('edit-slotnum-' + id).value;
    const newStatus = document.getElementById('edit-slotstatus-' + id).value;
    fetch('php/edit_slot.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: 'id=' + encodeURIComponent(id) + '&slot_number=' + encodeURIComponent(newSlotNum) + '&status=' + encodeURIComponent(newStatus)
    })
    .then(res => res.json())
    .then(function(data) {
        showCustomDialog(data.message, function() {
            loadSlotsTable();
        });
    });
}
function cancelEdit(id, slot_number, status) {
    document.getElementById('slotnum-' + id).textContent = slot_number;
    document.getElementById('slotstatus-' + id).textContent = status;
    loadSlotsTable();
}
// PARKING MANAGEMENT: Load areas/levels and slots
function loadAreasDropdown() {
    fetch('php/fetch_areas.php')
        .then(res => res.json())
        .then(function(areas) {
            const select = document.getElementById('area-select');
            select.innerHTML = '';
            if (!areas.length) {
                select.innerHTML = '<option value="">No Levels/Sections</option>';
                return;
            }
            select.innerHTML = '<option value="">Pumili ng Level/Section</option>';
            areas.forEach(area => {
                select.innerHTML += `<option value="${area.id}">${area.name}</option>`;
            });
        });
}

function loadSlotsByArea(areaId = '') {
    let url = 'php/fetch_slots.php';
    if (areaId) url += '?area=' + areaId;
    fetch(url)
        .then(res => res.json())
        .then(function(data) {
            let html = '<table style="width:100%;border-collapse:collapse;margin-top:8px;text-align:center;">';
            html += '<tr style="background:#008080;color:#fff;"><th>ID</th><th>Slot Number</th><th>Status</th><th>Actions</th></tr>';
            if (!data.length) {
                html += `<tr><td colspan='4' style='text-align:center; color:#888;'>Walang slots sa level na ito.</td></tr>`;
            } else {
                data.forEach(slot => {
                    let color = '#43a047';
                    if (slot.status === 'occupied') color = '#d32f2f';
                    else if (slot.status === 'reserved') color = '#fbc02d';
                    else if (slot.status === 'out_of_service') color = '#757575';
                    html += `<tr>` +
                        `<td>${slot.id}</td>` +
                        `<td>${slot.slot_number}</td>` +
                        `<td><span style='font-weight:bold; color:${color}; text-transform:capitalize;'>${slot.status.replace('_',' ')}</span></td>` +
                        `<td>` +
                            `<button onclick=\"editSlot(${slot.id}, '${slot.slot_number}', '${slot.status}')\" style=\"padding:4px 10px;background:#43a047;color:#fff;border:none;border-radius:4px;cursor:pointer;margin-right:6px;\">Edit</button>` +
                            `<button onclick=\"deleteSlot(${slot.id})\" style=\"padding:4px 10px;background:#d9534f;color:#fff;border:none;border-radius:4px;cursor:pointer;\">Delete</button>` +
                        `</td>` +
                    `</tr>`;
                });
            }
            html += '</table>';
            document.getElementById('slots-table-container').innerHTML = html;
        });
}

document.addEventListener('DOMContentLoaded', function() {
    if (document.getElementById('area-select')) {
        loadAreasDropdown();
        document.getElementById('area-select').addEventListener('change', function() {
            loadSlotsByArea(this.value);
        });
        // Load default slots for first area if exists
        setTimeout(function() {
            const select = document.getElementById('area-select');
            if (select && select.options.length > 1) {
                select.selectedIndex = 1;
                loadSlotsByArea(select.value);
            }
        }, 500);
    }
});
function showTotalSlotsSection() {
    document.querySelectorAll('.dashboard-section').forEach(sec => sec.style.display = 'none');
    document.getElementById('section-total-slots').style.display = 'block';
    if (typeof loadTotalSlotsTable === 'function') loadTotalSlotsTable();
}
function loadTotalSlotsTable() {
    fetch('php/fetch_slots.php')
        .then(res => res.json())
        .then(function(data) {
            let html = '<table style="width:100%;border-collapse:collapse;margin-top:8px;text-align:center;">';
            html += '<tr style="background:#008080;color:#fff;"><th>ID</th><th>Slot Number</th><th>Status</th></tr>';
            if (!data.length) {
                html += `<tr><td colspan='3' style='text-align:center; color:#888;'>Walang slots na nahanap.</td></tr>`;
            } else {
                data.forEach(slot => {
                    let color = '#43a047';
                    if (slot.status === 'occupied') color = '#d32f2f';
                    else if (slot.status === 'reserved') color = '#fbc02d';
                    else if (slot.status === 'out_of_service') color = '#757575';
                    html += `<tr>` +
                        `<td>${slot.id}</td>` +
                        `<td>${slot.slot_number}</td>` +
                        `<td><span style='font-weight:bold; color:${color}; text-transform:capitalize;'>${slot.status.replace('_',' ')}</span></td>` +
                    `</tr>`;
                });
            }
            html += '</table>';
            document.getElementById('total-slots-table-container').innerHTML = html;
        });
    // ...existing code...
}
function showAddSlotModal() {
    let modal = document.createElement('div');
    modal.style.position = 'fixed';
    modal.style.top = '0';
    modal.style.left = '0';
    modal.style.width = '100vw';
    modal.style.height = '100vh';
    modal.style.background = 'rgba(0,0,0,0.25)';
    modal.style.display = 'flex';
    modal.style.alignItems = 'center';
    modal.style.justifyContent = 'center';
    modal.style.zIndex = '9999';
    let box = document.createElement('div');
    box.style.background = '#fff';
    box.style.padding = '32px 38px';
    box.style.borderRadius = '16px';
    box.style.boxShadow = '0 4px 24px #00808033';
    box.style.textAlign = 'center';
    box.style.minWidth = '320px';
    box.style.maxWidth = '90vw';
    box.innerHTML = '<h2 style="color:#008080;">Add New Slot</h2>' +
        '<form id="add-slot-form-modal">' +
        '<input type="text" name="slot_number" placeholder="Slot Number" required style="padding:10px; font-size:1em; border-radius:6px; border:1px solid #008080; width:80%; margin-bottom:12px;">' +
        '<select name="status" required style="padding:10px; font-size:1em; border-radius:6px; border:1.5px solid #008080; width:80%; margin-bottom:12px;">' +
        '<option value="available">Available</option>' +
        '<option value="occupied">Occupied</option>' +
        '<option value="reserved">Reserved</option>' +
        '</select>' +
        '<button type="submit" style="padding:10px 24px; background:#008080; color:#fff; border:none; border-radius:6px; font-size:1em;">Add Slot</button>' +
        '</form>';
    let btn = document.createElement('button');
    btn.textContent = 'Close';
    btn.style.padding = '10px 32px';
    btn.style.background = '#008080';
    btn.style.color = '#fff';
    btn.style.border = 'none';
    btn.style.borderRadius = '8px';
    btn.style.fontSize = '1.1em';
    btn.style.cursor = 'pointer';
    btn.style.marginTop = '18px';
    btn.onclick = function() {
        document.body.removeChild(modal);
    };
    box.appendChild(btn);
    modal.appendChild(box);
    document.body.appendChild(modal);
    document.getElementById('add-slot-form-modal').onsubmit = function(e) {
        e.preventDefault();
        const formData = new FormData(this);
        fetch('php/add_slot.php', {
            method: 'POST',
            body: formData
        })
        .then(res => res.json())
        .then(function(data) {
            alert(data.message);
            document.body.removeChild(modal);
            loadTotalSlotsTable();
        });
    };
}
function showCustomDialog(message, onClose) {
    let modal = document.createElement('div');
    modal.style.position = 'fixed';
    modal.style.top = '0';
    modal.style.left = '0';
    modal.style.width = '100vw';
    modal.style.height = '100vh';
    modal.style.background = 'rgba(0,0,0,0.25)';
    modal.style.display = 'flex';
    modal.style.alignItems = 'center';
    modal.style.justifyContent = 'center';
    modal.style.zIndex = '9999';
    let box = document.createElement('div');
    box.style.background = '#fff';
    box.style.padding = '32px 38px';
    box.style.borderRadius = '16px';
    box.style.boxShadow = '0 4px 24px #00808033';
    box.style.textAlign = 'center';
    box.style.minWidth = '320px';
    box.style.maxWidth = '90vw';
    box.innerHTML = `<div style='font-size:1.2em; color:#008080; font-weight:bold; margin-bottom:18px;'>${message}</div>`;
    let btn = document.createElement('button');
    btn.textContent = 'OK';
    btn.style.padding = '10px 32px';
    btn.style.background = '#008080';
    btn.style.color = '#fff';
    btn.style.border = 'none';
    btn.style.borderRadius = '8px';
    btn.style.fontSize = '1.1em';
    btn.style.cursor = 'pointer';
    btn.onclick = function() {
        document.body.removeChild(modal);
        if (onClose) onClose();
    };
    box.appendChild(btn);
    modal.appendChild(box);
    document.body.appendChild(modal);
}


    //eto yung kanina na sinabi mong wag mo i delete
   
    // Section switching functions for stat cards and sidebar
    window.showTotalSlotsSection = function() {
        console.log('DEBUG: showTotalSlotsSection called');
        document.querySelectorAll('.dashboard-section').forEach(sec => sec.style.display = 'none');
        document.getElementById('section-total-slots').style.display = 'block';
        if (typeof loadTotalSlotsTable === 'function') loadTotalSlotsTable();
    }
    window.showAvailableSlotsSection = function() {
        console.log('DEBUG: showAvailableSlotsSection called');
        document.querySelectorAll('.dashboard-section').forEach(sec => sec.style.display = 'none');
        document.getElementById('section-available-slots').style.display = 'block';
        if (typeof loadAvailableSlotsTable === 'function') loadAvailableSlotsTable();
    }
    window.showOccupiedSlotsSection = function() {
        console.log('DEBUG: showOccupiedSlotsSection called');
        document.querySelectorAll('.dashboard-section').forEach(sec => sec.style.display = 'none');
        document.getElementById('section-occupied-slots').style.display = 'block';
        if (typeof loadOccupiedSlotsTable === 'function') loadOccupiedSlotsTable();
    }
    window.showReservedSlotsSection = function() {
        console.log('DEBUG: showReservedSlotsSection called');
        document.querySelectorAll('.dashboard-section').forEach(sec => {
            sec.style.display = 'none';
            // Clear reserved table container if not reserved section
            if (sec.id !== 'section-reserved-slots') {
                const reservedContainer = document.getElementById('reserved-slots-table-container');
                if (reservedContainer) reservedContainer.innerHTML = '';
            }
        });
        document.getElementById('section-reserved-slots').style.display = 'block';
        if (typeof loadReservedSlotsTable === 'function') loadReservedSlotsTable();
    }
    window.showReportsSection = function() {
        console.log('DEBUG: showReportsSection called');
        document.querySelectorAll('.dashboard-section').forEach(sec => sec.style.display = 'none');
        document.getElementById('section-reports').style.display = 'block';
        if (typeof loadParkingSlotSummary === 'function') loadParkingSlotSummary();
        if (typeof loadBookingReports === 'function') loadBookingReports();
        if (typeof loadUserStatistics === 'function') loadUserStatistics();
        if (typeof loadParkingUsageReport === 'function') loadParkingUsageReport();
    }
    window.showOverviewSection = function() {
        console.log('DEBUG: showOverviewSection called');
        // Siguraduhin na nakikita ang overview section
        document.querySelectorAll('.dashboard-section').forEach(function(sec) { sec.style.display = 'none'; });
        var overview = document.getElementById('section-overview');
        if (overview) {
            overview.style.display = 'block';
            // I-refresh ang stat cards tuwing lumilipat dito
            if (typeof loadDashboardStats === 'function') loadDashboardStats();
        }
    }
    window.showDailyUsageSection = function() {
        console.log('DEBUG: showDailyUsageSection called');
        document.querySelectorAll('.dashboard-section').forEach(sec => sec.style.display = 'none');
        document.getElementById('section-daily-usage').style.display = 'block';
        // Load daily usage bar chart
        fetch('php/usage_stats.php?type=daily')
            .then(res => res.json())
            .then(data => {
                if (window.dailyUsageChart) window.dailyUsageChart.destroy();
                const ctx = document.getElementById('daily-usage-chart').getContext('2d');
                window.dailyUsageChart = new Chart(ctx, {
                    type: 'bar',
                    data: {
                        labels: data.labels,
                        datasets: [{
                            label: 'Bookings per Hour',
                            data: data.values,
                            backgroundColor: '#1976d2',
                        }]
                    },
                    options: {
                        plugins: { legend: { display: false } },
                        scales: { y: { beginAtZero: true } }
                    }
                });
            });
    }
    window.showWeeklyUsageSection = function() {
        console.log('DEBUG: showWeeklyUsageSection called');
        document.querySelectorAll('.dashboard-section').forEach(sec => sec.style.display = 'none');
        document.getElementById('section-weekly-usage').style.display = 'block';
        // Load weekly usage bar chart
        fetch('php/usage_stats.php?type=weekly')
            .then(res => res.json())
            .then(data => {
                if (window.weeklyUsageChart) window.weeklyUsageChart.destroy();
                const ctx = document.getElementById('weekly-usage-chart').getContext('2d');
                window.weeklyUsageChart = new Chart(ctx, {
                    type: 'bar',
                    data: {
                        labels: data.labels,
                        datasets: [{
                            label: 'Bookings per Day',
                            data: data.values,
                            backgroundColor: '#43a047',
                        }]
                    },
                    options: {
                        plugins: { legend: { display: false } },
                        scales: { y: { beginAtZero: true } }
                    }
                });
            });
    }
    window.showMonthlyUsageSection = function() {
        console.log('DEBUG: showMonthlyUsageSection called');
        document.querySelectorAll('.dashboard-section').forEach(sec => sec.style.display = 'none');
        document.getElementById('section-monthly-usage').style.display = 'block';
        // Load monthly usage bar chart
        fetch('php/usage_stats.php?type=monthly')
            .then(res => res.json())
            .then(data => {
                if (window.monthlyUsageChart) window.monthlyUsageChart.destroy();
                const ctx = document.getElementById('monthly-usage-chart').getContext('2d');
                window.monthlyUsageChart = new Chart(ctx, {
                    type: 'bar',
                    data: {
                        labels: data.labels,
                        datasets: [{
                            label: 'Bookings per Month',
                            data: data.values,
                            backgroundColor: '#fbc02d',
                        }]
                    },
                    options: {
                        plugins: { legend: { display: false } },
                        scales: { y: { beginAtZero: true } }
                    }
                });
            });
    }
    window.showCancelledSection = function() {
        console.log('DEBUG: showCancelledSection called');
        document.querySelectorAll('.dashboard-section').forEach(sec => sec.style.display = 'none');
        document.getElementById('section-cancelled').style.display = 'block';
            // TAGALOG: I-refresh ang stat card ng cancelled kapag binuksan ang section
            if (typeof loadCancelledStat === 'function') {
                console.log('[TAGALOG DEBUG] Naglo-load ng Cancelled Reservations stat...');
                loadCancelledStat();
            }
    }
    window.showUsersSection = function() {
    document.querySelectorAll('.dashboard-section').forEach(sec => sec.style.display = 'none');
    document.getElementById('section-users').style.display = 'block';
    if (typeof loadUsersTable === 'function') loadUsersTable();
}

window.showSlotsSection = function() {
    document.querySelectorAll('.dashboard-section').forEach(sec => sec.style.display = 'none');
    document.getElementById('section-slots-list').style.display = 'block';
    if (typeof loadSlotsTable === 'function') loadSlotsTable();
}

window.showBookingsSection = function() {
    document.querySelectorAll('.dashboard-section').forEach(sec => sec.style.display = 'none');
    document.getElementById('section-bookings').style.display = 'block';
    if (typeof loadBookingsTable === 'function') loadBookingsTable();
}
</script>
<script src="js/booking_management.js"></script>
<script>
// --- Enhanced Report UI ---
function loadReportGraphs() {
    // Fetch dashboard stats
    fetch('php/dashboard_data.php')
        .then(res => res.json())
        .then(stats => {
            // Bookings Bar Chart
            const bookingsCtx = document.getElementById('report-bookings-chart').getContext('2d');
            new Chart(bookingsCtx, {
                type: 'bar',
                data: {
                    labels: ['Daily', 'Weekly', 'Monthly', 'Cancelled'],
                    datasets: [{
                        label: 'Bookings',
                        data: [stats.daily_usage, stats.weekly_usage, stats.monthly_usage, stats.cancelled],
                        backgroundColor: ['#43a047', '#1976d2', '#fbc02d', '#d32f2f'],
                    }]
                },
                options: {
                    plugins: { legend: { display: false } },
                    scales: { y: { beginAtZero: true } }
                }
            });
        });

    // Fetch parking usage report
    fetch('php/parking_usage_report.php')
        .then(res => res.json())
        .then(usage => {
            // Usage Pie Chart
            const usageCtx = document.getElementById('report-usage-chart').getContext('2d');
            new Chart(usageCtx, {
                type: 'pie',
                data: {
                    labels: ['Today', 'Total Hours', 'Total Bookings'],
                    datasets: [{
                        data: [usage.usage_today, usage.total_hours, usage.total_bookings],
                        backgroundColor: ['#008080', '#002D62', '#ff9800'],
                    }]
                },
                options: { plugins: { legend: { position: 'bottom' } } }
            });
            // Utilization Doughnut Chart
            const utilCtx = document.getElementById('report-utilization-chart').getContext('2d');
            new Chart(utilCtx, {
                type: 'doughnut',
                data: {
                    labels: ['Utilization %', 'Avg Stay'],
                    datasets: [{
                        data: [usage.utilization, usage.avg_stay],
                        backgroundColor: ['#43a047', '#1976d2'],
                    }]
                },
                options: { plugins: { legend: { position: 'bottom' } } }
            });
            // Update summary numbers
            document.getElementById('report-usage-today').textContent = usage.usage_today;
            document.getElementById('report-total-hours').textContent = usage.total_hours;
            document.getElementById('report-total-bookings').textContent = usage.total_bookings;
            document.getElementById('report-utilization').textContent = usage.utilization + '%';
            document.getElementById('report-avg-stay').textContent = usage.avg_stay + ' hrs';
        });
}

// Auto-load graphs when Reports section is shown, with auto-refresh
let reportAutoRefreshInterval = null;
window.showReportsSection = function() {
    console.log('DEBUG: showReportsSection called');
    document.querySelectorAll('.dashboard-section').forEach(sec => sec.style.display = 'none');
    document.getElementById('section-reports').style.display = 'block';
    if (typeof loadParkingSlotSummary === 'function') loadParkingSlotSummary();
    if (typeof loadBookingReports === 'function') loadBookingReports();
    if (typeof loadUserStatistics === 'function') loadUserStatistics();
    if (typeof loadParkingUsageReport === 'function') loadParkingUsageReport();
    loadReportGraphs();
    // Clear previous interval if any
    if (reportAutoRefreshInterval) clearInterval(reportAutoRefreshInterval);
    // Set auto-refresh every 10 seconds
    reportAutoRefreshInterval = setInterval(() => {
        // Only refresh if Reports section is still visible
        if (document.getElementById('section-reports').style.display === 'block') {
            loadReportGraphs();
        } else {
            clearInterval(reportAutoRefreshInterval);
        }
    }, 10000);
}
</script>
</body>
</html>
