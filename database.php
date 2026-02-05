<?php
// Maak de database aan
try {
    $db = new PDO("sqlite:database.db");
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Maak de tabel aan
    $db->exec("CREATE TABLE IF NOT EXISTS searches (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        term TEXT NOT NULL,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP
    )");
    
    echo "✅ Database succesvol aangemaakt!<br>";
    echo "Je kan nu terug naar <a href='Index.html'>Index.html</a>";
    
} catch (PDOException $e) {
    echo "❌ Fout bij aanmaken database: " . $e->getMessage();
}
?>