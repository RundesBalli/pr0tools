<?php
/**
 * includes/routing/router.php
 * 
 * Router for the requested page.
 */
/**
 * PAGE_INCLUDE_DIR
 * 
 * Directory from which each subpage is included.
 */
const PAGE_INCLUDE_DIR = __DIR__.DIRECTORY_SEPARATOR.'..'.DIRECTORY_SEPARATOR.'..'.DIRECTORY_SEPARATOR.'pages'.DIRECTORY_SEPARATOR;

/**
 * No error occurred so far. Find out which page was requested and if the requested page matches the pattern.
 */
if(!empty($_GET['page'])) {
  /**
   * Check if the requested page is a string (and not an array), matches the pattern and exists in the routes.
   */
  if(is_string($_GET['page']) AND preg_match('/^[a-z\d-]+$/iD', $_GET['page'], $pageMatch) === 1 AND array_key_exists($_GET['page'], $routes)) {
    /**
     * The route exists. Include the file.
     */
    $route = $pageMatch[1];
    $fileToInclude = PAGE_INCLUDE_DIR.$routes[$route];
    if(file_exists($fileToInclude)) {
      /**
       * File exists
       */
      require_once($fileToInclude);
    } else {
      /**
       * File does not exist.
       */
      http_response_code(500);
      echo '<h1>500 - Internal Server Error</h1>';
      die();
    }
  } else {
    /**
     * The requested page is invalid or does not exist in the routes. Show the 404 page.
     */
    $route = '404';
    $fileToInclude = PAGE_INCLUDE_DIR.$routes[$route];
    if(file_exists($fileToInclude)) {
      /**
       * File exists
       */
      require_once($fileToInclude);
    } else {
      /**
       * File does not exist.
       */
      http_response_code(500);
      echo '<h1>500 - Internal Server Error</h1>';
      die();
    }
  }
} else {
  /**
   * No page was requested. Show the main page.
   */
  $route = 'main';
  $fileToInclude = PAGE_INCLUDE_DIR.$routes[$route];
  if(file_exists($fileToInclude)) {
    /**
     * File exists
     */
    require_once($fileToInclude);
  } else {
    /**
     * File does not exist.
     */
    http_response_code(500);
    echo '<h1>500 - Internal Server Error</h1>';
    die();
  }
}
?>
