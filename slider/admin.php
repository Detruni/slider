<?php
$pdo = new PDO("mysql:host=localhost;dbname=slider_db", "root", "");

// Ajouter une image
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_FILES["image"])) {
    $target_dir = __DIR__ . "/uploads/";
    if (!is_dir($target_dir)) {
        mkdir($target_dir, 0777, true);
    }
    $target_file = $target_dir . basename($_FILES["image"]["name"]);
    if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
        $stmt = $pdo->prepare("INSERT INTO images (image_path) VALUES (?)");
        $stmt->execute([$target_file]);
    }
}

// Supprimer une image
if (isset($_GET["delete"])) {
    $stmt = $pdo->prepare("DELETE FROM images WHERE id = ?");
    $stmt->execute([$_GET["delete"]]);
    header("Location: admin.php");
    exit;
}

// Récupérer toutes les images
$images = $pdo->query("SELECT * FROM images")->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <title>Admin Slider</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .container {
            max-width: 800px;
            margin: auto;
            padding: 20px;
            text-align: center;
        }

        .image-preview {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 10px;
        }

        .image-box {
            position: relative;
        }

        .image-box img {
            width: 150px;
            height: 100px;
            object-fit: cover;
            border-radius: 10px;
            box-shadow: 0px 4px 6px rgba(0, 0, 0, 0.2);
        }

        .delete-btn {
            position: absolute;
            top: 5px;
            right: 5px;
            background-color: red;
            color: white;
            border-radius: 50%;
            width: 25px;
            height: 25px;
            text-align: center;
            cursor: pointer;
        }
    </style>
</head>

<body>
    <div class="container">
        <h2 class="mb-4">Gérer le Slider</h2>

        <!-- Formulaire pour ajouter une image -->
        <form method="POST" enctype="multipart/form-data" class="mb-3">
            <input type="file" name="image" class="form-control mb-2">
            <button type="submit" class="btn btn-success">Ajouter une image</button>
        </form>

        <!-- Aperçu des images -->
        <h3>Images :</h3>
        <div class="image-preview">
            <?php foreach ($images as $image): ?>
                <div class="image-box">
                    <img src="<?= $image['image_path']; ?>" class="rounded">
                    <a href="?delete=<?= $image['id']; ?>" class="delete-btn">×</a>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>