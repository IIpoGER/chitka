<?php
session_start();
require_once '../config.php';

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

// Получаем статистику
$db = getDB();
$news_count = $db->query("SELECT COUNT(*) FROM news")->fetchColumn();
$partners_count = $db->query("SELECT COUNT(*) FROM partners")->fetchColumn();
$published_news = $db->query("SELECT COUNT(*) FROM news WHERE is_published = 1")->fetchColumn();
$featured_partners = $db->query("SELECT COUNT(*) FROM partners WHERE is_featured = 1")->fetchColumn();
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Админ-панель - Территория чтения</title>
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
            <!-- Боковое меню -->
            <div class="col-md-3">
                <div class="list-group">
                    <a href="dashboard.php" class="list-group-item list-group-item-action active">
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

            <!-- Основной контент -->
            <div class="col-md-9">
                <h2>Дашборд</h2>
                <p>Добро пожаловать в админ-панель сайта "Территория чтения"</p>
                
                <div class="row">
                    <div class="col-md-3">
                        <div class="card text-white bg-primary mb-3">
                            <div class="card-body">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <h4><?= $news_count ?></h4>
                                        <p class="mb-0">Всего новостей</p>
                                    </div>
                                    <i class="fas fa-newspaper fa-2x"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card text-white bg-success mb-3">
                            <div class="card-body">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <h4><?= $published_news ?></h4>
                                        <p class="mb-0">Опубликовано</p>
                                    </div>
                                    <i class="fas fa-eye fa-2x"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card text-white bg-warning mb-3">
                            <div class="card-body">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <h4><?= $partners_count ?></h4>
                                        <p class="mb-0">Партнеров</p>
                                    </div>
                                    <i class="fas fa-handshake fa-2x"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card text-white bg-info mb-3">
                            <div class="card-body">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <h4><?= $featured_partners ?></h4>
                                        <p class="mb-0">На главной</p>
                                    </div>
                                    <i class="fas fa-star fa-2x"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>