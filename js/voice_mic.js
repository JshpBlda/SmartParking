// ...existing code...
// ...existing code...
// Floating mic voice command JS
// Uses Web Speech API
let recognition;
let isListening = false;

function createFloatingMic() {
    const micBtn = document.createElement('button');
    micBtn.id = 'floating-mic-btn';
    micBtn.title = 'Voice Command';
    micBtn.innerHTML = `<svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="2" width="6" height="12" rx="3"/><path d="M5 10v2a7 7 0 0 0 14 0v-2"/><line x1="12" y1="19" x2="12" y2="22"/><line x1="8" y1="22" x2="16" y2="22"/></svg>`;
    document.body.appendChild(micBtn);

    micBtn.addEventListener('click', toggleVoiceRecognition);
}

function toggleVoiceRecognition() {
    if (!('webkitSpeechRecognition' in window) && !('SpeechRecognition' in window)) {
        alert('Sorry, your browser does not support Speech Recognition.');
        return;
    }
    if (!recognition) {
        const SpeechRecognition = window.SpeechRecognition || window.webkitSpeechRecognition;
        recognition = new SpeechRecognition();
        recognition.lang = 'en-US';
        recognition.interimResults = false;
        recognition.maxAlternatives = 1;
        recognition.onresult = function(event) {
            const transcript = event.results[0][0].transcript.trim().toLowerCase();
            handleVoiceCommand(transcript);
        };
        recognition.onend = function() {
            isListening = false;
            document.getElementById('floating-mic-btn').classList.remove('listening');
        };
    }
    if (!isListening) {
        recognition.start();
        isListening = true;
        document.getElementById('floating-mic-btn').classList.add('listening');
    } else {
        recognition.stop();
        isListening = false;
        document.getElementById('floating-mic-btn').classList.remove('listening');
    }
}

