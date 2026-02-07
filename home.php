<?php
session_start();
// Enable error reporting for debugging
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
$user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <!-- Auto-refresh code removed. Use AJAX/fetch for realtime update instead. -->
    <script>
    // Para magamit sa JS ang user_id
    window.CURRENT_USER_ID = "<?php echo htmlspecialchars($user_id); ?>";
    </script>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SmartPark Mini-City</title>
    <link rel="stylesheet" href="style.css/style.css">
    <!-- Font Awesome CDN for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
        /* Hamburger menu styles */
        .hamburger {
            position: fixed;
            top: 18px;
            left: 18px;
            z-index: 2001;
            width: 38px;
            height: 38px;
            background: #fff;
            border: 2px solid #008080;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            box-shadow: 0 2px 8px #002D6222;
        }
        .hamburger span {
            display: block;
            width: 24px;
            height: 3px;
            background: #008080;
            margin: 3px 0;
            border-radius: 2px;
            transition: 0.3s;
        }
        .hamburger {
            flex-direction: column;
            justify-content: center;
        }
        @media (max-width: 900px) {
            nav {
                left: -230px;
                transition: left 0.3s;
            }
            nav.active {
                left: 0;
            }
            .hamburger {
                display: flex;
            }
        }
        @media (min-width: 901px) {
            .hamburger {
                display: none;
            }
            nav {
                left: 0 !important;
            }
        }
        .ticket-tab-btn {
            border: none;
            background: #e0eaff;
            color: #002D62;
            border-radius: 50%;
            width: 36px;
            height: 36px;
            font-weight: bold;
            font-size: 1.1em;
            cursor: pointer;
            transition: background 0.2s, color 0.2s;
            margin: 0 2px;
            outline: none;
        }
        .ticket-tab-btn.active, .ticket-tab-btn:focus {
            background: #008080 !important;
            color: #fff !important;
        }
    #myTicketPanel {
        position: fixed;
        top: 80px;
        right: 30px;
        width: 320px;
        background: #fff;
        z-index: 9999;
        padding: 18px 18px 12px 18px;
        display: none;
    }
    #myTicketPanel h3 {
        margin: 0 0 10px 0;
        color: #002D62;
        overflow-y: auto;
        max-height: 100vh;
        font-size: 1.2em;
        font-weight: bold;
    }
    #myTicketPanel .qr-img {
        margin: 8px 0 0 0;
        text-align: center;
    }
    #myTicketPanel .ticket-detail {
        font-size: 1em;
        margin-bottom: 8px;
    }
    #myTicketPanel .cancel-btn {
        background: #b71c1c;
        color: #fff;
        border: none;
        border-radius: 6px;
        padding: 7px 18px;
        font-size: 1em;
        margin-top: 10px;
        cursor: pointer;
    }
        /* Full-width city/parking background image */
            body {
                font-family: Arial, sans-serif;
                margin: 0;
                padding: 0;
                background: #f3f4f6;
                background-size: cover;
                color: #333333;
                text-align: center;
        }
        /* Section boxes remain readable */
        section {
              background: rgba(255,255,255,0.97);
              padding: 20px;
              margin: 20px auto;
              border-radius: 10px;
              box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
              max-width: 600px;
              border: 2px solid #002D62;
          }
                .main-content {
                    flex: 1;
                    display: flex;
                    flex-direction: column;
                    align-items: center;
                    width: 100%;
                    max-width: 900px;
                    margin: 0 auto;
                }
        header {
            background-color: #002D62;
            color: white;
            padding: 4px 0 6px 0;
        }
        header h1 {
            font-size: 2em;
            margin: 8px 0 2px 0;
        }
        header p {
            font-size: 1em;
            margin: 0 0 4px 0;
        }
          nav {
              background-color: #fff;
              position: fixed;
              top: 0;
              left: 0;
              height: 100vh;
              width: 210px;
              padding: 30px 0 0 0;
              z-index: 1000;
              display: flex;
              flex-direction: column;
              align-items: flex-start;
              overflow-y: auto;
              max-height: 100vh;
        }
        nav ul {
              list-style: none;
              padding: 0;
              margin: 0;
              display: flex;
              flex-direction: column;
              width: 100%;
        }
        nav ul li {
              margin: 0;
              width: 100%;
              margin-bottom: 10px;
        }
        nav ul li a {
            color: #222;
            text-decoration: none;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 24px;
            border-radius: 6px 0 0 6px;
            transition: background 0.2s, color 0.2s;
            font-size: 1.08em;
        }
        nav ul li a i {
            color: #222 !important;
        }
        nav ul li a i {
            font-size: 1.25em;
            min-width: 22px;
            text-align: center;
        }
        nav ul li a:hover, nav ul li a:focus {
            background: #e0eaff;
            color: #002D62;
        }
        /* Modal styles */
        .modal-logout-bg {
            display: none;
            position: fixed;
            z-index: 10000;
            left: 0;
            top: 0;
            width: 100vw;
            height: 100vh;
            background: rgba(0,0,0,0.35);
            justify-content: center;
            align-items: center;
        }
        .modal-logout {
            background: #fff;
            border-radius: 10px;
            padding: 32px 28px 22px 28px;
            box-shadow: 0 4px 24px rgba(0,0,0,0.18);
            text-align: center;
            min-width: 300px;
        }
        .modal-logout h3 {
            margin: 0 0 18px 0;
            color: #002D62;
        }
        .modal-logout-btns {
            margin-top: 18px;
        }
        .modal-logout-btns button {
            margin: 0 10px;
            padding: 8px 22px;
            border-radius: 6px;
            border: none;
            font-size: 1em;
            cursor: pointer;
        }
        .modal-logout-btns .confirm {
            background: #b71c1c;
            color: #fff;
        }
        .modal-logout-btns .cancel {
            background: #e0eaff;
            color: #002D62;
        }
        section {
            background: white;
            padding: 20px;
            margin: 20px auto;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            max-width: 600px;
            border: 2px solid #002D62;
        }
        button {
            background: #008080;
            color: white;
            border: none;
            padding: 10px 15px;
            border-radius: 5px;
            cursor: pointer;
        }
        button:hover {
            background: #002D62;
        }
        input {
            padding: 10px;
            margin-top: 10px;
            width: 80%;
            border: 1px solid #ccc;
            border-radius: 5px;
        }
        #chatbox {
            height: 200px;
            overflow-y: auto;
            background: #f9f9f9;
            padding: 10px;
            border-radius: 5px;
            border: 1px solid #ccc;
        }
        .calendar-day-selected {
            background: #b6f5c6 !important;
            color: #137333 !important;
            border: 2px solid #137333 !important;
        }
        .parking-grid {
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        gap: 12px;
        margin-top: 10px;
    }
    .slot {
        min-width: 120px;
        padding: 12px 0;
        border-radius: 6px;
        background: #f5f5f5;
        box-shadow: 0 1px 4px rgba(0,0,0,0.07);
        font-weight: bold;
        text-align: center;
        font-size: 1.1em;
        margin-bottom: 6px;
    }
    .minimized-btn {
    transform: scale(0.7);
    transition: transform 0.2s;
}
    </style>
