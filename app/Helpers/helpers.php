<?php

if (!function_exists('youtubeToEmbed')) {
    function youtubeToEmbed($url)
    {
        // لو كان رابط من youtu.be
        if (preg_match('/youtu\.be\/([^\?&]+)/', $url, $matches)) {
            return 'https://www.youtube.com/embed/' . $matches[1];
        }

        // لو كان رابط عادي watch?v=
        if (preg_match('/v=([^\?&]+)/', $url, $matches)) {
            return 'https://www.youtube.com/embed/' . $matches[1];
        }

        return $url; // يرجع نفسه لو ما تعرف عليه
    }
}
