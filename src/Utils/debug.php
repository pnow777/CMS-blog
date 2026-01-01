<?php

declare(strict_types=1);

error_reporting(E_ALL);

ini_set('display_errors', '1');

function debug($data)
{
    echo '<br><pre><div style="
    display:inline-block;background:black;padding:5px;border:1px solid gray">';
    print_r($data);
    echo '</div></pre><br>';
}