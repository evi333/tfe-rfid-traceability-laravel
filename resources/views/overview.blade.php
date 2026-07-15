<!DOCTYPE html>

<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Overview</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}" />
    <script defer src="{{ asset('js/scripts.js') }}"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  </head>

  <body>

    <nav class="navbar">
      <div class="logo">
      <img src="{{ asset('/img/logo.png') }}" alt="Logo">
    </div>
      <div class="menu-left">
          <a href="{{ route('index') }}">Main menu</a>
          <a href="#">Overview</a>
          <a href="{{ route('moretags') }}">More tags</a>
      </div>
  </nav>

    <h1>Overview</h1>

    <!-- filters-shift -->
    <div id="shiftButtons">
      <button onclick="setShift('morning')">Morning</button>
      <button onclick="setShift('evening')">Evening</button>
      <button onclick="setShift('night')">Night</button>
    </div>

    <!-- filters-date -->
    <div id="filters">
      <label for="startDate">Start Date:</label>
      <input type="datetime-local" id="startDate" />

      <label for="endDate">End Date:</label>
      <input type="datetime-local" id="endDate" />
    </div>

    <div id="applyFilters">
      <button onclick="applyFilters()">Apply Filters</button>
    </div>

    <table>
      <thead>
        <tr>
          <th>Date of First tag</th>
          <th>Date of Last tag</th>
          <th>Status</th>
          <th>Total Bookings</th>
        </tr>
      </thead>
      <tbody>
        <!-- Example rows -->
        <tr class="booked">
          <td>2023-10-24 09:00:00</td>
          <td>2023-10-24 12:00:00</td>
          <td>Booked</td>
          <td>50</td>
        </tr>
        <tr class="rebooked">
          <td>2023-10-24 12:15:00</td>
          <td>2023-10-24 15:00:00</td>
          <td>Re-Booked</td>
          <td>20</td>
        </tr>
        <tr class="notbooked">
          <td>2023-10-24 15:15:00</td>
          <td>2023-10-24 18:00:00</td>
          <td>Not Booked</td>
          <td>30</td>
        </tr>
      </tbody>
    </table>
  </body>
</html>