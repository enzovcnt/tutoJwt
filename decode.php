<?php

use classes\JWT;

const TOKEN =
    'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJ1c2VyX2lkIjoxMjMsInJvbGVzIjpbIlJPTEVfQURNSU4iLCJST0xFX1VTRVIiXSwiaWF0IjoxNzYwNzE3NDM2LCJleHAiOjE3NjA3MTc0OTZ9.OOOr42oPJagvzT7Grd1cQJLKC83u7Jru10BkMoUsfVA';

require_once 'includes/config.php';
require_once 'classes/JWT.php';

$jwt = new JWT();
var_dump($jwt->isValid(TOKEN));