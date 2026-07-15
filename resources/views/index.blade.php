<!DOCTYPE html>

<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>I20 Claddings SCRAP Station</title>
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
          <a href="#">Main menu</a>
          <a href="{{ route('overview') }}">Overview</a>
          <a href="{{ route('moretags') }}">More Tags</a>
      </div>
  </nav>

    <h1>I20 Claddings SCRAP Station</h1>

    <div id="rowbarcode">
      <label id="labelrfidInput" for="rfidInput">New RFID Detected:</label>
      <input type="text" id="rfidInput" placeholder="Scan or enter RFID..." />
      <button id = "buttonbarcode">Enter</button>
    </div>

    <!-- Div to display the barcode -->
    <svg id="barcode"></svg>

    @if(session('message'))
        <p>{{ session('message') }}</p>
    @endif


    <form action="{{ route('check-tag-status') }}" method="POST">
        @csrf
        <button type="submit">Check and Update Tag Status</button>
    </form>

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
        let rfidInput = document.getElementById("rfidInput");
        let buttonbarcode = document.getElementById("buttonbarcode");
        let body = document.body;
        let lastBarcodeValue = null;  // Variable to store the last barcode value
        let lastTimestamp = null; // Variable to store the last timestamp
        let canRefreshBarcode = true; // Flag to control barcode refresh

        function refreshBarcode(value) {
            let barcodeValue = value || rfidInput.value;
            JsBarcode("#barcode", barcodeValue, {
                background: "#ffffff00"
                });
            body.style.backgroundColor = "#FFFFC1";
            setTimeout(function() {
                body.style.backgroundColor = "#ffffff00";
            }, 30000);
        };

        buttonbarcode.addEventListener("click", function() {
            if (canRefreshBarcode) {
                refreshBarcode();
            }
        });

        rfidInput.addEventListener('keypress', function(e) {
            if (e.key === 'Enter' && canRefreshBarcode) { 
                refreshBarcode();
            }
        });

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
                            <td class="status-cell" data-tag="${reading.tag}">${reading.status}</td>
                            <td>${reading.booked}</td>
                        </tr>`;
                        tableBody.append(newRow);
                        
                        // If status is 'IO' and tag is different from the last displayed one or 30 seconds have passed
                        let currentTime = new Date().getTime();
                        if (reading.status === 'IO' && (reading.tag !== lastBarcodeValue || currentTime - lastTimestamp > 30000) && canRefreshBarcode) {
                            lastBarcodeValue = reading.tag;  // Update the last barcode value
                            lastTimestamp = currentTime;  // Update the last timestamp
                            rfidInput.value = reading.tag;  // Set the input field with the tag value
                            refreshBarcode(reading.tag);    // Generate the barcode
                            canRefreshBarcode = false; // Disable further refreshes for 30 seconds
                            setTimeout(function() {
                                canRefreshBarcode = true;  // Re-enable the barcode refresh after 30 seconds
                            }, 30000);
                        }
                    });
                },
                error: function() {
                    console.log('Failed to fetch readings');
                }
            });
        }

        // Poll every 2 seconds
        setInterval(fetchReadings, 1000);

        // Initial fetch
        fetchReadings();
    </script>
  </body>
</html>