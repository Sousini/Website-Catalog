<?php
// Funções usadas nas páginas

/**
 * Caminho de um ficheiro de /assets com número de versão automático
 * (a data da última alteração). Assim, quando mudas um CSS ou JS,
 * os visitantes recebem logo a versão nova em vez da guardada em cache.
 */
if (!function_exists('asset')) {
    function asset($caminho)
    {
        $caminho = '/' . ltrim($caminho, '/');
        $ficheiro = dirname(__DIR__) . $caminho;
        $v = is_file($ficheiro) ? filemtime($ficheiro) : '1';
        return htmlspecialchars($caminho . '?v=' . $v, ENT_QUOTES, 'UTF-8');
    }
}

if (!function_exists('url_site')) {
    function url_site($caminho = '/')
    {
        $https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
            || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');
        $host = preg_replace('/[^a-z0-9.\-:]/i', '', $_SERVER['HTTP_HOST'] ?? 'tipografiafreitas.com');
        return ($https ? 'https' : 'http') . '://' . $host . '/' . ltrim($caminho, '/');
    }
}
