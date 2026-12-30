<?php // for: php -S localhost:8000 router.php
if(preg_match('#^/+(includes|uploads)(/|$)|^/+(config|router)\.php|\.(sql|md)$|/\.#i',rawurldecode(parse_url($_SERVER['REQUEST_URI'],PHP_URL_PATH)))){http_response_code(404);exit('Not found');}
return false;
