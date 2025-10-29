<?php
session_start();
require_once '../config.php';

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

$db = getDB();
$message = '';

// Обработка добавления/редактирования новости
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'] ?? 0;
    $title = sanitize($_POST['title']);
    $short_text = sanitize($_POST['short_text']);
    $full_text = $_POST['full_text']; // WYSIWYG контент
    $category_id = (int)$_POST['category_id'];
    $is_published = isset($_POST['is_published']) ? 1 : 0;
    $publish_date = $_POST['publish_date'] ?: date('Y-m-d H:i:s');
    
    try {
        if ($id > 0) {
            // Редактирование существующей новости
            $stmt = $db->prepare("
                UPDATE news SET 
                title = ?, short_text = ?, full_text = ?, category_id = ?, 
                is_published = ?, publish_date = ?, updated_at = NOW() 
                WHERE id = ?
            ");
            $stmt->execute([$title, $short_text, $full_text, $category_id, $is_published, $publish_date, $id]);
            $message = "Новость успешно обновлена!";
        } else {
            // Добавление новой новости
            $stmt = $db->prepare("
                INSERT INTO news (title, short_text, full_text, category_id, is_published, publish_date) 
                VALUES (?, ?, ?, ?, ?, ?)
            ");
            $stmt->execute([$title, $short_text, $full_text, $category_id, $is_published, $publish_date]);
            $id = $db->lastInsertId();
            $message = "Новость успешно добавлена!";
        }
        
        // Обработка загрузки превью
        if (isset($_FILES['preview_image']) && $_FILES['preview_image']['error'] === UPLOAD_ERR_OK) {
            $upload_result = uploadImage($_FILES['preview_image'], 'news/previews/', 800, 400);
            if ($upload_result['success']) {
                $stmt = $db->prepare("UPDATE news SET preview_image = ? WHERE id = ?");
                $stmt->execute([$upload_result['path'], $id]);
            } else {
                $message .= " Но была ошибка при загрузке изображения: " . $upload_result['error'];
            }
        }
        
    } catch (PDOException $e) {
        $message = "Ошибка при сохранении новости: " . $e->getMessage();
    }
}

// Функция загрузки изображения
function uploadImage($file, $subfolder, $max_width, $max_height) {
    $result = ['success' => false, 'path' => '', 'error' => ''];
    
    // Проверка типа файла
    $file_type = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($file_type, ALLOWED_IMAGE_TYPES)) {
        $result['error'] = 'Недопустимый формат файла';
        return $result;
    }
    
    // Проверка размера
    if ($file['size'] > MAX_FILE_SIZE) {
        $result['error'] = 'Файл слишком большой';
        return $result;
    }
    
    // Генерация имени файла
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

// Получение списка новостей
$news = $db->query("
    SELECT n.*, nc.name as category_name 
    FROM news n 
    LEFT JOIN news_categories nc ON n.category_id = nc.id 
    ORDER BY n.publish_date DESC
")->fetchAll();

// Получение категорий
$categories = $db->query("SELECT * FROM news_categories ORDER BY name")->fetchAll();
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Управление новостями - Админ-панель</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- WYSIWYG Editor -->
    <link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.css" rel="stylesheet">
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
                    <a href="news.php" class="list-group-item list-group-item-action active">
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
                    <h2>Управление новостями</h2>
                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#newsModal">
                        <i class="fas fa-plus me-2"></i>Добавить новость
                    </button>
                </div>
                
                <?php if ($message): ?>
                    <div class="alert alert-info"><?= $message ?></div>
                <?php endif; ?>
                
                <div class="card">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Заголовок</th>
                                        <th>Категория</th>
                                        <th>Дата публикации</th>
                                        <th>Статус</th>
                                        <th>Действия</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($news as $item): ?>
                                    <tr>
                                        <td><?= $item['id'] ?></td>
                                        <td><?= htmlspecialchars($item['title']) ?></td>
                                        <td><?= $item['category_name'] ?></td>
                                        <td><?= date('d.m.Y H:i', strtotime($item['publish_date'])) ?></td>
                                        <td>
                                            <span class="badge bg-<?= $item['is_published'] ? 'success' : 'secondary' ?>">
                                                <?= $item['is_published'] ? 'Опубликовано' : 'Черновик' ?>
                                            </span>
                                        </td>
                                        <td>
                                            <button class="btn btn-sm btn-outline-primary" 
                                                    onclick="editNews(<?= htmlspecialchars(json_encode($item)) ?>)">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <a href="news_gallery.php?id=<?= $item['id'] ?>" 
                                               class="btn btn-sm btn-outline-success">
                                                <i class="fas fa-images"></i>
                                            </a>
                                            <button class="btn btn-sm btn-outline-danger" 
                                                    onclick="deleteNews(<?= $item['id'] ?>)">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Модальное окно добавления/редактирования новости -->
    <div class="modal fade" id="newsModal" tabindex="-1">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <form method="POST" enctype="multipart/form-data">
                    <div class="modal-header">
                        <h5 class="modal-title">Добавить новость</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" name="id" id="newsId" value="0">
                        
                        <div class="row">
                            <div class="col-md-8">
                                <div class="mb-3">
                                    <label for="title" class="form-label">Заголовок *</label>
                                    <input type="text" class="form-control" id="title" name="title" required>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="short_text" class="form-label">Краткое описание *</label>
                                    <textarea class="form-control" id="short_text" name="short_text" rows="3" required></textarea>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="full_text" class="form-label">Полный текст *</label>
                                    <textarea class="form-control" id="full_text" name="full_text" rows="10" required></textarea>
                                </div>
                            </div>
                            
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="category_id" class="form-label">Категория</label>
                                    <select class="form-select" id="category_id" name="category_id" required>
                                        <option value="">Выберите категорию</option>
                                        <?php foreach ($categories as $category): ?>
                                            <option value="<?= $category['id'] ?>"><?= $category['name'] ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="publish_date" class="form-label">Дата публикации</label>
                                    <input type="datetime-local" class="form-control" id="publish_date" name="publish_date">
                                </div>
                                
                                <div class="mb-3">
                                    <label for="preview_image" class="form-label">Изображение превью</label>
                                    <input type="file" class="form-control" id="preview_image" name="preview_image" accept="image/*">
                                    <div class="mt-2" id="previewContainer"></div>
                                </div>
                                
                                <div class="form-check form-switch mb-3">
                                    <input class="form-check-input" type="checkbox" id="is_published" name="is_published" checked>
                                    <label class="form-check-label" for="is_published">Опубликовать</label>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Отмена</button>
                        <button type="submit" class="btn btn-primary">Сохранить</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/lang/summernote-ru-RU.min.js"></script>
    
    <script>
    // Инициализация WYSIWYG редактора
    $(document).ready(function() {
        $('#full_text').summernote({
            height: 300,
            lang: 'ru-RU',
            toolbar: [
                ['style', ['bold', 'italic', 'underline', 'clear']],
                ['font', ['strikethrough', 'superscript', 'subscript']],
                ['fontsize', ['fontsize']],
                ['color', ['color']],
                ['para', ['ul', 'ol', 'paragraph']],
                ['height', ['height']],
                ['insert', ['link', 'picture', 'video']],
                ['view', ['fullscreen', 'codeview', 'help']]
            ]
        });
    });

    function editNews(news) {
        document.getElementById('newsId').value = news.id;
        document.getElementById('title').value = news.title;
        document.getElementById('short_text').value = news.short_text;
        document.getElementById('full_text').value = news.full_text;
        $('#full_text').summernote('code', news.full_text);
        document.getElementById('category_id').value = news.category_id;
        document.getElementById('publish_date').value = news.publish_date.replace(' ', 'T');
        document.getElementById('is_published').checked = news.is_published;
        
        // Превью изображения
        const previewContainer = document.getElementById('previewContainer');
        if (news.preview_image) {
            previewContainer.innerHTML = `<img src="../uploads/${news.preview_image}" class="img-thumbnail" style="max-height: 150px;">`;
        } else {
            previewContainer.innerHTML = '';
        }
        
        document.querySelector('.modal-title').textContent = 'Редактировать новость';
        new bootstrap.Modal(document.getElementById('newsModal')).show();
    }

    function deleteNews(id) {
        if (confirm('Вы уверены, что хотите удалить эту новость?')) {
            window.location.href = 'news_delete.php?id=' + id;
        }
    }

    // Просмотр загружаемого изображения
    document.getElementById('preview_image').addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('previewContainer').innerHTML = 
                    `<img src="${e.target.result}" class="img-thumbnail" style="max-height: 150px;">`;
            }
            reader.readAsDataURL(file);
        }
    });
    </script>
</body>
</html>