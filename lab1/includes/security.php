<?php
class Security {
    private static $requestCount = 0;
    
    public static function sanitizeInput($input) {
        if (is_array($input)) {
            return array_map('self::sanitizeInput', $input);
        }
        return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
    }
    
    public static function validateFile($file) {
        $errors = [];
        
        // Vérifier si un fichier a été uploadé
        if ($file['error'] !== UPLOAD_ERR_OK) {
            $errors[] = "Erreur lors de l'upload: " . self::getUploadError($file['error']);
            return $errors;
        }
        
        // Vérifier la taille
        if ($file['size'] > MAX_FILE_SIZE) {
            $errors[] = "Fichier trop volumineux (max: " . (MAX_FILE_SIZE / 1024 / 1024) . "MB)";
        }
        
        // Vérifier l'extension
        $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        if (!in_array($extension, ALLOWED_EXTENSIONS)) {
            $errors[] = "Extension non autorisée. Extensions autorisées: " . 
                       implode(', ', ALLOWED_EXTENSIONS);
        }
        
        // Vérifier le type MIME
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mimeType = finfo_file($finfo, $file['tmp_name']);
        finfo_close($finfo);
        
        if (!in_array($mimeType, ALLOWED_MIME_TYPES)) {
            $errors[] = "Type de fichier non autorisé";
        }
        
        // Vérifier le nom du fichier
        if (!preg_match('/^[a-zA-Z0-9\-_\.]+$/', $file['name'])) {
            $errors[] = "Nom de fichier invalide";
        }
        
        return $errors;
    }
    
    private static function getUploadError($errorCode) {
        $errors = [
            UPLOAD_ERR_INI_SIZE => 'Fichier trop volumineux',
            UPLOAD_ERR_FORM_SIZE => 'Fichier trop volumineux',
            UPLOAD_ERR_PARTIAL => 'Upload partiel',
            UPLOAD_ERR_NO_FILE => 'Aucun fichier',
            UPLOAD_ERR_NO_TMP_DIR => 'Dossier temporaire manquant',
            UPLOAD_ERR_CANT_WRITE => 'Erreur d\'écriture',
            UPLOAD_ERR_EXTENSION => 'Extension PHP bloquée',
        ];
        
        return $errors[$errorCode] ?? 'Erreur inconnue';
    }
    
    public static function generateSafeFilename($originalName) {
        $extension = pathinfo($originalName, PATHINFO_EXTENSION);
        $basename = pathinfo($originalName, PATHINFO_FILENAME);
        
        // Nettoyer le nom de base
        $safeBasename = preg_replace('/[^a-zA-Z0-9\-_]/', '', $basename);
        $safeBasename = substr($safeBasename, 0, 50); // Limiter la longueur
        
        // Ajouter un timestamp pour éviter les collisions
        return $safeBasename . '_' . time() . '.' . $extension;
    }
    
    public static function logActivity($message) {
        if (ENABLE_LOGGING && is_writable(dirname(LOG_PATH))) {
            $logEntry = sprintf(
                "[%s] IP: %s | %s\n",
                date('Y-m-d H:i:s'),
                $_SERVER['REMOTE_ADDR'] ?? 'UNKNOWN',
                $message
            );
            file_put_contents(LOG_PATH, $logEntry, FILE_APPEND | LOCK_EX);
        }
    }
    
    public static function incrementRequestCount() {
        self::$requestCount++;
    }
    
    public static function getRequestCount() {
        return self::$requestCount;
    }
}

// Initialiser le compteur
Security::incrementRequestCount();
?>