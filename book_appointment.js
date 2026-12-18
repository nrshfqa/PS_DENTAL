document.addEventListener("DOMContentLoaded", () => {
    const calendar = new FullCalendar.Calendar(document.getElementById("calendar"), {
        initialView: "dayGridMonth",
        validRange: { start: new Date().toISOString().split("T")[0] },
        dateClick(info) {
            document.querySelectorAll(".fc-selected-date").forEach(el => el.classList.remove("fc-selected-date"));
            info.dayEl.classList.add("fc-selected-date");
            document.getElementById("selectedDate").value = info.dateStr;
            fetchAvailableSlots(info.dateStr);
        },
    });
    calendar.render();

    function fetchAvailableSlots(date) {
        fetch('fetch_slots.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ date: date })
        })
        .then(response => response.json())
        .then(slots => {
            const timeContainer = document.getElementById('time-container');
            timeContainer.innerHTML = '';
            if (slots.length > 0) {
                slots.forEach(slot => {
                    const div = document.createElement('div');
                    div.className = 'time-slot';
                    div.textContent = slot.time;
    
                    if (!slot.available) {
                        // Add 'unavailable' class and disable clicking
                        div.classList.add('unavailable');
                    } else {
                        div.addEventListener('click', () => {
                            document.querySelectorAll('.time-slot').forEach(el => el.classList.remove('selected'));
                            div.classList.add('selected');
                            document.getElementById('selectedTime').value = slot.time; // Set selected time to the input field
                        });
                    }
                    timeContainer.appendChild(div);
                });
            } else {
                timeContainer.textContent = 'No available slots';
            }
        })
        .catch(error => {
            document.getElementById('time-container').textContent = 'Error loading slots. Please try again.';
        });
    }
    document.getElementById("nextButton").onclick = () => {
        const date = document.getElementById("selectedDate").value;
        const service = document.getElementById("service").value;
        const time = document.querySelector(".time-box.selected")?.textContent;

        if (!date || !service || !time) {
            alert("Please fill out all fields.");
            return;
        }

        document.getElementById("appointmentDetails").innerHTML = `
            <strong>Date:</strong> ${date}<br>
            <strong>Time:</strong> ${time}<br>
            <strong>Service:</strong> ${document.getElementById("service").selectedOptions[0].textContent}
        `;
        document.getElementById("confirmationModal").style.display = "block";
    };

    document.getElementById("confirmButton").onclick = () => {
        document.getElementById("appointmentForm").submit();
    };
    document.getElementById("cancelButton").onclick = () => {
        document.getElementById("confirmationModal").style.display = "none";
    };
});
