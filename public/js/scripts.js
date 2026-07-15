const startDateInput = document.getElementById("startDate");

function setShift(shiftType) {
    const startDateInput = document.getElementById("startDate");
    const endDateInput = document.getElementById("endDate");
    
    const currentDate = new Date();
    
    switch (shiftType) {
        case 'morning':
            startDateInput.value = `${currentDate.toISOString().slice(0, 11)}06:00`;
            endDateInput.value = `${currentDate.toISOString().slice(0, 11)}14:00`;
            break;
        case 'evening':
            startDateInput.value = `${currentDate.toISOString().slice(0, 11)}14:00`;
            endDateInput.value = `${currentDate.toISOString().slice(0, 11)}22:00`;
            break;
        case 'night':
            startDateInput.value = `${currentDate.toISOString().slice(0, 11)}22:00`;
            endDateInput.value = `${currentDate.toISOString().slice(0, 11)}06:00`; // This would be the next day
            break;
    }
}

function applyFilters() {
    // Code to filter the table data based on the selected date and time range
}
