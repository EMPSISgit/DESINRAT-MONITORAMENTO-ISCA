<?php

function controleVersao(){

    $returnString = "<center><img src=\"" . ($_COOKIE['URL_LOGO'] ?? 'https://mobile.empsis.com.br/assets/img/logo.png') . "\" id=\"logo\" style=\"max-width: 80px; max-height: 30px;\"></center>";

    return $returnString;
}