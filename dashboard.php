<?php
session_start();
if (!isset($_SESSION['admin'])) { header('Location: login.php'); exit; }
require '../config/firebase.php';

$db = getFirestore();
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_schedule'])) {
    $db->collection('schedules')->add([
        'boat_name'      => $_POST['boat_name'],
        'departure_time' => $_POST['departure_time'],
        'arrival_time'   => $_POST['arrival_time'],
        'destination'    => $_POST['destination'],
        'status'         => $_POST['status'],
        'created_at'     => new \Google\Cloud\Core\Timestamp(new \DateTime()),
    ]);
    $message = 'Schedule added successfully.';
}
?>
<h1>Admin Dashboard</h1>
<?php if ($message): ?><p class="success"><?= htmlspecialchars($message) ?></p><?php endif; ?>
<form method="post">
    <input name="boat_name" placeholder="Boat Name" required>
    <input name="departure_time" placeholder="Departure (e.g. 08:00)" required>
    <input name="arrival_time" placeholder="Arrival" required>
    <input name="destination" placeholder="Destination" required>
    <select name="status">
        <option>On Time</option>
        <option>Delayed</option>
        <option>Cancelled</option>
    </select>
    <button type="submit" name="add_schedule">Add Schedule</button>
</form>