// ...existing code...
document.addEventListener("DOMContentLoaded", function () {
    function getParkingPrediction() {
        fetch("php/predict_parking.php")
            .then(response => response.json())
            .then(data => {
                let output = "<h3>AI-Powered Slot Recommendations:</h3><ul>";
                data.forEach(slot => {
                    output += `<li><b>Slot ${slot.slot_number}</b> (${slot.location || ''})<br>` +
                        `<span style='color:#1d2b64;font-weight:600;'>${slot.prediction_score}% chance available</span><br>` +
                        `<small style='color:#555;'>${slot.explanation}</small></li><br>`;
                });
                output += "</ul>";
                const aiDiv = document.getElementById("ai-suggestions");
                if (aiDiv) aiDiv.innerHTML = output;
            })
            .catch(error => console.error("Error fetching AI predictions:", error));
    }
    getParkingPrediction(); // Call function on page load
});
// ...existing code...
