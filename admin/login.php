<?php
require_once '../includes/db.php';
require_once '../includes/fonctions.php';

if (isLoggedIn()) {
    redirect('index.php');
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    
    if (empty($username) || empty($password)) {
        $error = 'Veuillez remplir tous les champs.';
    } else {
        $stmt = $pdo->prepare("SELECT * FROM admin WHERE username = ?");
        $stmt->execute([$username]);
        $admin = $stmt->fetch();
        
        if ($admin && password_verify($password, $admin['password_hash'])) {
            $_SESSION['admin_id'] = $admin['id'];
            $_SESSION['admin_username'] = $admin['username'];
            setFlash('Connexion réussie ! Bienvenue.', 'success');
            redirect('index.php');
        } else {
            $error = 'Identifiant ou mot de passe incorrect.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion - Admin O'CÉANT</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,700;0,900;1,400;1,700&family=Outfit:wght@200;300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        :root {
            --orange: #E8520A;
            --orange2: #FF6B1A;
            --gold: #F5A623;
            --cream: #FDF6EC;
            --dark: #080500;
            --dark2: #120A00;
        }
        
        * { margin: 0; padding: 0; box-sizing: border-box; }
        
        body {
            font-family: 'Outfit', sans-serif;
            background: radial-gradient(ellipse 60% 50% at 50% 50%, rgba(232,82,10,0.15) 0%, transparent 60%), var(--dark);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        
        .login-container {
            background: var(--dark2);
            border-radius: 24px;
            border: 0.5px solid rgba(232,82,10,0.2);
            width: 100%;
            max-width: 420px;
            overflow: hidden;
            box-shadow: 0 25px 60px rgba(0,0,0,0.5);
        }
        
        .login-header {
            padding: 40px 32px 28px;
            text-align: center;
            border-bottom: 0.5px solid rgba(232,82,10,0.1);
        }
        
        .login-header .logo-icon {
            width: 60px;
            height: 60px;
            background: rgba(232,82,10,0.15);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 14px;
            font-size: 1.5rem;
            color: var(--orange);
            border: 1px solid rgba(232,82,10,0.3);
        }
        
        .login-header h1 {
            font-family: 'Playfair Display', serif;
            font-size: 1.5rem;
            color: var(--cream);
            margin-bottom: 4px;
        }
        
        .login-header p {
            color: rgba(253,246,236,0.4);
            font-size: 0.8rem;
            letter-spacing: 1px;
        }
        
        .login-body {
            padding: 32px;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 6px;
            font-weight: 500;
            color: rgba(253,246,236,0.6);
            font-size: 0.78rem;
            letter-spacing: 1px;
        }
        
        .input-icon {
            position: relative;
        }
        
        .input-icon i {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: rgba(253,246,236,0.3);
            font-size: 0.9rem;
        }
        
        .form-control {
            width: 100%;
            padding: 13px 14px 13px 42px;
            background: var(--dark);
            border: 0.5px solid rgba(245,166,35,0.15);
            border-radius: 12px;
            font-size: 0.9rem;
            color: var(--cream);
            transition: all 0.3s;
            font-family: 'Outfit', sans-serif;
        }
        
        .form-control:focus {
            outline: none;
            border-color: var(--orange);
            box-shadow: 0 0 0 3px rgba(232,82,10,0.08);
        }
        
        .form-control::placeholder {
            color: rgba(253,246,236,0.2);
        }
        
        .btn-login {
            width: 100%;
            padding: 14px;
            background: var(--orange);
            color: var(--cream);
            border: none;
            border-radius: 12px;
            font-size: 0.9rem;
            font-weight: 500;
            letter-spacing: 0.5px;
            cursor: pointer;
            transition: all 0.3s;
            font-family: 'Outfit', sans-serif;
        }
        
        .btn-login:hover {
            background: var(--orange2);
            transform: translateY(-1px);
        }
        
        .alert-error {
            background: rgba(239,68,68,0.1);
            color: #FCA5A5;
            padding: 12px 14px;
            border-radius: 10px;
            margin-bottom: 18px;
            font-size: 0.82rem;
            border: 0.5px solid rgba(239,68,68,0.2);
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .login-footer {
            text-align: center;
            padding: 18px;
            border-top: 0.5px solid rgba(232,82,10,0.1);
        }
        
        .login-footer a {
            color: rgba(253,246,236,0.4);
            text-decoration: none;
            font-size: 0.8rem;
            transition: color 0.3s;
        }
        
        .login-footer a:hover {
            color: var(--gold);
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="login-header">
            <div class="logo-icon">
                <i class="fas fa-leaf"></i>
            </div>
            <h1>Administration</h1>
            <p>O'CÉANT - Jovi's Juice</p>
        </div>
        
        <div class="login-body">
            <?php if ($error): ?>
                <div class="alert-error">
                    <i class="fas fa-exclamation-circle"></i>
                    <?= e($error) ?>
                </div>
            <?php endif; ?>
            
            <?= flashMessage(); ?>
            
            <form method="POST">
                <div class="form-group">
                    <label>Nom d'utilisateur</label>
                    <div class="input-icon">
                        <i class="fas fa-user"></i>
                        <input type="text" name="username" class="form-control" placeholder="Votre identifiant" required autofocus>
                    </div>
                </div>
                
                <div class="form-group">
                    <label>Mot de passe</label>
                    <div class="input-icon">
                        <i class="fas fa-lock"></i>
                        <input type="password" name="password" class="form-control" placeholder="Votre mot de passe" required>
                    </div>
                </div>
                
                <button type="submit" class="btn-login">
                    <i class="fas fa-sign-in-alt"></i> Se connecter
                </button>
            </form>
        </div>
        
        <div class="login-footer">
            <a href="../index.php"><i class="fas fa-arrow-left"></i> Retour au site</a>
        </div>
    </div>
</body>
</html>