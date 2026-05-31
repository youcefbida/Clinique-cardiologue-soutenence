<?php
// dashboard.php
session_start();
require_once 'config/database.php';

// =============================================
// معالجة طلبات API الخاصة بهذه الصفحة
// =============================================

// جلب جميع المواعيد
if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['action']) && $_GET['action'] === 'get_rdvs') {
    $sql = "SELECT 
                r.*,
                p.id as patient_id, p.nom as patient_nom, p.prenom as patient_prenom, p.telephone,
                d.id as docteur_id, d.nom as docteur_nom, d.specialite as docteur_specialite
            FROM rendezvous r
            LEFT JOIN patients p ON r.patient_id = p.id 
            LEFT JOIN docteurs d ON r.docteur_id = d.id 
            ORDER BY r.date_rdv DESC, r.heure_rdv ASC";
    
    $result = $conn->query($sql);
    $rdvs = [];
    if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            $rdvs[] = $row;
        }
    }
    
    // إحصائيات
    $today = date('Y-m-d');
    $total = count($rdvs);
    $today_count = 0;
    $pending_count = 0;
    $confirmed_count = 0;
    $completed_count = 0;
    $cancelled_count = 0;
    
    foreach ($rdvs as $rdv) {
        if ($rdv['date_rdv'] == $today) $today_count++;
        if ($rdv['statut'] == 'en_attente') $pending_count++;
        if ($rdv['statut'] == 'confirmé') $confirmed_count++;
        if ($rdv['statut'] == 'terminé') $completed_count++;
        if ($rdv['statut'] == 'annulé') $cancelled_count++;
    }
    
    echo json_encode([
        'success' => true,
        'rdvs' => $rdvs,
        'stats' => [
            'total' => $total,
            'today' => $today_count,
            'pending' => $pending_count,
            'confirmed' => $confirmed_count,
            'completed' => $completed_count,
            'cancelled' => $cancelled_count
        ]
    ]);
    exit;
}

