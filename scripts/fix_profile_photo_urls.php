<?php

require __DIR__ . '/../vendor/autoload.php';

use App\Config;
use App\Database;

$pdo = Database::getInstance()->getConnection();
$appUrl = rtrim(Config::get('APP_URL') ?? 'http://localhost/irna_site', '/');
$publicPrefix = $appUrl . '/public';

// Find rows with relative uploads path or without http
$sql = "SELECT id, profile_photo FROM users WHERE profile_photo LIKE '/uploads/%' OR profile_photo NOT LIKE 'http%'";
$stmt = $pdo->query($sql);
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

if (empty($rows)) {
    echo "No profile_photo rows require update.\n";
    exit;
}

echo "Found " . count($rows) . " rows to update.\n";

$updateStmt = $pdo->prepare("UPDATE users SET profile_photo = ? WHERE id = ?");

foreach ($rows as $row) {
    $old = $row['profile_photo'];
    // If already absolute URL, skip
    if (preg_match('#^https?://#', $old)) {
        continue;
    }

    // Build new URL
    // If it already starts with /uploads, just prefix public
    if (strpos($old, '/uploads/') === 0) {
        $new = $publicPrefix . $old;
    } else {
        // Generic fallback: prefix public and ensure leading slash
        $new = $publicPrefix . '/' . ltrim($old, '/');
    }

    $updateStmt->execute([$new, $row['id']]);
    echo "Updated user id {$row['id']}: {$old} -> {$new}\n";
}

echo "Done. Please clear browser cache if images still not appear.\n";
