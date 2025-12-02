<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/security.php';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Apache Secure Test Lab</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="container">
        <header class="header">
            <h1>🔐 Apache Secure Test Lab</h1>
            <p class="subtitle">Environnement d'apprentissage sécurisé</p>
        </header>
        
        <nav class="navigation">
            <ul>
                <li><a href="index.php" class="active">🏠 Accueil</a></li>
                <li><a href="info.php">🔎 Infos serveur</a></li>
                <li><a href="upload.php">📤 Upload sécurisé</a></li>
                <li><a href="uploads/" target="_blank">📂 Dossier Upload</a></li>
            </ul>
        </nav>
        
        <main class="main-content">
            <section class="info-cards">
                <div class="card">
                    <h3>📊 Informations serveur</h3>
                    <ul>
                        <li><strong>Date serveur:</strong> <?php echo date("Y-m-d H:i:s"); ?></li>
                        <li><strong>IP serveur:</strong> <?php echo htmlspecialchars($_SERVER['SERVER_ADDR']); ?></li>
                        <li><strong>Version PHP:</strong> <?php echo htmlspecialchars(phpversion()); ?></li>
                        <li><strong>Serveur web:</strong> <?php echo htmlspecialchars($_SERVER['SERVER_SOFTWARE']); ?></li>
                        <li><strong>Utilisateur:</strong> <?php echo htmlspecialchars(get_current_user()); ?></li>
                    </ul>
                </div>
                
                <div class="card">
                    <h3>⚠️ Avertissement de sécurité</h3>
                    <p>Ce lab est conçu pour l'apprentissage de la sécurité web. Ne pas déployer en production.</p>
                    <ul class="warnings">
                        <li>✅ Upload avec validation</li>
                        <li>✅ Protection XSS</li>
                        <li>✅ Logging des activités</li>
                        <li>⚠️ Ne pas utiliser en production</li>
                    </ul>
                </div>
            </section>
        </main>
        
        <footer class="footer">
            <p>Lab Apache Sécurisé - Pour usage éducatif uniquement</p>
            <p>Requêtes traitées: <?php echo Security::getRequestCount(); ?></p>
        </footer>
    </div>
</body>
</html>