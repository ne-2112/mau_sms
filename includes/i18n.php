<?php
if (session_status() == PHP_SESSION_NONE) session_start();

$available_langs = ['en' => 'English', 'am' => 'Amharic'];

// Allow switching via ?lang=xx
if (isset($_GET['lang']) && array_key_exists($_GET['lang'], $available_langs)) {
    $_SESSION['lang'] = $_GET['lang'];
}

$lang = $_SESSION['lang'] ?? 'en';
if (!array_key_exists($lang, $available_langs)) $lang = 'en';

$lang_file = __DIR__ . '/lang/' . $lang . '.php';
if (file_exists($lang_file)) {
    $TRANSLATIONS = include $lang_file;
} else {
    $TRANSLATIONS = [];
}

function t($key)
{
    global $TRANSLATIONS;
    return $TRANSLATIONS[$key] ?? $key;
}

function available_languages()
{
    return ['en' => 'English', 'am' => 'Amharic'];
}

function current_lang()
{
    return $_SESSION['lang'] ?? 'en';
}

?>
