<?php error_reporting(0); $websiteID=basename(__DIR__);
include 'functions.php'; $constantFiles=str_replace('./','',(glob('./constant_*.json')));
    $settings=[]; foreach ($constantFiles as $constantFile) {
	$settings[str_replace('./constant_','',(str_replace('.json','',$constantFile)))]=fileopen($constantFile);
    }
include 'autoload.php'; if (!file_exists('.tmp')) {
    mkdir('.tmp'); chmod('.tmp',0777);
} foreach ($settings['runtime']['viewport'] as $key=>$val) { $viewportStr.=$key.'='.$val.', '; } $viewportParam=substr($viewportStr,0,-2);
foreach ($settings['collections'] as $key=>$value) {
    $settings['collections'][$key]=strtoupper($value).','.$value;
} $updateChannel=[]; foreach ($settings['payload']['app_store'] as $key=>$val) {
    $updateChannel[$key]=implode(' ',array_keys($val));
} $downloadChannel=[]; foreach ($settings['payload']['play_store'] as $key=>$val) {
    $downloadChannel[$key]=implode(' ',array_keys($val));
} ini_set("session.gc_maxlifetime",$settings['runtime']['lifetime']['garbage_collector']);
ini_set("session.cookie_lifetime",$settings['runtime']['lifetime']['cookie_default']);
session_start(); wasAuthRequest();
$nulluser=$settings['runtime']['reserve']['unauthorized'];
$superuser=$settings['runtime']['reserve']['superuser'];
$sessionID=whichSession($nulluser);
setcookie('user',$sessionID,time()+$settings['runtime']['lifetime']['cookie_lengthen']);
$session=fileopen($sessionID.'_files/profile.json',json_encode($settings['defaults']['profile']),'create backup restore fallback');
$metadata=fileopen($sessionID.'_files/metadata.json',json_encode([""=>""]),'create backup restore');
date_default_timezone_set(base64_decode($session['timezone']));
$request=$postRequest=[];
foreach ($settings['initialize']['GET'] as $requestID=>$requestValue) { $request[$requestID]=($_GET[$requestID])?$_GET[$requestID]:$requestValue; }
foreach ($settings['initialize']['POST'] as $requestID=>$requestValue) { $postRequest[$requestID]=($_POST[$requestID])?$_POST[$requestID]:$requestValue; } wasFileRequest(); $themes=str_replace('./','',(glob('./*.start.{webp,png}',GLOB_BRACE)));
$prefix=prefixes($session); $themePrefix=(file_exists($session['theme'].'.package.json'))?$session['theme'].'.':$prefix[3];
$ersatzPrefix=(($themePrefix=='iec')||($themePrefix=='iso'))?'org.':((themed($themePrefix,'head0,head1'))?$themePrefix:'org.');
$portfolioPrefix=(($themePrefix=='iec')||($themePrefix=='iso'))?'org.':((themed($themePrefix,'torso0,torso1,left0,left90,left180,left270,right0,right90,right180,right270'))?$themePrefix:'org.');
$background=dailyWallpaper($session);
$subscr=fileopen($sessionID.'_files/subscription.json',json_encode($settings['defaults']['subscription']),'create backup restore fallback');
$userSubscr=userSubscr($subscr,$settings['collections'],$prefix);
$usersList=str_replace('_files','',str_replace('./','',(glob('./*_files',GLOB_ONLYDIR)))); natcasesort($usersList); deleteMarkedUsers(); $visitors=visitor($sessionID,true);
$userMsgData=fileopen($sessionID.'_files/messenger.json','{}');
$userAIData=fileopen($sessionID.'_files/artificial_intelligence.json','{}');
$userEmbedData=fileopen($sessionID.'_files/embeddings.json','{}');