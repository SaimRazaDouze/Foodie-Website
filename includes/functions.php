<?php
function sanitize($value){
    return htmlspecialchars(trim($value));
}
function redirect($page){
    header("location: $page");
    exit;
}