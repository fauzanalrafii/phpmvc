<?php

require '../app/init.php';

$app = new App();


$url = isset($_GET['url']) ? rtrim($_GET['url'], '/') : 'home';
$url = explode('/', $url);

// misal $url[0] = controller, $url[1] = method

