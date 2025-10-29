<?php
session_start();
require_once '../config.php';

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

$db = getDB();
$message = '';

// Обработка добавления/редактирования партнера
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'] ?? 0;
    $name = sanitize($_POST['name']);
    $website = sanitize($_POST['website']);
    $description = sanitize($_POST['description']);
    $category = sanitize($_POST['category']);
    $is_featured = isset($_POST['is_featured']) ? 1 : 0;
    $sort_order = (int)$_POST['sort_order'];
    
    try {
        if ($id > 0) {
            $stmt = $db->prepare("
                UPDATE partners SET 
                name = ?, website = ?, description = ?, category = ?, 
                is_featured = ?, sort_order = ? 
                WHERE id = ?
            ");
            $stmt->execute([$name, $website, $description, $category, $is_featured, $sort_order, $id]);
            $message = "Партнер успешно обновлен!";
        } else {
            $stmt = $db->prepare("
                INSERT INTO partners (name, website, description, category, is_featured, sort_order) 
                VALUES (?, ?, ?, ?, ?, ?)
            ");
            $stmt->execute([$name, $website, $description, $category, $is_featured, $sort_order]);
            $id = $db->lastInsertId();
            $message = "Партнер успешно добавлен!";
        }
        
        // Обработка загрузки логотипа
        if (isset($_FILES['logo']) && $_FILES['logo']['error'] === UPLOAD_ERR_OK) {
            $upload_result = uploadImage($_FILES['logo'], 'partners/logos/', 300, 300);
            if ($upload_result['success']) {
                $stmt = $db->prepare("UPDATE partners SET logo = ? WHERE id = ?");
                $stmt->execute([$upload_result['path'], $id]);
            } else {
                $message .= " Но была ошибка при загрузке логотипа: " . $upload_result['error'];
            }
        }
        
    } catch (PDOException $e) {
        $message = "Ошибка при сохранении партнера: " . $e->getMessage();
    }
}

// Удаление партнера
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    try {
        // Получаем путь к логотипу
        $partner = $db->prepare("SELECT logo FROM partners WHERE id = ?");
        $partner->execute([$id]);
        $partner_data = $partner->fetch();
        
        if ($partner_data && $partner_data['logo']) {
            $file_path = UPLOAD_PATH . $partner_data['logo'];
            if (file_exists($file_path)) {
                unlink($file_path);
            }
        }
        
        $stmt = $db->prepare("DELETE FROM partners WHERE id = ?");
        $stmt->execute([$id]);
        $message = "Партнер успешно удален!";
        
    } catch (PDOException $e) {
        $message = "Ошибка при удалении: " . $e->getMessage();
    }
}

// Получение списка партнеров
$partners = $db->query("SELECT * FROM partners ORDER BY sort_order, name")->fetchAll();

