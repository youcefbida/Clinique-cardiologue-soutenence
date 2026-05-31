<?php
// search_patients_examens.php
error_reporting(E_ALL);
ini_set('display_errors', 1);

header('Content-Type: application/json');
require_once 'config/database.php';

$term = $_GET['term'] ?? '';

if (empty($term)) {
    echo json_encode(['success' => false, 'message' => 'Terme requis']);
    exit;
}

// التحقق من وجود جدول examens
$conn->query("CREATE TABLE IF NOT EXISTS examens (
    id INT AUTO_INCREMENT PRIMARY KEY,
    patient_id INT NOT NULL,
    type_examen VARCHAR(100) NOT NULL,
    date_examen DATE NOT NULL,
    resultat VARCHAR(50) NOT NULL,
    medecin VARCHAR(100),
    commentaire TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)");

$sql = "SELECT id, nom, prenom, telephone FROM patients WHERE nom LIKE ? OR prenom LIKE ? OR telephone LIKE ? ORDER BY nom";
$stmt = $conn->prepare($sql);
$like = "%$term%";
$stmt->bind_param("sss", $like, $like, $like);
$stmt->execute();
$result = $stmt->get_result();

$patients = [];
while ($row = $result->fetch_assoc()) {
    // Récupérer les examens
    $exam_sql = "SELECT id, type_examen, date_examen, resultat, medecin, commentaire FROM examens WHERE patient_id = ? ORDER BY date_examen DESC";
    $exam_stmt = $conn->prepare($exam_sql);
    $exam_stmt->bind_param("i", $row['id']);
    $exam_stmt->execute();
    $exam_result = $exam_stmt->get_result();
    
    $examens = [];
    while ($exam = $exam_result->fetch_assoc()) {
        $examens[] = [
            'id' => $exam['id'],
            'type' => $exam['type_examen'],
            'date' => $exam['date_examen'],
            'resultat' => $exam['resultat'],
            'medecin' => $exam['medecin'],
            'commentaire' => $exam['commentaire']
        ];
    }
    
    $row['examens'] = $examens;
    $patients[] = $row;
    $exam_stmt->close();
}

$stmt->close();
$conn->close();

echo json_encode(['success' => true, 'patients' => $patients]);
?>