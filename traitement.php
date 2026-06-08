<?php
// ============================================================
//  traitement.php  —  Réception & enregistrement du formulaire
// ============================================================

// ── CORS : autoriser les requêtes depuis le front React ──────
header('Access-Control-Allow-Origin: http://localhost:5173');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');
header('Content-Type: application/json; charset=utf-8');

// Répondre au pre-flight OPTIONS
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}

// ── Helpers ─────────────────────────────────────────────────
function respond(bool $success, string $message, int $code = 200): void {
    http_response_code($code);
    echo json_encode(['success' => $success, 'message' => $message]);
    exit;
}

// ── Vérifier la méthode ──────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    respond(false, 'Méthode non autorisée.', 405);
}

// ── Récupérer & nettoyer les données ────────────────────────
$nom     = trim($_POST['nom']     ?? '');
$email   = trim($_POST['email']   ?? '');
$message = trim($_POST['message'] ?? '');

// ── Validation : champs obligatoires ────────────────────────
if ($nom === '' || $email === '' || $message === '') {
    respond(false, 'Tous les champs sont obligatoires.', 422);
}

// ── Validation : format email ────────────────────────────────
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    respond(false, 'Adresse email invalide.', 422);
}

// ── Connexion MySQL ──────────────────────────────────────────
$db_host = 'localhost';
$db_name = 'mon_site';
$db_user = 'root';
$db_pass = '';           // XAMPP : vide par défaut

try {
    $pdo = new PDO(
        "mysql:host={$db_host};dbname={$db_name};charset=utf8mb4",
        $db_user,
        $db_pass,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]
    );

    // ── DEBUG : log connexion DB ─────────────────────────────
    error_log("✅ Connexion DB réussie — host: {$db_host} | db: {$db_name}");

} catch (PDOException $e) {
    error_log("❌ Connexion DB échouée — " . $e->getMessage());
    respond(false, 'Erreur de connexion à la base de données.', 500);
}

// ── Créer la table si elle n'existe pas encore ───────────────
$pdo->exec("
    CREATE TABLE IF NOT EXISTS contacts (
        id         INT          NOT NULL AUTO_INCREMENT,
        nom        VARCHAR(150) NOT NULL,
        email      VARCHAR(255) NOT NULL,
        message    TEXT         NOT NULL,
        date_envoi DATETIME     NOT NULL,
        PRIMARY KEY (id)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
");

// ── Insertion ────────────────────────────────────────────────
try {
    $stmt = $pdo->prepare("
        INSERT INTO contacts (nom, email, message, date_envoi)
        VALUES (:nom, :email, :message, :date_envoi)
    ");

    $stmt->execute([
        ':nom'        => $nom,
        ':email'      => $email,
        ':message'    => $message,
        ':date_envoi' => date('Y-m-d H:i:s'),
    ]);
} catch (PDOException $e) {
    error_log('DB insert error: ' . $e->getMessage());
    respond(false, "Erreur lors de l'enregistrement. Veuillez réessayer.", 500);
}

// ── Succès ───────────────────────────────────────────────────
respond(true, 'Vos informations ont bien été enregistrées.');