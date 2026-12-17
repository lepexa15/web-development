<?php
//Генерація послідовного імені файлу зображення
function getNextFileName($path, $extension)
{
    $path = $path ? $path . '/' : '';
    $number = 1;
    do {
        $name = 'furniture_' . $number;
        $file = $path . $name . $extension;
        $number++;
    } while (file_exists($file));
    return $name;
}
//Перевірка та завантаження зображення товару на сервер
function uploadProductImage($fileInputName, &$errorText)
{
    if (!isset($_FILES[$fileInputName])) {
        $errorText = 'Файл не було передано';
        return false;
    }
    $fileTmpName = $_FILES[$fileInputName]['tmp_name'];
    $errorCode = $_FILES[$fileInputName]['error'];
    if ($errorCode !== UPLOAD_ERR_OK || !is_uploaded_file($fileTmpName)) {
        $errorMessages = array(
            UPLOAD_ERR_INI_SIZE   => 'Розмір файлу перевищив значення upload_max_filesize в конфігурації PHP',
            UPLOAD_ERR_FORM_SIZE  => 'Розмір завантажуваного файлу перевищив значення MAX_FILE_SIZE в HTML-формі',
            UPLOAD_ERR_PARTIAL    => 'Завантажуваний файл був одержаний тільки частково',
            UPLOAD_ERR_NO_FILE    => 'Файл не був завантажений',
            UPLOAD_ERR_NO_TMP_DIR => 'Відсутня тимчасова папка',
            UPLOAD_ERR_CANT_WRITE => 'Не вдалося записати файл на диск',
            UPLOAD_ERR_EXTENSION  => 'PHP-розширення зупинило завантаження файлу'
        );
        $unknownMessage = 'При завантаженні файлу виникла невідома помилка';
        $errorText = isset($errorMessages[$errorCode]) ? $errorMessages[$errorCode] : $unknownMessage;
        return false;
    }
    $fi = finfo_open(FILEINFO_MIME_TYPE);
    $mime = (string) finfo_file($fi, $fileTmpName);
    finfo_close($fi);
    if (strpos($mime, 'image') === false) {
        $errorText = 'Можна завантажувати лише зображення';
        return false;
    }
    $image = getimagesize($fileTmpName);
    if ($image === false) {
        $errorText = 'Файл не є коректним зображенням';
        return false;
    }
    $limitBytes = 1024 * 1024 * 5;
    if (filesize($fileTmpName) > $limitBytes) {
        $errorText = 'Розмір зображення не повинен перевищувати 5 Мбайт';
        return false;
    }
    $uploadDir = __DIR__ . '/upload';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }
    $extension = image_type_to_extension($image[2]);
    $format = str_replace('jpeg', 'jpg', $extension);
    $name = getNextFileName($uploadDir, $format);
    $fileName = $name . $format;
    if (!move_uploaded_file($fileTmpName, $uploadDir . '/' . $fileName)) {
        $errorText = 'Помилка запису файлу на диск';
        return false;
    }
    return 'upload/' . $fileName;
}
?>