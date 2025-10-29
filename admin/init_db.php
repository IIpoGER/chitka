<?php
require_once '../config.php';

function initializeDatabase() {
    $db = getDB();
    
    try {
        // Создание таблицы категорий новостей
        $db->exec("
            CREATE TABLE IF NOT EXISTS news_categories (
                id INT PRIMARY KEY AUTO_INCREMENT,
                name VARCHAR(100) NOT NULL,
                slug VARCHAR(100) UNIQUE NOT NULL,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
        ");
        
        // Создание таблицы новостей - исправляем DEFAULT для publish_date
        $db->exec("
            CREATE TABLE IF NOT EXISTS news (
            id INT PRIMARY KEY AUTO_INCREMENT,
            title VARCHAR(255) NOT NULL,
            short_text TEXT NOT NULL,
            full_text LONGTEXT NOT NULL,
            preview_image VARCHAR(255),
            category_id INT,
            is_published BOOLEAN DEFAULT TRUE,
            publish_date DATETIME DEFAULT NOW(),
            sort_order INT DEFAULT 0,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            FOREIGN KEY (category_id) REFERENCES news_categories(id) ON DELETE SET NULL
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
        ");
        
        // Создание таблицы галереи новостей
        $db->exec("
            CREATE TABLE IF NOT EXISTS news_gallery (
                id INT PRIMARY KEY AUTO_INCREMENT,
                news_id INT NOT NULL,
                image_path VARCHAR(255) NOT NULL,
                caption TEXT,
                sort_order INT DEFAULT 0,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                FOREIGN KEY (news_id) REFERENCES news(id) ON DELETE CASCADE
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
        ");
        
        // Создание таблицы партнеров
        $db->exec("
            CREATE TABLE IF NOT EXISTS partners (
                id INT PRIMARY KEY AUTO_INCREMENT,
                name VARCHAR(255) NOT NULL,
                logo VARCHAR(255) NOT NULL,
                website VARCHAR(255),
                description TEXT,
                category VARCHAR(100),
                is_featured BOOLEAN DEFAULT FALSE,
                sort_order INT DEFAULT 0,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
        ");
        
        // Добавление базовых категорий
        $categories = [
            ['Мероприятия', 'meropriyatiya'],
            ['Конкурсы', 'konkursy'],
            ['Объявления', 'obyavleniya'],
            ['Партнерские новости', 'partnerskie-novosti'],
            ['Образовательные', 'obrazovatelnye']
        ];
        
        $stmt = $db->prepare("INSERT IGNORE INTO news_categories (name, slug) VALUES (?, ?)");
        foreach ($categories as $category) {
            $stmt->execute($category);
        }
        
        echo "<div class='alert alert-success'>База данных успешно инициализирована!</div>";
        
    } catch (PDOException $e) {
        echo "<div class='alert alert-danger'>Ошибка инициализации БД: " . $e->getMessage() . "</div>";
    }
}

// Добавляем HTML для красивого отображения
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Инициализация БД - Территория чтения</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">
                        <h4 class="mb-0">Инициализация базы данных</h4>
                    </div>
                    <div class="card-body">
                        <?php initializeDatabase(); ?>
                        <div class="mt-3">
                            <a href="../index.php" class="btn btn-primary">На главную</a>
                            <a href="login.php" class="btn btn-success">В админ-панель</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>