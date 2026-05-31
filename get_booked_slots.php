<?php
// get_booked_slots.php
header('Content-Type: application/json');

$host = 'localhost';
$dbname = 'clinique_db';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    echo json_encode(['booked' => []]);
    exit;
}

$doctor_id = $_GET['doctor_id'] ?? 0;
$date = $_GET['date'] ?? '';

$booked = [];
if ($doctor_id && $date) {
    $stmt = $pdo->prepare("SELECT heure_rdv FROM rendezvous WHERE docteur_id = ? AND date_rdv = ?");
    $stmt->execute([$doctor_id, $date]);
    while($row = $stmt->fetch()) {
        $booked[] = substr($row['heure_rdv'], 0, 5);
    }
}

echo json_encode(['booked' => $booked]);
?>