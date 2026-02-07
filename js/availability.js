


function updateSlotStatus() {
    // Get today's date in YYYY-MM-DD format
    const today = new Date();
    const yyyy = today.getFullYear();
    const mm = String(today.getMonth() + 1).padStart(2, '0');
    const dd = String(today.getDate()).padStart(2, '0');
    const dateStr = `${yyyy}-${mm}-${dd}`;

    fetch(`availability.php?date=${dateStr}`)
        .then(response => response.json())
        .then(data => {
            let output = `<div style='display: flex; flex-direction: column; align-items: center; justify-content: center;'>`;
            // Sort slots by alphanumeric order (A1, A2, B1, B2, VIP1, VIP2, etc.)
            data.sort((a, b) => {
                // Remove 'Slot' prefix, spaces, and make lowercase for consistent comparison
                const normalize = str => str.replace(/^slot\s*/i, '').replace(/\s+/g, '').toLowerCase();
                const regex = /^([a-zA-Z]+)(\d*)$/;
                const aNorm = normalize(a.slot_number);
                const bNorm = normalize(b.slot_number);
                const aMatch = aNorm.match(regex);
                const bMatch = bNorm.match(regex);
                if (aMatch && bMatch) {
                    // Compare prefix (letters)
                    if (aMatch[1] < bMatch[1]) return -1;
                    if (aMatch[1] > bMatch[1]) return 1;
                    // Compare number (as integer)
                    const aNum = parseInt(aMatch[2] || '0', 10);
                    const bNum = parseInt(bMatch[2] || '0', 10);
                    return aNum - bNum;
                }
                return aNorm.localeCompare(bNorm);
            });
            data.forEach(slot => {
                let status = slot.status.charAt(0).toUpperCase() + slot.status.slice(1).toLowerCase();
                let color = '';
                if (status === 'Available') color = 'green';
                else if (status === 'Reserved') color = 'blue';
                else if (status === 'Occupied') color = 'red';
                output += `<div style='font-weight:bold; font-size:1.1em; margin: 6px 0; text-align:center;'>Slot ${slot.slot_number} (<span style='color:${color};'>${status}</span>)</div>`;
            });
            output += `</div>`;
            document.getElementById("slot-status").innerHTML = output;
        })
        .catch(error => console.error("Error fetching availability:", error));
}

document.addEventListener("DOMContentLoaded", function () {
    updateSlotStatus();
    setInterval(updateSlotStatus, 5000);
});