</head>
    <body>
        <!-- Hamburger menu button -->
        <div class="hamburger" id="hamburgerMenu" title="Menu">
            <span></span>
            <span></span>
            <span></span>
        </div>

            <!-- Hidden input for user_id for chatbot -->
            <input type="hidden" id="chat-user-id" value="<?php echo htmlspecialchars($user_id); ?>">
        <!-- Floating Navigation Buttons -->
        <div id="floatingNav" style="position:fixed;bottom:110px;right:48px;z-index:12000;display:flex;flex-direction:column;gap:16px;">
            <button id="showTicketPanelBtn" title="Show My Active Ticket" style="background:#e0eaff;border:2px solid #002D62;color:#002D62;font-size:1.5em;cursor:pointer;border-radius:50%;width:48px;height:48px;display:flex;align-items:center;justify-content:center;box-shadow:0 2px 8px #002D6222;"><i class="fa-solid fa-ticket"></i></button>
            <div style="position:relative;display:flex;align-items:center;justify-content:center;">
                <button id="showOvertimePanelBtn" title="Show Overtime Notice" style="background:#ffe0e0;border:2px solid #d32f2f;color:#d32f2f;font-size:1.5em;cursor:pointer;border-radius:50%;width:48px;height:48px;display:flex;align-items:center;justify-content:center;box-shadow:0 2px 8px #d32f2f22;position:relative;"><i class="fa-solid fa-clock"></i></button>
                <span id="overtimeBadge" style="display:none;position:absolute;top:2px;right:2px;background:#d32f2f;color:#fff;font-size:0.95em;font-weight:bold;border-radius:50%;width:20px;height:20px;display:flex;align-items:center;justify-content:center;box-shadow:0 1px 4px #d32f2f55;z-index:2;">1</span>
            </div>
        </div>
        <div id="userWarningPanel" style="position:fixed; left:30px; top:90px; width:340px; z-index:10000; display:none;"></div>
        <div id="myTicketPanel" style="position:fixed; top:80px; right:30px; width:320px; background:#fff; border:2px solid #002D62; border-radius:12px; box-shadow:0 4px 16px rgba(0,0,0,0.13); z-index:9999; padding:18px 18px 12px 18px; display:none;">
            <div id="ticketHeader"></div>
            <div id="ticketContent"></div>
        </div>
        <!-- Overtime Popup -->
        <div id="overtimePopup" style="display:none;position:fixed;top:50%;left:40px;transform:translateY(-50%);width:370px;z-index:99999;background:#fff;border:2px solid #002D62;padding:28px 28px 18px 28px;border-radius:18px;box-shadow:0 8px 32px #002D6222;">
            <div style="display:flex;align-items:center;justify-content:space-between;">
                <div style="font-weight:bold;color:#d32f2f;font-size:1.25em;text-align:left;">Overtime Parking Notice</div>
                <button id="minimizeOvertimeBtn" style="background:#e0eaff;border:2px solid #002D62;color:#002D62;font-size:1.3em;cursor:pointer;border-radius:50%;width:32px;height:32px;display:flex;align-items:center;justify-content:center;">&#8211;</button>
            </div>
            <div id="overtimeContent">
                <div id="overtimeMsg" style="color:#333;font-size:1.12em;margin-bottom:8px;text-align:center;"></div>
                <div id="overtimeCharge" style="font-size:1.18em;font-weight:bold;margin-bottom:10px;text-align:center;"></div>
            </div>
            <!-- Close button removed as requested -->
        </div>
        <script>
        // Overtime checker logic
        let overtimeMinimized = false;
        // Remove duplicate declaration of ticketMinimized here
        // Show/hide panels via navigation buttons
        document.addEventListener('DOMContentLoaded', function() {
            // Check for overtime on load to update badge
            updateOvertimeBadge();
                    // Function to update overtime badge
                    function updateOvertimeBadge() {
                        fetch('php/overtime_status.php')
                            .then(res => res.json())
                            .then(data => {
                                const badge = document.getElementById('overtimeBadge');
                                if (data && data.overtime) {
                                    badge.style.display = 'flex';
                                } else {
                                    badge.style.display = 'none';
                                }
                            });
                    }
            // Show My Active Ticket panel
            document.getElementById('showTicketPanelBtn').onclick = function() {
                fetchMyTicket();
            };
            // Show Overtime Notice panel
            document.getElementById('showOvertimePanelBtn').onclick = function() {
                checkOvertime();
                setTimeout(updateOvertimeBadge, 1000); // update badge after viewing
            };
            // Minimize/expand logic for Overtime panel
            const btnOvertime = document.getElementById('minimizeOvertimeBtn');
            if (btnOvertime) {
                btnOvertime.onclick = function() {
                    document.getElementById('overtimePopup').style.display = 'none';
                };
            }
            // Minimize/expand logic for Ticket panel
            const btnTicket = document.getElementById('minimizeTicketBtn');
            if (btnTicket) {
                btnTicket.onclick = function() {
                    document.getElementById('myTicketPanel').style.display = 'none';
                };
            }
        });
        function checkOvertime() {
            fetch('php/overtime_status.php')
                .then(res => res.json())
                .then(data => {
                    const popup = document.getElementById('overtimePopup');
                    if (data.overtime) {
                        document.getElementById('overtimeMsg').innerHTML = `
                            <b>You have exceeded your reserved parking time!</b><br><br>
                            Reservation End: <b>${data.debug_end}</b><br>
                            Current Time: <b>${data.debug_now}</b><br>
                            Overtime: <b>${data.minutes} minutes</b><br><br>
                            Every <b>30 minutes</b> overtime will incur an additional <b>₱10</b> charge.<br>
                        `;
                        document.getElementById('overtimeCharge').innerHTML = `
                            <b>Total Additional Charge:</b><br>
                            <b>₱${data.charge}</b>
                        `;
                        popup.style.display = 'block';
                        // Ensure minimize button event is always attached
                        const btn = document.getElementById('minimizeOvertimeBtn');
                        if (btn && !btn.onclick) {
                            btn.onclick = function() {
                                overtimeMinimized = !overtimeMinimized;
                                document.getElementById('overtimeContent').style.display = overtimeMinimized ? 'none' : 'block';
                                btn.innerHTML = overtimeMinimized ? '&#x25B6;' : '&#8211;';
                            };
                        }
                    } else {
                        popup.style.display = 'none';
                    }
                });
        }
        // Removed auto-check of overtime popup. Now only shows when icon is clicked.
        </script>

    <!-- ...existing code... -->
    <script>
    // Vehicle type filter logic with localStorage persistence
    let SELECTED_VEHICLE_TYPE = 'car'; // default
    function updateVehicleTypeBtnUI(type) {
        const btn = document.getElementById('vehicleTypeBtn');
        if (btn && btn.querySelector('span')) {
            btn.querySelector('span').textContent = 'Vehicle Type (' + (type.charAt(0).toUpperCase() + type.slice(1)) + ')';
        }
    }
    function setVehicleType(type) {
        SELECTED_VEHICLE_TYPE = type;
        localStorage.setItem('selectedVehicleType', type);
        document.getElementById('vehicleTypeModalBg').style.display = 'none';
        updateVehicleTypeBtnUI(type);
        fetchSlots();
    }
    // On page load, restore vehicle type from localStorage
    document.addEventListener('DOMContentLoaded', function() {
        const savedType = localStorage.getItem('selectedVehicleType');
        if (savedType === 'car' || savedType === 'motorcycle') {
            SELECTED_VEHICLE_TYPE = savedType;
            updateVehicleTypeBtnUI(savedType);
        } else {
            updateVehicleTypeBtnUI(SELECTED_VEHICLE_TYPE);
        }
        document.querySelectorAll('.vehicle-type-option').forEach(btn => {
            btn.addEventListener('click', function() {
                setVehicleType(this.getAttribute('data-type'));
            });
        });
    });
    </script>

        <script>
        // ...existing code...
        // Fetch and display user warnings (left side)
        function fetchUserWarnings() {
            const userId = window.CURRENT_USER_ID;
            if (!userId) return;
            fetch('fetch_user_warnings.php?user_id=' + encodeURIComponent(userId))
                .then(res => res.json())
                .then(data => {
                    const panel = document.getElementById('userWarningPanel');
                    if (data.success && data.warnings && data.warnings.length > 0) {
                        let html = '<div style="background:#fff3cd;border:2px solid #ff9800;padding:18px 18px 12px 18px;border-radius:12px;box-shadow:0 4px 16px #ff980033;">';
                        html += '<div style="font-weight:bold;color:#b26a00;font-size:1.1em;margin-bottom:8px;"><i class="fas fa-exclamation-triangle" style="margin-right:8px;"></i>Parking Warning</div>';
                        data.warnings.forEach(w => {
                            html += `<div style='color:#b26a00;font-size:1em;margin-bottom:8px;'>${w.message}<br><span style='font-size:0.95em;color:#888;'>${w.created_at}</span></div>`;
                        });
                        html += '</div>';
                        panel.innerHTML = html;
                        panel.style.display = 'block';
                    } else {
                        panel.innerHTML = '';
                        panel.style.display = 'none';
                    }
                });
        }
        window.addEventListener('DOMContentLoaded', fetchUserWarnings);
        setInterval(fetchUserWarnings, 2000);
        </script>
        <header>
            <h1>SmartPark Mini-City</h1>
            <p>Your AI-Driven Parking Finder and Reservation System</p>
        </header>
        <script>
        // Fetch and display user's first name
        fetch('php/get_user_fname.php')
            .then(res => res.json())
            .then(data => {
                if (data.fname) {
                    let greeting = `<span style='font-size:2em; color:#222; font-weight:500; margin-bottom:2px;'><i class='fas fa-user-circle'></i></span>`;
                    greeting += `<span style='font-size:1.08em; font-weight:500; color:#222;'>Hello, ${data.fname}!</span>`;
                    if (window.CURRENT_USER_ID) {
                        greeting += `<div style='font-size:1em; font-weight:500; color:#222; margin-top:6px; letter-spacing:0.5px; display:flex; align-items:center; gap:8px;'>` +
                            `<span style='color:#222; font-weight:500;'>User ID:</span>` +
                            `<span style='background:#008080; color:#fff; border-radius:6px; padding:4px 12px; font-size:1em; font-weight:500;'>${window.CURRENT_USER_ID}</span>` +
                        `</div>`;
                    }
                    if (data.is_pwd == 1) {
                        greeting += `<div style='margin-top:6px;'><span style='background:#1976d2; color:#fff; border-radius:4px; padding:2px 10px; font-size:0.98em; font-weight:bold;'>PWD Verified</span></div>`;
                    } else if (data.is_pwd == 2) {
                        greeting += `<div style='margin-top:6px;'><span style='background:#ff9800; color:#fff; border-radius:4px; padding:2px 10px; font-size:0.98em; font-weight:bold;'>PWD Pending Verification</span></div>`;
                    }
                    document.getElementById('greeting').innerHTML = greeting;
                }
            });
        </script>
    <nav id="sidebarNav">
                <script>
                // Hamburger menu toggle
                document.addEventListener('DOMContentLoaded', function() {
                    const hamburger = document.getElementById('hamburgerMenu');
                    const nav = document.getElementById('sidebarNav');
                    function checkMobile() {
                        if (window.innerWidth <= 900) {
                            nav.classList.remove('active');
                        } else {
                            nav.classList.add('active');
                        }
                    }
                    hamburger.addEventListener('click', function() {
                        nav.classList.toggle('active');
                    });
                    window.addEventListener('resize', checkMobile);
                    checkMobile();
                });
                </script>
        <div style="display:flex; justify-content:center; width:100%; margin-bottom:22px;">
            <div id="greeting" style="color:#222; text-align:center; font-size:1.08em; font-weight:500; font-family:'Segoe UI', Arial, sans-serif; display:flex; flex-direction:column; align-items:center; gap:8px; background:none; border:none; box-shadow:none; padding:0; min-width:unset; max-width:unset; border-radius:0;">
                <span style="font-size:2em; color:#222; font-weight:500; margin-bottom:2px;"><i class="fas fa-user-circle"></i></span>
                <div style="display:flex; flex-direction:row; align-items:center; gap:12px; justify-content:center;">
                    <span style="font-size:1.08em; font-weight:500; color:#222;">Hello, ericka!</span>
                    <span style="font-size:1em; font-weight:500; color:#222; letter-spacing:0.5px; display:flex; align-items:center; gap:6px;">
                        <span style="color:#222; font-weight:500;">User ID:</span>
                        <span style="background:#008080; color:#fff; border-radius:6px; padding:4px 12px; font-size:1em; font-weight:500;">90</span>
                    </span>
                </div>
            </div>
        </div>
        <ul>
            <li><a href="#search"><i class="fas fa-car-side"></i><span>Find Parking</span></a></li>
            <li><a href="#calendar-preview"><i class="fas fa-calendar-alt"></i><span>Calendar</span></a></li>
            <li><a href="#reserve"><i class="fas fa-parking"></i><span>Reserve a Slot</span></a></li>
            <li><a href="#availability"><i class="fas fa-clock" style="vertical-align:middle;"></i><span style="vertical-align:middle;">Live Slot Availability</span></a></li>
            <li><a href="#ai-prediction"><i class="fas fa-robot" style="vertical-align:middle;"></i><span style="vertical-align:middle;">AI Slot Prediction</span></a></li>
            <li><a href="#chatbot"><i class="fas fa-comments"></i><span>Chat Support</span></a></li>
            <li>
                <a href="#" id="notifNavBtn" style="display: flex; align-items: center; gap: 12px; padding: 12px 24px; border-radius: 6px 0 0 6px; font-size: 1.08em; background: none; cursor: pointer;">
                    <i class="fa-solid fa-bell"></i>
                    <span>Notifications</span>
                </a>
            </li>
            <li>
                <a href="#" id="vehicleTypeBtn" style="display: flex; align-items: center; gap: 12px; padding: 12px 24px; border-radius: 6px 0 0 6px; font-size: 1.08em; background: none; cursor: pointer;">
                    <i class="fa-solid fa-motorcycle"></i>
                    <span>Vehicle Type</span>
                </a>
            </li>
        </ul>
        <div style="position:sticky; bottom:0; width:100%; background:#fff; z-index:10; padding-bottom:18px; padding-top:12px; display:flex; justify-content:flex-start;">
            <a href="#" id="logoutBtn" style="width:100%; display:flex; align-items:center; gap:12px; padding:12px 24px; color:#222; text-decoration:none; font-weight:500; border-radius:6px 0 0 6px; transition:background 0.2s, color 0.2s; font-size:1.08em;"><i class="fas fa-sign-out-alt"></i><span>Logout</span></a>
        </div>
    </nav>
    <!-- Notification Modal -->
    <div id="notifModalBg" style="display:none; position:fixed; top:0; left:0; width:100vw; height:100vh; background:rgba(0,0,0,0.25); z-index:20000; justify-content:center; align-items:center;">
        <div id="notifModalPanel" style="background:#fff; border:2px solid #008080; border-radius:14px; box-shadow:0 8px 32px #002D6222; width:95vw; max-width:400px; max-height:80vh; overflow-y:auto; padding:24px 18px 18px 18px; position:relative;">
            <button id="notifModalClose" style="position:absolute; top:10px; right:14px; background:none; border:none; font-size:1.5em; color:#008080; cursor:pointer;">&times;</button>
            <h3 style="margin-top:0; color:#008080; font-size:1.2em; font-weight:bold; text-align:left;"><i class="fa-solid fa-bell"></i> Notifications</h3>
            <ul id="notification-list"><li class="no-notif">Loading...</li></ul>
        </div>
    </div>

    <!-- Vehicle Type Modal -->
    <div id="vehicleTypeModalBg" style="display:none; position:fixed; top:0; left:0; width:100vw; height:100vh; background:rgba(0,0,0,0.25); z-index:20000; justify-content:center; align-items:center;">
        <div id="vehicleTypeModalPanel" style="background:#fff; border:2px solid #008080; border-radius:14px; box-shadow:0 8px 32px #002D6222; width:95vw; max-width:340px; max-height:60vh; overflow-y:auto; padding:24px 18px 18px 18px; position:relative; display:flex; flex-direction:column; align-items:center;">
            <button id="vehicleTypeModalClose" style="position:absolute; top:10px; right:14px; background:none; border:none; font-size:1.5em; color:#008080; cursor:pointer;">&times;</button>
            <h3 style="margin-top:0; color:#008080; font-size:1.2em; font-weight:bold; text-align:center;"><i class="fa-solid fa-motorcycle"></i> Select Vehicle Type</h3>
            <div style="display:flex; flex-direction:column; gap:18px; margin-top:18px; width:100%; align-items:center;">
                <button class="vehicle-type-option" data-type="car" style="width:90%; padding:16px; font-size:1.1em; background:#e0eaff; color:#002D62; border:2px solid #008080; border-radius:8px; cursor:pointer; font-weight:bold; display:flex; align-items:center; justify-content:center; gap:12px;">
                    <i class="fa-solid fa-car" style="font-size:1.3em; color:#008080;"></i> Car
                </button>
                <button class="vehicle-type-option" data-type="motorcycle" style="width:90%; padding:16px; font-size:1.1em; background:#ffe0e0; color:#b71c1c; border:2px solid #b71c1c; border-radius:8px; cursor:pointer; font-weight:bold; display:flex; align-items:center; justify-content:center; gap:12px;">
                    <i class="fa-solid fa-motorcycle" style="font-size:1.3em; color:#b71c1c;"></i> Motorcycle
                </button>
            </div>
        </div>
    </div>
    <script>
    // Notification badge logic
    function updateNotifBadge(userId) {
        fetch('php/fetch_notifications.php?user_id=' + encodeURIComponent(userId))
            .then(response => response.json())
            .then(data => {
                var unreadCount = 0;
                if (data.success && data.notifications) {
                    unreadCount = data.notifications.filter(n => n.is_read == 0).length;
                }
                var badge = document.getElementById('notifBadge');
                if (!badge) {
                    // Create badge if not exists
                    var notifBtn = document.getElementById('notifNavBtn');
                    badge = document.createElement('span');
                    badge.id = 'notifBadge';
                    badge.style.cssText = 'background:#d32f2f;color:#fff;font-size:0.95em;font-weight:bold;border-radius:50%;width:20px;height:20px;display:flex;align-items:center;justify-content:center;box-shadow:0 1px 4px #d32f2f55;position:absolute;top:8px;right:18px;z-index:2;';
                    badge.innerText = unreadCount > 0 ? unreadCount : '';
                    notifBtn.style.position = 'relative';
                    notifBtn.appendChild(badge);
                } else {
                    badge.innerText = unreadCount > 0 ? unreadCount : '';
                    badge.style.display = unreadCount > 0 ? 'flex' : 'none';
                }
            });
    }
    document.addEventListener('DOMContentLoaded', function() {
        if (window.CURRENT_USER_ID) {
            updateNotifBadge(window.CURRENT_USER_ID);
            setInterval(function() {
                updateNotifBadge(window.CURRENT_USER_ID);
            }, 5000); // auto-refresh every 5 seconds
        }
    });
    </script>
    <script src="js/notifications.js"></script>
    <script>
    // Vehicle Type Modal logic
    document.addEventListener('DOMContentLoaded', function() {
        var vehicleBtn = document.getElementById('vehicleTypeBtn');
        var vehicleModalBg = document.getElementById('vehicleTypeModalBg');
        var vehicleModalClose = document.getElementById('vehicleTypeModalClose');
        vehicleBtn.addEventListener('click', function(e) {
            e.preventDefault();
            vehicleModalBg.style.display = 'flex';
        });
        vehicleModalClose.addEventListener('click', function() {
            vehicleModalBg.style.display = 'none';
        });
        vehicleModalBg.addEventListener('click', function(e) {
            if (e.target === vehicleModalBg) vehicleModalBg.style.display = 'none';
        });
    });
    document.addEventListener('DOMContentLoaded', function() {
        var notifBtn = document.getElementById('notifNavBtn');
        var notifModalBg = document.getElementById('notifModalBg');
        var notifModalClose = document.getElementById('notifModalClose');
        notifBtn.addEventListener('click', function(e) {
            e.preventDefault();
            notifModalBg.style.display = 'flex';
            // Mark all notifications as read for current user
            if (window.CURRENT_USER_ID) {
                fetch('php/fetch_notifications.php?user_id=' + encodeURIComponent(window.CURRENT_USER_ID))
                    .then(response => response.json())
                    .then(data => {
                        if (data.success && data.notifications) {
                            var unreadIds = data.notifications.filter(n => n.is_read == 0).map(n => n.id);
                            if (unreadIds.length > 0) {
                                // Call PHP to mark as read
                                fetch('php/mark_notifications_read.php', {
                                    method: 'POST',
                                    headers: { 'Content-Type': 'application/json' },
                                    body: JSON.stringify({ ids: unreadIds })
                                }).then(() => {
                                    updateNotifBadge(window.CURRENT_USER_ID);
                                    fetchNotifications(window.CURRENT_USER_ID);
                                });
                            }
                        }
                    });
            }
        });
        notifModalClose.addEventListener('click', function() {
            notifModalBg.style.display = 'none';
        });
        notifModalBg.addEventListener('click', function(e) {
            if (e.target === notifModalBg) notifModalBg.style.display = 'none';
        });
        if (window.CURRENT_USER_ID) {
            fetchNotifications(window.CURRENT_USER_ID);
            setInterval(function() {
                fetchNotifications(window.CURRENT_USER_ID);
            }, 5000); // auto-refresh every 5 seconds
        }
    });
    </script>

    <section id="search" style="background: rgba(255,255,255,0.97); padding: 20px; margin: 20px auto; border-radius: 10px; box-shadow: 0 0 10px rgba(0, 0, 0, 0.1); max-width: 600px; border: 2px solid #002D62;">
            <!-- Logout Modal -->
            <div class="modal-logout-bg" id="logoutModalBg">
                <div class="modal-logout">
                    <h3>Are you sure you want to logout?</h3>
                    <div class="modal-logout-btns">
                        <button class="confirm" id="confirmLogout">Yes, Logout</button>
                        <button class="cancel" id="cancelLogout">Cancel</button>
                        <div id="logoutLoading" style="display:none; margin-top:18px;">
                            <div class="spinner" style="margin:0 auto 8px auto;"></div>
                            <span style="color:#002D62; font-weight:bold;">Logging out...</span>
                        </div>
                        <style>
                            .spinner {
                                border: 4px solid #e0eaff;
                                border-top: 4px solid #008080;
                                border-radius: 50%;
                                width: 36px;
                                height: 36px;
                                animation: spin 1s linear infinite;
                                display: inline-block;
                            }
                            @keyframes spin {
                                0% { transform: rotate(0deg); }
                                100% { transform: rotate(360deg); }
                            }
                        </style>    
                    </div>
                </div>
            </div>
        <h2 style="font-size:2rem; font-weight:600; margin-bottom:18px; margin-top:0;">Search & View Parking Slots</h2>
        <?php
        include 'php/db.php';
        $areas = $conn->query("SELECT * FROM parking_areas")->fetch_all(MYSQLI_ASSOC);
        ?>
        <form class="search-form" onsubmit="event.preventDefault(); fetchSlots();">
            <label for="area" style="margin-right: 10px; font-size: 16px;">Filter by Area:</label>
            <select id="area" name="area" style="min-width: 260px; height: 48px; font-size: 16px; padding: 0 16px; border-radius: 6px; border: 1px solid #ccc; margin-right: 16px;">
                <option value="">All Areas</option>
                <?php foreach ($areas as $area): ?>
                    <option value="<?= $area['id'] ?>"><?= htmlspecialchars($area['name']) ?></option>
                <?php endforeach; ?>
            </select>
            <button type="submit">Search</button>
        </form>
        <div class="parking-grid" id="parkingGrid"></div>
            <script>
            // Logout modal logic
            document.getElementById('logoutBtn').addEventListener('click', function(e) {
                e.preventDefault();
                document.getElementById('logoutModalBg').style.display = 'flex';
            });
            document.getElementById('cancelLogout').addEventListener('click', function() {
                document.getElementById('logoutModalBg').style.display = 'none';
            });
            document.getElementById('confirmLogout').addEventListener('click', function() {
                // Hide buttons, show loading
                document.getElementById('confirmLogout').style.display = 'none';
                document.getElementById('cancelLogout').style.display = 'none';
                document.getElementById('logoutLoading').style.display = 'block';
                // Wait 5 seconds, then redirect
                setTimeout(function() {
                    window.location.href = 'index.html';
                }, 5000);
            });
            </script>
        <script>
        // Minimize/expand logic for ticket panel
        let ticketMinimized = false;
        window.renderTicketHeader = function renderTicketHeader() {
            const header = document.getElementById('ticketHeader');
            header.innerHTML = `<div style="display:flex;align-items:center;justify-content:space-between;">
                <span style="font-weight:bold;color:#002D62;font-size:1.1em;">My Active Ticket</span>
                <button id="minimizeTicketBtn" style="background:#e0eaff;border:2px solid #002D62;color:#002D62;font-size:1.2em;cursor:pointer;border-radius:50%;width:32px;height:32px;display:flex;align-items:center;justify-content:center;transition:font-size 0.2s;">&#8211;</button>
            </div>`;
            const btn = document.getElementById('minimizeTicketBtn');
            btn.onclick = function() {
                document.getElementById('myTicketPanel').style.display = 'none';
            };
        }
        let selectedTicketIdx = 0;
        window.fetchMyTicket = function fetchMyTicket() {
            fetch('php/my_active_ticket.php')
                .then(res => res.json())
                .then(data => {
                    console.log('fetchMyTicket response:', data);
                    const panel = document.getElementById('myTicketPanel');
                    const content = document.getElementById('ticketContent');
                    renderTicketHeader();
                    panel.style.display = 'block';
                    if (!data.tickets || data.tickets.length === 0) {
                        content.innerHTML = '<div style="padding:20px 0;text-align:center;color:#888;font-size:1.1em;">No active ticket found.</div>';
                        return;
                    }
                    // Show selected ticket (tab)
                    const ticket = data.tickets[selectedTicketIdx] || data.tickets[0];
                    // Use fixed IP address as base URL for QR code
                    const ipBaseUrl = 'http://192.168.100.19/SmartParkMini-City/php/';
                    // Format time to 12-hour
                    function to12hr(tm) {
                        if (!tm) return '';
                        const [h, m] = tm.split(":");
                        let hour = parseInt(h);
                        const ampm = hour >= 12 ? 'PM' : 'AM';
                        hour = hour % 12 || 12;
                        return `${hour}:${m} ${ampm}`;
                    }
                    const timeStr = `${to12hr(ticket.start_time)} - ${to12hr(ticket.end_time)}`;
                    // QR code data with time
                    const qrEntranceData = `${ipBaseUrl}confirm_entry.php?reservation_id=${ticket.id}&time=${encodeURIComponent(timeStr)}`;
                    const qrExitData = `${ipBaseUrl}confirm_exit.php?reservation_id=${ticket.id}&time=${encodeURIComponent(timeStr)}`;
                    let qrEntrance = `php/generate_qr.php?data=${encodeURIComponent(qrEntranceData)}`;
                    let qrExit = `php/generate_qr.php?data=${encodeURIComponent(qrExitData)}`;

                    // Ticket tabs for multiple tickets
                    let tabsHtml = '';
                    if (data.tickets.length > 1) {
                        tabsHtml = '<div style="display:flex;gap:6px;margin-bottom:10px;">';
                        data.tickets.forEach((t, idx) => {
                            tabsHtml += `<button class="ticket-tab-btn${idx === selectedTicketIdx ? ' active' : ''}" onclick="window.selectTicketTab(${idx})">${idx + 1}</button>`;
                        });
                        tabsHtml += '</div>';
                    }

                    content.innerHTML = `
                        ${tabsHtml}
                        <div class="qr-img"><div style='font-weight:bold;margin-bottom:2px;'>Entrance QR</div><img src="${qrEntrance}" alt="Entrance QR" style="width:120px;height:120px;"></div>
                        <div class="qr-img" style='margin-top:10px;'><div style='font-weight:bold;margin-bottom:2px;'>Exit QR</div><img src="${qrExit}" alt="Exit QR" style="width:120px;height:120px;"></div>
                        <div class="ticket-detail"><b>Slot:</b> ${ticket.slot_number}</div>
                        <div class="ticket-detail"><b>Date:</b> ${ticket.reservation_date}</div>
                        <div class="ticket-detail"><b>Time:</b> ${timeStr}</div>
                        <div class="ticket-detail"><b>Status:</b> ${ticket.status.charAt(0).toUpperCase() + ticket.status.slice(1)}</div>
                        <button class="cancel-btn" onclick="showCancelModal(${ticket.id})">Cancel Reservation</button>
                        <!-- Close button removed as requested -->
                        <div id='cancelMsg' style='margin-top:8px;font-size:0.98em;'></div>
                    `;
                    panel.style.display = 'block';
                    content.style.display = ticketMinimized ? 'none' : 'block';
                });
        }
        window.selectTicketTab = function(idx) {
            selectedTicketIdx = idx;
            fetchMyTicket();
        }
        // Custom Modal for Cancel Reservation
        let pendingCancelReservationId = null;
        function showCancelModal(reservationId) {
            pendingCancelReservationId = reservationId;
            document.getElementById('customCancelModal').style.display = 'flex';
        }
        function hideCancelModal() {
            document.getElementById('customCancelModal').style.display = 'none';
            pendingCancelReservationId = null;
        }
        function cancelMyTicket(reservationId) {
            fetch('php/cancel_reservation.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ reservation_id: reservationId })
            })
            .then(res => res.json())
            .then(data => {
                const msg = document.getElementById('cancelMsg');
                if (data.success) {
                    msg.style.color = 'green';
                    msg.textContent = 'Reservation cancelled successfully.';
                    fetchMyTicket();
                    fetchSlots && fetchSlots();
                } else {
                    msg.style.color = 'red';
                    msg.textContent = 'Failed to cancel reservation.' + (data.error ? ' ' + data.error : '');
                }
            })
            .catch(() => {
                const msg = document.getElementById('cancelMsg');
                msg.style.color = 'red';
                msg.textContent = 'Failed to cancel reservation. (Server error)';
            });
        }
        // Modal button event listeners
        document.addEventListener('DOMContentLoaded', function() {
            var okBtn = document.getElementById('customCancelOkBtn');
            var cancelBtn = document.getElementById('customCancelCancelBtn');
            if (okBtn) {
                okBtn.onclick = function() {
                    if (pendingCancelReservationId) {
                        cancelMyTicket(pendingCancelReservationId);
                        hideCancelModal();
                    }
                };
            }
            if (cancelBtn) {
                cancelBtn.onclick = function() {
                    hideCancelModal();
                };
            }
        });
        // Removed auto-fetch of ticket panel. Now only shows when icon is clicked.

        // Helper: get PWD status from greeting fetch
        let IS_PWD_USER = false;
        fetch('php/get_user_fname.php')
            .then(res => res.json())
            .then(data => {
                IS_PWD_USER = (data.is_pwd == 1 || data.is_pwd == 2);
            });

        function fetchSlots() {
            const area = document.getElementById('area').value;
            let url = 'php/fetch_slots.php';
            let params = [];
            // Logic: Motorcycle dapat walang lalabas sa Zone A, Zone B, VIP, Outside, PWD
            // Car dapat walang lalabas sa motorcycle zone
            if (SELECTED_VEHICLE_TYPE === 'motorcycle') {
                // If area is motorcycle_zone, show motorcycle slots only
                if (area === 'motorcycle_zone' || area === '') {
                    params.push('vehicle_type=motorcycle');
                    if (area && area === 'motorcycle_zone') params.push('area=' + encodeURIComponent(area));
                } else {
                    // Any other area, show nothing
                    document.getElementById('parkingGrid').innerHTML = '<div>No parking slots found.</div>';
                    return;
                }
            } else if (SELECTED_VEHICLE_TYPE === 'car') {
                // If area is motorcycle_zone, show nothing
                if (area === 'motorcycle_zone') {
                    document.getElementById('parkingGrid').innerHTML = '<div>No parking slots found.</div>';
                    return;
                } else {
                    // Show car slots for selected area or all areas
                    params.push('vehicle_type=car');
                    if (area) params.push('area=' + encodeURIComponent(area));
                }
            }
            if (params.length > 0) url += '?' + params.join('&');
            document.getElementById('parkingGrid').innerHTML = `<div style='color:#008080;font-size:1em;'>Loading...<br>Vehicle type: <b>${SELECTED_VEHICLE_TYPE}</b></div>`;
            fetch(url)
                .then(res => res.json())
                .then(data => {
                    const grid = document.getElementById('parkingGrid');
                    grid.innerHTML = '';
                    if (data.length === 0) {
                        grid.innerHTML += '<div>No parking slots found.</div>';
                        return;
                    }
                    // Sort: if PWD user, PWD slots first
                    if (IS_PWD_USER) {
                        data.sort((a, b) => (b.is_pwd_slot || 0) - (a.is_pwd_slot || 0));
                    }
                    data.forEach(slot => {
                        const div = document.createElement('div');
                        div.className = 'slot ' + (slot.status ? slot.status.toLowerCase() : '');
                        div.innerHTML = `Slot ${slot.slot_number} ${slot.status ? '(' + slot.status + ')' : ''}`;
                        if (IS_PWD_USER && slot.is_pwd_slot == 1) {
                            div.style.background = '#e3f2fd';
                            div.style.border = '2px solid #1976d2';
                            div.style.color = '#1976d2';
                            div.innerHTML += ' <span style=\"background:#1976d2;color:#fff;border-radius:4px;padding:2px 8px;font-size:0.95em;margin-left:6px;\">PWD Recommended</span>';
                        }
                        grid.appendChild(div);
                    });
                });
        }
        setInterval(fetchSlots, 2000);
        window.onload = fetchSlots;
        </script>
    </section>

    <!-- Calendar & Time Picker Section for Booking Preview (moved above reservation) -->
    <section id="calendar-preview" style="background: rgba(255,255,255,0.97); padding: 20px; margin: 20px auto; border-radius: 10px; box-shadow: 0 0 10px rgba(0, 0, 0, 0.1); max-width: 600px; border: 2px solid #002D62;">
        <h2 style="font-size:2rem; font-weight:600; margin-bottom:18px; margin-top:0;">Check Parking Slot Availability by Date & Time</h2>
        <div id="calendarContainer" style="display:flex; flex-direction:column; align-items:center; gap:10px; margin-bottom:10px;"></div>
        <input type="time" id="calendar-time" required style="width:160px; height:40px; font-size:16px; padding:0 16px; border-radius:6px; border:1px solid #ccc; margin-bottom:10px;">
        <button id="clearTimeBtn" type="button" style="margin-left:8px; padding:8px 16px; font-size:15px; border-radius:6px; border:1px solid #ccc; background:#e0eaff; color:#002D62; cursor:pointer;">Clear</button>
        <div id="calendarInfo" style="margin-top:8px; color:#002D62; font-size:1em;"></div>
        <div id="bookingsList" style="margin-top:10px; text-align:left; max-width:500px; margin-left:auto; margin-right:auto;"></div>
        <script>
        // Calendar logic
        let selectedDate = '';
        let selectedTime = '';
        function renderCalendar(year, month) {
            const today = new Date();
            const firstDay = new Date(year, month, 1);
            const lastDay = new Date(year, month + 1, 0);
            let html = `<div style='display:flex;justify-content:center;align-items:center;gap:10px;margin-bottom:6px;'>`;
            html += `<button id='prevMonth'>&lt;</button>`;
            html += `<span style='font-weight:bold;font-size:1.1em;'>${firstDay.toLocaleString('default', { month: 'long' })} ${year}</span>`;
            html += `<button id='nextMonth'>&gt;</button></div>`;
            html += `<table style='border-collapse:collapse;'><thead><tr>`;
            const days = ['Sun','Mon','Tue','Wed','Thu','Fri','Sat'];
            for (let d of days) html += `<th style='padding:4px 8px;color:#002D62;'>${d}</th>`;
            html += `</tr></thead><tbody><tr>`;
            for (let i = 0; i < firstDay.getDay(); i++) html += `<td></td>`;
            for (let d = 1; d <= lastDay.getDate(); d++) {
                const dateStr = `${year}-${String(month+1).padStart(2,'0')}-${String(d).padStart(2,'0')}`;
                let isToday = today.getFullYear() === year && today.getMonth() === month && today.getDate() === d;
                let isSelected = selectedDate === dateStr;
                html += `<td><button class='calendar-day${isSelected ? ' calendar-day-selected' : ''}' data-date='${dateStr}' style='width:36px;height:36px;border-radius:50%;border:1.5px solid #008080;background:${isToday ? '#e0eaff' : '#fff'};color:#002D62;font-weight:bold;cursor:pointer;margin:2px;'>${d}</button></td>`;
                if ((firstDay.getDay() + d) % 7 === 0) html += `</tr><tr>`;
            }
            html += `</tr></tbody></table>`;
            document.getElementById('calendarContainer').innerHTML = html;
            document.getElementById('prevMonth').onclick = () => renderCalendar(year, month-1);
            document.getElementById('nextMonth').onclick = () => renderCalendar(year, month+1);
            document.querySelectorAll('.calendar-day').forEach(btn => {
                btn.onclick = function() {
                    selectedDate = this.getAttribute('data-date');
                    renderCalendar(year, month); // re-render to update highlight
                    updateAllSections();
                };
            });
        }
        function updateAllSections() {
            selectedTime = document.getElementById('calendar-time').value;
            let info = '';
            if (selectedDate) info += `Date: ${selectedDate}`;
            if (selectedTime) info += ` Time: ${selectedTime}`;
            document.getElementById('calendarInfo').textContent = info ? `Showing availability for: ${info}` : '';
            // Trigger update for search, real-time, and AI sections
            fetchSlots();
            fetchAvailability();
            if (typeof fetchAISuggestion === 'function') fetchAISuggestion();
            // Fetch bookings for selected date
            fetchBookingsForDate();
        }

        // Real-time auto-refresh for calendar/slot status
        setInterval(() => {
            if (selectedDate) updateAllSections();
        }, 2000);
        function fetchBookingsForDate() {
            if (!selectedDate) {
                document.getElementById('bookingsList').innerHTML = '';
                return;
            }
            // Fetch all slots first
            fetch('php/fetch_slots.php')
                .then(res => res.json())
                .then(slots => {
                    // Fetch bookings for the selected date only (not time)
                    fetch('php/bookings_by_date.php?date=' + encodeURIComponent(selectedDate))
                        .then(res => res.json())
                        .then(bookings => {
                            const bookingsDiv = document.getElementById('bookingsList');
                            if (!Array.isArray(slots) || slots.length === 0) {
                                bookingsDiv.innerHTML = '<span style="color:#888;">No slots found.</span>';
                                return;
                            }
                            // Filter bookings by selectedTime (start_time matches selectedTime)
                            let filteredBookings = bookings;
                            if (selectedTime) {
                                filteredBookings = bookings.filter(b => {
                                    // Compare only hour and minute
                                    if (!b.start_time) return false;
                                    let bookingStart = b.start_time.substring(0,5);
                                    return bookingStart === selectedTime;
                                });
                            }
                            // Map bookings by slot_number for quick lookup
                            const slotBookings = {};
                            filteredBookings.forEach(b => {
                                if (!slotBookings[b.slot_number]) slotBookings[b.slot_number] = [];
                                slotBookings[b.slot_number].push(b);
                            });
                            let html = '<b>Slots Status:</b><div style="margin-top:8px;">';
                            slots.forEach(slot => {
                                const slotNum = slot.slot_number;
                                html += `<div style='margin-bottom:8px;padding:6px 0;border-bottom:1px solid #eee;'><b>Slot:</b> ${slotNum}`;
                                if (slotBookings[slotNum] && slotBookings[slotNum].length > 0) {
                                    // Show all reservations for this slot (filtered)
                                    html += `<ul style='margin:6px 0 0 0;padding-left:18px;'>`;
                                    slotBookings[slotNum].forEach(b => {
                                        let badge = '';
                                        if (b.status === 'reserved') {
                                            badge = `<span style='background:#e0eaff;color:#0d47a1;border:2px solid #0d47a1;padding:2px 12px;border-radius:8px;font-weight:600;margin-left:8px;'>Reserved</span>`;
                                        } else if (b.status === 'occupied') {
                                            badge = `<span style='background:#ffe0e0;color:#b71c1c;border:2px solid #b71c1c;padding:2px 12px;border-radius:8px;font-weight:600;margin-left:8px;'>Occupied</span>`;
                                        }
                                        function to12hr(t) {
                                            if (!t) return '';
                                            const [h, m] = t.split(":");
                                            let hour = parseInt(h);
                                            const ampm = hour >= 12 ? 'PM' : 'AM';
                                            hour = hour % 12 || 12;
                                            return `${hour}:${m} ${ampm}`;
                                        }
                                        let startTime = b.start_time ? b.start_time.substring(0,5) : '';
                                        let endTime = b.end_time ? b.end_time.substring(0,5) : '';
                                        let timeStr = `<b>Time:</b> ${to12hr(startTime)} - ${to12hr(endTime)}`;
                                        html += `<li style='margin-bottom:8px;'><b>User:</b> ${b.user_id} ${timeStr} ${badge}</li>`;
                                    });
                                    html += `</ul>`;
                                } else {
                                    // Only show the Available badge if there are NO bookings for this slot
                                    html += ` <span style='background:#e0f5e0;color:#137333;border:2px solid #137333;padding:2px 12px;border-radius:8px;font-weight:600;margin-left:8px;'>Available</span>`;
                                }
                                html += `</div>`;
                            });
                            html += '</div>';
                            bookingsDiv.innerHTML = html;
                        })
                        .catch(() => {
                            document.getElementById('bookingsList').innerHTML = '<span style="color:#b71c1c;">Error loading bookings.</span>';
                        });
                });
        }
        document.getElementById('calendar-time').addEventListener('change', updateAllSections);
        document.getElementById('clearTimeBtn').addEventListener('click', function() {
            document.getElementById('calendar-time').value = '';
            updateAllSections();
        });
        // Render calendar for current month on load
        const now = new Date();
        renderCalendar(now.getFullYear(), now.getMonth());
        </script>
    </section>

    <section id="reserve">
        <h2>Book & Reserve a Parking Space</h2>
        <div id="operating-hours-info" style="margin-bottom:10px; color:#008080; font-weight:600;"></div>
        <form id="reserveForm" style="display: flex; flex-wrap: wrap; gap: 12px; align-items: center; justify-content: center; max-width: 700px; margin: 0 auto;">
                        <!-- User ID is now visible but readonly -->
                        <input type="text" name="user_id" id="user_id" value="<?php echo htmlspecialchars($user_id); ?>" readonly style="flex: 1 1 120px; min-width: 120px; height: 48px; font-size: 16px; padding: 0 16px; border-radius: 6px; border: 1px solid #ccc; background: #f5f5f5; color: #888;"> 
            <!-- User ID field removed, backend will use session -->
            <input type="text" name="slot_id_display" id="slot_id_display" placeholder="Slot ID" required autocomplete="off" style="flex: 1 1 120px; min-width: 120px; height: 48px; font-size: 16px; padding: 0 16px; border-radius: 6px; border: 1px solid #ccc;">
            <input type="hidden" name="slot_id" id="slot_id">
            <div id="slotIdSuggestions" style="position:absolute;z-index:10000;background:#fff;border:1px solid #ccc;border-radius:6px;max-height:180px;overflow-y:auto;display:none;"></div>
            <script>
            // --- Slot ID Autocomplete Filtered by Vehicle Type ---
            const slotIdInput = document.getElementById('slot_id_display');
            const slotIdHidden = document.getElementById('slot_id');
            const slotIdSuggestions = document.getElementById('slotIdSuggestions');
            slotIdInput.addEventListener('input', function() {
                const val = this.value.trim().toLowerCase();
                let url = 'php/fetch_slots.php?vehicle_type=' + encodeURIComponent(SELECTED_VEHICLE_TYPE);
                fetch(url)
                    .then(res => res.json())
                    .then(slots => {
                        let filtered = slots.filter(s => s.slot_number.toLowerCase().includes(val));
                        if (filtered.length === 0 || val === '') {
                            slotIdSuggestions.style.display = 'none';
                            return;
                        }
                        slotIdSuggestions.innerHTML = filtered.map(s => `<div style='padding:8px 12px;cursor:pointer;' data-id='${s.id}' data-num='${s.slot_number}'>${s.slot_number}</div>`).join('');
                        const rect = slotIdInput.getBoundingClientRect();
                        slotIdSuggestions.style.left = rect.left + 'px';
                        slotIdSuggestions.style.top = (rect.bottom + window.scrollY) + 'px';
                        slotIdSuggestions.style.width = rect.width + 'px';
                        slotIdSuggestions.style.display = 'block';
                    });
            });
            slotIdSuggestions.addEventListener('mousedown', function(e) {
                if (e.target && e.target.dataset && e.target.dataset.num) {
                    slotIdInput.value = e.target.dataset.num;
                    slotIdHidden.value = e.target.dataset.id;
                    slotIdSuggestions.style.display = 'none';
                }
            });
            document.addEventListener('click', function(e) {
                if (!slotIdSuggestions.contains(e.target) && e.target !== slotIdInput) {
                    slotIdSuggestions.style.display = 'none';
                }
            });
            // Hide suggestions on form submit
            document.getElementById('reserveForm').addEventListener('submit', function(e) {
                slotIdSuggestions.style.display = 'none';
                // Validate slot_id is from filtered list
                if (!slotIdHidden.value) {
                    e.preventDefault();
                    document.getElementById('reserveMsg').style.color = 'red';
                    document.getElementById('reserveMsg').textContent = 'Please select a valid slot from the list.';
                    slotIdInput.focus();
                    return false;
                }
            });
            // Update suggestions when vehicle type changes
            window.setVehicleType = (function(orig){
                return function(type) {
                    orig(type);
                    slotIdInput.value = '';
                    slotIdHidden.value = '';
                    slotIdSuggestions.style.display = 'none';
                }
            })(window.setVehicleType);
            </script>
            <input type="date" name="reservation_date" id="reservation_date" required style="flex: 1 1 120px; min-width: 120px; height: 48px; font-size: 16px; padding: 0 16px; border-radius: 6px; border: 1px solid #ccc;">
            <input type="time" name="start_time" id="start_time" required style="flex: 1 1 100px; min-width: 100px; height: 48px; font-size: 16px; padding: 0 16px; border-radius: 6px; border: 1px solid #ccc;" placeholder="Start Time">
            <input type="time" name="end_time" id="end_time" required style="flex: 1 1 100px; min-width: 100px; height: 48px; font-size: 16px; padding: 0 16px; border-radius: 6px; border: 1px solid #ccc;" placeholder="End Time">
            <button type="submit" style="background: #008080; color: #fff; border: none; padding: 14px 32px; font-size: 16px; cursor: pointer; border-radius: 6px; height: 48px; transition: background 0.2s;">Reserve Now</button>
            <button type="button" id="clearReserveBtn" style="background: #e0eaff; color: #002D62; border: none; padding: 14px 32px; font-size: 16px; cursor: pointer; border-radius: 6px; height: 48px; margin-left:8px; transition: background 0.2s;">Clear</button>
        </form>
        <div id="reserveMsg" style="margin-top:10px;"></div>
        <script>
        // Display current operating hours
        fetch('php/get_operating_hours.php')
            .then(res => res.json())
            .then(data => {
                if(data.operating_start && data.operating_end) {
                    // Format to 12-hour
                    function to12hr(tm) {
                        if (!tm) return '';
                        const [h, m] = tm.split(":");
                        let hour = parseInt(h);
                        const ampm = hour >= 12 ? 'PM' : 'AM';
                        hour = hour % 12 || 12;
                        return `${hour}:${m} ${ampm}`;
                    }
                    document.getElementById('operating-hours-info').textContent = `Operating Hours: ${to12hr(data.operating_start)} - ${to12hr(data.operating_end)}`;
                }
            });

        document.getElementById('clearReserveBtn').addEventListener('click', function() {
            document.getElementById('slot_id').value = '';
            document.getElementById('reservation_date').value = '';
            document.getElementById('start_time').value = '';
            document.getElementById('end_time').value = '';
            document.getElementById('reserveMsg').textContent = '';
        });
        document.getElementById('reserveForm').addEventListener('submit', function(e) {
            e.preventDefault();
            const user_id = document.getElementById('user_id').value;
            const slot_id = document.getElementById('slot_id').value;
            const reservation_date = document.getElementById('reservation_date').value;
            const start_time = document.getElementById('start_time').value;
            const end_time = document.getElementById('end_time').value;
            fetch('php/reserve_parking.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ user_id, slot_id, reservation_date, start_time, end_time })
            })
            .then(res => res.text())
            .then(text => {
                console.log('RAW RESPONSE:', text);
                let data;
                try {
                    data = JSON.parse(text);
                } catch (e) {
                    const msg = document.getElementById('reserveMsg');
                    msg.style.color = 'red';
                    msg.textContent = 'Reservation failed. (Invalid JSON response)';
                    return;
                }
                const msg = document.getElementById('reserveMsg');
                if (data.success) {
                    msg.style.color = 'green';
                    msg.textContent = 'Reserve Successfully!';
                    fetchSlots(); // refresh parking slots status
                    fetchMyTicket && fetchMyTicket(); // refresh ticket panel
                } else {
                    msg.style.color = 'red';
                    msg.textContent = 'Reservation failed.' + (data.error ? ' ' + data.error : '');
                }
            })
            .catch(() => {
                const msg = document.getElementById('reserveMsg');
                msg.style.color = 'red';
                msg.textContent = 'Reservation failed. (Server error or invalid response)';
            });
        });
        </script>
    </section>
    </section>

    <section id="availability">
        <h2>Real-Time Parking Slot Availability</h2>

        <div id="availabilityGrid" style="display:flex; flex-direction:column; align-items:center; width:100%;"></div>
        <style>
        .slot-row {
            display: grid;
            grid-template-columns: 1fr auto;
            align-items: center;
            gap: 18px;
            margin: 10px 0 0 0;
            width: 100%;
            max-width: 350px;
        }
        .slot-label {
            font-size: 1.15rem;
            font-weight: 600;
            color: #111;
            text-align: left;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .slot-status {
            font-size: 1.1rem;
            font-weight: 600;
            padding: 4px 16px;
            border-radius: 8px;
            display: inline-block;
            min-width: 90px;
            text-align: center;
        }
        .status-available {
            background: #e0f5e0;
            color: #137333;
            border: 2px solid #137333;
        }
        .status-reserved {
            background: #e0eaff;
            color: #0d47a1;
            border: 2px solid #0d47a1;
        }
        .status-occupied {
            background: #ffe0e0;
            color: #b71c1c;
            border: 2px solid #b71c1c;
        }
        </style>
        <script>
        // Helper: get PWD status from greeting fetch (shared)
        let IS_PWD_USER_AVAIL = false;
        fetch('php/get_user_fname.php')
            .then(res => res.json())
            .then(data => {
                IS_PWD_USER_AVAIL = (data.is_pwd == 1 || data.is_pwd == 2);
            });

        function fetchAvailability() {
            // Get today's date in YYYY-MM-DD format
            const today = new Date();
            const yyyy = today.getFullYear();
            const mm = String(today.getMonth() + 1).padStart(2, '0');
            const dd = String(today.getDate()).padStart(2, '0');
            const dateStr = `${yyyy}-${mm}-${dd}`;
            let url = `php/availability.php?date=${dateStr}`;
            if (typeof SELECTED_VEHICLE_TYPE !== 'undefined' && SELECTED_VEHICLE_TYPE) {
                url += `&vehicle_type=${encodeURIComponent(SELECTED_VEHICLE_TYPE)}`;
            }
            fetch(url)
                .then(res => res.json())
                .then(data => {
                    const grid = document.getElementById('availabilityGrid');
                    grid.innerHTML = '';
                    if (!Array.isArray(data) || data.length === 0) {
                        grid.innerHTML = '<div style="width:100%;text-align:center;color:#888;font-size:1.1em;">No parking slots found.</div>';
                        return;
                    }
                    // Sort: if PWD user, PWD slots first
                    if (IS_PWD_USER_AVAIL) {
                        data.sort((a, b) => (b.is_pwd_slot || 0) - (a.is_pwd_slot || 0));
                    }
                    // Add label if PWD user and there are PWD slots
                    if (IS_PWD_USER_AVAIL && data.some(slot => slot.is_pwd_slot == 1)) {
                        const labelDiv = document.createElement('div');
                        labelDiv.style.fontWeight = 'bold';
                        labelDiv.style.color = '#1976d2';
                        labelDiv.style.marginBottom = '8px';
                        labelDiv.style.fontSize = '1.1em';
                        labelDiv.textContent = 'PWD Recommended';
                        labelDiv.style.textAlign = 'center';
                        labelDiv.style.width = '100%';
                        grid.appendChild(labelDiv);
                    }
                    data.forEach(slot => {
                        const row = document.createElement('div');
                        row.className = 'slot-row';
                        const label = document.createElement('span');
                        label.className = 'slot-label';
                        label.textContent = `Slot ${slot.slot_number}`;
                        if (IS_PWD_USER_AVAIL && slot.is_pwd_slot == 1) {
                            label.style.background = '#e3f2fd';
                            label.style.border = '2px solid #1976d2';
                            label.style.color = '#1976d2';
                            label.style.borderRadius = '6px';
                            label.style.padding = '2px 10px';
                            label.innerHTML += ' <span style="background:#1976d2;color:#fff;border-radius:4px;padding:2px 8px;font-size:0.95em;margin-left:6px;">PWD</span>';
                        }
                        const status = document.createElement('span');
                        status.className = 'slot-status';
                        let stat = slot.status.toLowerCase();
                        if (stat === 'available') status.classList.add('status-available');
                        else if (stat === 'reserved') status.classList.add('status-reserved');
                        else if (stat === 'occupied') status.classList.add('status-occupied');
                        status.textContent = slot.status.charAt(0).toUpperCase() + slot.status.slice(1).toLowerCase();
                        row.appendChild(label);
                        row.appendChild(status);
                        grid.appendChild(row);
                    });
                })
                .catch(err => {
                    const grid = document.getElementById('availabilityGrid');
                    grid.innerHTML = '<div style="width:100%;text-align:center;color:#888;font-size:1.1em;">Error loading slots.</div>';
                    console.error('Error fetching slots:', err);
                });
        }
        setInterval(fetchAvailability, 5000);
        window.addEventListener('DOMContentLoaded', fetchAvailability);
        // Update real-time availability when vehicle type changes
        window.setVehicleType = (function(orig){
            return function(type) {
                orig(type);
                fetchAvailability();
            }
        })(window.setVehicleType);
        </script>
    </section>

    <section id="ai-prediction">
        <h2>AI-Powered Parking Slot Prediction</h2>
        <div id="ai-suggestions" style="margin-top:18px; font-size:1.15em; color:#333; text-align:center;"></div>
        <script>
        let aiSlots = [];
        let aiCurrentIdx = 0;
        function renderAISlot(idx) {
            const aiDiv = document.getElementById('ai-suggestions');
            if (!aiSlots.length) {
                aiDiv.innerHTML = `<span style='color:#b71c1c; font-weight:bold;'>No historical data or available slot to provide prediction at the moment.</span>`;
                return;
            }
            // Check if all slots are error slots (but allow 0% forecast)
            const allError = aiSlots.every(slot => slot.explanation && slot.explanation.toLowerCase().includes('error in ai prediction'));
            if (allError && aiSlots.every(slot => slot.prediction_score === 0)) {
                aiDiv.innerHTML = `<span style='color:#b71c1c; font-weight:bold;'>${aiSlots[0].explanation}</span>`;
                return;
            }
            const slot = aiSlots[idx];
            const bar = `<div style='background:#e0f5e0;border-radius:6px;width:100%;height:14px;margin:8px 0 12px 0;'><div style='background:#137333;height:14px;border-radius:6px;width:${slot.prediction_score}%;transition:width 0.5s;'></div></div>`;
            let explanation = slot.explanation.replace(/\n/g, '<br>');
            aiDiv.innerHTML = `
                <div style='display:flex;flex-direction:column;align-items:center;gap:10px;'>
                    <div style='display:flex;align-items:center;gap:12px;'>
                        <div style='display:flex;flex-direction:column;align-items:center;'>
                            <span style='font-size:1.1em;color:#008080;background:#e0eaff;border-radius:18px 18px 0 0;padding:6px 18px 2px 18px;font-weight:700;min-width:70px;text-align:center;'>${slot.label ? slot.label : ''}</span>
                            <span style='font-size:2em;color:#008080;background:#e0eaff;border-radius:0 0 18px 18px;padding:2px 18px 8px 18px;font-weight:bold;min-width:70px;text-align:center;'>${slot.slot_number}</span>
                        </div>
                        <div style='text-align:left;min-width:220px;'>
                            <div style='font-size:1.15em;font-weight:600;color:#137333;'>${slot.prediction_score}% chance available</div>
                            ${bar}
                            <div style='font-size:1em;color:#444;margin-top:6px;'>${explanation}</div>
                        </div>
                    </div>
                </div>
                <div style='margin-top:12px;font-size:0.98em;color:#888;'>Showing top ${aiSlots.length} slots. Auto-switches every 5 seconds.</div>
            `;
        }
        function fetchAIPrediction() {
            let url = 'php/predict_parking.php';
            fetch(url)
                .then(res => res.json())
                .then(data => {
                    aiSlots = Array.isArray(data) ? data : [];
                    // Do not reset aiCurrentIdx, just render current slot
                    if (aiCurrentIdx >= aiSlots.length) aiCurrentIdx = 0;
                    renderAISlot(aiCurrentIdx);
                })
                .catch(() => {
                    document.getElementById('ai-suggestions').innerHTML = '<span style="color:#b71c1c;">Error in AI prediction.</span>';
                });
        }
        // Auto-update AI prediction data every 5 seconds
        setInterval(() => {
            fetchAIPrediction();
        }, 5000);
        // Auto-switch slot display every 5 seconds (single interval)
        setInterval(() => {
            if (aiSlots.length > 1) {
                aiCurrentIdx = (aiCurrentIdx + 1) % aiSlots.length;
                renderAISlot(aiCurrentIdx);
            } else if (aiSlots.length === 1) {
                aiCurrentIdx = 0;
                renderAISlot(aiCurrentIdx);
            }
        }, 5000);
        window.addEventListener('DOMContentLoaded', fetchAIPrediction);
        </script>
    </section>
    
        <section id="chatbot">
        <h2 style="display:flex;align-items:center;gap:12px;">AI-Based Chatbot Support <span style="font-size:0.7em;color:#00b300;font-weight:bold;">Online &#9679;</span></h2>
        <div id="chatbox" style="min-height:120px;max-height:260px;overflow-y:auto;background:#f9f9f9;border-radius:8px;padding:12px 10px 10px 10px;margin-bottom:8px;border:1px solid #ccc;"></div>
        <div id="chatbot-quick-btns" style="margin-bottom:8px;">
            <button class="chatbot-quick-btn" data-msg="check available slots">Check available slots</button>
            <button class="chatbot-quick-btn" data-msg="how to reserve?">How to reserve?</button>
            <button class="chatbot-quick-btn" data-msg="slot status">Slot status</button>
        </div>
        <input type="text" id="user-input" placeholder="Ask something..." style="width:70%;padding:8px 10px;border-radius:6px;border:1px solid #ccc;">
        <button id="send-button" style="background:#008080;color:#fff;border:none;border-radius:6px;padding:8px 22px;font-size:1em;font-weight:600;margin-left:8px;cursor:pointer;">Send</button>
        <script src="js/chatbot.js"></script>
    </section>
        <!-- Custom Cancel Modal -->
        <div id="customCancelModal" class="custom-modal-overlay" style="display:none;">
            <div class="custom-modal">
                <p style="font-size:1.15em;">Are you sure you want to cancel this reservation?</p>
                <div class="custom-modal-actions">
                    <button id="customCancelOkBtn" class="btn btn-danger">OK</button>
                    <button id="customCancelCancelBtn" class="btn btn-secondary">Cancel</button>
                </div>
            </div>
        </div>

        <!-- Floating Mic Voice Command -->
        <script src="js/voice_mic.js"></script>

</body>
<style>
.custom-modal-overlay {
    position: fixed;
    top: 0; left: 0; right: 0; bottom: 0;
    background: rgba(0,0,0,0.5);
    display: flex;
    align-items: center;
    justify-content: center;
    z-index: 9999;
}
.custom-modal {
    background: #222;
    color: #fff;
    padding: 2rem 2.5rem;
    border-radius: 12px;
    box-shadow: 0 2px 16px rgba(0,0,0,0.3);
    min-width: 320px;
    text-align: center;
}
.custom-modal-actions {
    margin-top: 1.5rem;
    display: flex;
    gap: 1rem;
    justify-content: center;
}
.custom-modal .btn {
    min-width: 80px;
}
</style>
</html>