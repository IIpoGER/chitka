<?php include 'config.php'; ?>
<?php include 'header.php'; ?>

<div class="container py-5">
    <div class="row">
        <div class="col-lg-10 mx-auto">
            
            <!-- Блок 1 - Основные документы -->
            <section class="mb-5 fade-in">
                <h1 class="text-center mb-4">Основные документы</h1>
                <div class="card shadow-sm">
                    <div class="card-body">
                        <div class="list-group">
                            <a href="#" class="list-group-item list-group-item-action">
                                <i class="fas fa-file-pdf text-danger me-2"></i>
                                ПРИКАЗ О ПРИСВОЕНИИ СТАТУСА РИП ОРГАНИЗАЦИИ, ОСУЩЕСТВЛЯЮЩЕЙ ОБРАЗОВАТЕЛЬНУЮ ДЕЯТЕЛЬНОСТЬ
                            </a>
                            <a href="#" class="list-group-item list-group-item-action">
                                <i class="fas fa-file-pdf text-danger me-2"></i>
                                ПРИКАЗ О НАЧАЛЕ РЕАЛИЗАЦИИ ПРОЕКТА «ПЕДАГОГИЧЕСКИЙ КОЛЛЕДЖ – ТЕРРИТОРИЯ ЧТЕНИЯ»
                            </a>
                            <a href="#" class="list-group-item list-group-item-action">
                                <i class="fas fa-file-pdf text-danger me-2"></i>
                                ПРОТОКОЛ ПЕДАГОГИЧЕСКОГО СОВЕТА ОТ 27 МАРТА 2025 г.
                            </a>
                            <a href="#" class="list-group-item list-group-item-action">
                                <i class="fas fa-file-pdf text-danger me-2"></i>
                                ЛИСТ ВНЕСЕНИЯ ИЗМЕНЕНИЙ В ОПОП ПО СПЕЦИАЛЬНОСТИ 44.02.01 ДОШКОЛЬНОЕ ОБРАЗОВАНИЕ
                            </a>
                            <a href="#" class="list-group-item list-group-item-action">
                                <i class="fas fa-file-pdf text-danger me-2"></i>
                                ЛИСТ ВНЕСЕНИЯ ИЗМЕНЕНИЙ В ОПОП ПО СПЕЦИАЛЬНОСТИ 44.02.02 ПРЕПОДАВАНИЕ В НАЧАЛЬНЫХ КЛАССАХ
                            </a>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Блок 2 - Соглашения о сотрудничестве (аккордеон) -->
            <section class="mb-5 fade-in">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <h2 class="card-title h3 mb-4">СОГЛАШЕНИЯ О СОТРУДНИЧЕСТВЕ С СОЦИАЛЬНЫМИ ПАРТНЕРАМИ</h2>
                        
                        <div class="accordion" id="partnersAccordion">
                            <!-- Партнер 1 -->
                            <div class="accordion-item">
                                <h3 class="accordion-header">
                                    <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#partner1">
                                        <i class="fas fa-file-pdf text-danger me-2"></i>
                                        1. Муниципальное бюджетное учреждение культуры «Централизованная библиотечная система г. Канска»
                                    </button>
                                </h3>
                                <div id="partner1" class="accordion-collapse collapse show" data-bs-parent="#partnersAccordion">
                                    <div class="accordion-body">
                                        <!-- Дополнительный контент если нужен -->
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Партнер 2 -->
                            <div class="accordion-item">
                                <h3 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#partner2">
                                        <i class="fas fa-file-pdf text-danger me-2"></i>
                                        2. МБУ Многопрофильный Молодежный центр города Канска
                                    </button>
                                </h3>
                                <div id="partner2" class="accordion-collapse collapse" data-bs-parent="#partnersAccordion">
                                    <div class="accordion-body">
                                        <!-- Дополнительный контент если нужен -->
                                    </div>
                                </div>
                            </div>

                            <!-- Партнер 6 - Школы -->
                            <div class="accordion-item">
                                <h3 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#schools">
                                        <i class="fas fa-file-pdf text-danger me-2"></i>
                                        6. Общеобразовательные школы
                                    </button>
                                </h3>
                                <div id="schools" class="accordion-collapse collapse" data-bs-parent="#partnersAccordion">
                                    <div class="accordion-body">
                                        <div class="list-group">
                                            <a href="#" class="list-group-item list-group-item-action border-0">
                                                <i class="fas fa-file-pdf text-danger me-2"></i>
                                                МАОУ Гимназия №1 г. Канска
                                            </a>
                                            <a href="#" class="list-group-item list-group-item-action border-0">
                                                <i class="fas fa-file-pdf text-danger me-2"></i>
                                                МАОУ Гимназия №4 г. Канска
                                            </a>
                                            <!-- Добавить остальные школы -->
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Партнер 7 - Детские сады -->
                            <div class="accordion-item">
                                <h3 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#kindergartens">
                                        <i class="fas fa-file-pdf text-danger me-2"></i>
                                        7. Дошкольные образовательные организации
                                    </button>
                                </h3>
                                <div id="kindergartens" class="accordion-collapse collapse" data-bs-parent="#partnersAccordion">
                                    <div class="accordion-body">
                                        <div class="list-group">
                                            <a href="#" class="list-group-item list-group-item-action border-0">
                                                <i class="fas fa-file-pdf text-danger me-2"></i>
                                                МАДОУ №15 «Сибирячок» г. Канска
                                            </a>
                                            <!-- Добавить остальные детские сады -->
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Блок 3 - Положения -->
            <section class="fade-in">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <h2 class="card-title h3 mb-4">ПОЛОЖЕНИЯ О КОНКУРСАХ, ЧЕМПИОНАТАХ, КОНФЕРЕНЦИЯХ</h2>
                        <div class="list-group">
                            <a href="#" class="list-group-item list-group-item-action">
                                <i class="fas fa-file-pdf text-danger me-2"></i>
                                Программа Краевого читательского чемпионата «PRO- чтение»
                            </a>
                            <a href="#" class="list-group-item list-group-item-action">
                                <i class="fas fa-file-pdf text-danger me-2"></i>
                                Положение об онлайн-чемпионате по чтению вслух «Читательский ринг» среди студентов СПО
                            </a>
                            <!-- Добавить остальные положения -->
                        </div>
                    </div>
                </div>
            </section>

        </div>
    </div>
</div>

<?php include 'footer.php'; ?>