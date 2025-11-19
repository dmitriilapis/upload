<?php
// Проверяем, было ли отправлено поле file_name
if (empty($_POST['file_name'])) {
    header('Location: index.html');
    exit();
}

// Проверяем, был ли передан файл
if (!isset($_FILES['content']) || $_FILES['content']['error'] !== UPLOAD_ERR_OK) {
    header('Location: index.html');
    exit();
}

// Создаем каталог upload, если он не существует
$uploadDir = 'upload/';
if (!file_exists($uploadDir)) {
    mkdir($uploadDir, 0755, true);
}

// Получаем оригинальное расширение файла
$originalName = $_FILES['content']['name'];
$fileExtension = pathinfo($originalName, PATHINFO_EXTENSION);

// Формируем полное имя файла с указанным именем и оригинальным расширением
$fileName = $_POST['file_name'];
if (!empty($fileExtension)) {
    $fileName .= '.' . $fileExtension;
}

$filePath = $uploadDir . $fileName;

// Пытаемся сохранить файл
if (move_uploaded_file($_FILES['content']['tmp_name'], $filePath)) {
    // Получаем размер файла
    $fileSize = filesize($filePath);
    
    // Отображаем информацию о сохраненном файле
    echo "<h1>Файл успешно загружен!</h1>";
    echo "<p><strong>Полный путь к файлу:</strong> " . realpath($filePath) . "</p>";
    echo "<p><strong>Размер файла:</strong> " . $fileSize . " байт</p>";
    echo "<p><strong>Имя файла:</strong> " . $fileName . "</p>";
    
    // Ссылка для возврата к форме
    echo '<p><a href="index.html">Загрузить еще один файл</a></p>';
} else {
    echo "<h1>Ошибка при сохранении файла!</h1>";
    echo '<p><a href="index.html">Вернуться к форме</a></p>';
}