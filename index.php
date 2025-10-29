<?php 
include 'config.php';

// Получаем данные из БД
$news = getPublishedNews(10);
$partners = getFeaturedPartners(12);
?>

<?php include 'header.php'; ?>

<!-- Блок 1 - Слайдер с цитатами -->
<section class="hero-slider">
    <div id="mainSlider" class="carousel slide" data-bs-ride="carousel">
        <div class="carousel-indicators">
            <button type="button" data-bs-target="#mainSlider" data-bs-slide-to="0" class="active"></button>
            <button type="button" data-bs-target="#mainSlider" data-bs-slide-to="1"></button>
            <button type="button" data-bs-target="#mainSlider" data-bs-slide-to="2"></button>
            <button type="button" data-bs-target="#mainSlider" data-bs-slide-to="3"></button>
        </div>
        
        <div class="carousel-inner">
            <!-- Слайд 1 -->
            <div class="carousel-item active slide" style="background-image: url('images/main-slide-1.JPG')">
                <div class="container h-100">
                    <div class="row h-100 align-items-center">
                        <div class="col-lg-8 mx-auto text-center slide-content">
                            <blockquote class="blockquote">
                                <p class="fs-2 fst-italic mb-4">"Много есть на свете хороших книг, но эти книги хороши только для тех людей, которые умеют их читать. Умение читать хорошие книги вовсе не равносильно знанию грамоты."</p>
                                <footer class="blockquote-footer text-white fs-5">Д.И. Писарев</footer>
                            </blockquote>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Слайд 2 -->
            <div class="carousel-item slide" style="background-image: url('images/main-slide-2.JPG')">
                <div class="container h-100">
                    <div class="row h-100 align-items-center">
                        <div class="col-lg-8 mx-auto text-center slide-content">
                            <blockquote class="blockquote">
                                <p class="fs-2 fst-italic mb-4">"Читайте! И пусть в вашей жизни не будет ни одного дня, когда бы вы не прочли хоть одной странички из новой книги!"</p>
                                <footer class="blockquote-footer text-white fs-5">К.Г. Паустовский</footer>
                            </blockquote>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Слайд 3 -->
            <div class="carousel-item slide" style="background-image: url('images/main-slide-3.JPG')">
                <div class="container h-100">
                    <div class="row h-100 align-items-center">
                        <div class="col-lg-8 mx-auto text-center slide-content">
                            <blockquote class="blockquote">
                                <p class="fs-2 fst-italic mb-4">"Культура чтения — культура читателя, которая включает культуру выбора книги для чтения, культуру чтения и освоения всего прочитанного, культуру общения по поводу чтения. Развитие читательской культуры является основным способом достижения главной цели образования – формирование ключевых общечеловеческих ценностей"</p>
                                <footer class="blockquote-footer text-white fs-5">Н.М. Пономарева</footer>
                            </blockquote>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Слайд 4 -->
            <div class="carousel-item slide" style="background-image: url('images/main-slide-4.JPG')">
                <div class="container h-100">
                    <div class="row h-100 align-items-center">
                        <div class="col-lg-8 mx-auto text-center slide-content">
                            <blockquote class="blockquote">
                                <p class="fs-2 fst-italic mb-4">"Читательская среда — это условия жизни человека, от которых зависит, в частности, насколько он осведомлен о многообразии книжной и журнальной продукции, о разнообразии читательских практик и стратегий"</p>
                                <footer class="blockquote-footer text-white fs-5">Е.А. Асонова, Е.С. Романичева, О.В. Сенеко, К.С. Киктева</footer>
                            </blockquote>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <button class="carousel-control-prev" type="button" data-bs-target="#mainSlider" data-bs-slide="prev">
            <span class="carousel-control-prev-icon"></span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#mainSlider" data-bs-slide="next">
            <span class="carousel-control-next-icon"></span>
        </button>
    </div>
</section>

<!-- Блок 2 - О проекте -->
<section class="py-5 fade-in">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10 text-center">
                <h2 class="mb-4">Коротко о проекте</h2>
                <p class="fs-5">
                    Проект «Педагогический колледж – территория чтения» направлен на создание интерактивной читательской среды, способствующей развитию интереса студентов колледжа к чтению книг и формированию осознанного отношения к литературе как средству саморазвития и воспитания профессиональных качеств педагога.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- Блок 3 - Статистика -->
<section class="py-5 bg-light">
    <div class="container">
        <h2 class="text-center mb-5">Статистика</h2>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="card border-0 shadow-sm text-center h-100 slide-up">
                    <div class="card-body py-5">
                        <div class="stat-number text-primary mb-3" style="font-size: 3rem; font-weight: bold;">2025-2028</div>
                        <h5 class="card-title">Срок реализации проекта</h5>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card border-0 shadow-sm text-center h-100 slide-up">
                    <div class="card-body py-5">
                        <div class="stat-number text-primary mb-3" style="font-size: 3rem; font-weight: bold;">22</div>
                        <h5 class="card-title">Социальных партнера</h5>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card border-0 shadow-sm text-center h-100 slide-up">
                    <div class="card-body py-5">
                        <div class="stat-number text-primary mb-3" style="font-size: 3rem; font-weight: bold;">100+</div>
                        <h5 class="card-title">Количество мероприятий</h5>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Блок 4 - Модель -->