function handleVoiceCommand(command) {
            // Convert spoken numbers to digits for slot codes (e.g., 'pwd one' -> 'pwd1', 'outside two' -> 'outside2')
            const numberWords = {
                'zero': '0', 'one': '1', 'two': '2', 'three': '3', 'four': '4',
                'five': '5', 'six': '6', 'seven': '7', 'eight': '8', 'nine': '9',
                'ten': '10', 'eleven': '11', 'twelve': '12', 'thirteen': '13', 'fourteen': '14',
                'fifteen': '15', 'sixteen': '16', 'seventeen': '17', 'eighteen': '18', 'nineteen': '19',
                'twenty': '20'
            };
            function wordsToDigits(str) {
                // Replace e.g. 'pwd one', 'outside two', 'vip one', 'slot one' with 'pwd1', 'outside2', 'vip1', 'slot1'
                str = str.replace(/(pwd|outside|vip|slot)\s+(zero|one|two|three|four|five|six|seven|eight|nine|ten|eleven|twelve|thirteen|fourteen|fifteen|sixteen|seventeen|eighteen|nineteen|twenty)/gi, function(match, p1, p2) {
                    return p1 + (numberWords[p2.toLowerCase()] || p2);
                });
                // Also replace e.g. 'pwd 1', 'outside 2', 'vip 2', 'slot 3' with 'pwd1', 'outside2', 'vip2', 'slot3'
                str = str.replace(/(pwd|outside|vip|slot)\s+(\d{1,3})/gi, function(match, p1, p2) {
                    return p1 + p2;
                });
                return str;
            }
            command = wordsToDigits(command);
            console.log('[VOICE TRANSCRIPT]', command);
            // Normalize: remove extra spaces, uppercase for slot code matching
            const norm = s => s.replace(/\s+/g, '').toUpperCase();
        // Voice command: 'clear' to clear the reservation form
        if (command === 'clear' || command === 'clear form' || command === 'clear fields' || command === 'reset form') {
            // Target the specific clear button in the reservation form
            const clearBtn = document.getElementById('clearReserveBtn');
            if (clearBtn) {
                clearBtn.click();
            } else {
                showVoiceCommandModal('Clear button not found.');
            }
            return;
        }
    // Normalize command
    command = command.toLowerCase();
    // Calendar date voice command
    // Only declare dateMatch for calendar navigation, use a different variable for autofill below
    const dateRegex = /show\s+(january|february|march|april|may|june|july|august|september|october|november|december)\s+(\d{1,2})(?:\s+(\d{4}))?/i;
    const calendarDateMatch = command.match(dateRegex);
    if (calendarDateMatch) {
        const monthStr = calendarDateMatch[1];
        const dayStr = calendarDateMatch[2];
        const yearStr = calendarDateMatch[3] || new Date().getFullYear();
        // Find calendar section
        const calendarSection = document.querySelector('#calendar-preview');
        if (!calendarSection) {
            showVoiceCommandModal('Calendar section not found');
            return;
        }
        // Find the month/year label
        const monthLabel = calendarSection.querySelector('span');
        if (!monthLabel) {
            showVoiceCommandModal('Calendar month label not found');
            return;
        }
        // Try to match the month/year, navigate if needed
        function getMonthIndex(monthName) {
            return ["january","february","march","april","may","june","july","august","september","october","november","december"].indexOf(monthName.toLowerCase());
        }
        function trySelectDay() {
            // Find all calendar-day buttons
            const dayBtns = calendarSection.querySelectorAll('button.calendar-day');
            let found = false;
            dayBtns.forEach(btn => {
                if (btn.textContent.trim() === dayStr) {
                    btn.click();
                    found = true;
                }
            });
            if (!found) {
                showVoiceCommandModal('Date not found in calendar: ' + monthStr + ' ' + dayStr + ' ' + yearStr);
            }
        }
        // Parse current month/year from label
        const labelText = monthLabel.textContent.trim();
        const [currMonth, currYear] = labelText.split(' ');
        if (currMonth && currYear && (currMonth.toLowerCase() !== monthStr.toLowerCase() || currYear !== yearStr.toString())) {
            // Need to navigate calendar
            const targetMonthIdx = getMonthIndex(monthStr);
            const currMonthIdx = getMonthIndex(currMonth);
            const diff = (parseInt(yearStr) - parseInt(currYear)) * 12 + (targetMonthIdx - currMonthIdx);
            let navBtn = null;
            if (diff > 0) navBtn = calendarSection.querySelector('#nextMonth');
            else if (diff < 0) navBtn = calendarSection.querySelector('#prevMonth');
            let steps = Math.abs(diff);
            function navAndSelect() {
                if (steps === 0) { trySelectDay(); return; }
                if (navBtn) {
                    navBtn.click();
                    setTimeout(() => { // Wait for calendar to re-render
                        // Update navBtn for next step
                        const newMonthLabel = calendarSection.querySelector('span');
                        const [newCurrMonth, newCurrYear] = newMonthLabel.textContent.trim().split(' ');
                        if (diff > 0) navBtn = calendarSection.querySelector('#nextMonth');
                        else if (diff < 0) navBtn = calendarSection.querySelector('#prevMonth');
                        steps--;
                        navAndSelect();
                    }, 250);
                } else {
                    showVoiceCommandModal('Calendar navigation button not found');
                }
            }
            navAndSelect();
        } else {
            trySelectDay();
        }
        return;
    }
    // Area/zone voice command
    const areaMap = {
        'zone a': 'Zone A',
        'zone b': 'Zone B',
        'vip': 'VIP',
        'outside': 'Outside',
        'pwd': 'PWD',
        'all areas': 'All Areas',
    };
    let matchedArea = null;
    // Remove extra spaces and lowercase for matching
    const normCmd = command.replace(/\s+/g, ' ').trim().toLowerCase();
    Object.keys(areaMap).forEach(function(key) {
        const normKey = key.toLowerCase();
        if (normCmd === 'show ' + normKey || normCmd === normKey) {
            matchedArea = areaMap[key];
        }
    });
    if (matchedArea) {
        const areaSelect = document.getElementById('area');
        if (areaSelect) {
            let found = false;
            for (let i = 0; i < areaSelect.options.length; i++) {
                if (areaSelect.options[i].text.trim().toLowerCase() === matchedArea.toLowerCase()) {
                    areaSelect.selectedIndex = i;
                    found = true;
                    break;
                }
            }
            if (found) {
                // Try to trigger search button if exists
                const searchBtn = document.querySelector('button[type="submit"], button, input[type="submit"]');
                if (searchBtn && searchBtn.innerText.trim().toLowerCase() === 'search') {
                    searchBtn.click();
                } else {
                    // Fallback: trigger change event
                    areaSelect.dispatchEvent(new Event('change'));
                }
            } else {
                showVoiceCommandModal('Area not found: ' + matchedArea);
            }
        } else {
            showVoiceCommandModal('Area dropdown not found');
        }
        return;
    }
    // Navigation commands (more robust, and prevent autofill for navigation-only commands)
    const navCmd = command.replace(/go to |navigate to |open |show |jump to /g, '').trim();
    if (command.includes('find parking') || navCmd === 'find parking' || navCmd === 'parking') {
        const el = document.querySelector('#search');
        if (el) el.scrollIntoView({ behavior: 'smooth' });
        else showVoiceCommandModal('Section not found: Find Parking');
        return;
    } else if (command.includes('calendar') || navCmd === 'calendar') {
        const el = document.querySelector('#calendar-preview');
        if (el) el.scrollIntoView({ behavior: 'smooth' });
        else showVoiceCommandModal('Section not found: Calendar');
        return;
    } else if (
        command.includes('live slot') ||
        command.includes('slot availability') ||
        command.includes('availability') ||
        navCmd === 'live slot availability' ||
        navCmd === 'slot availability' ||
        navCmd === 'availability') {
        // Scroll to live slot availability section
        const el = document.querySelector('#availability');
        if (el) el.scrollIntoView({ behavior: 'smooth' });
        else showVoiceCommandModal('Section not found: Live Slot Availability');
        return;
    } else if (command.includes('ai slot') || command.includes('prediction') || navCmd === 'ai slot prediction' || navCmd === 'ai prediction' || navCmd === 'prediction') {
        // Only scroll to AI prediction section, do not autofill
        const el = document.querySelector('#ai-prediction');
        if (el) el.scrollIntoView({ behavior: 'smooth' });
        else showVoiceCommandModal('Section not found: AI Slot Prediction');
        return;
    } else if (command.includes('reserve') || navCmd === 'reserve' || navCmd === 'reserve a slot') {
        const el = document.querySelector('#reserve');
        if (el) el.scrollIntoView({ behavior: 'smooth' });
        else showVoiceCommandModal('Section not found: Reserve a Slot');
        // Fall through to autofill logic below
    } else if (command.includes('chat support') || command.includes('chatbot') || navCmd === 'chat support' || navCmd === 'chatbot' || navCmd === 'support') {
        // Try to scroll to chatbot section
        const el = document.querySelector('#chatbot');
        if (el) el.scrollIntoView({ behavior: 'smooth' });
        else showVoiceCommandModal('Section not found: Chat Support');
        return;
    } else if (command.includes('logout') || navCmd === 'logout' || navCmd === 'log out' || navCmd === 'sign out') {
        // Try to click logout button or submit logout form
        const logoutBtn = document.getElementById('logoutBtn');
        if (logoutBtn) {
            logoutBtn.click();
        } else {
            // Try to find a logout form
            const logoutForm = document.querySelector('form[action*="logout"]');
            if (logoutForm) logoutForm.submit();
            else showVoiceCommandModal('Logout button not found.');
        }
        return;
    }
    // Autofill slot id ONLY if the next word after 'slot' is a valid slot code (e.g., A1, B2, VIP1, etc.)
    let slotId = null;
    let slotCandidates = [];
    // Accept slot codes in any form: 'slot vip one', 'vip 1', 'vip1', 'pwd 2', 'outside 3', etc.
    // Normalize command for slot code matching
    // Extract all possible slot code phrases
    const slotWords = ['VIP', 'PWD', 'OUTSIDE'];
    // 1. slot <type> <num> (e.g., slot vip 1)
    let m = command.match(/slot\s+(vip|pwd|outside)\s*(\d{1,3})/i);
    if (m) slotCandidates.push(m[1] + m[2]);
    // 2. <type> <num> (e.g., vip 1)
    m = command.match(/\b(vip|pwd|outside)\s*(\d{1,3})\b/i);
    if (m) slotCandidates.push(m[1] + m[2]);
    // 3. slot <type><num> (e.g., slot vip1)
    m = command.match(/slot\s+(vip|pwd|outside)(\d{1,3})/i);
    if (m) slotCandidates.push(m[1] + m[2]);
    // 4. <type><num> (e.g., vip1)
    m = command.match(/\b(vip|pwd|outside)(\d{1,3})\b/i);
    if (m) slotCandidates.push(m[1] + m[2]);
    // 5. slot <letter(s)><num> (e.g., slot a1)
    m = command.match(/slot\s*([a-zA-Z]{1,3})\s*(\d{1,3})/i);
    if (m) slotCandidates.push(m[1] + m[2]);
    // 6. <letter(s)> <num> (e.g., a 1)
    m = command.match(/\b([a-zA-Z]{1,3})\s*(\d{1,3})\b/i);
    if (m) slotCandidates.push(m[1] + m[2]);
    // 7. <letter(s)><num> (e.g., a1)
    m = command.match(/\b([a-zA-Z]{1,3}\d{1,3})\b/i);
    if (m) slotCandidates.push(m[1]);
    console.log('[SLOT CODE CANDIDATES]', slotCandidates);
    // Try all candidates, pick the first valid
    const slotCodePattern = /^(?:[A-Z]{1,3}|OUTSIDE|PWD|VIP)\d{1,3}$/;
    for (let cand of slotCandidates) {
        const normalized = norm(cand);
        console.log('[SLOT CANDIDATE]', cand, '->', normalized, 'match:', slotCodePattern.test(normalized));
        if (slotCodePattern.test(normalized)) {
            slotId = normalized;
            break;
        }
    }
    console.log('[FINAL SLOT ID]', slotId);
    if (slotId) {
        const slotInput = document.getElementById('slot_id');
        if (slotInput) slotInput.value = slotId;
    }
    // Date (accepts: on January 20, January 20, 2026, etc.)
    const dateMatch = command.match(/(?:on\s*)?(january|february|march|april|may|june|july|august|september|october|november|december)\s+(\d{1,2})(?:\s+(\d{4}))?/i);
    if (dateMatch) {
        const month = dateMatch[1];
        const day = dateMatch[2];
        const year = dateMatch[3] || new Date().getFullYear();
        const monthIdx = ["january","february","march","april","may","june","july","august","september","october","november","december"].indexOf(month.toLowerCase());
        if (monthIdx >= 0) {
            const dateStr = `${year}-${String(monthIdx+1).padStart(2,'0')}-${String(day).padStart(2,'0')}`;
            const dateInput = document.getElementById('reservation_date');
            if (dateInput) dateInput.value = dateStr;
        }
    }
    // Time (start and end, accepts: at 10:00 to 12:00, from 10:00 am to 12:00 pm, 10:00 a.m. to 12:00 p.m., etc.)
    const timeMatch = command.match(/(?:at|from)?\s*(\d{1,2}:\d{2})\s*((?:a\.?\s?m\.?|p\.?\s?m\.?|am|pm)?)\s*(to|\-)\s*(\d{1,2}:\d{2})\s*((?:a\.?\s?m\.?|p\.?\s?m\.?|am|pm)?)/i);
    if (timeMatch) {
        let start = timeMatch[1];
        let startAmPm = timeMatch[2].replace(/\./g, '').replace(/\s/g, '').toLowerCase();
        let end = timeMatch[4];
        let endAmPm = timeMatch[5].replace(/\./g, '').replace(/\s/g, '').toLowerCase();
        // Normalize to 'am' or 'pm'
        if (startAmPm === 'am' || startAmPm === 'a.m') startAmPm = 'am';
        if (startAmPm === 'pm' || startAmPm === 'p.m') startAmPm = 'pm';
        if (endAmPm === 'am' || endAmPm === 'a.m') endAmPm = 'am';
        if (endAmPm === 'pm' || endAmPm === 'p.m') endAmPm = 'pm';
        // Convert to 24-hour if needed
        function to24hr(time, ampm) {
            let [h, m] = time.split(":");
            h = parseInt(h);
            if (ampm) {
                if (ampm === 'pm' && h < 12) h += 12;
                if (ampm === 'am' && h === 12) h = 0;
            }
            return `${String(h).padStart(2,'0')}:${m}`;
        }
        if (startAmPm) start = to24hr(start, startAmPm);
        if (endAmPm) end = to24hr(end, endAmPm);
        const startInput = document.getElementById('start_time');
        const endInput = document.getElementById('end_time');
        if (startInput) startInput.value = start;
        if (endInput) endInput.value = end;
    }
    // If any autofill happened, scroll to reserve section
    if (slotId || dateMatch || timeMatch) {
        const el = document.querySelector('#reserve');
        if (el) el.scrollIntoView({ behavior: 'smooth' });
    }

    // Voice command: 'reserve now' to submit the reservation form if all fields are filled
    if (command.includes('reserve now')) {
        const slotInput = document.getElementById('slot_id');
        const dateInput = document.getElementById('reservation_date');
        const startInput = document.getElementById('start_time');
        const endInput = document.getElementById('end_time');
        if (slotInput && dateInput && startInput && endInput && slotInput.value && dateInput.value && startInput.value && endInput.value) {
            const form = document.getElementById('reserveForm');
            if (form) form.requestSubmit ? form.requestSubmit() : form.submit();
        } else {
            showVoiceCommandModal('Please fill all reservation fields first.');
        }
        return;
    }


    // Voice command: 'cancel reserve' or 'cancel reservation' to trigger cancel reservation if button is visible
    if (command.includes('cancel reserve') || command.includes('cancel reservation')) {
        // Try to find the cancel button in the ticket panel or reserve section
        let cancelBtn = document.querySelector('#myTicketPanel .cancel-btn, #reserve .cancel-btn');
        if (cancelBtn && cancelBtn.offsetParent !== null) {
            cancelBtn.click();
        } else {
            showVoiceCommandModal('No active reservation to cancel or cancel button not visible.');
        }
        return;
    }

    // Voice command: 'ok' or 'cancel' for the cancel reservation modal
    if (command === 'ok' || command === 'okay') {
        const okBtn = document.getElementById('customCancelOkBtn');
        if (okBtn && okBtn.offsetParent !== null) {
            okBtn.click();
            return;
        }
    }
    if (command === 'cancel') {
        const cancelBtn = document.getElementById('customCancelCancelBtn');
        if (cancelBtn && cancelBtn.offsetParent !== null) {
            cancelBtn.click();
            return;
        }
    }

    // If nothing matches, show modal
    if (slotMatch || dateMatch || timeMatch) {
        // Already handled autofill and scroll above
        return;
    }
    if (command.includes('live slot') || command.includes('availability')) {
        const el = document.querySelector('#availability');
        if (el) el.scrollIntoView({ behavior: 'smooth' });
        else showVoiceCommandModal('Section not found: Live Slot Availability');
        return;
    } else if (command.includes('ai slot') || command.includes('prediction')) {
        const el = document.querySelector('#ai-prediction');
        if (el) el.scrollIntoView({ behavior: 'smooth' });
        else showVoiceCommandModal('Section not found: AI Slot Prediction');
        return;
    } else if (command.includes('chat support') || command.includes('chatbot')) {
        const el = document.querySelector('#chatbot');
        if (el) el.scrollIntoView({ behavior: 'smooth' });
        else showVoiceCommandModal('Section not found: Chat Support');
        return;
    } else if (command.includes('logout')) {
        const logoutBtn = document.getElementById('logoutBtn');
        if (logoutBtn) logoutBtn.click();
        else showVoiceCommandModal('Logout button not found.');
        return;
    } else {
        showVoiceCommandModal(command);
    }
}

