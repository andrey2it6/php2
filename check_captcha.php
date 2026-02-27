<?php

session_start();


if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}


$userInput = isset($_POST['captcha']) ? trim($_POST['captcha']) : '';


$savedCaptcha = isset($_SESSION['captcha_code']) ? $_SESSION['captcha_code'] : '';


if (empty($savedCaptcha)) {
    $_SESSION['message'] = 'Ошибка: код CAPTCHA не найден. Попробуйте ещё раз.';
    $_SESSION['message_type'] = 'error';
    header('Location: index.php');
    exit;
}


if (empty($userInput)) {
    $_SESSION['message'] = 'Ошибка: поле ввода не может быть пустым.';
    $_SESSION['message_type'] = 'error';
    header('Location: index.php');
    exit;
}


if (strtoupper($userInput) === strtoupper($savedCaptcha)) {
    $_SESSION['message'] = 'Код введён корректно. CAPTCHA пройдена успешно!';
    $_SESSION['message_type'] = 'success';
} else {
    // Данные не совпадают - проверка не пройдена
    $_SESSION['message'] = 'Неверно! Введённый код не совпадает с изображением. Попробуйте ещё раз.';
    $_SESSION['message_type'] = 'error';
}


unset($_SESSION['captcha_code']);


header('Location: index.php');
exit;
?>