<section class="py-5">
    <div class="container">
        <h2 class="text-center mb-5">Модель интерактивной читательской среды</h2>
        <div class="row g-4">
            <!-- Секция 1 -->
            <div class="col-lg-3 col-md-6">
                <div class="card model-section border-0 shadow-sm h-100" data-bs-toggle="modal" data-bs-target="#modelModal1">
                    <div class="card-body text-center py-4">
                        <i class="fas fa-graduation-cap fa-3x text-primary mb-3"></i>
                        <h5 class="card-title">Учебная деятельность</h5>
                    </div>
                </div>
            </div>
            
            <!-- Секция 2 -->
            <div class="col-lg-3 col-md-6">
                <div class="card model-section border-0 shadow-sm h-100" data-bs-toggle="modal" data-bs-target="#modelModal2">
                    <div class="card-body text-center py-4">
                        <i class="fas fa-users fa-3x text-success mb-3"></i>
                        <h5 class="card-title">Внеучебная деятельность</h5>
                    </div>
                </div>
            </div>
            
            <!-- Секция 3 -->
            <div class="col-lg-3 col-md-6">
                <div class="card model-section border-0 shadow-sm h-100" data-bs-toggle="modal" data-bs-target="#modelModal3">
                    <div class="card-body text-center py-4">
                        <i class="fas fa-handshake fa-3x text-warning mb-3"></i>
                        <h5 class="card-title">Взаимодействие с партнерами</h5>
                    </div>
                </div>
            </div>
            
            <!-- Секция 4 -->
            <div class="col-lg-3 col-md-6">
                <div class="card model-section border-0 shadow-sm h-100" data-bs-toggle="modal" data-bs-target="#modelModal4">
                    <div class="card-body text-center py-4">
                        <i class="fas fa-briefcase fa-3x text-info mb-3"></i>
                        <h5 class="card-title">Производственная практика</h5>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Блок 5 - Новости -->
<?php if (!empty($news)): ?>
<section class="py-5 news-slider-section"> <!-- Добавлен класс news-slider-section -->
    <div class="container">
        <h2 class="text-center mb-5">Последние новости</h2>
        
        <div id="newsCarousel" class="carousel slide" data-bs-ride="carousel">
            <div class="carousel-inner">
                    <?php 
                    // Разбиваем новости на группы по 3 для карусели
                    $news_chunks = array_chunk($news, 3);
                    foreach ($news_chunks as $index => $chunk): 
                    ?>
                        <div class="carousel-item <?= $index === 0 ? 'active' : '' ?>">
                            <div class="row g-4">
                                <?php foreach ($chunk as $item): ?>
                                <div class="col-md-4">
                                    <div class="card news-card border-0 shadow-sm h-100">
                                        <?php if ($item['preview_image']): ?>
                                            <img src="uploads/<?= $item['preview_image'] ?>" class="card-img-top" alt="<?= htmlspecialchars($item['title']) ?>" style="height: 200px; object-fit: cover;">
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
                                                <small class="text-muted">
                                                    <i class="fas fa-calendar me-1"></i>
                                                    <?= date('d.m.Y', strtotime($item['publish_date'])) ?>
                                                </small>
                                                <a href="news_detail.php?id=<?= $item['id'] ?>" class="btn btn-outline-primary btn-sm ms-2">
                                                    Читать далее
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
                
                <?php if (count($news_chunks) > 1): ?>
                <button class="carousel-control-prev" type="button" data-bs-target="#newsCarousel" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon bg-dark rounded-circle p-3"></span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#newsCarousel" data-bs-slide="next">
                    <span class="carousel-control-next-icon bg-dark rounded-circle p-3"></span>
                </button>
                <?php endif; ?>
        </div>
        
    </div>
</section>
<?php endif; ?>

<!-- Блок 6 - Партнеры -->
<?php if (!empty($partners)): ?>
<section class="py-5 partners-slider-section"> <!-- Добавлен класс partners-slider-section -->
    <div class="container">
        <h2 class="text-center mb-5">Наши партнеры</h2>
        
        <div id="partnersCarousel" class="carousel slide" data-bs-ride="carousel">
            <div class="carousel-inner">
                    <?php 
                    // Разбиваем партнеров на группы по 4 для карусели
                    $partner_chunks = array_chunk($partners, 4);
                    foreach ($partner_chunks as $index => $chunk): 
                    ?>
                        <div class="carousel-item <?= $index === 0 ? 'active' : '' ?>">
                            <div class="row g-4 justify-content-center align-items-center">
                                <?php foreach ($chunk as $partner): ?>
                                <div class="col-6 col-md-3 text-center">
                                    <div class="partner-card">
                                        <?php if ($partner['logo']): ?>
                                            <img src="uploads/<?= $partner['logo'] ?>" 
                                                 class="img-fluid rounded-circle mb-3" 
                                                 alt="<?= htmlspecialchars($partner['name']) ?>"
                                                 style="width: 150px; height: 150px; object-fit: cover;">
                                        <?php else: ?>
                                            <div class="bg-light rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3" 
                                                 style="width: 150px; height: 150px;">
                                                <i class="fas fa-building fa-2x text-muted"></i>
                                            </div>
                                        <?php endif; ?>
                                        <h6 class="fw-bold"><?= htmlspecialchars($partner['name']) ?></h6>
                                        <?php if ($partner['website']): ?>
                                            <a href="<?= $partner['website'] ?>" target="_blank" class="text-muted small">
                                                <i class="fas fa-external-link-alt me-1"></i>Сайт
                                            </a>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
                
                <?php if (count($partner_chunks) > 1): ?>
                <button class="carousel-control-prev" type="button" data-bs-target="#partnersCarousel" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon bg-dark rounded-circle p-2"></span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#partnersCarousel" data-bs-slide="next">
                    <span class="carousel-control-next-icon bg-dark rounded-circle p-2"></span>
                </button>
                <?php endif; ?>
        </div>
    </div>
</section>
<?php endif; ?>
<!-- Подключаем модальные окна модели -->
<?php include 'model_modals.php'; ?>

<?php include 'footer.php'; ?>