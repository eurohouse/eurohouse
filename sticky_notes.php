<?php include 'functions.php'; $userSettings=getConstants();
$cookie=whichCookie($userSettings['runtime']['reserve']['unauthorized']);
$notesArr=fileopen($cookie.'_files/metadata.json',json_encode([""=>""])); echo /* ¶ 0 */ json_encode($notesArr,JSON_UNESCAPED_UNICODE);