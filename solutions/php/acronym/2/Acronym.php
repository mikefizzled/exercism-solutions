<?php

declare(strict_types=1);

function acronym(string $text): string
{
    $text = preg_replace('/[\p{P}]/u', ' ', $text);

    $matches = explode(" ", $text);
    $result = "";
    
    foreach ($matches as $match) {

        $result .= substr($match, 0, 1);
    }

    return strtoupper($result);
}
