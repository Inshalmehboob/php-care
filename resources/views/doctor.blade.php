<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="styles.css">
    <title>Doctor Schedule</title>
    <style>
        body {
    font-family: Arial, sans-serif;
    margin: 0;
    padding: 0;
    background-color: #f4f4f4;
}

.schedule-container {
    max-width: 800px;
    margin: 50px auto;
    background-color: #fff;
    padding: 20px;
    border-radius: 8px;
    box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
}

table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 20px;
}

th, td {
    padding: 12px;
    text-align: left;
    border-bottom: 1px solid #ddd;
}

th {
    background-color: #4CAF50;
    color: #fff;
}

    </style>
</head>
<body>
    <div class="schedule-container">
        <h1>Doctor Schedule</h1>
        <table>
            <thead>
                <tr>
                    <th>Day</th>
                    <th>Time</th>
                </tr>
            </thead>
            <tbody id="scheduleBody">
                <!-- Schedule will be dynamically populated here using JavaScript -->
            </tbody>
        </table>
    </div>
    <script src="script.js"></script>
    document.addEventListener("DOMContentLoaded", function () {
    // Sample schedule data (replace with your actual data)
    const scheduleData = [
        { day: "Monday", time: "9:00 AM - 5:00 PM" },
        { day: "Tuesday", time: "10:00 AM - 6:00 PM" },
        // Add more days and times as needed
    ];

    const scheduleBody = document.getElementById("scheduleBody");

    // Populate the schedule table
    scheduleData.forEach((entry) => {
        const row = document.createElement("tr");
        row.innerHTML = `<td>${entry.day}</td><td>${entry.time}</td>`;
        scheduleBody.appendChild(row);
    });
});
  
</body>
</html>
