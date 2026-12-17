<?php

namespace App\Libraries;

class HtmlSanitizer
{
    /**
     * Sanitizes rich HTML content for articles/pages to prevent Stored XSS.
     * Keeps safe formatting tags and strips scripts, event handlers, and dangerous protocols.
     */
    public static function clean(?string $html): string
    {
        if ($html === null || trim($html) === '') {
            return '';
        }

        // Remove dangerous blocks completely including their inner content (except safe whitelisted iframes handled below)
        $html = preg_replace('#<(script|style|object|embed|applet|form|input|button|textarea|select|meta|link)\b[^>]*>.*?</\1>#is', '', $html);
        $html = preg_replace('#<(script|style|object|embed|applet|form|input|button|textarea|select|meta|link)\b[^>]*\/?>#is', '', $html);

        // Filter iframes: ONLY allow trusted embed hosts (Google Drive, Google Docs, Maps, YouTube, Canva)
        $allowedIframeHosts = [
            'drive.google.com',
            'docs.google.com',
            'www.google.com',
            'calendar.google.com',
            'www.youtube.com',
            'www.youtube-nocookie.com',
            'www.canva.com',
        ];
        $html = preg_replace_callback('#<iframe\b([^>]*)>.*?</iframe>#is', static function (array $m) use ($allowedIframeHosts): string {
            $attrs = $m[1];
            if (! preg_match('/\bsrc\s*=\s*(["\'])(https:\/\/[^"\']+)\1/i', $attrs, $srcMatch)) {
                return '';
            }
            $src = $srcMatch[2];
            $host = strtolower((string) parse_url($src, PHP_URL_HOST));
            if (! in_array($host, $allowedIframeHosts, true)) {
                return '';
            }
            $width  = preg_match('/\bwidth\s*=\s*(["\']?)([0-9]+%?)\1/i', $attrs, $wm) ? $wm[2] : '100%';
            $height = preg_match('/\bheight\s*=\s*(["\']?)([0-9]+)\1/i', $attrs, $hm) ? $hm[2] : '480';
            $safeSrc = htmlspecialchars($src, ENT_QUOTES, 'UTF-8');
            return '<iframe src="' . $safeSrc . '" width="' . $width . '" height="' . $height . '" style="border:0; max-width:100%;" allow="autoplay; fullscreen" allowfullscreen loading="lazy"></iframe>';
        }, $html);

        // Allow only safe editorial HTML tags (including tables, figures & sanitized iframes)
        $allowedTags = '<p><br><b><strong><i><em><u><s><ul><ol><li><h1><h2><h3><h4><h5><h6><blockquote><pre><code><a><img><figure><figcaption><table><thead><tbody><tfoot><colgroup><col><tr><th><td><hr><div><span><iframe>';
        $html = strip_tags($html, $allowedTags);

        // Strip inline event handlers (onclick, onerror, onload, etc.)
        $html = preg_replace('/\s+on[a-z]+\s*=\s*(?:"[^"]*"|\'[^\']*\'|[^\s>]+)/i', '', $html);

        // Strip javascript:, vbscript:, data:text/html in href/src attributes
        $html = preg_replace('/(href|src)\s*=\s*(["\']?)\s*(?:javascript|vbscript|data\s*:\s*text\/html)\s*:[^"\'>\s]*\2/i', '$1="#"', $html);

        // Normalize broken relative upload paths (e.g. ../../../uploads/editor/...) to absolute base_url
        if (function_exists('base_url')) {
            $uploadsBase = rtrim(base_url('uploads'), '/') . '/';
            $html = preg_replace('/src\s*=\s*(["\'])(?:\.\.\/)+uploads\//i', 'src=$1' . $uploadsBase, $html);
        }

        return trim($html);
    }

    /**
     * Extracts a clean YouTube video ID from a full URL or raw ID.
     */
    public static function extractYoutubeId(string $input): string
    {
        $input = trim($input);
        if (preg_match('/^[a-zA-Z0-9_-]{11}$/', $input)) {
            return $input;
        }
        if (preg_match('/(?:youtube\.com\/(?:watch\?v=|embed\/|shorts\/)|youtu\.be\/)([a-zA-Z0-9_-]{11})/', $input, $m)) {
            return $m[1];
        }
        return preg_replace('/[^a-zA-Z0-9_-]/', '', substr($input, 0, 20));
    }
}