// تحديث حالة موعد
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = json_decode(file_get_contents('php://input'), true);
    
    if (isset($input['action']) && $input['action'] === 'update_status') {
        $id = $input['id'] ?? 0;
        $statut = $input['statut'] ?? '';
        
        $allowed = ['en_attente', 'confirmé', 'terminé', 'annulé'];
        if (!in_array($statut, $allowed)) {
            echo json_encode(['success' => false, 'message' => 'Statut invalide']);
            exit;
        }
        
        $stmt = $conn->prepare("UPDATE rendezvous SET statut = ? WHERE id = ?");
        $stmt->bind_param("si", $statut, $id);
        
        if ($stmt->execute()) {
            echo json_encode(['success' => true, 'message' => 'Statut mis à jour']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Erreur: ' . $stmt->error]);
        }
        $stmt->close();
        exit;
    }
    
    // حذف موعد
    if (isset($input['action']) && $input['action'] === 'delete_rdv') {
        $id = $input['id'] ?? 0;
        
        $stmt = $conn->prepare("DELETE FROM rendezvous WHERE id = ?");
        $stmt->bind_param("i", $id);
        
        if ($stmt->execute()) {
            echo json_encode(['success' => true, 'message' => 'Rendez-vous supprimé']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Erreur: ' . $stmt->error]);
        }
        $stmt->close();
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
    <title>Tableau de bord - Gestion des Rendez-vous | Clinique Cardiologue+</title>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500;600;700&family=Playfair+Display:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root {
            --primary-blue: #3498db;
            --primary-dark: #2980b9;
            --primary-deep: #1a6ea8;
            --secondary-blue: #5dade2;
            --navy-dark: #0d2b3e;
            --cream: #ffffff;
            --cyan: #00D4CC;
            --green: #27ae60;
            --orange: #f39c12;
            --red: #e74c3c;
            --theme-font-p_font-family: "DM Sans", sans-serif;
            --theme-font-h1_font-family: "Playfair Display", serif;
            --theme-var-page_width: 1400px;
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
            background: radial-gradient(ellipse 80% 60% at 20% 20%, rgba(52,152,219,0.12) 0%, transparent 60%),
                        radial-gradient(ellipse 60% 80% at 80% 80%, rgba(41,128,185,0.1) 0%, transparent 60%);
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
            max-width: var(--theme-var-page_width);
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
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(5, 1fr);
            gap: 1.5rem;
            margin-bottom: 2rem;
        }
        .stat-card {
            background: rgba(255,255,255,0.05);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(52,152,219,0.15);
            border-radius: 20px;
            padding: 1.2rem;
            text-align: center;
        }
        .stat-card:hover {
            transform: translateY(-3px);
            border-color: rgba(52,152,219,0.4);
        }
        .stat-number {
            font-family: var(--theme-font-h1_font-family);
            font-size: 2rem;
            font-weight: 700;
            background: linear-gradient(135deg, var(--primary-blue), var(--cyan));
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            display: block;
        }
        .stat-label {
            font-size: 0.75rem;
            color: rgba(255,255,255,0.6);
        }
        .dashboard-card {
            background: rgba(255,255,255,0.05);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(52,152,219,0.2);
            border-radius: 24px;
            padding: 1.8rem;
            margin-bottom: 2rem;
        }
        .section-title {
            font-family: var(--theme-font-h1_font-family);
            font-size: 1.4rem;
            margin-bottom: 1.5rem;
            padding-bottom: 0.5rem;
            border-bottom: 2px solid rgba(52,152,219,0.3);
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .section-title i { color: var(--primary-blue); }
        .filter-bar {
            display: flex;
            gap: 0.8rem;
            margin-bottom: 1.5rem;
            flex-wrap: wrap;
        }
        .filter-btn {
            padding: 0.5rem 1.2rem;
            background: rgba(255,255,255,0.05);
            border: 1px solid rgba(52,152,219,0.2);
            border-radius: 30px;
            color: rgba(255,255,255,0.7);
            cursor: pointer;
            transition: all 0.3s;
        }
        .filter-btn.active,
        .filter-btn:hover {
            background: linear-gradient(135deg, var(--primary-blue), var(--primary-deep));
            color: white;
            border-color: transparent;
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
        .search-box button {
            padding: 0.8rem 1.8rem;
            background: linear-gradient(135deg, var(--primary-blue), var(--primary-deep));
            border: none;
            border-radius: 40px;
            color: white;
            cursor: pointer;
            transition: all 0.3s;
        }
        .search-box button:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 20px rgba(52,152,219,0.4);
        }
        .appointments-table {
            width: 100%;
            border-collapse: collapse;
        }
        .appointments-table th {
            background: rgba(52,152,219,0.15);
            padding: 12px;
            text-align: left;
            font-weight: 600;
        }
        .appointments-table td {
            padding: 12px;
            border-bottom: 1px solid rgba(52,152,219,0.1);
            color: rgba(255,255,255,0.85);
        }
        .appointments-table tr:hover td {
            background: rgba(52,152,219,0.05);
        }
        .status-badge {
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
            display: inline-block;
        }
        .status-confirmed { background: rgba(39,174,96,0.2); color: #27ae60; }
        .status-pending { background: rgba(243,156,18,0.2); color: #f39c12; }
        .status-completed { background: rgba(52,152,219,0.2); color: #3498db; }
        .status-cancelled { background: rgba(231,76,60,0.2); color: #e74c3c; }
        .btn {
            padding: 0.4rem 1rem;
            border-radius: 30px;
            font-weight: 600;
            transition: all 0.3s;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            border: none;
            cursor: pointer;
            font-size: 0.8rem;
        }
        .btn-outline {
            background: transparent;
            border: 1px solid rgba(52,152,219,0.5);
            color: var(--primary-blue);
        }
        .btn-outline:hover {
            background: rgba(52,152,219,0.1);
            transform: translateY(-2px);
        }
        .btn-danger {
            background: linear-gradient(135deg, var(--red), #c0392b);
            color: white;
        }
        .btn-danger:hover {
            transform: translateY(-2px);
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
            align-items: center;
            justify-content: center;
        }
        .modal.active { display: flex; }
        .modal-content {
            background: linear-gradient(135deg, #0d2b3e 0%, #1a4a6e 100%);
            border-radius: 32px;
            padding: 2rem;
            width: 90%;
            max-width: 450px;
            border: 1px solid rgba(52,152,219,0.3);
            animation: modalSlideUp 0.3s ease;
        }
        @keyframes modalSlideUp {
            from { transform: translateY(50px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }
        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
        }
        .modal-header h3 {
            font-family: var(--theme-font-h1_font-family);
        }
        .modal-close {
            background: rgba(255,255,255,0.1);
            border: none;
            width: 36px;
            height: 36px;
            border-radius: 50%;
            cursor: pointer;
            color: white;
            transition: 0.3s;
        }
        .modal-close:hover { background: rgba(231,76,60,0.5); }
        .form-group {
            margin-bottom: 1rem;
        }
        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 500;
            color: rgba(255,255,255,0.85);
        }
        .form-group select {
            width: 100%;
            padding: 0.8rem 1rem;
            background: rgba(255,255,255,0.08);
            border: 1px solid rgba(52,152,219,0.3);
            border-radius: 16px;
            color: var(--cream);
            font-family: var(--theme-font-p_font-family);
        }
        .alert {
            position: fixed;
            top: 100px;
            right: 20px;
            padding: 1rem 1.5rem;
            border-radius: 12px;
            background: rgba(13,43,62,0.95);
            backdrop-filter: blur(10px);
            color: white;
            font-weight: 500;
            z-index: 2000;
            animation: slideIn 0.3s ease;
            border-left: 4px solid;
        }
        .alert.success { border-left-color: var(--green); }
        .alert.error { border-left-color: var(--red); }
        @keyframes slideIn {
            from { transform: translateX(100%); opacity: 0; }
            to { transform: translateX(0); opacity: 1; }
        }
        footer {
            background: rgba(13,43,62,0.95);
            padding: 2rem 0;
            margin-top: 3rem;
            text-align: center;
            border-top: 1px solid rgba(52,152,219,0.15);
        }
        @media (max-width: 768px) {
            .stats-grid { grid-template-columns: repeat(2, 1fr); }
            .nav-links { display: none; }
            .appointments-table { display: block; overflow-x: auto; }
            .filter-bar { gap: 0.5rem; }
            .filter-btn { padding: 0.3rem 0.8rem; font-size: 0.75rem; }
            .search-box { flex-direction: column; }
        }
    </style>
</head>
<body>

<div class="grid-3d"></div>

<nav class="navbar">
    <div class="container">
        <div class="logo"><h1>Clinique<span>Cardio+</span></h1></div>
        <ul class="nav-links">
            <li><a href="index.html">Accueil</a></li>
            <li><a href="gestion.php">Gestion</a></li>
            <li><a href="rendezvous.php">Rendez-vous</a></li>
            <li><a href="dashboard.php" class="active">Tableau de bord</a></li>
            <li><a href="services.html">Services</a></li>
        </ul>
    </div>
</nav>

<section class="page-header">
    <div class="container">
        <h1>Tableau de bord des Rendez-vous</h1>
        <p>Consultez et gérez tous les rendez-vous enregistrés</p>
    </div>
</section>

<div class="container">
    <div class="stats-grid" id="statsGrid">
        <div class="stat-card"><span class="stat-number" id="totalAppointments">0</span><div class="stat-label">Total rendez-vous</div></div>
        <div class="stat-card"><span class="stat-number" id="todayAppointments">0</span><div class="stat-label">Aujourd'hui</div></div>
        <div class="stat-card"><span class="stat-number" id="pendingCount">0</span><div class="stat-label">En attente</div></div>
        <div class="stat-card"><span class="stat-number" id="confirmedCount">0</span><div class="stat-label">Confirmés</div></div>
        <div class="stat-card"><span class="stat-number" id="completedCount">0</span><div class="stat-label">Terminés</div></div>
    </div>

    <div class="dashboard-card">
        <div class="section-title"><i class="fas fa-list"></i> Liste des rendez-vous</div>
        
        <div class="search-box">
            <input type="text" id="searchInput" placeholder="Rechercher par patient, médecin ou téléphone...">
            <button onclick="filterAppointments()"><i class="fas fa-search"></i> Rechercher</button>
        </div>
        
        <div class="filter-bar">
            <button class="filter-btn active" onclick="filterByStatus('all')">Tous</button>
            <button class="filter-btn" onclick="filterByStatus('en_attente')">📋 En attente</button>
            <button class="filter-btn" onclick="filterByStatus('confirmé')">✓ Confirmés</button>
            <button class="filter-btn" onclick="filterByStatus('terminé')">✅ Terminés</button>
            <button class="filter-btn" onclick="filterByStatus('annulé')">❌ Annulés</button>
        </div>
        
        <div style="overflow-x: auto;">
            <table class="appointments-table">
                <thead>
                    <tr><th>Patient</th><th>Téléphone</th><th>Médecin</th><th>Spécialité</th><th>Date</th><th>Heure</th><th>Motif</th><th>Statut</th><th>Actions</th></tr>
                </thead>
                <tbody id="appointmentsList"><tr><td colspan="9" style="text-align:center; padding:2rem;">Chargement...</td></tr></tbody>
            </table>
        </div>
    </div>
</div>

<footer>
    <div class="container">
        <p>© 2025 Clinique Cardiologue+ | <span style="color:var(--primary-blue)">Système de gestion des rendez-vous</span></p>
    </div>
</footer>

<div id="statusModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3><i class="fas fa-edit"></i> Modifier le statut</h3>
            <button class="modal-close" onclick="closeModal()"><i class="fas fa-times"></i></button>
        </div>
        <form id="statusForm">
            <input type="hidden" id="modalRdvId">
            <div class="form-group">
                <label>Nouveau statut</label>
                <select id="modalStatus">
                    <option value="en_attente">En attente</option>
                    <option value="confirmé">Confirmé</option>
                    <option value="terminé">Terminé</option>
                    <option value="annulé">Annulé</option>
                </select>
            </div>
            <button type="submit" class="btn btn-outline" style="width:100%; justify-content:center; margin-top:1rem; padding:0.8rem;">
                <i class="fas fa-save"></i> Mettre à jour
            </button>
        </form>
    </div>
</div>

<script>
    let allAppointments = [];
    let currentFilter = 'all';
    let currentSearch = '';
    let stats = { total: 0, today: 0, pending: 0, confirmed: 0, completed: 0, cancelled: 0 };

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
        msgDiv.className = `alert ${type}`;
        msgDiv.innerHTML = `<i class="fas ${type === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle'}"></i> ${message}`;
        document.body.appendChild(msgDiv);
        setTimeout(() => msgDiv.remove(), 3000);
    }

    async function loadAppointments() {
        const result = await callAPI('dashboard.php?action=get_rdvs');
        if (result.success) {
            allAppointments = result.rdvs;
            stats = result.stats;
            updateStats();
            displayAppointments();
        } else {
            document.getElementById('appointmentsList').innerHTML = '<tr><td colspan="9" style="text-align:center; padding:2rem;">Erreur de chargement</td></tr>';
        }
    }

    function updateStats() {
        document.getElementById('totalAppointments').textContent = stats.total || 0;
        document.getElementById('todayAppointments').textContent = stats.today || 0;
        document.getElementById('pendingCount').textContent = stats.pending || 0;
        document.getElementById('confirmedCount').textContent = stats.confirmed || 0;
        document.getElementById('completedCount').textContent = (stats.completed || 0) + (stats.cancelled || 0);
    }

    function displayAppointments() {
        const tbody = document.getElementById('appointmentsList');
        let filtered = [...allAppointments];
        
        if (currentFilter !== 'all') {
            filtered = filtered.filter(a => a.statut === currentFilter);
        }
        if (currentSearch) {
            filtered = filtered.filter(a => 
                (a.patient_nom && a.patient_nom.toLowerCase().includes(currentSearch)) ||
                (a.patient_prenom && a.patient_prenom.toLowerCase().includes(currentSearch)) ||
                (a.docteur_nom && a.docteur_nom.toLowerCase().includes(currentSearch)) ||
                (a.telephone && a.telephone.includes(currentSearch))
            );
        }
        
        if (filtered.length === 0) {
            tbody.innerHTML = '<tr><td colspan="9" style="text-align:center; padding:2rem;">Aucun rendez-vous trouvé</td></tr>';
            return;
        }
        
        tbody.innerHTML = '';
        filtered.forEach(rdv => {
            let statusClass = 'status-pending';
            let statusText = 'En attente';
            if (rdv.statut === 'confirmé') { statusClass = 'status-confirmed'; statusText = 'Confirmé'; }
            else if (rdv.statut === 'terminé') { statusClass = 'status-completed'; statusText = 'Terminé'; }
            else if (rdv.statut === 'annulé') { statusClass = 'status-cancelled'; statusText = 'Annulé'; }
            
            tbody.innerHTML += `
                <tr>
                    <td><strong>${rdv.patient_prenom || ''} ${rdv.patient_nom || ''}</strong></td>
                    <td>${rdv.telephone || '-'}</td>
                    <td>${rdv.docteur_nom || '-'}</td>
                    <td>${rdv.docteur_specialite || '-'}</td>
                    <td>${rdv.date_rdv || '-'}</td>
                    <td>${rdv.heure_rdv ? rdv.heure_rdv.substring(0,5) : '-'}</td>
                    <td>${rdv.motif || '-'}</td>
                    <td><span class="status-badge ${statusClass}">${statusText}</span></td>
                    <td>
                        <button class="btn btn-outline" onclick="openStatusModal(${rdv.id}, '${rdv.statut}')"><i class="fas fa-edit"></i></button>
                        <button class="btn btn-danger" onclick="deleteAppointment(${rdv.id})"><i class="fas fa-trash"></i></button>
                    </td>
                </tr>
            `;
        });
    }

    function filterByStatus(status) {
        currentFilter = status;
        document.querySelectorAll('.filter-btn').forEach(btn => btn.classList.remove('active'));
        if (event && event.target) event.target.classList.add('active');
        displayAppointments();
    }
    
    function filterAppointments() {
        currentSearch = document.getElementById('searchInput').value.toLowerCase();
        displayAppointments();
    }

    function openStatusModal(id, currentStatus) {
        document.getElementById('modalRdvId').value = id;
        document.getElementById('modalStatus').value = currentStatus;
        document.getElementById('statusModal').classList.add('active');
    }
    
    function closeModal() {
        document.getElementById('statusModal').classList.remove('active');
    }
    
    document.getElementById('statusForm').addEventListener('submit', async function(e) {
        e.preventDefault();
        const id = document.getElementById('modalRdvId').value;
        const status = document.getElementById('modalStatus').value;
        
        const result = await callAPI('dashboard.php', 'POST', { action: 'update_status', id, statut: status });
        if (result.success) {
            showMessage('Statut mis à jour avec succès', 'success');
            closeModal();
            await loadAppointments();
        } else {
            showMessage('Erreur lors de la mise à jour', 'error');
        }
    });
    
    async function deleteAppointment(id) {
        if (confirm('Supprimer ce rendez-vous définitivement ?')) {
            const result = await callAPI('dashboard.php', 'POST', { action: 'delete_rdv', id });
            if (result.success) {
                showMessage('Rendez-vous supprimé avec succès', 'success');
                await loadAppointments();
            } else {
                showMessage('Erreur lors de la suppression', 'error');
            }
        }
    }

    document.getElementById('statusModal').addEventListener('click', (e) => {
        if (e.target === document.getElementById('statusModal')) closeModal();
    });

    document.addEventListener('DOMContentLoaded', () => { loadAppointments(); });
</script>
</body>
</html>