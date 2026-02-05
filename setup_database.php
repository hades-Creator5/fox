<?php
require_once __DIR__ . '/config.php';

try {
    // Maak database aan
    $db = new PDO(
        'mysql:host=' . getenv('FOX_DB_HOSTNAME'),
        getenv('FOX_DB_USERNAME'),
        getenv('FOX_DB_PASSWORD')
    );
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    $dbName = getenv('FOX_DB_NAME');
    $db->exec("CREATE DATABASE IF NOT EXISTS $dbName CHARACTER SET utf8mb4");
    echo "✅ Database '$dbName' created!<br>";
    
    $db->exec("USE $dbName");
    
    // Maak tabellen
    $db->exec("CREATE TABLE IF NOT EXISTS searches (
        id INT AUTO_INCREMENT PRIMARY KEY,
        term VARCHAR(255) NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");
    
    $db->exec("CREATE TABLE IF NOT EXISTS foxes (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(255) NOT NULL,
        species VARCHAR(255) NOT NULL,
        habitat TEXT,
        description TEXT,
        image_url VARCHAR(500),
        weight VARCHAR(50),
        length VARCHAR(50)
    )");
    
    echo "✅ Tables created!<br>";
    
    // Vul met data
    $count = $db->query("SELECT COUNT(*) FROM foxes")->fetchColumn();
    
    if ($count == 0) {
        $foxes = [
            ['Red Fox', 'Vulpes vulpes', 'Forests, grasslands, mountains', 'The red fox is the largest of the true foxes with distinctive rusty red coat.', 'https://randomfox.ca/images/2.jpg', '4.5-9 kg', '45-90 cm'],
            ['Arctic Fox', 'Vulpes lagopus', 'Arctic tundra', 'Well adapted to cold with thick fur that changes color with seasons.', 'https://randomfox.ca/images/5.jpg', '3-8 kg', '46-68 cm'],
            ['Fennec Fox', 'Vulpes zerda', 'Sahara Desert', 'Smallest fox species with distinctive large ears for heat dissipation.', 'https://randomfox.ca/images/7.jpg', '0.8-1.9 kg', '24-41 cm'],
            ['Gray Fox', 'Urocyon cinereoargenteus', 'Woodlands', 'Unique among foxes for its ability to climb trees.', 'https://randomfox.ca/images/10.jpg', '3.6-7 kg', '53-69 cm'],
            ['Kit Fox', 'Vulpes macrotis', 'Deserts of southwest USA', 'One of the smallest fox species with large ears.', 'https://randomfox.ca/images/12.jpg', '1.4-3 kg', '38-52 cm']
        ];
        
        $stmt = $db->prepare("INSERT INTO foxes (name, species, habitat, description, image_url, weight, length) VALUES (?, ?, ?, ?, ?, ?, ?)");
        foreach ($foxes as $fox) {
            $stmt->execute($fox);
        }
        echo "✅ Added " . count($foxes) . " foxes!<br><br>";
    }
    
    echo "<strong>🎉 Setup complete!</strong><br>";
    echo "<a href='Index.html'>Go to website →</a>";
    
} catch (PDOException $e) {
    echo "❌ Error: " . $e->getMessage();
}
?>