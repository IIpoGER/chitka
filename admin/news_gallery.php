<?php
session_start();
require_once '../config.php';

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

$db = getDB();
$message = '';

// Получаем ID новости
$news_id = (int)($_GET['id'] ?? 0);
if (!$news_id) {
    header('Location: news.php');
    exit;
}

// Получаем информацию о новости
$news = $db->prepare("SELECT * FROM news WHERE id = ?");
$news->execute([$news_id]);
$news_item = $news->fetch();

if (!$news_item) {
    header('Location: news.php');
    exit;
}

// Обработка загрузки изображений в галерею
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['gallery_images'])) {
    $uploaded_count = 0;
    
    // Проверяем текущее количество изображений
    $current_count = $db->query("SELECT COUNT(*) FROM news_gallery WHERE news_id = $news_id")->fetchColumn();
    $max_allowed = 10 - $current_count;
    
    if ($max_allowed <= 0) {
        $message = "Достигнут лимит в 10 изображений для галереи";
    } else {
        foreach ($_FILES['gallery_images']['name'] as $key => $name) {
            if ($uploaded_count >= $max_allowed) break;
            
            if ($_FILES['gallery_images']['error'][$key] === UPLOAD_ERR_OK) {
                $file = [
                    'name' => $_FILES['gallery_images']['name'][$key],
                    'type' => $_FILES['gallery_images']['type'][$key],
                    'tmp_name' => $_FILES['gallery_images']['tmp_name'][$key],
                    'error' => $_FILES['gallery_images']['error'][$key],
                    'size' => $_FILES['gallery_images']['size'][$key]
                ];
                
                $upload_result = uploadImage($file, 'news/gallery/', 1200, 800);
                
                if ($upload_result['success']) {
                    // Получаем максимальный sort_order
                    $max_order = $db->query("SELECT COALESCE(MAX(sort_order), 0) FROM news_gallery WHERE news_id = $news_id")->fetchColumn();
                    
                    $stmt = $db->prepare("INSERT INTO news_gallery (news_id, image_path, caption, sort_order) VALUES (?, ?, ?, ?)");
                    $stmt->execute([$news_id, $upload_result['path'], '', $max_order + 1]);
                    $uploaded_count++;
                }
            }
        }
        
        if ($uploaded_count > 0) {
            $message = "Успешно загружено $uploaded_count изображений";
        } else {
            $message = "Не удалось загрузить изображения";
        }
    }
}

// Обработка обновления подписей и сортировки
if (isset($_POST['update_gallery'])) {
    foreach ($_POST['captions'] as $image_id => $caption) {
        $stmt = $db->prepare("UPDATE news_gallery SET caption = ? WHERE id = ?");
        $stmt->execute([sanitize($caption), $image_id]);
    }
    $message = "Подписи успешно обновлены!";
}

// Удаление изображения
if (isset($_GET['delete_image'])) {
    $image_id = (int)$_GET['delete_image'];
    
    // Получаем путь к файлу
    $image = $db->prepare("SELECT image_path FROM news_gallery WHERE id = ?");
    $image->execute([$image_id]);
    $image_data = $image->fetch();
    
    if ($image_data) {
        // Удаляем файл
        $file_path = UPLOAD_PATH . $image_data['image_path'];
        if (file_exists($file_path)) {
            unlink($file_path);
        }
        
        // Удаляем запись из БД
        $stmt = $db->prepare("DELETE FROM news_gallery WHERE id = ?");
        $stmt->execute([$image_id]);
        
        $message = "Изображение удалено!";
    }
}

// Функция загрузки изображения
function uploadImage($file, $subfolder, $max_width, $max_height) {
    $result = ['success' => false, 'path' => '', 'error' => ''];
    
    $file_type = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($file_type, ALLOWED_IMAGE_TYPES)) {
        $result['error'] = 'Недопустимый формат файла';
        return $result;
    }
    
    if ($file['size'] > MAX_FILE_SIZE) {
        $result['error'] = 'Файл слишком большой';
        return $result;
    }
    
    $filename = uniqid() . '.' . $file_type;
    $upload_path = UPLOAD_PATH . $subfolder . $filename;
    
    if (move_uploaded_file($file['tmp_name'], $upload_path)) {
        $result['success'] = true;
        $result['path'] = $subfolder . $filename;
    } else {
        $result['error'] = 'Ошибка загрузки файла';
    }
    
    return $result;
}

