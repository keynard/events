
<?php
require_once 'db.php';

// Add Event
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['addEvent'])) {
    $evName = $_POST['evName'];
    $evDate = $_POST['evDate'];
    $evVenue = $_POST['evVenue'];
    $evRFee = $_POST['evRFee'];

    $stmt = $pdo->prepare("INSERT INTO events (evName, evDate, evVenue, evRFee) VALUES (?, ?, ?, ?)");
    $stmt->execute([$evName, $evDate, $evVenue, $evRFee]);
    echo "Event added successfully.<br><a href='events.php'>Back</a>";
    exit;
}

// Update Event
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['updateEvent'])) {
    $evCode = $_POST['evCode'];
    $evName = $_POST['evName'];
    $evDate = $_POST['evDate'];
    $evVenue = $_POST['evVenue'];
    $evRFee = $_POST['evRFee'];

    $stmt = $pdo->prepare("UPDATE events SET evName=?, evDate=?, evVenue=?, evRFee=? WHERE evCode=?");
    $stmt->execute([$evName, $evDate, $evVenue, $evRFee, $evCode]);
    echo "Event updated successfully.<br><a href='events.php'>Back</a>";
    exit;
}

// Search Event (show update form)
if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['searchEvent'])) {
    $evCode = $_GET['evCode'] ?? null;
    if (!$evCode) {
        echo "Please enter an event code.<br><a href='events.php'>Back</a>";
        exit;
    }
    $stmt = $pdo->prepare("SELECT * FROM events WHERE evCode = ?");
    $stmt->execute([$evCode]);
    $event = $stmt->fetch();
    if ($event) {
        echo "<h3>Edit Event</h3>
        <form action='../src/events.php' method='POST'>
            <input type='hidden' name='evCode' value='{$event['evCode']}'>
            <label>Event Name:</label>
            <input type='text' name='evName' value='{$event['evName']}' required><br>
            <label>Event Date:</label>
            <input type='date' name='evDate' value='{$event['evDate']}' required><br>
            <label>Event Venue:</label>
            <input type='text' name='evVenue' value='{$event['evVenue']}' required><br>
            <label>Registration Fee:</label>
            <input type='number' step='0.01' name='evRFee' value='{$event['evRFee']}' required><br>
            <button type='submit' name='updateEvent'>Update Event</button>
        </form>
        <br><a href='events.php'>Back</a>";
    } 
    exit;
}

// Delete Event
if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['deleteEvent'])) {
    $evCode = $_GET['evCode'];
    $stmt = $pdo->prepare("DELETE FROM events WHERE evCode = ?");
    $stmt->execute([$evCode]);
    echo "Event deleted (if existed).<br><a href='events.php'>Back</a>";
    exit;
}

// View All Events
if (isset($_GET['viewAll'])) {
    $stmt = $pdo->query("SELECT * FROM events ORDER BY evDate DESC");
    echo "<h3>All Events</h3><table border='1'><tr><th>Code</th><th>Name</th><th>Date</th><th>Venue</th><th>Fee</th></tr>";
    while ($row = $stmt->fetch()) {
        echo "<tr>
            <td>{$row['evCode']}</td>
            <td>{$row['evName']}</td>
            <td>{$row['evDate']}</td>
            <td>{$row['evVenue']}</td>
            <td>{$row['evRFee']}</td>
        </tr>";
    }
    echo "</table><br><a href='events.php'>Back</a>";
    exit;
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Events Management</title>
    
</head>
<body>
    <div class="container">
        <h2>Events Management</h2>
        <form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" method="POST">
            <h3>Add Event</h3>
            <label>Event Name:</label>
            <input type="text" name="evName" required>
            <label>Event Date:</label>
            <input type="date" name="evDate" required>
            <label>Event Venue:</label>
            <input type="text" name="evVenue" required>
            <label>Registration Fee:</label>
            <input type="number" step="0.01" name="evRFee" required>
            <div class="actions">
                <button type="submit" name="addEvent">Add Event</button>
            </div>
        </form>

        <form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" method="GET">
            <h3>Search/Delete Event</h3>
            <label>Event Code:</label>
            <input type="number" name="evCode" required>
            <div class="actions">
                <button type="submit" name="searchEvent">Search</button>
                <button type="submit" name="deleteEvent" style="background:#dc3545;">Delete</button>
            </div>
        </form>

        <div class="actions">
            <a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?viewAll=true">View All Events</a>
            <a href="index.php">Back to Home</a>
        </div>
    </div>
</body>
</html>