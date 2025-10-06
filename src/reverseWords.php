<?php

function reverseWords(string $input): string
{
    return preg_replace_callback('/\p{L}+/u', function ($match) {
        $word = $match[0];
        $reversed = mb_strrev($word);

        $result = '';
        $len = mb_strlen($word);

        for ($i = 0; $i < $len; $i++) {
            $originalChar = mb_substr($word, $i, 1, 'UTF-8');
            $reversedChar = mb_substr($reversed, $i, 1, 'UTF-8');

            if (mb_strtolower($originalChar, 'UTF-8') === $originalChar) {
                $result .= mb_strtolower($reversedChar, 'UTF-8');
            } else {
                $result .= mb_strtoupper($reversedChar, 'UTF-8');
            }
        }

        return $result;
    }, $input);
}

function mb_strrev($string)
{
    $string = strrev(mb_convert_encoding($string, 'UTF-16BE', 'UTF-8'));

    return mb_convert_encoding($string, 'UTF-8', 'UTF-16LE');
}
