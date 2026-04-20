<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>CorpNet - Portail Interne</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, sans-serif; background: #1a1a2e; color: #eee; }
        .header { background: #16213e; padding: 15px 30px; border-bottom: 2px solid #0f3460; }
        .header h1 { color: #e94560; font-size: 1.5em; }
        .header span { color: #888; font-size: 0.9em; }
        .container { max-width: 900px; margin: 40px auto; padding: 0 20px; }
        .card { background: #16213e; border-radius: 8px; padding: 25px; margin: 20px 0; border: 1px solid #0f3460; }
        .card h2 { color: #e94560; margin-bottom: 15px; }
        input[type=text], input[type=password], input[type=file] {
            width: 100%; padding: 10px; margin: 8px 0; background: #0f3460;
            border: 1px solid #444; color: #eee; border-radius: 4px;
        }
        button, input[type=submit] {
            background: #e94560; color: white; padding: 10px 25px;
            border: none; border-radius: 4px; cursor: pointer; margin-top: 10px;
        }
        button:hover { background: #c73652; }
        .alert-danger { background: #5c1a1a; color: #ff6b6b; padding: 10px; border-radius: 4px; margin: 10px 0; }
        .alert-success { background: #1a5c2a; color: #6bff8a; padding: 10px; border-radius: 4px; margin: 10px 0; }
        .info { color: #888; font-size: 0.85em; margin-top: 5px; }
        a { color: #e94560; text-decoration: none; }
        a:hover { text-decoration: underline; }
        .nav { margin: 15px 0; }
        .nav a { margin-right: 20px; }
        .badge { background: #e94560; padding: 2px 8px; border-radius: 10px; font-size: 0.75em; }
    </style>
</head>
<body>
<div class="header">
    <h1>CorpNet <span class="badge">v1.2</span></h1>
    <span>Portail de gestion interne — Usage strictement réservé au personnel</span>
</div>
<div class="container">
    <div class="nav">
        <a href="index.php">Accueil</a>
        <a href="login.php">Connexion</a>
        <a href="upload.php">Dépôt de fichiers</a>
    </div>

    <div class="card">
        <h2>Bienvenue sur le portail CorpNet</h2>
        <p>Ce portail permet aux employés de gérer leurs documents et d'accéder aux ressources internes.</p>
        <br>
        <p>Services disponibles :</p>
        <ul style="margin: 10px 0 0 20px; line-height: 2em;">
            <li><a href="login.php">→ Authentification employé</a></li>
            <li><a href="upload.php">→ Dépôt de rapports (PDF, DOC)</a></li>
        </ul>
        <br>
        <p class="info">Serveur : Apache/2.4 | PHP 7.4 | MySQL 5.7</p>
        <p class="info"><!-- TODO: supprimer les comptes de test avant mise en prod --></p>
    </div>
</div>
</body>
</html>
