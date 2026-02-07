// js/notifications.js
// Call this function on page load or on sidebar open
function fetchNotifications(userId) {
    fetch('php/fetch_notifications.php?user_id=' + encodeURIComponent(userId))
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                renderNotifications(data.notifications);
            } else {
                renderNotifications([]);
            }
        })
        .catch(() => renderNotifications([]));
}

function renderNotifications(notifications) {
    const notifList = document.getElementById('notification-list');
    notifList.innerHTML = '';
    if (notifications.length === 0) {
        notifList.innerHTML = '<li class="no-notif">No notifications.</li>';
        return;
    }
    notifications.forEach(notif => {
        const li = document.createElement('li');
        li.className = notif.is_read == 0 ? 'notif unread' : 'notif';
        li.innerHTML = `<span class="notif-msg">${notif.message}</span><span class="notif-date">${new Date(notif.created_at).toLocaleString()}</span>`;
        notifList.appendChild(li);
    });
}
