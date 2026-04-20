<?php
// ============================================================
// VULNÉRABILITÉ : Injection SQL (pas de prepared statements)
// VULNÉRABILITÉ : Pas de protection CSRF
// ============================================================

$db_host = getenv('DB_HOST') ?: '172.28.0.11';
$db_user = getenv('DB_USER') ?: 'webapp';
$db_pass = getenv('DB_PASS') ?: 'webapp123';
$db_name = getenv('DB_NAME') ?: 'labdb';

$message = '';
$messageType = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    $conn = new mysqli($db_host, $db_user, $db_pass, $db_name);

    if ($conn->connect_error) {
        $message = "Erreur de connexion à la base de données.";
        $messageType = 'danger';
    } else {
        // INJECTION SQL INTENTIONNELLE : la requête est construite avec concaténation
        $query = "SELECT * FROM users WHERE username = '$username' AND password = '$password'";

        // Exposer la requête en commentaire HTML (mauvaise pratique volontaire)
        echo "<!-- DEBUG query: $query -->";

        $result = $conn->query($query);

        if ($result && $result->num_rows > 0) {
            $user = $result->fetch_assoc();
            session_start();
            $_SESSION['user'] = $user['username'];
            $_SESSION['role'] = $user['role'];
            $message = "Connexion réussie ! Bienvenue, " . htmlspecialchars($user['username']) . " (rôle: " . $user['role'] . ")";
            $messageType = 'success';
        } else {
            $message = "Identifiants incorrects.";
            $messageType = 'danger';
        }

        $conn->close();
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>CorpNet - Connexion</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, sans-serif; background: #1a1a2e; color: #eee; }
        .header { background: #16213e; padding: 15px 30px; border-bottom: 2px solid #0f3460; }
        .header h1 { color: #e94560; font-size: 1.5em; }
        .container { max-width: 500px; margin: 80px auto; padding: 0 20px; }
        .card { background: #16213e; border-radius: 8px; padding: 30px; border: 1px solid #0f3460; }
        .card h2 { color: #e94560; margin-bottom: 20px; }
        input[type=text], input[type=password] {
            width: 100%; padding: 10px; margin: 8px 0; background: #0f3460;
            border: 1px solid #444; color: #eee; border-radius: 4px;
        }
        input[type=submit] {
            background: #e94560; color: white; padding: 10px 25px;
            border: none; border-radius: 4px; cursor: pointer; margin-top: 10px; width: 100%;
        }
        .alert-danger { background: #5c1a1a; color: #ff6b6b; padding: 10px; border-radius: 4px; margin: 10px 0; }
        .alert-success { background: #1a5c2a; color: #6bff8a; padding: 10px; border-radius: 4px; margin: 10px 0; }
        .info { color: #888; font-size: 0.8em; margin-top: 15px; }
        a { color: #e94560; }
    </style>
</head>
<body>
<div class="header"><h1>CorpNet</h1></div>
<div class="container">
    <div class="card">
        <h2>Connexion</h2>

        <?php if ($message): ?>
            <div class="alert-<?= $messageType ?>"><?= $message ?></div>
        <?php endif; ?>

        <form method="POST" action="login.php">
            <label>Nom d'utilisateur</label>
            <input type="text" name="username" placeholder="ex: jdupont" required>
            <label>Mot de passe</label>
            <input type="password" name="password" placeholder="••••••••" required>
            <input type="submit" value="Se connecter">
        </form>

        <p class="info">Problème de connexion ? Contactez admin@corpnet.local</p>
        <p class="info"><a href="index.php">← Retour accueil</a></p>
    </div>
</div>
</body>
</html>
