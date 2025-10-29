<?php
include 'config.php';

// Получаем все опубликованные новости
$news = getPublishedNews(100); // Большой лимит для показа всех новостей
?>

<?php include 'header.php'; ?>

<div class="container py-5">
    <div class="row">
        <div class="col-lg-10 mx-auto">
            
            <h1 class="text-center mb-5">Новости проекта</h1>

            <?php if (empty($news)): ?>
                <div class="text-center py-5">
                    <i class="fas fa-newspaper fa-4x text-muted mb-4"></i>
                    <h3 class="text-muted">Новости скоро появятся</h3>
                    <p class="text-muted">Следите за обновлениями нашего проекта</p>
                    <a href="index.php" class="btn btn-primary mt-3">На главную</a>
                </div>
            <?php else: ?>
                <div class="row g-4">
                    <?php foreach ($news as $item): ?>
                    <div class="col-md-6 col-lg-4">
                        <div class="card news-card border-0 shadow-sm h-100">
                            <?php if ($item['preview_image']): ?>
                                <img src="uploads/<?= $item['preview_image'] ?>" 
                                     class="card-img-top" 
                                     alt="<?= htmlspecialchars($item['title']) ?>" 
                                     style="height: 200px; object-fit: cover;">
                            <?php else: ?>
                                <div class="card-img-top bg-light d-flex align-items-center justify-content-center" style="height: 200px;">
                                    <i class="fas fa-newspaper fa-2x text-muted"></i>
                                </div>
                            <?php endif; ?>
                            <div class="card-body d-flex flex-column">
                                <div class="mb-2">
                                    <span class="badge bg-primary"><?= $item['category_name'] ?></span>
                                </div>
                                <h5 class="card-title"><?= htmlspecialchars($item['title']) ?></h5>
                                <p class="card-text text-muted flex-grow-1"><?= htmlspecialchars($item['short_text']) ?></p>
                                <div class="mt-auto">
                                    <small class="text-muted d-block mb-2">
                                        <i class="fas fa-calendar me-1"></i>
                                        <?= date('d.m.Y', strtotime($item['publish_date'])) ?>
                                    </small>
                                    <a href="news_detail.php?id=<?= $item['id'] ?>" class="btn btn-outline-primary btn-sm w-100">
                                        Читать далее
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

        </div>
    </div>
</div>

<?php include 'footer.php'; ?>