// Категории партнеров
$partner_categories = ['Библиотеки', 'Образовательные учреждения', 'Театры', 'Молодежные центры', 'Другие'];
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Управление партнерами - Админ-панель</title>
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
                    <a href="partners.php" class="list-group-item list-group-item-action active">
                        <i class="fas fa-handshake me-2"></i>Управление партнерами
                    </a>
                </div>
            </div>

            <div class="col-md-9">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h2>Управление партнерами</h2>
                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#partnerModal">
                        <i class="fas fa-plus me-2"></i>Добавить партнера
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
                                        <th>Логотип</th>
                                        <th>Название</th>
                                        <th>Категория</th>
                                        <th>Сайт</th>
                                        <th>На главной</th>
                                        <th>Порядок</th>
                                        <th>Действия</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($partners as $partner): ?>
                                    <tr>
                                        <td>
                                            <?php if ($partner['logo']): ?>
                                                <img src="../uploads/<?= $partner['logo'] ?>" class="rounded" style="width: 50px; height: 50px; object-fit: cover;">
                                            <?php else: ?>
                                                <div class="bg-light rounded d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                                    <i class="fas fa-image text-muted"></i>
                                                </div>
                                            <?php endif; ?>
                                        </td>
                                        <td><?= htmlspecialchars($partner['name']) ?></td>
                                        <td><?= $partner['category'] ?></td>
                                        <td>
                                            <?php if ($partner['website']): ?>
                                                <a href="<?= $partner['website'] ?>" target="_blank" class="text-decoration-none">
                                                    <i class="fas fa-external-link-alt"></i>
                                                </a>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <span class="badge bg-<?= $partner['is_featured'] ? 'success' : 'secondary' ?>">
                                                <?= $partner['is_featured'] ? 'Да' : 'Нет' ?>
                                            </span>
                                        </td>
                                        <td><?= $partner['sort_order'] ?></td>
                                        <td>
                                            <button class="btn btn-sm btn-outline-primary" 
                                                    onclick="editPartner(<?= htmlspecialchars(json_encode($partner)) ?>)">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <button class="btn btn-sm btn-outline-danger" 
                                                    onclick="deletePartner(<?= $partner['id'] ?>, '<?= $partner['name'] ?>')">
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

    <!-- Модальное окно добавления/редактирования партнера -->
    <div class="modal fade" id="partnerModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <form method="POST" enctype="multipart/form-data">
                    <div class="modal-header">
                        <h5 class="modal-title">Добавить партнера</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" name="id" id="partnerId" value="0">
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="name" class="form-label">Название партнера *</label>
                                    <input type="text" class="form-control" id="name" name="name" required>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="website" class="form-label">Сайт</label>
                                    <input type="url" class="form-control" id="website" name="website" placeholder="https://...">
                                </div>
                                
                                <div class="mb-3">
                                    <label for="category" class="form-label">Категория</label>
                                    <select class="form-select" id="category" name="category">
                                        <option value="">Выберите категорию</option>
                                        <?php foreach ($partner_categories as $cat): ?>
                                            <option value="<?= $cat ?>"><?= $cat ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="logo" class="form-label">Логотип *</label>
                                    <input type="file" class="form-control" id="logo" name="logo" accept="image/*" required>
                                    <div class="form-text">Соотношение 1:1, максимальный размер 5MB</div>
                                    <div class="mt-2" id="logoPreview"></div>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="sort_order" class="form-label">Порядок сортировки</label>
                                    <input type="number" class="form-control" id="sort_order" name="sort_order" value="0" min="0">
                                </div>
                                
                                <div class="form-check form-switch mb-3">
                                    <input class="form-check-input" type="checkbox" id="is_featured" name="is_featured">
                                    <label class="form-check-label" for="is_featured">Показывать на главной</label>
                                </div>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="description" class="form-label">Описание</label>
                            <textarea class="form-control" id="description" name="description" rows="3"></textarea>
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
    function editPartner(partner) {
        document.getElementById('partnerId').value = partner.id;
        document.getElementById('name').value = partner.name;
        document.getElementById('website').value = partner.website || '';
        document.getElementById('category').value = partner.category || '';
        document.getElementById('description').value = partner.description || '';
        document.getElementById('sort_order').value = partner.sort_order;
        document.getElementById('is_featured').checked = partner.is_featured;
        
        // Превью логотипа
        const logoPreview = document.getElementById('logoPreview');
        if (partner.logo) {
            logoPreview.innerHTML = `<img src="../uploads/${partner.logo}" class="img-thumbnail" style="width: 100px; height: 100px; object-fit: cover;">`;
            document.getElementById('logo').required = false;
        } else {
            logoPreview.innerHTML = '';
        }
        
        document.querySelector('.modal-title').textContent = 'Редактировать партнера';
        new bootstrap.Modal(document.getElementById('partnerModal')).show();
    }

    function deletePartner(id, name) {
        if (confirm(`Вы уверены, что хотите удалить партнера "${name}"?`)) {
            window.location.href = 'partners.php?delete=' + id;
        }
    }

    // Просмотр загружаемого логотипа
    document.getElementById('logo').addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('logoPreview').innerHTML = 
                    `<img src="${e.target.result}" class="img-thumbnail" style="width: 100px; height: 100px; object-fit: cover;">`;
            }
            reader.readAsDataURL(file);
        }
    });
    </script>
</body>
</html>