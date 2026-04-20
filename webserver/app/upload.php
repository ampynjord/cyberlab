<?php
// ============================================================
// VULNÉRABILITÉ : Upload sans validation du type réel du fichier
// VULNÉRABILITÉ : Extension autorisée facilement contournable
// VULNÉRABILITÉ : Les fichiers uploadés sont exécutables (PHP activé dans /uploads)
// ============================================================

$message = '';
$messageType = '';
$uploadedFile = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['document'])) {
    $file     = $_FILES['document'];
    $filename = basename($file['name']);
    $tmpPath  = $file['tmp_name'];
    $destDir  = __DIR__ . '/uploads/';

    // "Validation" côté serveur — blacklist des extensions dangereuses CONNUES
    // VULNÉRABLE : la blacklist oublie .phtml, .php5, .shtml, .pht...
    $blockedExtensions = ['php', 'php3', 'php4', 'exe', 'sh', 'bat', 'cmd'];
    $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));

    // Vérification du Content-Type envoyé par le client (facilement falsifiable)
    $allowedMimes = ['application/pdf', 'application/msword', 'text/plain', 'image/jpeg', 'image/png'];
    $clientMime   = $file['type'];

    if (in_array($ext, $blockedExtensions)) {
        $message = "Extension non autorisée : .$ext";
        $messageType = 'danger';
    } elseif ($file['error'] !== UPLOAD_ERR_OK) {
        $message = "Erreur lors de l'upload (code " . $file['error'] . ").";
        $messageType = 'danger';
    } else {
        // VULNÉRABLE : le nom de fichier n'est pas nettoyé — possibilité de path traversal
        $destPath = $destDir . $filename;

        if (move_uploaded_file($tmpPath, $destPath)) {
            $uploadedFile = $filename;
            $message = "Fichier déposé avec succès : <a href='uploads/$filename' target='_blank'>$filename</a>";
            $messageType = 'success';
        } else {
            $message = "Échec du déplacement du fichier.";
            $messageType = 'danger';
        }
    }
}

// Liste des fichiers déjà uploadés
$uploadedFiles = array_diff(scandir(__DIR__ . '/uploads/'), ['.', '..', '.gitkeep']);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>CorpNet - Dépôt de fichiers</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, sans-serif; background: #1a1a2e; color: #eee; }
        .header { background: #16213e; padding: 15px 30px; border-bottom: 2px solid #0f3460; }
        .header h1 { color: #e94560; font-size: 1.5em; }
        .container { max-width: 700px; margin: 40px auto; padding: 0 20px; }
        .card { background: #16213e; border-radius: 8px; padding: 25px; margin: 20px 0; border: 1px solid #0f3460; }
        .card h2 { color: #e94560; margin-bottom: 15px; }
        input[type=file] {
            width: 100%; padding: 10px; margin: 8px 0; background: #0f3460;
            border: 1px solid #444; color: #eee; border-radius: 4px;
        }
        input[type=submit] {
            background: #e94560; color: white; padding: 10px 25px;
            border: none; border-radius: 4px; cursor: pointer; margin-top: 10px;
        }
        .alert-danger  { background: #5c1a1a; color: #ff6b6b; padding: 10px; border-radius: 4px; margin: 10px 0; }
        .alert-success { background: #1a5c2a; color: #6bff8a; padding: 10px; border-radius: 4px; margin: 10px 0; }
        .info { color: #888; font-size: 0.82em; margin-top: 8px; }
        a { color: #e94560; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        td, th { padding: 8px 12px; border-bottom: 1px solid #0f3460; text-align: left; }
        th { color: #e94560; }
    </style>
</head>
<body>
<div class="header"><h1>CorpNet</h1></div>
<div class="container">

    <div class="card">
        <h2>Dépôt de documents</h2>
        <p class="info">Formats acceptés : PDF, DOC, DOCX, TXT, JPG, PNG — Taille max : 5 Mo</p>

        <?php if ($message): ?>
            <div class="alert-<?= $messageType ?>"><?= $message ?></div>
        <?php endif; ?>

        <form method="POST" action="upload.php" enctype="multipart/form-data">
            <br>
            <label>Sélectionner un fichier :</label>
            <input type="file" name="document">
            <input type="submit" value="Déposer le fichier">
        </form>
    </div>

    <div class="card">
        <h2>Fichiers déposés</h2>
        <?php if (empty($uploadedFiles)): ?>
            <p class="info">Aucun fichier déposé pour le moment.</p>
        <?php else: ?>
            <table>
                <tr><th>Fichier</th><th>Lien</th></tr>
                <?php foreach ($uploadedFiles as $f): ?>
                <tr>
                    <td><?= htmlspecialchars($f) ?></td>
                    <td><a href="uploads/<?= urlencode($f) ?>" target="_blank">Ouvrir</a></td>
                </tr>
                <?php endforeach; ?>
            </table>
        <?php endif; ?>
    </div>

    <p class="info"><a href="index.php">← Retour accueil</a></p>
</div>
</body>
</html>
