<?php
require_once 'db.php';

// Add Participant
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['addParticipant'])) {
    $partFName = $_POST['partFName'];
    $partLName = $_POST['partLName'];
    $partDRate = $_POST['partDRate'];

    $stmt = $pdo->prepare("INSERT INTO participants (partFName, partLName, partDRate) VALUES (?, ?, ?)");
    $stmt->execute([$partFName, $partLName, $partDRate]);
    echo "Participant added successfully.<br><a href='participants.php'>Back</a>";
    exit;
}

// Search Participant
if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['searchParticipant'])) {
    $partID = $_GET['partID'];
    $stmt = $pdo->prepare("SELECT * FROM participants WHERE partID = ?");
    $stmt->execute([$partID]);
    $participant = $stmt->fetch();
    if ($participant) {
        echo "<h3>Participant Found:</h3>";
        echo "ID: {$participant['partID']}<br>Name: {$participant['partFName']} {$participant['partLName']}<br>Discount Rate: {$participant['partDRate']}<br>";
    } else {
        echo "Participant not found.<br>";
    }
    echo "<a href='participants.php'>Back</a>";
    exit;
}

// Delete Participant
if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['deleteParticipant'])) {
    $partID = $_GET['partID'];
    $stmt = $pdo->prepare("DELETE FROM participants WHERE partID = ?");
    $stmt->execute([$partID]);
    echo "Participant deleted (if existed).<br><a href='participants.php'>Back</a>";
    exit;
}

// View All Participants
if (isset($_GET['viewAll'])) {
    $stmt = $pdo->query("SELECT * FROM participants ORDER BY partID DESC");
    echo "<h3>All Participants</h3><table border='1'><tr><th>ID</th><th>First Name</th><th>Last Name</th><th>Discount Rate</th></tr>";
    while ($row = $stmt->fetch()) {
        echo "<tr>
            <td>{$row['partID']}</td>
            <td>{$row['partFName']}</td>
            <td>{$row['partLName']}</td>
            <td>{$row['partDRate']}</td>
        </tr>";
    }
    echo "</table><br><a href='participants.php'>Back</a>";
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Participants Management</title>
</head>
<body>
    <h2>Participants Management</h2>
    <form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" method="POST">
        <h3>Add Participant</h3>
        <label>First Name:</label>
        <input type="text" name="partFName" required><br>
        <label>Last Name:</label>
        <input type="text" name="partLName" required><br>
        <label>Discount Rate:</label>
        <input type="number" step="0.01" name="partDRate" required><br>
        <button type="submit" name="addParticipant">Add Participant</button>
    </form>

    <h3>Search/Delete Participant</h3>
    <form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" method="GET">
        <label>Participant ID:</label>
        <input type="number" name="partID"><br>
        <button type="submit" name="searchParticipant">Search</button>
        <button type="submit" name="deleteParticipant">Delete</button>
    </form>

    <h3>View All Participants</h3>
    <a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?viewAll=true">View Participants</a><br>
    <a href="index.php">Back to Home</a>
</body>
</html>