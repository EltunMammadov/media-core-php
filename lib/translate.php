<?php

function translate(string $_lang = 'az', string $key) {
    $data =  require_once './config/i18n.php';
    return $data[$_lang][$key];
}