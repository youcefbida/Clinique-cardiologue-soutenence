<?php
// gestion.php
session_start();
require_once 'config/database.php';

// =============================================
// معالجة AJAX requests
// =============================================
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = json_decode(file_get_contents('php://input'), true);
    
    // إضافة طبيب
    if (isset($input['action']) && $input['action'] === 'add_doctor') {
        $nom = $input['nom'] ?? '';
        $specialite = $input['specialite'] ?? '';
        $telephone = $input['telephone'] ?? '';
        $email = $input['email'] ?? '';
        
        $stmt = $conn->prepare("INSERT INTO docteurs (nom, specialite, telephone, email) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $nom, $specialite, $telephone, $email);
        
        if ($stmt->execute()) {
            echo json_encode(['success' => true, 'message' => 'Médecin ajouté avec succès']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Erreur: ' . $stmt->error]);
        }
        $stmt->close();
        exit;
    }
    
    // تعديل طبيب
    if (isset($input['action']) && $input['action'] === 'edit_doctor') {
        $id = $input['id'] ?? 0;
        $nom = $input['nom'] ?? '';
        $specialite = $input['specialite'] ?? '';
        $telephone = $input['telephone'] ?? '';
        $email = $input['email'] ?? '';
        
        $stmt = $conn->prepare("UPDATE docteurs SET nom=?, specialite=?, telephone=?, email=? WHERE id=?");
        $stmt->bind_param("ssssi", $nom, $specialite, $telephone, $email, $id);
        
        if ($stmt->execute()) {
            echo json_encode(['success' => true, 'message' => 'Médecin modifié avec succès']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Erreur: ' . $stmt->error]);
        }
        $stmt->close();
        exit;
    }
    
    // حذف طبيب
    if (isset($input['action']) && $input['action'] === 'delete_doctor') {
        $id = $input['id'] ?? 0;
        
        $stmt = $conn->prepare("DELETE FROM docteurs WHERE id=?");
        $stmt->bind_param("i", $id);
        
        if ($stmt->execute()) {
            echo json_encode(['success' => true, 'message' => 'Médecin supprimé avec succès']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Erreur: ' . $stmt->error]);
        }
        $stmt->close();
        exit;
    }
    
    // تعديل مريض
    if (isset($input['action']) && $input['action'] === 'edit_patient') {
        $id = $input['id'] ?? 0;
        $nom = $input['nom'] ?? '';
        $prenom = $input['prenom'] ?? '';
        $telephone = $input['telephone'] ?? '';
        $email = $input['email'] ?? '';
        
        $stmt = $conn->prepare("UPDATE patients SET nom=?, prenom=?, telephone=?, email=? WHERE id=?");
        $stmt->bind_param("ssssi", $nom, $prenom, $telephone, $email, $id);
        
        if ($stmt->execute()) {
            echo json_encode(['success' => true, 'message' => 'Patient modifié avec succès']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Erreur: ' . $stmt->error]);
        }
        $stmt->close();
        exit;
    }
    
    // حذف مريض
    if (isset($input['action']) && $input['action'] === 'delete_patient') {
        $id = $input['id'] ?? 0;
        
        $stmt = $conn->prepare("DELETE FROM patients WHERE id=?");
        $stmt->bind_param("i", $id);
        
        if ($stmt->execute()) {
            echo json_encode(['success' => true, 'message' => 'Patient supprimé avec succès']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Erreur: ' . $stmt->error]);
        }
        $stmt->close();
        exit;
    }
}

// =============================================
// جلب البيانات (GET requests)
// =============================================
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    // جلب جميع المرضى
    if (isset($_GET['get_patients'])) {
        $result = $conn->query("SELECT id, nom, prenom, telephone, email FROM patients ORDER BY id DESC");
        $patients = [];
        while($row = $result->fetch_assoc()) {
            $patients[] = $row;
        }
        echo json_encode(['success' => true, 'patients' => $patients]);
        exit;
    }
    
    // جلب جميع الأطباء
    if (isset($_GET['get_doctors'])) {
        $result = $conn->query("SELECT id, nom, specialite, telephone, email FROM docteurs ORDER BY id DESC");
        $docteurs = [];
        while($row = $result->fetch_assoc()) {
            $docteurs[] = $row;
        }
        echo json_encode(['success' => true, 'docteurs' => $docteurs]);
        exit;
    }
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion Médicale - Clinique Cardiologue+</title>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500;600;700&family=Playfair+Display:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root {
            --primary-blue: #3498db;
            --primary-dark: #2980b9;
            --primary-deep: #1a6ea8;
            --cream: #ffffff;
            --green: #27ae60;
            --red: #e74c3c;
            --orange: #f39c12;
            --theme-font-p_font-family: "DM Sans", sans-serif;
            --theme-font-h1_font-family: "Playfair Display", serif;
        }
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: var(--theme-font-p_font-family);
            background: linear-gradient(135deg, #0d2b3e 0%, #1a4a6e 50%, #2c6e8f 100%);
            color: var(--cream);
            min-height: 100vh;
        }
        body::before {
            content: '';
            position: fixed;
            inset: 0;
            background: radial-gradient(ellipse 80% 60% at 20% 20%, rgba(52,152,219,0.12) 0%, transparent 60%);
            pointer-events: none;
            z-index: 0;
            animation: bgShift 12s ease-in-out infinite alternate;
        }
        @keyframes bgShift {
            0% { transform: scale(1); opacity: 0.8; }
            100% { transform: scale(1.02); opacity: 1; }
        }
        .grid-3d {
            position: fixed;
            inset: 0;
            pointer-events: none;
            z-index: 0;
            perspective: 600px;
            overflow: hidden;
        }
        .grid-3d::after {
            content: '';
            position: absolute;
            width: 200%;
            height: 200%;
            top: -50%;
            left: -50%;
            background-image: linear-gradient(rgba(52,152,219,0.06) 1px, transparent 1px),
                              linear-gradient(90deg, rgba(52,152,219,0.06) 1px, transparent 1px);
            background-size: 60px 60px;
            transform: rotateX(60deg) translateZ(-100px);
            animation: gridMove 20s linear infinite;
        }
        @keyframes gridMove {
            0% { transform: rotateX(60deg) translateZ(-100px) translateY(0); }
            100% { transform: rotateX(60deg) translateZ(-100px) translateY(60px); }
        }
        .container {
            max-width: 1300px;
            margin: 0 auto;
            padding: 0 20px;
            position: relative;
            z-index: 5;
        }
        .navbar {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 1000;
            background: rgba(13,43,62,0.85);
            backdrop-filter: blur(20px);
            border-bottom: 1px solid rgba(52,152,219,0.2);
        }
        .navbar .container {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1rem 20px;
        }
        .logo h1 {
            font-family: var(--theme-font-h1_font-family);
            font-size: 1.6rem;
            color: var(--cream);
        }
        .logo span { color: var(--primary-blue); }
        .nav-links {
            display: flex;
            list-style: none;
            gap: 2rem;
        }
        .nav-links a {
            text-decoration: none;
            color: rgba(255,255,255,0.75);
            font-weight: 500;
            transition: all 0.3s;
            position: relative;
        }
        .nav-links a::after {
            content: '';
            position: absolute;
            bottom: -5px;
            left: 0;
            width: 0;
            height: 2px;
            background: var(--primary-blue);
            transition: width 0.3s;
        }
        .nav-links a:hover::after,
        .nav-links a.active::after { width: 100%; }
        .nav-links a:hover,
        .nav-links a.active { color: var(--primary-blue); }
        .page-header {
            padding: 8rem 0 2rem;
            text-align: center;
        }
        .page-header h1 {
            font-family: var(--theme-font-h1_font-family);
            font-size: 2.5rem;
            margin-bottom: 0.5rem;
        }
        .page-header p {
            font-size: 1.1rem;
            color: rgba(255,255,255,0.8);
        }
        .stats-container { margin: 2rem 0; }
        .stat-card-dynamic {
            background: rgba(255,255,255,0.05);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(52,152,219,0.2);
            border-radius: 20px;
            padding: 2rem;
            text-align: center;
            max-width: 400px;
            margin: 0 auto;
            transition: all 0.3s;
        }
        .stat-card-dynamic:hover {
            transform: translateY(-5px);
            border-color: rgba(52,152,219,0.5);
            box-shadow: 0 10px 30px rgba(52,152,219,0.15);
        }
        .stat-card-dynamic i {
            font-size: 3.5rem;
            background: linear-gradient(135deg, var(--primary-blue), #00D4CC);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            margin-bottom: 1rem;
        }
        .stat-card-dynamic h3 { font-size: 3rem; font-weight: 700; color: var(--cream); }
        .stat-card-dynamic p { color: rgba(255,255,255,0.6); font-size: 1rem; margin-top: 0.5rem; }
        .stat-label-active { font-size: 0.85rem; color: var(--primary-blue); margin-top: 0.5rem; letter-spacing: 1px; }
        .btn {
            padding: 0.7rem 1.5rem;
            border-radius: 40px;
            font-weight: 600;
            transition: all 0.3s;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            border: none;
            cursor: pointer;
            font-size: 0.9rem;
        }
        .btn-primary {
            background: linear-gradient(135deg, var(--primary-blue), var(--primary-deep));
            color: white;
        }
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 20px rgba(52,152,219,0.4);
        }
        .btn-success {
            background: linear-gradient(135deg, var(--green), #1e8449);
            color: white;
        }
        .btn-warning {
            background: linear-gradient(135deg, var(--orange), #e67e22);
            color: white;
        }
        .btn-danger {
            background: linear-gradient(135deg, var(--red), #c0392b);
            color: white;
        }
        .btn-outline {
            background: transparent;
            border: 1px solid var(--primary-blue);
            color: var(--primary-blue);
        }
        .btn-outline:hover {
            background: rgba(52,152,219,0.1);
            transform: translateY(-2px);
        }
        .btn-sm { padding: 0.3rem 0.8rem; font-size: 0.8rem; }
        .appointment-tabs {
            display: flex;
            gap: 1rem;
            margin-bottom: 2rem;
            flex-wrap: wrap;
            justify-content: center;
        }
        .tab-btn {
            padding: 0.8rem 2rem;
            background: rgba(255,255,255,0.05);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(52,152,219,0.2);
            color: rgba(255,255,255,0.7);
            font-weight: 600;
            border-radius: 40px;
            cursor: pointer;
            transition: all 0.3s;
            font-family: var(--theme-font-p_font-family);
            font-size: 1rem;
        }
        .tab-btn.active {
            background: linear-gradient(135deg, var(--primary-blue), var(--primary-deep));
            color: white;
            border-color: transparent;
            box-shadow: 0 5px 15px rgba(52,152,219,0.3);
        }
        .tab-content { display: none; animation: fadeIn 0.3s ease; }
        .tab-content.active { display: block; }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .card {
            background: rgba(255,255,255,0.05);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(52,152,219,0.15);
            border-radius: 24px;
            padding: 2rem;
            margin-bottom: 2rem;
        }
        .card h2 {
            font-family: var(--theme-font-h1_font-family);
            color: var(--cream);
            margin-bottom: 1.5rem;
            font-size: 1.5rem;
            border-bottom: 2px solid rgba(52,152,219,0.3);
            padding-bottom: 0.5rem;
        }
        .card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
            flex-wrap: wrap;
            gap: 1rem;
        }
        .table-container { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; }
        th {
            background: rgba(52,152,219,0.2);
            color: var(--cream);
            padding: 12px;
            text-align: left;
            font-weight: 600;
        }
        td {
            padding: 12px;
            border-bottom: 1px solid rgba(52,152,219,0.1);
            color: rgba(255,255,255,0.8);
        }
        tr:hover { background: rgba(52,152,219,0.05); }
        .doctors-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 1.5rem;
            margin-top: 1.5rem;
        }
        .doctor-card {
            background: rgba(255,255,255,0.05);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(52,152,219,0.15);
            border-radius: 20px;
            padding: 1.5rem;
            transition: all 0.3s;
        }
        .doctor-card:hover {
            transform: translateY(-5px);
            border-color: rgba(52,152,219,0.4);
            background: rgba(52,152,219,0.08);
        }
        .doctor-card h3 { color: var(--cream); margin-bottom: 0.5rem; }
        .doctor-card i { color: var(--primary-blue); margin-right: 0.5rem; }
        .doctor-card p { margin: 0.5rem 0; color: rgba(255,255,255,0.7); }
        .card-actions {
            display: flex;
            gap: 0.5rem;
            justify-content: center;
            margin-top: 1rem;
            padding-top: 0.8rem;
            border-top: 1px solid rgba(52,152,219,0.2);
        }
        .search-box {
            display: flex;
            gap: 1rem;
            margin-bottom: 1.5rem;
        }
        .search-box input {
            flex: 1;
            padding: 0.8rem 1rem;
            background: rgba(255,255,255,0.08);
            border: 1px solid rgba(52,152,219,0.3);
            border-radius: 40px;
            color: var(--cream);
        }
        .search-box input:focus {
            outline: none;
            border-color: var(--primary-blue);
        }
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.7);
            backdrop-filter: blur(8px);
            z-index: 2000;
            justify-content: center;
            align-items: center;
        }
        .modal.active { display: flex; }
        .modal-content {
            background: linear-gradient(135deg, #0d2b3e 0%, #1a4a6e 100%);
            border-radius: 32px;
            max-width: 550px;
            width: 90%;
            max-height: 90vh;
            overflow-y: auto;
            border: 1px solid rgba(52,152,219,0.3);
            box-shadow: 0 25px 50px rgba(0,0,0,0.5);
            animation: modalSlideUp 0.3s ease;
        }
        @keyframes modalSlideUp {
            from { transform: translateY(50px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }
        .modal-header {
            padding: 1.5rem 2rem;
            border-bottom: 1px solid rgba(52,152,219,0.2);
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: rgba(0,0,0,0.2);
            border-radius: 32px 32px 0 0;
        }
        .modal-header h2 {
            font-family: var(--theme-font-h1_font-family);
            color: var(--cream);
            font-size: 1.5rem;
            margin: 0;
            border: none;
            padding: 0;
        }
        .modal-header h2 i { color: var(--primary-blue); margin-right: 10px; }
        .modal-close {
            background: rgba(255,255,255,0.1);
            border: none;
            color: var(--cream);
            font-size: 1.5rem;
            cursor: pointer;
            width: 36px;
            height: 36px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s;
        }
        .modal-close:hover { background: rgba(231,76,60,0.3); color: #e74c3c; transform: rotate(90deg); }
        .modal-body { padding: 2rem; }
        .modal-footer {
            padding: 1.5rem 2rem;
            border-top: 1px solid rgba(52,152,219,0.2);
            display: flex;
            justify-content: flex-end;
            gap: 1rem;
            background: rgba(0,0,0,0.1);
            border-radius: 0 0 32px 32px;
        }
        .modal .form-grid { display: grid; grid-template-columns: 1fr; gap: 1.5rem; }
        .modal .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 600;
            color: var(--primary-blue);
        }
        .modal .form-group input {
            width: 100%;
            padding: 0.9rem 1rem;
            background: rgba(255,255,255,0.08);
            border: 1px solid rgba(52,152,219,0.3);
            border-radius: 16px;
            color: var(--cream);
            font-family: var(--theme-font-p_font-family);
            font-size: 1rem;
        }
        .modal .form-group input:focus {
            outline: none;
            border-color: var(--primary-blue);
            background: rgba(52,152,219,0.12);
        }
        footer {
            background: rgba(13,43,62,0.95);
            padding: 2rem 0;
            text-align: center;
            border-top: 1px solid rgba(52,152,219,0.15);
            margin-top: 3rem;
        }
        @media (max-width: 768px) {
            .form-grid { grid-template-columns: 1fr; }
            .nav-links { display: none; }
            .appointment-tabs { gap: 0.5rem; }
            .tab-btn { padding: 0.5rem 1rem; font-size: 0.8rem; }
            .card-header { flex-direction: column; align-items: stretch; }
        }
    </style>
</head>
<body>

<div class="grid-3d"></div>

<!-- MODAL AJOUT MÉDECIN -->
<div id="addDoctorModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h2><i class="fas fa-user-md"></i> Ajouter un nouveau médecin</h2>
            <button class="modal-close" onclick="closeDoctorModal()"><i class="fas fa-times"></i></button>
        </div>
        <div class="modal-body">
            <form id="doctorFormModal">
                <div class="form-grid">
                    <div class="form-group">
                        <label><i class="fas fa-user"></i> Nom Complet</label>
                        <input type="text" id="doctorNomModal" required placeholder="Dr. Nom Prénom">
                    </div>
                    <div class="form-group">
                        <label><i class="fas fa-stethoscope"></i> Spécialité</label>
                        <input type="text" id="doctorSpecialiteModal" required placeholder="Cardiologie, Rythmologie...">
                    </div>
                    <div class="form-group">
                        <label><i class="fas fa-phone"></i> Téléphone</label>
                        <input type="tel" id="doctorTelModal" required placeholder="+213 XX XXX XXX">
                    </div>
                    <div class="form-group">
                        <label><i class="fas fa-envelope"></i> Email</label>
                        <input type="email" id="doctorEmailModal" required placeholder="doctor@clinique.dz">
                    </div>
                </div>
            </form>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-outline" onclick="closeDoctorModal()">Annuler</button>
            <button type="submit" form="doctorFormModal" class="btn btn-success" onclick="submitDoctorFromModal()">Enregistrer</button>
        </div>
    </div>
</div>

<!-- MODAL MODIFIER MÉDECIN -->
<div id="editDoctorModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h2><i class="fas fa-edit"></i> Modifier le médecin</h2>
            <button class="modal-close" onclick="closeEditDoctorModal()"><i class="fas fa-times"></i></button>
        </div>
        <div class="modal-body">
            <form id="editDoctorForm">
                <input type="hidden" id="editDoctorId">
                <div class="form-grid">
                    <div class="form-group">
                        <label><i class="fas fa-user"></i> Nom Complet</label>
                        <input type="text" id="editDoctorNom" required>
                    </div>
                    <div class="form-group">
                        <label><i class="fas fa-stethoscope"></i> Spécialité</label>
                        <input type="text" id="editDoctorSpecialite" required>
                    </div>
                    <div class="form-group">
                        <label><i class="fas fa-phone"></i> Téléphone</label>
                        <input type="tel" id="editDoctorTel" required>
                    </div>
                    <div class="form-group">
                        <label><i class="fas fa-envelope"></i> Email</label>
                        <input type="email" id="editDoctorEmail" required>
                    </div>
                </div>
            </form>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-outline" onclick="closeEditDoctorModal()">Annuler</button>
            <button type="submit" form="editDoctorForm" class="btn btn-success" onclick="submitEditDoctor()">Modifier</button>
        </div>
    </div>
</div>

<!-- MODAL MODIFIER PATIENT -->
<div id="editPatientModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h2><i class="fas fa-edit"></i> Modifier le patient</h2>
            <button class="modal-close" onclick="closeEditPatientModal()"><i class="fas fa-times"></i></button>
        </div>
        <div class="modal-body">
            <form id="editPatientForm">
                <input type="hidden" id="editPatientId">
                <div class="form-grid">
                    <div class="form-group">
                        <label><i class="fas fa-user"></i> Nom</label>
                        <input type="text" id="editPatientNom" required>
                    </div>
                    <div class="form-group">
                        <label><i class="fas fa-user"></i> Prénom</label>
                        <input type="text" id="editPatientPrenom" required>
                    </div>
                    <div class="form-group">
                        <label><i class="fas fa-phone"></i> Téléphone</label>
                        <input type="tel" id="editPatientTel" required>
                    </div>
                    <div class="form-group">
                        <label><i class="fas fa-envelope"></i> Email</label>
                        <input type="email" id="editPatientEmail">
                    </div>
                </div>
            </form>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-outline" onclick="closeEditPatientModal()">Annuler</button>
            <button type="submit" form="editPatientForm" class="btn btn-success" onclick="submitEditPatient()">Modifier</button>
        </div>
    </div>
</div>

<nav class="navbar">
    <div class="container">
        <div class="logo"><h1>Clinique<span>Cardio+</span></h1></div>
        <ul class="nav-links">
            <li><a href="index.html">Accueil</a></li>
            <li><a href="gestion.php" class="active">Gestion</a></li>
            <li><a href="rendezvous.php">Rendez-vous</a></li>
            <li><a href="services.html">Services</a></li>
        </ul>
    </div>
</nav>

<section class="page-header">
    <div class="container">
        <h1>Gestion Médicale</h1>
        <p>Système de Gestion des Patients et Médecins</p>
    </div>
</section>

<div class="container">
    <div class="stats-container">
        <div class="stat-card-dynamic" id="dynamicStatCard">
            <i class="fas fa-users" id="statIcon"></i>
            <h3 id="statNumber">0</h3>
            <p id="statTitle">Patients</p>
            <div class="stat-label-active" id="statLabel">👥 Total des patients enregistrés</div>
        </div>
    </div>

    <div class="appointment-tabs">
        <button class="tab-btn active" onclick="showTab('patients')">👥 Patients</button>
        <button class="tab-btn" onclick="showTab('doctors')">👨‍⚕️ Médecins</button>
    </div>

    <div id="tab-patients" class="tab-content active">
        <div class="card">
            <h2>👥 Liste des Patients</h2>
            <div class="search-box">
                <input type="text" id="searchPatient" placeholder="Rechercher un patient (nom, prénom, téléphone)...">
                <button class="btn btn-primary" onclick="searchPatients()"><i class="fas fa-search"></i> Rechercher</button>
            </div>
            <div class="table-container">
                <table>
                    <thead><tr><th>ID</th><th>Nom</th><th>Prénom</th><th>Téléphone</th><th>Email</th><th>Actions</th></tr></thead>
                    <tbody id="patientsList"><tr><td colspan="6" style="text-align:center">Chargement...</td></tr></tbody>
                </table>
            </div>
        </div>
    </div>

    <div id="tab-doctors" class="tab-content">
        <div class="card">
            <div class="card-header">
                <h2>👨‍⚕️ Liste des Médecins</h2>
                <button class="btn btn-primary" onclick="openDoctorModal()"><i class="fas fa-plus-circle"></i> Ajouter un médecin</button>
            </div>
            <div class="search-box">
                <input type="text" id="searchDoctor" placeholder="Rechercher un médecin (nom, spécialité)...">
                <button class="btn btn-primary" onclick="searchDoctors()"><i class="fas fa-search"></i> Rechercher</button>
            </div>
            <div class="doctors-grid" id="doctorsList"><p style="text-align:center">Chargement...</p></div>
        </div>
    </div>
</div>

<!-- FOOTER -->
<footer>
    <div class="container">
        <div class="footer-content">
            <div class="footer-section">
                <h3>Clinique Cardiologue +</h3>
                <p>Votre santé, notre priorité</p>
            </div>
            <div class="footer-section">
                <h4>Liens rapides</h4>
                <ul>
                    <li><a href="#home">Accueil</a></li>
                    <li><a href="#services">Services</a></li>
                    <li><a href="#doctors">Médecins</a></li>
                </ul>
            </div>
            <div class="footer-section">
                <h4>Contact</h4>
                <p><i class="fas fa-phone"></i> +213 5XX XXX XXX</p>
                <p><i class="fas fa-envelope"></i> contact@cardiologueplus.dz</p>
                <p><i class="fas fa-map-marker-alt"></i> Annaba, Algérie</p>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; 2025 Clinique Cardiologue +. Tous droits réservés. | <span>Soins cardiaques de précision</span></p>
        </div>
    </div>
</footer>

<script>
    let patients = [];
    let doctors = [];
    let currentTab = 'patients';
    let allPatients = [];
    let allDoctors = [];

    async function callAPI(url, method = 'GET', data = null) {
        const options = { method, headers: { 'Content-Type': 'application/json' } };
        if (data) options.body = JSON.stringify(data);
        try {
            const response = await fetch(url, options);
            return await response.json();
        } catch(error) {
            console.error('Erreur:', error);
            return { success: false, message: 'Erreur de connexion' };
        }
    }

    function showMessage(message, type) {
        const msgDiv = document.createElement('div');
        msgDiv.style.cssText = `position:fixed; top:100px; right:20px; padding:15px 20px; border-radius:12px; color:white; font-weight:500; z-index:9999; background:${type === 'success' ? '#27ae60' : '#e74c3c'}; animation:slideIn 0.3s ease;`;
        msgDiv.innerHTML = (type === 'success' ? '✅ ' : '❌ ') + message;
        document.body.appendChild(msgDiv);
        setTimeout(() => msgDiv.remove(), 3000);
    }

    async function loadPatients() {
        const result = await callAPI('gestion.php?get_patients=1');
        if (result.success) {
            allPatients = result.patients;
            patients = [...allPatients];
            displayPatients();
            updateStats();
        }
    }

    async function loadDoctors() {
        const result = await callAPI('gestion.php?get_doctors=1');
        if (result.success) {
            allDoctors = result.docteurs;
            doctors = [...allDoctors];
            displayDoctors();
            updateStats();
        }
    }

    function displayPatients() {
        const tbody = document.getElementById('patientsList');
        if (!patients.length) {
            tbody.innerHTML = '<tr><td colspan="6" style="text-align:center">Aucun patient trouvé</td></tr>';
            return;
        }
        tbody.innerHTML = '';
        patients.forEach(p => {
            tbody.innerHTML += `
                <tr>
                    <td>${p.id}</td>
                    <td>${p.nom || ''}</td>
                    <td>${p.prenom || ''}</td>
                    <td>${p.telephone || ''}</td>
                    <td>${p.email || '-'}</td>
                    <td>
                        <button class="btn btn-warning btn-sm" onclick="openEditPatientModal(${p.id})"><i class="fas fa-edit"></i></button>
                        <button class="btn btn-danger btn-sm" onclick="deletePatient(${p.id})"><i class="fas fa-trash"></i></button>
                    </td>
                </tr>
            `;
        });
    }

    function displayDoctors() {
        const grid = document.getElementById('doctorsList');
        if (!doctors.length) {
            grid.innerHTML = '<p style="text-align:center">Aucun médecin trouvé</p>';
            return;
        }
        grid.innerHTML = '';
        doctors.forEach(d => {
            grid.innerHTML += `
                <div class="doctor-card">
                    <h3><i class="fas fa-user-md"></i> ${d.nom || ''}</h3>
                    <p><i class="fas fa-stethoscope"></i> ${d.specialite || ''}</p>
                    <p><i class="fas fa-phone"></i> ${d.telephone || ''}</p>
                    <p><i class="fas fa-envelope"></i> ${d.email || ''}</p>
                    <div class="card-actions">
                        <button class="btn btn-warning btn-sm" onclick="openEditDoctorModal(${d.id})"><i class="fas fa-edit"></i> Modifier</button>
                        <button class="btn btn-danger btn-sm" onclick="deleteDoctor(${d.id})"><i class="fas fa-trash"></i> Supprimer</button>
                    </div>
                </div>
            `;
        });
    }

    function updateStats() {
        document.getElementById('statNumber').textContent = currentTab === 'patients' ? patients.length : doctors.length;
        document.getElementById('statTitle').textContent = currentTab === 'patients' ? 'Patients' : 'Médecins';
        document.getElementById('statIcon').className = currentTab === 'patients' ? 'fas fa-users' : 'fas fa-user-md';
        document.getElementById('statLabel').innerHTML = currentTab === 'patients' ? '👥 Total des patients enregistrés' : '👨‍⚕️ Total des médecins enregistrés';
    }

    function searchPatients() {
        const term = document.getElementById('searchPatient').value.toLowerCase();
        patients = allPatients.filter(p => 
            (p.nom && p.nom.toLowerCase().includes(term)) ||
            (p.prenom && p.prenom.toLowerCase().includes(term)) ||
            (p.telephone && p.telephone.includes(term))
        );
        displayPatients();
    }

    function searchDoctors() {
        const term = document.getElementById('searchDoctor').value.toLowerCase();
        doctors = allDoctors.filter(d => 
            (d.nom && d.nom.toLowerCase().includes(term)) ||
            (d.specialite && d.specialite.toLowerCase().includes(term))
        );
        displayDoctors();
    }

    function showTab(tabName) {
        currentTab = tabName;
        document.querySelectorAll('.tab-content').forEach(tab => tab.classList.remove('active'));
        document.querySelectorAll('.tab-btn').forEach(btn => btn.classList.remove('active'));
        document.getElementById(`tab-${tabName}`).classList.add('active');
        event.target.classList.add('active');
        if (tabName === 'patients') {
            patients = [...allPatients];
            displayPatients();
        } else {
            doctors = [...allDoctors];
            displayDoctors();
        }
        updateStats();
    }

    // MODAL Doctor
    function openDoctorModal() {
        document.getElementById('addDoctorModal').classList.add('active');
        document.body.style.overflow = 'hidden';
    }
    function closeDoctorModal() {
        document.getElementById('addDoctorModal').classList.remove('active');
        document.body.style.overflow = '';
        document.getElementById('doctorFormModal').reset();
    }
    async function submitDoctorFromModal() {
        const nom = document.getElementById('doctorNomModal').value;
        const specialite = document.getElementById('doctorSpecialiteModal').value;
        const telephone = document.getElementById('doctorTelModal').value;
        const email = document.getElementById('doctorEmailModal').value;
        if (!nom || !specialite || !telephone || !email) {
            showMessage('Veuillez remplir tous les champs', 'error');
            return;
        }
        const result = await callAPI('gestion.php', 'POST', { action: 'add_doctor', nom, specialite, telephone, email });
        if (result.success) {
            showMessage('Médecin ajouté avec succès', 'success');
            closeDoctorModal();
            await loadDoctors();
        } else {
            showMessage(result.message || 'Erreur', 'error');
        }
    }

    // MODAL Edit Doctor
    function openEditDoctorModal(id) {
        const doctor = allDoctors.find(d => d.id === id);
        if (doctor) {
            document.getElementById('editDoctorId').value = doctor.id;
            document.getElementById('editDoctorNom').value = doctor.nom;
            document.getElementById('editDoctorSpecialite').value = doctor.specialite;
            document.getElementById('editDoctorTel').value = doctor.telephone;
            document.getElementById('editDoctorEmail').value = doctor.email;
            document.getElementById('editDoctorModal').classList.add('active');
            document.body.style.overflow = 'hidden';
        }
    }
    function closeEditDoctorModal() {
        document.getElementById('editDoctorModal').classList.remove('active');
        document.body.style.overflow = '';
    }
    async function submitEditDoctor() {
        const id = document.getElementById('editDoctorId').value;
        const nom = document.getElementById('editDoctorNom').value;
        const specialite = document.getElementById('editDoctorSpecialite').value;
        const telephone = document.getElementById('editDoctorTel').value;
        const email = document.getElementById('editDoctorEmail').value;
        const result = await callAPI('gestion.php', 'POST', { action: 'edit_doctor', id, nom, specialite, telephone, email });
        if (result.success) {
            showMessage('Médecin modifié avec succès', 'success');
            closeEditDoctorModal();
            await loadDoctors();
        } else {
            showMessage(result.message || 'Erreur', 'error');
        }
    }

    async function deleteDoctor(id) {
        if (confirm('Supprimer ce médecin ?')) {
            const result = await callAPI('gestion.php', 'POST', { action: 'delete_doctor', id });
            if (result.success) {
                showMessage('Médecin supprimé', 'success');
                await loadDoctors();
            } else {
                showMessage(result.message || 'Erreur', 'error');
            }
        }
    }

    // MODAL Edit Patient
    function openEditPatientModal(id) {
        const patient = allPatients.find(p => p.id === id);
        if (patient) {
            document.getElementById('editPatientId').value = patient.id;
            document.getElementById('editPatientNom').value = patient.nom;
            document.getElementById('editPatientPrenom').value = patient.prenom;
            document.getElementById('editPatientTel').value = patient.telephone;
            document.getElementById('editPatientEmail').value = patient.email;
            document.getElementById('editPatientModal').classList.add('active');
            document.body.style.overflow = 'hidden';
        }
    }
    function closeEditPatientModal() {
        document.getElementById('editPatientModal').classList.remove('active');
        document.body.style.overflow = '';
    }
    async function submitEditPatient() {
        const id = document.getElementById('editPatientId').value;
        const nom = document.getElementById('editPatientNom').value;
        const prenom = document.getElementById('editPatientPrenom').value;
        const telephone = document.getElementById('editPatientTel').value;
        const email = document.getElementById('editPatientEmail').value;
        const result = await callAPI('gestion.php', 'POST', { action: 'edit_patient', id, nom, prenom, telephone, email });
        if (result.success) {
            showMessage('Patient modifié avec succès', 'success');
            closeEditPatientModal();
            await loadPatients();
        } else {
            showMessage(result.message || 'Erreur', 'error');
        }
    }

    async function deletePatient(id) {
        if (confirm('Supprimer ce patient ?')) {
            const result = await callAPI('gestion.php', 'POST', { action: 'delete_patient', id });
            if (result.success) {
                showMessage('Patient supprimé', 'success');
                await loadPatients();
            } else {
                showMessage(result.message || 'Erreur', 'error');
            }
        }
    }

    document.getElementById('addDoctorModal').addEventListener('click', (e) => { if (e.target === document.getElementById('addDoctorModal')) closeDoctorModal(); });
    document.getElementById('editDoctorModal').addEventListener('click', (e) => { if (e.target === document.getElementById('editDoctorModal')) closeEditDoctorModal(); });
    document.getElementById('editPatientModal').addEventListener('click', (e) => { if (e.target === document.getElementById('editPatientModal')) closeEditPatientModal(); });

    document.addEventListener('DOMContentLoaded', async () => {
        await loadPatients();
        await loadDoctors();
    });
</script>
</body>
</html>