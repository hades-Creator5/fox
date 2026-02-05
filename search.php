<?php
// Maak database met vossen-informatie
try {
    $db = new PDO("sqlite:database.db");
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Maak tabel voor zoekopdrachten
    $db->exec("CREATE TABLE IF NOT EXISTS searches (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        term TEXT NOT NULL,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP
    )");
    
    // Maak tabel voor vossen-informatie
    $db->exec("CREATE TABLE IF NOT EXISTS foxes (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        name TEXT NOT NULL,
        species TEXT NOT NULL,
        habitat TEXT,
        description TEXT,
        image_url TEXT,
        weight TEXT,
        length TEXT
    )");
    
    // Check of er al data is
    $count = $db->query("SELECT COUNT(*) FROM foxes")->fetchColumn();
    
    if ($count == 0) {
        // Voeg vossen toe aan database
        $foxes = [
            [
                'name' => 'Red Fox',
                'species' => 'Vulpes vulpes',
                'habitat' => 'Forests, grasslands, mountains, deserts',
                'description' => 'The red fox is the largest of the true foxes. It has a distinctive rusty red coat, black legs and a white-tipped tail.',
                'image_url' => 'https://randomfox.ca/images/2.jpg',
                'weight' => '4.5-9 kg',
                'length' => '45-90 cm'
            ],
            [
                'name' => 'Arctic Fox',
                'species' => 'Vulpes lagopus',
                'habitat' => 'Arctic tundra, ice floes',
                'description' => 'The arctic fox is well adapted to living in cold environments. It has thick fur that changes color with the seasons.',
                'image_url' => 'https://randomfox.ca/images/5.jpg',
                'weight' => '3-8 kg',
                'length' => '46-68 cm'
            ],
            [
                'name' => 'Fennec Fox',
                'species' => 'Vulpes zerda',
                'habitat' => 'Sahara Desert, North Africa',
                'description' => 'The fennec fox is the smallest fox species. It has distinctive large ears which help dissipate heat.',
                'image_url' => 'https://randomfox.ca/images/7.jpg',
                'weight' => '0.8-1.9 kg',
                'length' => '24-41 cm'
            ],
            [
                'name' => 'Gray Fox',
                'species' => 'Urocyon cinereoargenteus',
                'habitat' => 'Woodlands, North and Central America',
                'description' => 'The gray fox is unique among canids for its ability to climb trees. It has gray and rust-colored fur.',
                'image_url' => 'https://randomfox.ca/images/10.jpg',
                'weight' => '3.6-7 kg',
                'length' => '53-69 cm'
            ],
            [
                'name' => 'Kit Fox',
                'species' => 'Vulpes macrotis',
                'habitat' => 'Deserts of southwestern United States',
                'description' => 'The kit fox is one of the smallest fox species in North America. It has large ears and a slender body.',
                'image_url' => 'https://randomfox.ca/images/12.jpg',
                'weight' => '1.4-3 kg',
                'length' => '38-52 cm'
            ],
            [
                'name' => 'Swift Fox',
                'species' => 'Vulpes velox',
                'habitat' => 'Great Plains of North America',
                'description' => 'The swift fox is known for its incredible speed, reaching up to 60 km/h. It has pale yellow-tan fur.',
                'image_url' => 'https://randomfox.ca/images/15.jpg',
                'weight' => '2-3 kg',
                'length' => '37-53 cm'
            ],
            [
                'name' => 'Corsac Fox',
                'species' => 'Vulpes corsac',
                'habitat' => 'Steppes of Central Asia',
                'description' => 'The corsac fox is adapted to harsh, dry environments. It has a thick, soft coat and black-tipped tail.',
                'image_url' => 'https://randomfox.ca/images/18.jpg',
                'weight' => '1.6-3.2 kg',
                'length' => '45-65 cm'
            ],
            [
                'name' => 'Tibetan Fox',
                'species' => 'Vulpes ferrilata',
                'habitat' => 'Tibetan Plateau',
                'description' => 'The Tibetan fox has a distinctive square face and thick coat. It lives at high altitudes up to 5,300 meters.',
                'image_url' => 'https://randomfox.ca/images/20.jpg',
                'weight' => '3-4 kg',
                'length' => '57-70 cm'
            ],
            [
                'name' => 'Ruppell\'s Fox',
                'species' => 'Vulpes rueppellii',
                'habitat' => 'Deserts of North Africa and Middle East',
                'description' => 'Ruppell\'s fox is well-adapted to desert life with large ears for heat dissipation and the ability to go without water.',
                'image_url' => 'https://randomfox.ca/images/22.jpg',
                'weight' => '1-3.6 kg',
                'length' => '40-52 cm'
            ],
            [
                'name' => 'Blanford\'s Fox',
                'species' => 'Vulpes cana',
                'habitat' => 'Mountains and steppes of Middle East',
                'description' => 'Blanford\'s fox is one of the smallest fox species. It has exceptionally large ears and a long, bushy tail.',
                'image_url' => 'https://randomfox.ca/images/25.jpg',
                'weight' => '0.9-1.5 kg',
                'length' => '40-42 cm'
            ]
        ];
        
        $stmt = $db->prepare("INSERT INTO foxes (name, species, habitat, description, image_url, weight, length) 
                              VALUES (:name, :species, :habitat, :description, :image_url, :weight, :length)");
        
        foreach ($foxes as $fox) {
            $stmt->execute($fox);
        }
        
        echo "✅ Database aangemaakt!<br>";
        echo "✅ " . count($foxes) . " vossen toegevoegd!<br><br>";
        echo "<a href='Index.html'>Ga naar de website →</a>";
    } else {
        echo "✅ Database bestaat al met $count vossen!<br>";
        echo "<a href='Index.html'>Ga naar de website →</a>";
    }
    
} catch (PDOException $e) {
    echo "❌ Fout: " . $e->getMessage();
}
?>