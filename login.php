<?php
// login.php
session_start();
require_once 'config/database.php';

$error_message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = trim($_POST['password'] ?? '');
    
    if (empty($email) || empty($password)) {
        $error_message = 'Veuillez remplir tous les champs';
    } else {
        $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        $user = $result->fetch_assoc();
        
        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['first_name'] . ' ' . $user['last_name'];
            $_SESSION['user_role'] = $user['role'];
            $_SESSION['user_email'] = $user['email'];
            
            // توجيه المستخدم إلى الصفحة الرئيسية
            $redirect = 'index.html';
            
            echo json_encode(['success' => true, 'redirect' => $redirect, 'role' => $user['role']]);
            exit;
        } else {
            $error_message = 'Email ou mot de passe incorrect';
        }
    }
    
    echo json_encode(['success' => false, 'message' => $error_message]);
    exit;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion - Clinique Cardiologue+</title>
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
            --theme-font-p_font-family: "DM Sans", sans-serif;
            --theme-font-h1_font-family: "Playfair Display", serif;
        }
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: var(--theme-font-p_font-family);
            background: linear-gradient(135deg, #0d2b3e 0%, #1a4a6e 50%, #2c6e8f 100%);
            color: var(--cream);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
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
        .login-container {
            background: rgba(255,255,255,0.05);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(52,152,219,0.2);
            border-radius: 32px;
            padding: 2.5rem;
            width: 100%;
            max-width: 450px;
            position: relative;
            z-index: 5;
            animation: fadeIn 0.5s ease;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .logo {
            text-align: center;
            margin-bottom: 2rem;
        }
        .logo h1 {
            font-family: var(--theme-font-h1_font-family);
            font-size: 1.8rem;
            color: var(--cream);
        }
        .logo span {
            color: var(--primary-blue);
        }
        .login-title {
            text-align: center;
            font-size: 1.5rem;
            margin-bottom: 1.5rem;
            font-weight: 600;
        }
        .form-group {
            margin-bottom: 1.5rem;
        }
        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 500;
            color: rgba(255,255,255,0.85);
            font-size: 0.9rem;
        }
        .form-group label i {
            color: var(--primary-blue);
            margin-right: 0.5rem;
        }
        .form-group input {
            width: 100%;
            padding: 0.9rem 1rem;
            background: rgba(255,255,255,0.08);
            border: 1px solid rgba(52,152,219,0.3);
            border-radius: 16px;
            color: var(--cream);
            font-family: var(--theme-font-p_font-family);
            font-size: 0.95rem;
            transition: all 0.3s;
        }
        .form-group input:focus {
            outline: none;
            border-color: var(--primary-blue);
            background: rgba(52,152,219,0.12);
            box-shadow: 0 0 15px rgba(52,152,219,0.2);
        }
        .form-group input::placeholder {
            color: rgba(255,255,255,0.4);
        }
        .form-group input.error-input {
            border-color: var(--red);
            background: rgba(231,76,60,0.1);
        }
        .validation-error {
            color: var(--red);
            font-size: 0.75rem;
            margin-top: 0.3rem;
            display: none;
        }
        .validation-error.show {
            display: block;
        }
        .btn {
            width: 100%;
            padding: 0.9rem;
            background: linear-gradient(135deg, var(--primary-blue), var(--primary-deep));
            color: white;
            border: none;
            border-radius: 40px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            margin-top: 0.5rem;
        }
        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 20px rgba(52,152,219,0.4);
        }
        .error {
            background: rgba(231,76,60,0.2);
            color: var(--red);
            padding: 0.8rem;
            border-radius: 12px;
            margin-bottom: 1.5rem;
            text-align: center;
            font-size: 0.85rem;
            display: none;
            border: 1px solid rgba(231,76,60,0.3);
        }
        .error.show {
            display: block;
        }
        .links {
            text-align: center;
            margin-top: 1.5rem;
        }
        .links a {
            color: var(--primary-blue);
            text-decoration: none;
            font-size: 0.85rem;
            transition: all 0.3s;
        }
        .links a:hover {
            text-decoration: underline;
            color: var(--cyan);
        }
        .separator {
            margin: 0 0.5rem;
            color: rgba(255,255,255,0.3);
        }
        .back-home {
            text-align: center;
            margin-top: 1.5rem;
        }
        .back-home a {
            color: rgba(255,255,255,0.6);
            text-decoration: none;
            font-size: 0.85rem;
            transition: all 0.3s;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }
        .back-home a:hover {
            color: var(--primary-blue);
        }
    </style>
