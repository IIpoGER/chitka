<?php
include 'config.php';

$id = (int)($_GET['id'] ?? 0);

if (!$id) {
    header('Location: news.php');
    exit;
}

// Получаем новость
$db = getDB();
$stmt = $db->prepare("
    SELECT n.*, nc.name as category_name 
    FROM news n 
    LEFT JOIN news_categories nc ON n.category_id = nc.id 
    WHERE n.id = ? AND n.is_published = 1 AND n.publish_date <= NOW()
");
$stmt->execute([$id]);
$news = $stmt->fetch();

if (!$news) {
    header('Location: news.php');
    exit;
}

// Получаем галерею новости
$gallery = getNewsGallery($id);
?>

<?php include 'header.php'; ?>

<div class="container py-5">
    <div class="row">
        <div class="col-lg-8 mx-auto">
            
            <!-- Хлебные крошки -->
            <nav aria-label="breadcrumb" class="mb-4">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="index.php">Главная</a></li>
                    <li class="breadcrumb-item"><a href="news.php">Новости</a></li>
                    <li class="breadcrumb-item active"><?= htmlspecialchars($news['title']) ?></li>
                </ol>
            </nav>

            <!-- Заголовок новости -->
            <article>
                <div class="mb-4">
                    <span class="badge bg-primary mb-2"><?= $news['category_name'] ?></span>
                    <h1 class="h2 mb-3"><?= htmlspecialchars($news['title']) ?></h1>
                    <div class="text-muted mb-4">
                        <i class="fas fa-calendar me-1"></i>
                        <?= date('d.m.Y в H:i', strtotime($news['publish_date'])) ?>
                    </div>
                </div>

                <!-- Превью изображение -->
                <?php if ($news['preview_image']): ?>
                <div class="mb-4">
                    <img src="uploads/<?= $news['preview_image'] ?>" 
                         alt="<?= htmlspecialchars($news['title']) ?>" 
                         class="img-fluid rounded shadow-sm">
                </div>
                <?php endif; ?>

                <!-- Краткое описание -->
                <div class="lead mb-4 p-3 bg-light rounded">
                    <?= nl2br(htmlspecialchars($news['short_text'])) ?>
                </div>

                <!-- Полный текст -->
                <div class="news-content mb-5">
                    <?= $news['full_text'] ?>
                </div>

                <!-- Галерея -->
                <?php if (!empty($gallery)): ?>
                <div class="mb-5">
                    <h3 class="h4 mb-4">Галерея</h3>
                    <div class="row g-3">
                        <?php foreach ($gallery as $image): ?>
                        <div class="col-md-6">
                            <div class="card">
                                <img src="uploads/<?= $image['image_path'] ?>" 
                                     class="card-img-top" 
                                     alt="<?= htmlspecialchars($image['caption']) ?>" 
                                     style="height: 250px; object-fit: cover;">
                                <?php if ($image['caption']): ?>
                                <div class="card-body">
                                    <p class="card-text text-muted small"><?= htmlspecialchars($image['caption']) ?></p>
                                </div>
                                <?php endif; ?>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php endif; ?>

                <!-- Навигация -->
                <div class="d-flex justify-content-between mt-5 pt-4 border-top">
                    <a href="news.php" class="btn btn-outline-primary">
                        <i class="fas fa-arrow-left me-2"></i>Все новости
                    </a>
                    <a href="index.php" class="btn btn-outline-secondary">
                        <i class="fas fa-home me-2"></i>На главную
                    </a>
                </div>
            </article>

        </div>
    </div>
</div>

<?php include 'footer.php'; ?>