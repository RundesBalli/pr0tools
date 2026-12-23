<?php
/**
 * includes/functions/escape.php
 * 
 * Escapes a string for safe output in HTML text and attributes.
 * 
 * @param string $string The unescaped string
 * 
 * @return string The escaped string
 */
function escape(string $string): string {
  return htmlspecialchars($string, ENT_QUOTES | ENT_SUBSTITUTE | ENT_HTML5, 'UTF-8');
}
?>
