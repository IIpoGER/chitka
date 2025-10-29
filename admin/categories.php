<?php
session_start();
require_once '../config.php';

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

$db = getDB();
$message = '';

// Обработка добавления/редактирования категории
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'] ?? 0;
    $name = sanitize($_POST['name']);
    $slug = sanitize($_POST['slug']);
    
    try {
        if ($id > 0) {
            $stmt = $db->prepare("UPDATE news_categories SET name = ?, slug = ? WHERE id = ?");
            $stmt->execute([$name, $slug, $id]);
            $message = "Категория успешно обновлена!";
        } else {
            $stmt = $db->prepare("INSERT INTO news_categories (name, slug) VALUES (?, ?)");
            $stmt->execute([$name, $slug]);
            $message = "Категория успешно добавлена!";
        }
    } catch (PDOException $e) {
        $message = "Ошибка: " . $e->getMessage();
    }
}

// Удаление категории
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    try {
        // Проверяем, есть ли новости в этой категории
        $news_count = $db->query("SELECT COUNT(*) FROM news WHERE category_id = $id")->fetchColumn();
        
        if ($news_count > 0) {
            $message = "Нельзя удалить категорию, в которой есть новости!";
        } else {
            $stmt = $db->prepare("DELETE FROM news_categories WHERE id = ?");
            $stmt->execute([$id]);
            $message = "Категория успешно удалена!";
        }
    } catch (PDOException $e) {
        $message = "Ошибка при удалении: " . $e->getMessage();
    }
}

// Получение списка категорий
$categories = $db->query("SELECT * FROM news_categories ORDER BY name")->fetchAll();
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Категории новостей - Админ-панель</title>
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
                    <a href="categories.php" class="list-group-item list-group-item-action active">
                        <i class="fas fa-tags me-2"></i>Категории новостей
                    </a>
                    <a href="partners.php" class="list-group-item list-group-item-action">
                        <i class="fas fa-handshake me-2"></i>Управление партнерами
                    </a>
                </div>
            </div>

            <div class="col-md-9">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h2>Категории новостей</h2>
                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#categoryModal">
                        <i class="fas fa-plus me-2"></i>Добавить категорию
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
                                        <th>Название</th>
                                        <th>Slug</th>
                                        <th>Дата создания</th>
                                        <th>Действия</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($categories as $category): ?>
                                    <tr>
                                        <td><?= $category['id'] ?></td>
                                        <td><?= htmlspecialchars($category['name']) ?></td>
                                        <td><?= $category['slug'] ?></td>
                                        <td><?= date('d.m.Y', strtotime($category['created_at'])) ?></td>
                                        <td>
                                            <button class="btn btn-sm btn-outline-primary" 
                                                    onclick="editCategory(<?= htmlspecialchars(json_encode($category)) ?>)">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <button class="btn btn-sm btn-outline-danger" 
                                                    onclick="deleteCategory(<?= $category['id'] ?>, '<?= $category['name'] ?>')">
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

    <!-- Модальное окно добавления/редактирования категории -->
    <div class="modal fade" id="categoryModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <form method="POST">
                    <div class="modal-header">
                        <h5 class="modal-title">Добавить категорию</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" name="id" id="categoryId" value="0">
                        
                        <div class="mb-3">
                            <label for="name" class="form-label">Название категории *</label>
                            <input type="text" class="form-control" id="name" name="name" required>
                        </div>
                        
                        <div class="mb-3">
                            <label for="slug" class="form-label">Slug (URL) *</label>
                            <input type="text" class="form-control" id="slug" name="slug" required>
                            <div class="form-text">Латинские буквы, цифры и дефисы</div>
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

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
    function editCategory(category) {
        document.getElementById('categoryId').value = category.id;
        document.getElementById('name').value = category.name;
        document.getElementById('slug').value = category.slug;
        document.querySelector('.modal-title').textContent = 'Редактировать категорию';
        new bootstrap.Modal(document.getElementById('categoryModal')).show();
    }

    function deleteCategory(id, name) {
        if (confirm(`Вы уверены, что хотите удалить категорию "${name}"?`)) {
            window.location.href = 'categories.php?delete=' + id;
        }
    }

    // Автогенерация slug из названия
    document.getElementById('name').addEventListener('input', function() {
        const slugInput = document.getElementById('slug');
        if (!slugInput.value) {
            const slug = this.value
                .toLowerCase()
                .replace(/[^a-z0-9а-яё\s]/gi, '')
                .replace(/\s+/g, '-')
                .replace(/[^a-z0-9-]/g, '');
            slugInput.value = slug;
        }
    });
    </script>
</body>
</html>