<?php
include 'db.php';
$areas = $conn->query("SELECT * FROM parking_areas")->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Search Parking</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css/style.css">
</head>
<body>
    <section>
    <form class="search-form" onsubmit="event.preventDefault(); fetchSlots();">
        <label for="area">Filter by Area:</label>
        <select id="area" name="area">
            <option value="">All Areas</option>
            <?php foreach ($areas as $area): ?>
                <option value="<?= $area['id'] ?>"><?= htmlspecialchars($area['name']) ?></option>
            <?php endforeach; ?>
        </select>
        <button type="submit">Search</button>
    </form>
    <div class="parking-grid" id="parkingGrid"></div>
    </section>
    <script>
    function fetchSlots() {
        const area = document.getElementById('area').value;
        fetch('fetch_slots.php?area=' + area)
            .then(res => res.json())
            .then(data => {
                const grid = document.getElementById('parkingGrid');
                grid.innerHTML = '';
                if (data.length === 0) {
                    grid.innerHTML = '<div>No parking slots found.</div>';
                    return;
                }
                data.forEach(slot => {
                    const div = document.createElement('div');
                    div.className = 'slot ' + slot.status;
                    div.textContent = `Slot ${slot.slot_number} (${slot.status})`;
                    grid.appendChild(div);
                });
            });
    }
    // Auto-refresh every 5 seconds
    setInterval(fetchSlots, 5000);
    window.onload = fetchSlots;
    </script>
</body>
</html>