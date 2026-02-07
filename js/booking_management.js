// Booking Management JS

console.log('DEBUG: booking_management.js loaded');
document.addEventListener("DOMContentLoaded", function () {
    // Tanggalin ang sidebar nav click handler para hindi ma-override ang global section switching

    // Show bookings section
    window.showBookingsSection = function () {
        hideAllSections();
        document.getElementById("section-bookings").style.display = "block";
    };

    // Hide all dashboard sections
    function hideAllSections() {
        document.querySelectorAll('.dashboard-section').forEach(sec => sec.style.display = 'none');
    }

    // Fetch bookings on button click
    const fetchBtn = document.getElementById("fetch-bookings-btn");
    if (fetchBtn) {
        fetchBtn.addEventListener("click", function(e) {
            fetchBookings();
        });
    }

    function fetchBookings() {
        const dateInput = document.getElementById("booking-date");
        let date = dateInput ? dateInput.value : '';
        if (!date) {
            // Optional: pwede maglagay ng maliit na warning dito
            return;
        }
        fetch(`php/bookings_by_date.php?date=${date}`)
            .then(res => res.json())
            .then(data => renderBookingsTable(data))
            .catch(() => {
                document.getElementById("bookings-table-container").innerHTML = '<div style="color:red;">Error loading bookings.</div>';
            });
    }

    function renderBookingsTable(bookings) {
        if (!bookings || bookings.length === 0) {
            document.getElementById("bookings-table-container").innerHTML = '<div style="color:#888;">No bookings found for this date.</div>';
            return;
        }
        let html = `<div style="display:flex; flex-wrap:wrap; gap:24px; align-items:flex-start;">`;
        bookings.forEach(b => {
            // Format time to standard 12-hour with AM/PM
            function formatTime(t) {
                if (!t) return '';
                const [h, m, s] = t.split(":");
                let hour = parseInt(h, 10);
                const ampm = hour >= 12 ? 'PM' : 'AM';
                hour = hour % 12;
                if (hour === 0) hour = 12;
                return `${hour}:${m} ${ampm}`;
            }
            html += `<div style="display:flex; flex-direction:column; gap:7px; min-width:260px; max-width:320px; margin:0; padding:16px 14px 12px 14px; background:#fffbe7; box-shadow:0 2px 10px #00808022; border:2px solid #ff9800; border-radius:12px;">` +
                `<div style='background:#e6f7f7; border-radius:6px; padding:7px 10px; margin-bottom:2px;'><b>User ID:</b> ${b.user_id || b.reservation_id || ''}</div>` +
                `<div style='background:#e6f7f7; border-radius:6px; padding:7px 10px; margin-bottom:2px;'><b>User Name:</b> ${b.user_name || ''}</div>` +
                `<div style='background:#e6f7f7; border-radius:6px; padding:7px 10px; margin-bottom:2px;'><b>Slot Number:</b> ${b.slot_number || b.slot_id || ''}</div>` +
                `<div style='background:#e6f7f7; border-radius:6px; padding:7px 10px; margin-bottom:2px;'><b>Location:</b> ${b.location || ''}</div>` +
                `<div style='background:#e6f7f7; border-radius:6px; padding:7px 10px; margin-bottom:2px;'><b>Date:</b> ${b.reservation_date || ''}</div>` +
                `<div style='background:#e6f7f7; border-radius:6px; padding:7px 10px; margin-bottom:2px;'><b>Check-in Time:</b> ${formatTime(b.start_time) || ''}</div>` +
                `<div style='background:#e6f7f7; border-radius:6px; padding:7px 10px; margin-bottom:2px;'><b>Check-out Time:</b> ${formatTime(b.end_time) || ''}</div>` +
                `<div style='background:#e6f7f7; border-radius:6px; padding:7px 10px; margin-bottom:2px;'><b>Status:</b> ${b.status || ''}</div>` +
                `<div style='display:flex; gap:8px; margin-top:8px;'>` +
                    `<button class="view-booking-btn" data-id="${b.reservation_id}" style="padding:6px 14px;background:#1976d2;color:#fff;border:none;border-radius:6px;cursor:pointer;font-weight:600;">View</button>` +
                    `<button class="cancel-booking-btn" data-id="${b.reservation_id}" style="padding:6px 14px;background:#d32f2f;color:#fff;border:none;border-radius:6px;cursor:pointer;font-weight:600;">Cancel</button>` +
                `</div>` +
            `</div>`;
        });
        html += `</div>`;
        document.getElementById("bookings-table-container").innerHTML = html;
        // Attach cancel event
        document.querySelectorAll('.cancel-booking-btn').forEach(btn => {
            btn.addEventListener('click', function () {
                const reservationId = this.getAttribute('data-id');
                showCancelBookingModal(reservationId);
            });
        });

    function showCancelBookingModal(reservationId) {
        // Remove existing modal if any
        const oldModal = document.getElementById('cancelBookingModal');
        if (oldModal) oldModal.remove();
        // Find booking status
        let bookingStatus = null;
        const bookingCards = document.querySelectorAll('[data-id]');
        bookingCards.forEach(card => {
            if (card.getAttribute('data-id') == reservationId) {
                const statusElem = card.querySelector('div:last-child');
                if (statusElem) bookingStatus = statusElem.textContent.replace('Status:', '').trim().toLowerCase();
            }
        });
        // Create modal
        const modal = document.createElement('div');
        modal.id = 'cancelBookingModal';
        if (bookingStatus === 'occupied') {
            modal.innerHTML = `
                <div style="position:fixed;top:0;left:0;width:100vw;height:100vh;background:rgba(0,0,0,0.35);z-index:99999;display:flex;align-items:center;justify-content:center;">
                    <div style="background:#fff;padding:32px 28px 22px 28px;border-radius:14px;box-shadow:0 4px 24px rgba(0,0,0,0.18);min-width:320px;max-width:90vw;text-align:center;">
                        <div style='font-size:1.15em;font-weight:600;margin-bottom:18px;color:#b71c1c;'>Cannot Cancel Reservation</div>
                        <div style='margin-bottom:22px;font-size:1.05em;'>This booking is already <b>occupied</b> and cannot be cancelled.</div>
                        <button id='cancelBookingNoBtn' style='background:#e0e0e0;color:#222;border:none;border-radius:6px;padding:10px 22px;font-size:1em;font-weight:600;cursor:pointer;'>OK</button>
                    </div>
                </div>
            `;
            document.body.appendChild(modal);
            document.getElementById('cancelBookingNoBtn').onclick = () => modal.remove();
        } else {
            modal.innerHTML = `
                <div style="position:fixed;top:0;left:0;width:100vw;height:100vh;background:rgba(0,0,0,0.35);z-index:99999;display:flex;align-items:center;justify-content:center;">
                    <div style="background:#fff;padding:32px 28px 22px 28px;border-radius:14px;box-shadow:0 4px 24px rgba(0,0,0,0.18);min-width:320px;max-width:90vw;text-align:center;">
                        <div style='font-size:1.15em;font-weight:600;margin-bottom:18px;color:#b71c1c;'>Cancel Reservation</div>
                        <div style='margin-bottom:22px;font-size:1.05em;'>Are you sure you want to cancel this reservation?</div>
                        <button id='cancelBookingYesBtn' style='background:#b71c1c;color:#fff;border:none;border-radius:6px;padding:10px 28px;font-size:1em;font-weight:600;margin-right:12px;cursor:pointer;'>Yes, Cancel</button>
                        <button id='cancelBookingNoBtn' style='background:#e0e0e0;color:#222;border:none;border-radius:6px;padding:10px 22px;font-size:1em;font-weight:600;cursor:pointer;'>No</button>
                    </div>
                </div>
            `;
            document.body.appendChild(modal);
            document.getElementById('cancelBookingNoBtn').onclick = () => modal.remove();
            document.getElementById('cancelBookingYesBtn').onclick = function() {
                modal.remove();
                cancelBooking(reservationId);
            };
        }
    }
        // View button (fixed for card layout)
        document.querySelectorAll('.view-booking-btn').forEach(btn => {
            btn.addEventListener('click', function () {
                const card = this.closest('div[style*="flex-direction:column"]');
                if (!card) return;
                const fields = card.querySelectorAll('div');
                const labels = [
                    'User ID', 'User Name', 'Slot Number', 'Location', 'Date', 'Check-in Time', 'Check-out Time', 'Status'
                ];
                let content = '<h2 style="color:#008080;margin-bottom:12px;">Booking Details</h2><table style="width:100%;font-size:1.1em;">';
                for (let i = 0; i < labels.length && i < fields.length; i++) {
                    const value = fields[i].textContent.replace(labels[i]+':', '').trim();
                    content += `<tr><td style='font-weight:bold;color:#1976d2;'>${labels[i]}</td><td>${value}</td></tr>`;
                }
                content += '</table>';
                document.getElementById('booking-modal-content').innerHTML = content;
                document.getElementById('booking-view-modal').style.display = 'flex';
            });
        });
        // Close modal
        const closeModalBtn = document.getElementById('close-booking-modal');
        if (closeModalBtn) {
            closeModalBtn.addEventListener('click', function () {
                document.getElementById('booking-view-modal').style.display = 'none';
            });
        }

        function approveBooking(reservationId) {
            fetch('php/approve_booking.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: `reservation_id=${encodeURIComponent(reservationId)}`
            })
            .then(res => res.json())
            .then(resp => {
                if (resp.success) {
                    alert('Booking approved!');
                    fetchBookings();
                } else {
                    alert('Failed to approve booking.');
                }
            })
            .catch(() => alert('Error approving booking.'));
        }
    }

    function cancelBooking(reservationId) {
        // Get user_id from session (if available in DOM)
        let user_id = null;
        try {
            user_id = window.sessionUserId || (typeof SESSION_USER_ID !== 'undefined' ? SESSION_USER_ID : null);
        } catch(e) { user_id = null; }
        fetch('php/cancel_reservation.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ reservation_id: reservationId, user_id: user_id })
        })
        .then(res => res.json())
        .then(resp => {
            if (resp.success) {
                // Show custom cancel success modal
                const cancelModal = document.getElementById('cancel-success-modal');
                if (cancelModal) {
                    cancelModal.style.display = 'flex';
                    const closeBtn = document.getElementById('close-cancel-success-modal');
                    if (closeBtn) {
                        closeBtn.onclick = function() {
                            cancelModal.style.display = 'none';
                        };
                    }
                }
                fetchBookings();
            } else {
                alert('Failed to cancel booking. Reason: ' + (resp.error || 'Unknown error'));
            }
        })
        .catch((err) => {
            alert('Error cancelling booking. ' + err);
        });
    }

    // Auto-load today's bookings at start
    const dateInput = document.getElementById("booking-date");
    if (dateInput) {
        const today = new Date();
        dateInput.value = today.toISOString().slice(0, 10);
        fetchBookings();
        // Auto-refresh removed for stable display
    }
        // Walk-in Booking Modal logic
        const addWalkinBtn = document.getElementById("add-walkin-booking-btn");
        const walkinModal = document.getElementById("walkin-booking-modal");
        const closeWalkinModalBtn = document.getElementById("close-walkin-booking-modal");
        const walkinForm = document.getElementById("walkin-booking-form");

        if (addWalkinBtn && walkinModal) {
            addWalkinBtn.addEventListener("click", function () {
                // Hide success modal kung bukas pa
                const successModal = document.getElementById("reserve-success-modal");
                if (successModal) successModal.style.display = "none";
                walkinModal.style.display = "flex";
                // Attach submit handler tuwing nagbubukas ng modal
                const walkinForm = document.getElementById("walkin-booking-form");
                if (walkinForm) {
                    walkinForm.onsubmit = function(e) {
                        console.log('DEBUG: Walk-in booking form submit triggered');
                        e.preventDefault();
                        // Kunin ang values
                        const user_id = document.getElementById("walkin-user-id").value;
                        const slot_id = document.getElementById("walkin-slot-id").value;
                        console.log('DEBUG: Submitting reservation for slot_id/slot_number:', slot_id);
                        const reservation_date = document.getElementById("walkin-date").value;
                                                console.log('DEBUG: reservation_date value:', reservation_date);
                        const start_time = document.getElementById("walkin-start-time").value;
                        const end_time = document.getElementById("walkin-end-time").value;
                        console.log('DEBUG: About to fetch php/reserve_parking.php', { user_id, slot_id, reservation_date, start_time, end_time });
                        fetch("php/reserve_parking.php", {
                            method: "POST",
                            headers: { "Content-Type": "application/json" },
                            body: JSON.stringify({ user_id, slot_id, reservation_date, start_time, end_time })
                        })
                        .then(res => res.json())
                        .then(resp => {
                            // Always hide both modals first
                            walkinModal.style.display = "none";
                            const successModal = document.getElementById("reserve-success-modal");
                            if (successModal) successModal.style.display = "none";
                            console.log('DEBUG: Backend response:', resp);
                            if (resp.success) {
                                // Only show success modal, never show error
                                if (successModal) {
                                    setTimeout(function() {
                                        successModal.style.display = "flex";
                                        if (successModal.style.display !== "flex") {
                                            alert('Reserve Successfully! (Fallback alert)');
                                        }
                                    }, 10);
                                    const closeBtn = document.getElementById("close-reserve-success-modal");
                                    if (closeBtn) {
                                        closeBtn.onclick = function() {
                                            successModal.style.display = "none";
                                            fetchBookings();
                                        };
                                    }
                                } else {
                                    fetchBookings();
                                }
                            } else {
                                // Always hide success modal if error
                                if (successModal) successModal.style.display = "none";
                                setTimeout(function() {
                                    alert("Error: " + (resp.error || 'Reservation failed.'));
                                }, 50);
                            }
                        })
                        .catch(() => {
                            walkinModal.style.display = "none";
                            const successModal = document.getElementById("reserve-success-modal");
                            if (successModal) successModal.style.display = "none";
                            alert("Error submitting walk-in booking.");
                        });
                    };
                }
            });
        }
        if (closeWalkinModalBtn && walkinModal) {
            closeWalkinModalBtn.addEventListener("click", function () {
                walkinModal.style.display = "none";
                console.log('Walk-in modal closed by close button');
            });
        }
        // Remove duplicate walkinForm submit handler here to avoid double modal logic
        // The main handler is already attached inside the addWalkinBtn click logic above
        // Only keep the modal close logic below
        if (walkinModal) {
            walkinModal.addEventListener("click", function(e) {
                if (e.target === walkinModal) {
                    walkinModal.style.display = "none";
                    console.log('Walk-in modal closed by outside click');
                }
            });
            // Close reserve success modal kapag nag-click sa labas ng modal content
            const successModal = document.getElementById("reserve-success-modal");
            if (successModal) {
                successModal.addEventListener("click", function(e) {
                    if (e.target === successModal) {
                        successModal.style.display = "none";
                        fetchBookings();
                        console.log('Reserve success modal closed by outside click');
                    }
                });
            }
        }
});
