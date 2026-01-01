<?php

declare(strict_types=1);

namespace Core;

class Redirect
{
    public static function redirect(array $params): void
    {
       $queryParams = [];
       foreach ($params as $key => $value) {
            $queryParams[] = $key . '=' . urlencode($value);
            $url = implode('&', $queryParams);
       }

       header("Location: ?$url");
       exit;
    }

    public static function redirectNoParams($url): void
    {
        header("Location: $url");
        exit;
    }
}