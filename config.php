<?php
// Конфигурация сайта и БД
define('SITE_NAME', 'Территория чтения');
define('SITE_URL', 'http://' . $_SERVER['HTTP_HOST']);

// Настройки БД - обновленные данные
define('DB_HOST', '192.168.166.241');
define('DB_NAME', 'chitka');
define('DB_USER', 'root');
define('DB_PASS', 'hardmenow');

// Настройки загрузки файлов
define('MAX_FILE_SIZE', 5 * 1024 * 1024); // 5MB
define('ALLOWED_IMAGE_TYPES', ['jpg', 'jpeg', 'png', 'webp']);
define('UPLOAD_PATH', __DIR__ . '/uploads/');

// Создаем папку uploads если не существует
if (!file_exists(UPLOAD_PATH)) {
    mkdir(UPLOAD_PATH, 0755, true);
    mkdir(UPLOAD_PATH . 'news/previews/', 0755, true);
    mkdir(UPLOAD_PATH . 'news/gallery/', 0755, true);
    mkdir(UPLOAD_PATH . 'partners/logos/', 0755, true);
}

// Подключение к БД
function getDB() {
    static $db = null;
    if ($db === null) {
        try {
            $db = new PDO(
                "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4",
                DB_USER,
                DB_PASS,
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES => false
                ]
            );
        } catch (PDOException $e) {
            die("Ошибка подключения к БД: " . $e->getMessage());
        }
    }
    return $db;
}

// Функции для получения данных
function getPublishedNews($limit = 10) {
    $db = getDB();
    // Для MySQL нельзя использовать подготовленные запросы с LIMIT, поэтому используем прямое значение
    $limit = (int)$limit;
    $stmt = $db->query("
        SELECT n.*, nc.name as category_name 
        FROM news n 
        LEFT JOIN news_categories nc ON n.category_id = nc.id 
        WHERE n.is_published = 1 AND n.publish_date <= NOW()
        ORDER BY n.publish_date DESC 
        LIMIT $limit
    ");
    return $stmt->fetchAll();
}

// Функция для получения новостей с пагинацией
function getNewsWithPagination($page = 1, $per_page = 6) {
    $db = getDB();
    $offset = ($page - 1) * $per_page;
    
    // Получаем общее количество
    $total = $db->query("SELECT COUNT(*) FROM news WHERE is_published = 1 AND publish_date <= NOW()")->fetchColumn();
    
    // Получаем новости для страницы
    $stmt = $db->query("
        SELECT n.*, nc.name as category_name 
        FROM news n 
        LEFT JOIN news_categories nc ON n.category_id = nc.id 
        WHERE n.is_published = 1 AND n.publish_date <= NOW()
        ORDER BY n.publish_date DESC 
        LIMIT $per_page OFFSET $offset
    ");
    
    return [
        'news' => $stmt->fetchAll(),
        'total' => $total,
        'total_pages' => ceil($total / $per_page),
        'current_page' => $page
    ];
}

function getFeaturedPartners($limit = 12) {
    $db = getDB();
    // Для MySQL нельзя использовать подготовленные запросы с LIMIT, поэтому используем прямое значение
    $limit = (int)$limit;
    $stmt = $db->query("
        SELECT * FROM partners 
        WHERE is_featured = 1 
        ORDER BY sort_order, name 
        LIMIT $limit
    ");
    return $stmt->fetchAll();
}

function getNewsGallery($news_id) {
    $db = getDB();
    $stmt = $db->prepare("
        SELECT * FROM news_gallery 
        WHERE news_id = ? 
        ORDER BY sort_order 
        LIMIT 10
    ");
    $stmt->execute([$news_id]);
    return $stmt->fetchAll();
}

// Функция для подключения шаблонов
function renderTemplate($template, $data = []) {
    extract($data);
    include $template;
}

// Функция безопасности
function sanitize($data) {
    if (is_array($data)) {
        return array_map('sanitize', $data);
    }
    return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
}
?>