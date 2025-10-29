<?php
// Скрипт для проверки структуры папок документов
$base_dir = __DIR__ . '/documents/';

$structure = [
    'analytics' => [
        'rezultaty-anketirovaniya-mart-2025.pdf',
        'analiticheskaya-spravka-mart-2025.pdf',
        'rezultaty-anketirovaniya-sentyabr-2025.pdf',
        'analiticheskaya-spravka-sentyabr-2025.pdf',
        'rezultaty-anketirovaniya-sentyabr-2026.pdf',
        'analiticheskaya-spravka-sentyabr-2026.pdf',
        'rezultaty-anketirovaniya-sentyabr-2027.pdf',
        'analiticheskaya-spravka-sentyabr-2027.pdf',
        'promezhutochny-otchet-oktyabr-2025.pdf',
        'promezhutochny-otchet-oktyabr-2026.pdf',
        'promezhutochny-otchet-oktyabr-2027.pdf',
        'itogovye-rezultaty-dekabr-2028.pdf'
    ],
    'main-docs' => [
        'prikaz-o-prisvoenii-statusa-rip.pdf',
        'prikaz-o-nachale-realizacii-proekta.pdf',
        'protokol-pedagogicheskogo-soveta-27-03-2025.pdf',
        'list-izmeneniy-doshkolnoe-obrazovanie.pdf',
        'list-izmeneniy-prepodavanie-nachalnyh-klassov.pdf'
    ],
    'agreements' => [
        'soglashenie-biblioteka-cbs-kansk.pdf',
        'soglashenie-molodezhny-centr-kansk.pdf',
        'soglashenie-teatr-kansk.pdf',
        'soglashenie-gimnaziya-1-kansk.pdf',
        'soglashenie-gimnaziya-4-kansk.pdf',
        'soglashenie-licey-1-kansk.pdf',
        'soglashenie-dou-15-sibiryachok.pdf'
    ],
    'regulations' => [
        'programma-pro-chtenie.pdf',
        'polozhenie-chitatelsky-ring.pdf',
        'polozhenie-novaya-kniga.pdf',
        'polozhenie-svoj-vzglyad.pdf',
        'polozhenie-monospektakli.pdf',
        'polozhenie-obsudim-vmeste.pdf',
        'polozhenie-lidery-chteniya.pdf'
    ]
];

// Создаем структуру папок
foreach ($structure as $folder => $files) {
    $folder_path = $base_dir . $folder;
    if (!file_exists($folder_path)) {
        mkdir($folder_path, 0755, true);
        echo "Создана папка: $folder<br>";
    }
    
    // Создаем пустые файлы-заглушки (можно удалить после загрузки реальных файлов)
    foreach ($files as $file) {
        $file_path = $folder_path . '/' . $file;
        if (!file_exists($file_path)) {
            file_put_contents($file_path, "Это заглушка для файла $file. Замените на реальный PDF документ.");
            echo "Создан файл-заглушка: $folder/$file<br>";
        }
    }
}

echo "<br><strong>Структура документов готова!</strong><br>";
echo "Теперь загрузите реальные PDF файлы вместо заглушек.";
?>