<?php
session_start();
include 'db.php';

$stmt = $pdo->query("SELECT * FROM products");
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Toko Sepatu Online</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</head>
<body>
    <?php include 'navbar.php'; ?>
    
    <div class="container mt-4">
        <div class="row" id="products">
            <?php foreach ($products as $product): 
                $imagePath = $product['image'];
                if (!file_exists($imagePath)) {
                    $imagePath = 'https://via.placeholder.com/250x200?text=' . urlencode($product['name']);
                }
            ?>
                <div class="col-md-4 col-sm-6 mb-4 product" data-category="<?php echo $product['category']; ?>">
                    <div class="card h-100">
                        <img src="<?php echo $imagePath; ?>" class="card-img-top" alt="<?php echo $product['name']; ?>">
                        <div class="card-body">
                            <h5 class="card-title"><?php echo $product['name']; ?></h5>
                            <p class="card-text">Harga: Rp <?php echo number_format($product['price']); ?></p>
                            <a href="product.php?id=<?php echo $product['id']; ?>" class="btn btn-primary">Lihat Detail</a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
    
    <script src="script.js"></script>
</body>
</html>