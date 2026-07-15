<!DOCTYPE html>

<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>More tags</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}" />
    <script defer src="{{ asset('js/scripts.js') }}"></script>
    <script defer src="{{ asset('js/barcode.js') }}"></script>
    <script src="{{ asset('js/JsBarcode.all.min.js') }}"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  </head>

  <body>
    <nav class="navbar">
      <div class="logo">
        <img src="{{ asset('/img/logo.png') }}" alt="Logo">
      </div>
      <div class="menu-left">
        <a href="{{ route('index') }}">Main menu</a>
        <a href="{{ route('overview') }}">Overview</a>
        <a href="#">More tags</a>
      </div>
    </nav>

    <h1>More tags</h1>

    <!-- filters-shift -->
    <div id="shiftButtons">
      <button onclick="setShift('morning')">Morning</button>
      <button onclick="setShift('evening')">Evening</button>
      <button onclick="setShift('night')">Night</button>
    </div>

    <!-- filters-date -->
    <div id="filters-date">
      <label for="startDate">Start Date:</label>
      <input type="datetime-local" id="startDate" />

      <label for="endDate">End Date:</label>
      <input type="datetime-local" id="endDate" />
    </div>

    <!-- Status Filter -->
    <div class="filters-status">
      <b>Status</b><br />
      <input type="radio" id="booked" name="status" value="booked" />
      <label for="booked">Booked</label><br />
      <input type="radio" id="notbooked" name="status" value="notbooked" />
      <label for="notbooked">Not booked</label><br />
      <input type="radio" id="rebooked" name="status" value="rebooked" />
      <label for="rebooked">Re-booked</label><br />
      <input type="radio" id="all" name="status" value="all" checked />
      <label for="all">All</label>
    </div>

    <div id="applyFilters">
      <button onclick="applyFilters()">Apply Filters</button>
    </div>

    <table id="readings-table">
    <thead>
        <tr>
            <th>Date</th>
            <th>Tag</th>
            <th>Material Number</th>
            <th>Geometry</th>
            <th>Status</th>
            <th>Booking</th>
        </tr>
    </thead>
    <tbody id="readings-body">
        <!-- Rows will be dynamically inserted here -->
    </tbody>
</table>

<script>
    function formatDateTime(dateTimeString) {
        let date = new Date(dateTimeString);
        let year = date.getFullYear();
        let month = String(date.getMonth() + 1).padStart(2, '0');
        let day = String(date.getDate()).padStart(2, '0');
        let hours = String(date.getHours()).padStart(2, '0');
        let minutes = String(date.getMinutes()).padStart(2, '0');
        let seconds = String(date.getSeconds()).padStart(2, '0');
        
        return `${year}-${month}-${day} ${hours}:${minutes}:${seconds}`;
    }

    function fetchReadings() {
        $.ajax({
            url: '/api/readings/latest',
            method: 'GET',
            success: function(data) {
                let tableBody = $('#readings-body');
                tableBody.empty();  // Clear the table
                data.forEach(function(reading) {
                    // Determine row class based on status
                    let rowClass = '';
                    if (reading.status === 'IO') {
                        rowClass = 'highlight-red';
                    } else if (reading.status === 'AS') {
                        rowClass = 'highlight-green';
                    }
                    
                    let newRow = `<tr class="${rowClass}">
                        <td>${formatDateTime(reading.created_at)}</td>
                        <td>${reading.tag}</td>
                        <td>${reading.material_number}</td>
                        <td>${reading.geometry}</td>
                        <td>${reading.status}</td>
                        <td>${reading.booked}</td>
                    </tr>`;
                    tableBody.append(newRow);
                });
            },
            error: function() {
                console.log('Failed to fetch readings');
            }
        });
    }

    // Poll every 2 seconds
    setInterval(fetchReadings, 10000);

    // Initial fetch
    fetchReadings();
</script>
  </body>
</html>
