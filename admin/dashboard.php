<?php
session_start();
require '../config-hizmetler.php';

// Oturum kontrolü
if (!isset($_SESSION['admin'])) {
    header('Location: login.php');
    exit;
}




// Tüm hizmetleri getir
$stmt = $pdo->query("SELECT * FROM services ORDER BY created_at DESC");
$services = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Yönetim Paneli - Hizmetler</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .admin-header {
            background-color: #2c3e50;
            color: white;
            padding: 20px;
            margin-bottom: 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .admin-header h1 {
            margin: 0;
        }

        .logout-btn {
            background-color: #e74c3c;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
        }

        .btn-add-service {
            display: inline-block;
            padding: 10px 20px;
            background-color: #27ae60;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            margin-bottom: 20px;
        }

        .services-table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            border-radius: 10px;
            overflow: hidden;
        }

        .services-table thead {
            background-color: #34495e;
            color: white;
        }

        .services-table th,
        .services-table td {
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }

        .services-table tbody tr:hover {
            background-color: #f0f0f0;
        }

        .action-buttons {
            display: flex;
            gap: 10px;
        }

        .btn-edit,
        .btn-delete {
            padding: 8px 15px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            color: white;
            font-size: 0.9rem;
        }

        .btn-edit {
            background-color: #3498db;
        }

        .btn-delete {
            background-color: #e74c3c;
        }

        .status-badge {
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 600;
        }

        .status-active {
            background-color: #d4edda;
            color: #155724;
        }

        .status-inactive {
            background-color: #f8d7da;
            color: #721c24;
        }
    </style>
</head>
<body>
    <div class="admin-header">
        <h1><i class="fas fa-cogs"></i> Yönetim Paneli</h1>
        <a href="logout.php" class="logout-btn">Çıkış Yap</a>
    </div>

    <div class="container">
        <a href="add-service.php" class="btn-add-service">
            <i class="fas fa-plus"></i> Yeni Hizmet Ekle
        </a>

        <table class="services-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Başlık</th>
                    <th>Kısa Açıklama</th>
                    <th>Resim</th>
                    <th>Durum</th>
                    <th>Oluşturulma Tarihi</th>
                    <th>İşlemler</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($services as $service): ?>
                    <tr>
                        <td><?php echo $service['id']; ?></td>
                        <td><?php echo htmlspecialchars($service['title']); ?></td>
                        <td><?php echo htmlspecialchars(substr($service['short_description'], 0, 50)) . '...'; ?></td>
                        <td>
                            <img src="../images/thumb/<?php echo htmlspecialchars($service['thumbnail_image']); ?>" 
                                 alt="Thumbnail" style="max-width: 50px; height: auto;">
                        </td>
                        <td>
                            <span class="status-badge status-<?php echo $service['status']; ?>">
                                <?php echo $service['status'] == 'active' ? 'Aktif' : 'İnaktif'; ?>
                            </span>
                        </td>
                        <td><?php echo date('d.m.Y H:i', strtotime($service['created_at'])); ?></td>
                        <td>
                            <div class="action-buttons">
                                <a href="edit-service.php?id=<?php echo $service['id']; ?>" class="btn-edit">
                                    <i class="fas fa-edit"></i> Düzenle
                                </a>
                                <a href="delete-service.php?id=<?php echo $service['id']; ?>" 
                                   class="btn-delete" 
                                   onclick="return confirm('Silmek istediğinizden emin misiniz?')">
                                    <i class="fas fa-trash"></i> Sil
                                </a>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</body>
</html>