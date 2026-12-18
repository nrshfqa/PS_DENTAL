function fetchAvailableSlots(date) {
    const dentistId = document.getElementById('dentist').value; // Assuming you have a dentist selector
    fetch('book_appointment.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ date: date, dentist_id: dentistId })
    })
    .then(response => response.json())
    .then(slots => {
        const timeInput = document.getElementById('time');
        timeInput.innerHTML = '';
        if (slots.length > 0) {
            slots.forEach(slot => {
                const option = document.createElement('option');
                option.value = slot;
                option.textContent = slot;
                timeInput.appendChild(option);
            });
        } else {
            const option = document.createElement('option');
            option.value = '';
            option.textContent = 'No available slots';
            timeInput.appendChild(option);
        }
    })
    .catch(error => {
        console.error('Error fetching time slots:', error);
        alert('Failed to fetch available time slots. Please try again.');
    });
}