// Получаем изображения галереи
$gallery_images = $db->prepare("SELECT * FROM news_gallery WHERE news_id = ? ORDER BY sort_order");
$gallery_images->execute([$news_id]);
$images = $gallery_images->fetchAll();
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Галерея новости - Админ-панель</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <nav class="navbar navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="dashboard.php">
                <i class="fas fa-cogs me-2"></i>Админ-панель
            </a>
            <div class="navbar-nav ms-auto">
                <a href="../index.php" class="nav-link" target="_blank">
                    <i class="fas fa-external-link-alt me-1"></i>На сайт
                </a>
                <a href="logout.php" class="nav-link">
                    <i class="fas fa-sign-out-alt me-1"></i>Выйти
                </a>
            </div>
        </div>
    </nav>

    <div class="container-fluid py-4">
        <div class="row">
            <div class="col-md-3">
                <div class="list-group">
                    <a href="dashboard.php" class="list-group-item list-group-item-action">
                        <i class="fas fa-tachometer-alt me-2"></i>Дашборд
                    </a>
                    <a href="news.php" class="list-group-item list-group-item-action">
                        <i class="fas fa-newspaper me-2"></i>Управление новостями
                    </a>
                    <a href="categories.php" class="list-group-item list-group-item-action">
                        <i class="fas fa-tags me-2"></i>Категории новостей
                    </a>
                    <a href="partners.php" class="list-group-item list-group-item-action">
                        <i class="fas fa-handshake me-2"></i>Управление партнерами
                    </a>
                </div>
            </div>

            <div class="col-md-9">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h2>Галерея новости</h2>
                        <p class="text-muted mb-0">"<?= htmlspecialchars($news_item['title']) ?>"</p>
                    </div>
                    <a href="news.php" class="btn btn-outline-secondary">
                        <i class="fas fa-arrow-left me-2"></i>Назад к новостям
                    </a>
                </div>
                
                <?php if ($message): ?>
                    <div class="alert alert-info"><?= $message ?></div>
                <?php endif; ?>
                
                <!-- Форма загрузки новых изображений -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">Загрузка новых изображений</h5>
                    </div>
                    <div class="card-body">
                        <form method="POST" enctype="multipart/form-data">
                            <div class="mb-3">
                                <label class="form-label">Выберите изображения (максимум <?= 10 - count($images) ?> из 10)</label>
                                <input type="file" class="form-control" name="gallery_images[]" multiple accept="image/*">
                                <div class="form-text">Максимальный размер: 5MB. Разрешенные форматы: JPG, PNG, WebP</div>
                            </div>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-upload me-2"></i>Загрузить
                            </button>
                        </form>
                    </div>
                </div>
                
                <!-- Список изображений галереи -->
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Изображения в галерее (<?= count($images) ?>/10)</h5>
                    </div>
                    <div class="card-body">
                        <?php if (empty($images)): ?>
                            <p class="text-muted text-center py-4">В галерее пока нет изображений</p>
                        <?php else: ?>
                            <form method="POST">
                                <input type="hidden" name="update_gallery" value="1">
                                <div class="row">
                                    <?php foreach ($images as $image): ?>
                                    <div class="col-md-4 mb-4">
                                        <div class="card">
                                            <img src="../uploads/<?= $image['image_path'] ?>" class="card-img-top" style="height: 200px; object-fit: cover;">
                                            <div class="card-body">
                                                <div class="mb-3">
                                                    <label class="form-label">Подпись к изображению</label>
                                                    <textarea class="form-control" name="captions[<?= $image['id'] ?>]" rows="2"><?= htmlspecialchars($image['caption']) ?></textarea>
                                                </div>
                                                <div class="d-grid">
                                                    <button type="button" class="btn btn-outline-danger btn-sm" 
                                                            onclick="deleteImage(<?= $image['id'] ?>)">
                                                        <i class="fas fa-trash me-1"></i>Удалить
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <?php endforeach; ?>
                                </div>
                                <div class="mt-3">
                                    <button type="submit" class="btn btn-success">
                                        <i class="fas fa-save me-2"></i>Сохранить подписи
                                    </button>
                                </div>
                            </form>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
    function deleteImage(imageId) {
        if (confirm('Вы уверены, что хотите удалить это изображение?')) {
            window.location.href = 'news_gallery.php?id=<?= $news_id ?>&delete_image=' + imageId;
        }
    }
    </script>
</body>
</html>