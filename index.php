<!DOCTYPE html>
<html>
  <head>
    <title>Attendance Tracker</title>
    <link rel="stylesheet" href="style.css" />
  </head>
  <body>
    <div class="container">
      <h2>Attendance Tracker</h2>
      <h2><?php echo date("F, Y"); ?></h2>

      <button onclick="timeIn()">Time In</button>
      <button onclick="timeOut()">Time Out</button>

      <p>Total Days: <span id="days">0</span></p>
      <p>Average Time: <span id="avg">0h 0m</span></p>

      <table>
        <thead>
          <tr>
            <th>Date</th>
            <th>In</th>
            <th>Out</th>
            <th>Time</th>
            <th>Status</th>
          </tr>
        </thead>
        <tbody id="body"></tbody>
      </table>
    </div>

    <script src="script.js"></script>
  </body>
</html>
