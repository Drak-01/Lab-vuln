<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/security.php';

$uploadMessage = '';
$uploadError = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['file'])) {
    $file = $_FILES['file'];
    
    // Valider le fichier
    $errors = Security::validateFile($file);
    
    if (empty($errors)) {
        // Générer un nom sécurisé
        $safeFilename = Security::generateSafeFilename($file['name']);
        $targetPath = UPLOAD_PATH . '/' . $safeFilename;
        
        if (move_uploaded_file($file['tmp_name'], $targetPath)) {
            $uploadMessage = "✅ Fichier uploadé avec succès!";
            $uploadLink = 'uploads/' . $safeFilename;
            
            // Log de l'activité
            Security::logActivity("Upload réussi: {$safeFilename} (" . $file['size'] . " bytes)");
        } else {
            $uploadError = "❌ Erreur lors du déplacement du fichier";
            Security::logActivity("Échec upload: erreur déplacement fichier");
        }
    } else {
        $uploadError = "❌ " . implode('<br>', $errors);
        Security::logActivity("Échec upload: " . implode('; ', $errors));
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upload Sécurisé - Apache Lab</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="container">
        <header class="header">
            <h1>📤 Upload Sécurisé</h1>
            <a href="index.php" class="back-link">← Retour à l'accueil</a>
        </header>
        
        <main class="main-content">
            <div class="upload-container">
                <div class="upload-info card">
                    <h3>📋 Règles d'upload</h3>
                    <ul>
                        <li>Taille max: <?php echo (MAX_FILE_SIZE / 1024 / 1024); ?> MB</li>
                        <li>Extensions autorisées: <?php echo implode(', ', ALLOWED_EXTENSIONS); ?></li>
                        <li>Les noms de fichiers sont automatiquement sécurisés</li>
                        <li>Tous les uploads sont loggés</li>
                    </ul>
                </div>
                
                <div class="upload-form card">
                    <h2>Uploader un fichier</h2>
                    
                    <?php if ($uploadMessage): ?>
                        <div class="alert success">
                            <?php echo $uploadMessage; ?>
                            <?php if (isset($uploadLink)): ?>
                                <br>
                                <a href="<?php echo htmlspecialchars($uploadLink); ?>" target="_blank">
                                    Voir le fichier
                                </a>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                    
                    <?php if ($uploadError): ?>
                        <div class="alert error">
                            <?php echo $uploadError; ?>
                        </div>
                    <?php endif; ?>
                    
                    <form method="POST" enctype="multipart/form-data">
                        <div class="form-group">
                            <label for="file">Sélectionner un fichier:</label>
                            <input type="file" name="file" id="file" required 
                                   accept="<?php echo implode(',', array_map(function($ext) {
                                       return '.' . $ext;
                                   }, ALLOWED_EXTENSIONS)); ?>">
                        </div>
                        
                        <div class="form-group">
                            <button type="submit" class="btn-upload">📤 Uploader</button>
                        </div>
                    </form>
                </div>
            </div>
        </main>
    </div>
</body>
</html>
