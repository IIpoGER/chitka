<?php
session_start();
require_once '../config.php';

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

$id = (int)($_GET['id'] ?? 0);

if ($id > 0) {
    $db = getDB();
    
    try {
        // Получаем информацию о новости для удаления файлов
        $news = $db->prepare("SELECT preview_image FROM news WHERE id = ?");
        $news->execute([$id]);
        $news_data = $news->fetch();
        
        // Удаляем превью изображение
        if ($news_data && $news_data['preview_image']) {
            $preview_path = UPLOAD_PATH . $news_data['preview_image'];
            if (file_exists($preview_path)) {
                unlink($preview_path);
            }
        }
        
        // Получаем и удаляем изображения галереи
        $gallery = $db->prepare("SELECT image_path FROM news_gallery WHERE news_id = ?");
        $gallery->execute([$id]);
        $gallery_images = $gallery->fetchAll();
        
        foreach ($gallery_images as $image) {
            $image_path = UPLOAD_PATH . $image['image_path'];
            if (file_exists($image_path)) {
                unlink($image_path);
            }
        }
        
        // Удаляем записи из БД (каскадное удаление благодаря FOREIGN KEY)
        $stmt = $db->prepare("DELETE FROM news WHERE id = ?");
        $stmt->execute([$id]);
        
        $_SESSION['message'] = "Новость успешно удалена!";
        
    } catch (PDOException $e) {
        $_SESSION['message'] = "Ошибка при удалении: " . $e->getMessage();
    }
}

header('Location: news.php');
exit;
?>