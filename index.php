<?php
declare(strict_types=1);

$requestPath=parse_url($_SERVER['REQUEST_URL']?? '/',PHP_URL_PATH);
if(!is_string($requestPath)||(!str_ends_with($requestPath,'/') && basename($requestPath)!=='index.php'))
    {
        http_response_code(404);
        exit;
    }

$method=$_SERVER['REQUEST_METHOD'] ?? 'GET';
if($method==='POST')
    {
        require __DIR__.'/Backend/api.php';
        exit;
    }

if($method==='GET'||$method==='HEAD')
    {
        header('Location:Frontend/M3/track.php',true,302);  //这个path根据后期你们的file名来改
        exit;
    }

header('Allow:GET,HEAD,POST');
http_response_code(405);