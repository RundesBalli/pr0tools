<?php
/**
 * pages/main.php
 * 
 * Main site
 */

/**
 * Description text
 */
$content.= '<p><span class="fas icon">&#xf05a;</span>pr0.tools ist eine Plattform zur Übersicht aller nützlichen Tools, Scripts, Webseiten und Bots rund um das <a href="https://pr0gramm.com" target="_blank" rel="noopener">pr0gramm</a></p>';

$content.= '<p><span class="fas icon">&#xf055;</span>Sollte dir ein Eintrag fehlen, dann <a href="https://pr0gramm.com/inbox/messages/RundesBalli" target="_blank" rel="noopener">schreib mir eine PN</a>, <a href="https://github.com/RundesBalli/pr0tools/issues/new" target="_blank" rel="noopener">eröffne ein Issue</a> oder <a href="https://github.com/RundesBalli/pr0tools#mitwirken" target="_blank" rel="noopener">füge es selbst hinzu</a>.</p>';

$content.= '<p><span class="fas icon">&#xf796;</span>Du möchtest eine *.pr0.tools Subdomain für dein Projekt? Dann <a href="https://pr0gramm.com/inbox/messages/RundesBalli" target="_blank" rel="noopener">schreib mir eine PN</a>!</p>';

/**
 * Buttons
 */
$content.= '<div id="navigationButtons">';
foreach(array_keys($ci) as $key) {
  $content.= '<a href="#'.escape($key).'">'.escape($ci[$key]['title']).'</a>';
}
$content.= '</div>';

/**
 * Iterate through categories and items
 */
foreach($ci as $key => $c) {
  $content.= '<h2 id="'.escape($key).'"><span class="'.escape($c['fa']).' icon">&#x'.escape($c['symbol']).';</span>'.escape($c['title']).'</h2>'.
  '<div class="items">';

  /**
   * Iterate through items in category.
   */
  foreach($c['items'] as $item) {
    /**
     * Read the real thumbnail size, so that the browser can reserve the space before the image is loaded.
     * If there is no (valid) thumbnail, the fallback thumbnail (fallback.png, 300x200) is shown instead.
     */
    $thumb = $item['thumb'];
    $thumbFile = __DIR__.DIRECTORY_SEPARATOR.'..'.DIRECTORY_SEPARATOR.'public'.DIRECTORY_SEPARATOR.'assets'.DIRECTORY_SEPARATOR.'thumbs'.DIRECTORY_SEPARATOR.$thumb.'.png';
    $thumbSize = (is_file($thumbFile) ? getimagesize($thumbFile) : FALSE);
    if($thumbSize === FALSE) {
      $thumb = 'fallback';
      $thumbSize = [300, 200];
    }

    $content.=
    '<div class="item">
      <a href="'.escape($item['url']).'" target="_blank" rel="noopener">
        <img src="/assets/thumbs/'.rawurlencode($thumb).'.png" alt="'.escape($item['name']).'" width="'.$thumbSize[0].'" height="'.$thumbSize[1].'" loading="lazy">
      </a>
      <div class="infos">
        <div class="project">
          <div class="name"><a href="'.escape($item['url']).'" target="_blank" rel="noopener">'.escape($item['name']).'</a></div>
          <span class="smaller">von <a href="https://pr0gramm.com/user/'.rawurlencode($item['author']).'" target="_blank" rel="noopener">'.escape($item['author']).'</a></span>
        </div>
        '.nl2br(escape($item['description'])).'
      </div>
    </div>';
  }

  $content.= '</div>';
}
?>
