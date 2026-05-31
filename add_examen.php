<?php
// add_examen.php
require_once 'config/database.php';

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'error' => 'Méthode non autorisée']);
    exit;
}

$patient_id = $_POST['patient_id'] ?? '';
$type = $_POST['type'] ?? '';
$date = $_POST['date'] ?? '';
$resultat = $_POST['resultat'] ?? '';
$medecin = $_POST['medecin'] ?? '';
$commentaire = $_POST['commentaire'] ?? '';

// التحقق من صحة البيانات
if (empty($patient_id) || empty($type) || empty($date) || empty($resultat)) {
    echo json_encode(['success' => false, 'error' => 'Champs obligatoires manquants']);
    exit;
}

if (empty($medecin)) {
    echo json_encode(['success' => false, 'error' => 'Veuillez sélectionner un médecin']);
    exit;
}

try {
    $pdo = getConnection();
    
    // التحقق من وجود المريض
    $stmt = $pdo->prepare("SELECT id FROM patients WHERE id = ?");
    $stmt->execute([$patient_id]);
    if (!$stmt->fetch()) {
        echo json_encode(['success' => false, 'error' => 'Patient non trouvé']);
        exit;
    }
    
    $stmt = $pdo->prepare("INSERT INTO examens (patient_id, type_examen, date_examen, resultat, medecin, commentaire) 
                           VALUES (?, ?, ?, ?, ?, ?)");
    
    $result = $stmt->execute([
        $patient_id, 
        $type, 
        $date, 
        $resultat, 
        $medecin, 
        $commentaire
    ]);
    
    if ($result) {
        echo json_encode(['success' => true, 'message' => 'Examen ajouté avec succès']);
    } else {
        echo json_encode(['success' => false, 'error' => 'Erreur lors de l\'insertion']);
    }
    
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'error' => 'Erreur SQL: ' . $e->getMessage()]);
} catch (Exception $e) {
    echo json_encode(['success' => false, 'error' => 'Erreur: ' . $e->getMessage()]);
}
?>