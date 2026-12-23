<?php
/**
 * pages/404.php
 * 
 * Error page for pages that don't exist
 */

http_response_code(404);

$content.= '<h2><span class="fas icon">&#xf071;</span>404 - Seite nicht gefunden</h2>';

$content.= '<p>Die angeforderte Seite existiert nicht.</p>';

$content.= '<p><a href="/">Zur Startseite</a></p>';
?>
