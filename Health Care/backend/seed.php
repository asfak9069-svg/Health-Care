<?php
require_once 'config.php';

try {
    $medicines = [
        ['Paracetamol', 5.50, 100, 'https://images.unsplash.com/photo-1584308666744-24d5c474f2ae?auto=format&fit=crop&w=300&q=80', 'Effective pain relief and fever reducer.'],
        ['Amoxicillin', 12.99, 50, 'https://images.unsplash.com/photo-1626411559858-f7166060934f?auto=format&fit=crop&w=300&q=80', 'Antibiotic used to treat a variety of bacterial infections.'],
        ['Vitamin C', 8.00, 200, 'https://images.unsplash.com/photo-1616671285412-87a38758d447?auto=format&fit=crop&w=300&q=80', 'Essential nutrient for immune support and overall health.'],
        ['Ibuprofen', 6.25, 150, 'https://images.unsplash.com/photo-1550572017-ed200f54bc24?auto=format&fit=crop&w=300&q=80', 'Nonsteroidal anti-inflammatory drug (NSAID) for pain and inflammation.'],
        ['Cough Syrup', 9.50, 40, 'https://images.unsplash.com/photo-1587854692152-cbe660dbbb88?auto=format&fit=crop&w=300&q=80', 'Soothing relief for persistent cough and throat irritation.'],
        ['Aspirin', 4.99, 120, 'https://images.unsplash.com/photo-1585435557343-3b092031a831?auto=format&fit=crop&w=300&q=80', 'Pain reliever and heart health support.']
    ];

    $stmt = $pdo->prepare("INSERT IGNORE INTO medicines (name, price, quantity, image, description) VALUES (?, ?, ?, ?, ?)");
    
    foreach ($medicines as $med) {
        $stmt->execute($med);
    }

    echo "Sample medicines seeded successfully!";
} catch (PDOException $e) {
    echo "Error seeding data: " . $e->getMessage();
}
?>
