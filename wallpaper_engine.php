<?php
ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
ini_set('log_errors', '1');
ini_set('error_log', __DIR__ . '/php_errors.log');
error_reporting(E_ALL);

include 'functions.php';

try {
  $userSettings = getConstants();
  $requestMode  = isset($_REQUEST['mode']) ? $_REQUEST['mode'] : '';

  $appTitle = fileopen('eurohouse.package.json')['title'];
  $cookie   = whichCookie($userSettings['reserve']['unauthorized']);
  $userData = fileopen($cookie . '_files/profile.json', json_encode($userSettings['defaults']));

  date_default_timezone_set(base64_decode($userData['timezone']));
  $showFilename = dailyWallpaper($userData);
  $uni          = $userData['units'];

  $modeFile = file_exists('mode.' . $requestMode . '.php') ? 'mode.' . $requestMode . '.php' : 'welcome_screen.php';
  $curModeFile     = selectedLines($modeFile, [1]);
  $curModeLangPack = annotationString($curModeFile[1] ?? '');
  $curModeLangArr  = valarr($curModeLangPack, '; ', ': ');
  $curModeLangName = isset($curModeLangArr[$uni])
      ? $curModeLangArr[$uni]
      : snakeToSpaces(basename($modeFile, '.php'));

  $cont = exemplar(str_replace('./', '', glob('./*.contents.json') ?: []));
  $exem = exemplar(str_replace('./', '', glob('./*.models.json') ?: []));

  $pfx = prefixes($userData); // один вызов вместо четырёх
  $assignUserAvatar = $pfx[0] . $userData['avatar'] . '.webp';
  $systemIconAvatar = $pfx[1] . $userData['avatar'] . '.webp';

  $showUserHead = localizedTitle($userData, 'title');
  $showUserBody = titleCommand('[codename:]', $userSettings, $userData)
                . titleCommand('[project|title]', $userSettings, $userData);

  $themeFile = ($userData['theme'] ?? '') . '.package.json';
  $themePrefix = file_exists($themeFile) ? ($userData['theme'] . '.') : ($pfx[3] ?? '');

  if (isset($cont[$showFilename])) {
      $card          = modelcard($cont[$showFilename], $cont, $exem, $userData, $userSettings);
      $showHead      = $card['title'];
      $showBody      = $card['text'];
      $showURL       = $card['url'];
      $assignAvatar  = $pfx[0] . $card['avatar'] . '.webp';
  } else {
      $showHead      = $showUserHead;
      $showBody      = $showUserBody;
      $showURL       = '';
      $assignAvatar  = $assignUserAvatar;
  }

  echo /* ¶ 0 */ $showUserHead . "\r\n\r\n" .
  /* ¶ 1 */ $showUserBody . "\r\n\r\n" .
  /* ¶ 2 */ $showFilename . "\r\n\r\n" .
  /* ¶ 3 */ $assignUserAvatar . "\r\n\r\n" .
  /* ¶ 4 */ $systemIconAvatar . "\r\n\r\n" .
  /* ¶ 5 */ $assignAvatar . "\r\n\r\n" .
  /* ¶ 6 */ $showHead . "\r\n\r\n" .
  /* ¶ 7 */ $showBody . "\r\n\r\n" .
  /* ¶ 8 */ $showURL . "\r\n\r\n" .
  /* ¶ 9 */ $curModeLangName . "\r\n\r\n" .
  /* ¶ 10 */ $themePrefix;

} catch (\Throwable $e) {
  // \Throwable ловит и Exception, и Error (в том числе "null is not callable")
  $msg = sprintf(
      "[%s] %s in %s on line %d\nStack trace:\n%s",
      date('Y-m-d H:i:s'),
      $e->getMessage(),
      $e->getFile(),
      $e->getLine(),
      $e->getTraceAsString()
  );
  error_log($msg);            // в файл лога / лог сервера
  fwrite(STDERR, $msg . "\n"); // в консоль, если запущено из CLI

  // аккуратный ответ вместо 500-белого-экрана:
  http_response_code(500);
  if (PHP_SAPI === 'cli') {
      echo "ERROR: " . $e->getMessage() . "\n";
  } else {
      header('Content-Type: text/plain; charset=utf-8');
      echo "Internal error: " . $e->getMessage();
  }
}