</head>
<body>

<div class="grid-3d"></div>

<div class="login-container">
    <div class="logo">
        <h1>Clinique<span>Cardio+</span></h1>
    </div>
    
    <div class="login-title">
        <i class="fas fa-heartbeat" style="color: var(--primary-blue); margin-right: 10px;"></i>
        Connexion
    </div>
    
    <div id="errorMessage" class="error"></div>
    
    <form id="loginForm">
        <div class="form-group">
            <label><i class="fas fa-envelope"></i> Email</label>
            <input type="email" id="email" name="email" required placeholder="Entrez votre email">
            <div id="emailError" class="validation-error">Veuillez entrer votre email</div>
        </div>
        <div class="form-group">
            <label><i class="fas fa-lock"></i> Mot de passe</label>
            <input type="password" id="password" name="password" required placeholder="Entrez votre mot de passe">
            <div id="passwordError" class="validation-error">Veuillez entrer votre mot de passe</div>
        </div>
        <button type="submit" class="btn">
            <i class="fas fa-sign-in-alt"></i> Se connecter
        </button>
    </form>
    
    <div class="links">
        <a href="register.html"><i class="fas fa-user-plus"></i> Créer un compte</a>
        <span class="separator">|</span>
        <a href="#"><i class="fas fa-key"></i> Mot de passe oublié?</a>
    </div>
    
    <div class="back-home">
        <a href="index.html"><i class="fas fa-arrow-left"></i> Retour à l'accueil</a>
    </div>
</div>

<script>
    const emailInput = document.getElementById('email');
    const passwordInput = document.getElementById('password');
    const emailError = document.getElementById('emailError');
    const passwordError = document.getElementById('passwordError');
    const loginForm = document.getElementById('loginForm');
    const errorMessageDiv = document.getElementById('errorMessage');

    function validateEmail() {
        const emailValue = emailInput.value.trim();
        if (emailValue === '') {
            emailInput.classList.add('error-input');
            emailError.classList.add('show');
            return false;
        } else {
            emailInput.classList.remove('error-input');
            emailError.classList.remove('show');
            return true;
        }
    }

    function validatePassword() {
        const passwordValue = passwordInput.value.trim();
        if (passwordValue === '') {
            passwordInput.classList.add('error-input');
            passwordError.classList.add('show');
            return false;
        } else {
            passwordInput.classList.remove('error-input');
            passwordError.classList.remove('show');
            return true;
        }
    }

    emailInput.addEventListener('input', function() {
        if (this.value.trim() !== '') {
            this.classList.remove('error-input');
            emailError.classList.remove('show');
        }
    });

    passwordInput.addEventListener('input', function() {
        if (this.value.trim() !== '') {
            this.classList.remove('error-input');
            passwordError.classList.remove('show');
        }
    });

    emailInput.addEventListener('blur', validateEmail);
    passwordInput.addEventListener('blur', validatePassword);

    loginForm.addEventListener('submit', async function(e) {
        e.preventDefault();
        
        const isEmailValid = validateEmail();
        const isPasswordValid = validatePassword();
        
        if (!isEmailValid || !isPasswordValid) {
            errorMessageDiv.textContent = 'Veuillez remplir tous les champs obligatoires';
            errorMessageDiv.classList.add('show');
            setTimeout(() => errorMessageDiv.classList.remove('show'), 3000);
            return;
        }
        
        const formData = new URLSearchParams();
        formData.append('email', emailInput.value.trim());
        formData.append('password', passwordInput.value.trim());
        
        try {
            const response = await fetch('login.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: formData
            });
            
            const result = await response.json();
            
            if (result.success) {
                window.location.href = result.redirect;
            } else {
                errorMessageDiv.textContent = result.message;
                errorMessageDiv.classList.add('show');
                setTimeout(() => errorMessageDiv.classList.remove('show'), 3000);
            }
        } catch(error) {
            errorMessageDiv.textContent = 'Erreur de connexion au serveur';
            errorMessageDiv.classList.add('show');
            setTimeout(() => errorMessageDiv.classList.remove('show'), 3000);
        }
    });
</script>
</body>
</html>