// Custom modal for unrecognized command
function showVoiceCommandModal(unrecog) {
    // Remove existing modal if any
    const oldModal = document.getElementById('voiceCommandModal');
    if (oldModal) oldModal.remove();
    const modal = document.createElement('div');
    modal.id = 'voiceCommandModal';
    modal.innerHTML = `
        <div style=\"position:fixed;top:0;left:0;width:100vw;height:100vh;background:rgba(0,0,0,0.35);z-index:10001;display:flex;align-items:center;justify-content:center;\">
            <div style=\"background:#fff;padding:32px 28px 22px 28px;border-radius:14px;box-shadow:0 4px 24px rgba(0,0,0,0.18);min-width:320px;max-width:90vw;text-align:center;\">
                <div style='font-size:1.15em;font-weight:600;margin-bottom:10px;color:#b71c1c;'>Command not recognized:</div>
                <div style='margin-bottom:12px;font-size:1.05em;color:#222;'>\"<b>${unrecog}</b>\"</div>
                <div style='margin-bottom:10px;'>Try these examples:</div>
                <ul style='text-align:left;display:inline-block;margin-bottom:16px;font-size:1em;color:#222;'>
                    <li>Go to Find Parking</li>
                    <li>Go to Calendar</li>
                    <li>Go to Reserve a Slot</li>
                    <li>Go to Live Slot Availability</li>
                    <li>Go to AI Slot Prediction</li>
                    <li>Go to Chat Support</li>
                    <li>Logout</li>
                </ul>
                <br>
                <button id='closeVoiceCmdModal' style='background:#008080;color:#fff;border:none;border-radius:6px;padding:8px 22px;font-size:1em;font-weight:600;cursor:pointer;'>OK</button>
            </div>
        </div>
    `;
    document.body.appendChild(modal);
    document.getElementById('closeVoiceCmdModal').onclick = function() {
        modal.remove();
    };
}

// Add floating mic styles
function addMicStyles() {
    const style = document.createElement('style');
    style.innerHTML = `
    #floating-mic-btn {
        position: fixed;
        bottom: 32px;
        right: 32px;
        width: 56px;
        height: 56px;
        border-radius: 50%;
        background: #008080;
        border: none;
        box-shadow: 0 4px 16px rgba(0,0,0,0.18);
        display: flex;
        align-items: center;
        justify-content: center;
        z-index: 10000;
        cursor: pointer;
        transition: background 0.2s;
    }
    #floating-mic-btn.listening {
        background: #00b300;
        animation: pulse 1s infinite;
    }
    @keyframes pulse {
        0% { box-shadow: 0 0 0 0 rgba(0,179,0,0.4); }
        70% { box-shadow: 0 0 0 12px rgba(0,179,0,0); }
        100% { box-shadow: 0 0 0 0 rgba(0,179,0,0); }
    }
    #floating-mic-btn svg {
        pointer-events: none;
    }
    `;
    document.head.appendChild(style);
}

window.addEventListener('DOMContentLoaded', function() {
    createFloatingMic();
    addMicStyles();
});
