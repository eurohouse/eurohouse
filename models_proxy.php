<?php
function loadAllEnvFiles(string $baseDir): array {
    $variables=[]; if (!is_dir($baseDir)) { return $variables; }
    $iterator=new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator($baseDir,FilesystemIterator::SKIP_DOTS),
        RecursiveIteratorIterator::SELF_FIRST
    ); foreach ($iterator as $file) {
        if ($file->getFilename()==='.env'&&$file->isFile()) {
            $lines=file($file->getPathname(),FILE_IGNORE_NEW_LINES|FILE_SKIP_EMPTY_LINES);
            foreach ($lines as $line) {
                $line=trim($line);
                if ($line===''||strpos($line,'#')===0||strpos($line,'=')===false) { continue; }
                list($name,$value)=explode('=',$line,2);
                $name=trim($name); $value=trim($value);
                if (stripos($name,'export ')===0) { $name=trim(substr($name,7)); }
                if ((substr($value,0,1)==='"'&&substr($value,-1)==='"')
                ||(substr($value,0,1)==="'"&&substr($value,-1)==="'")) {
                    $value=substr($value,1,-1);
                } $variables[$name]=$value;
            }
        }
    } return $variables;
} $allEnvVars=loadAllEnvFiles(__DIR__);
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');
if ($_SERVER['REQUEST_METHOD']!=='POST') {
    http_response_code(405); echo json_encode(['error'=>'Method not allowed']); exit;
} $apiBase=rtrim($allEnvVars['AI_API_BASE_URL']??getenv('AI_API_BASE_URL')??'','/');
if (!$apiBase) {
    http_response_code(500);
    echo json_encode(['error'=>'Server misconfigured: missing AI_API_BASE_URL']); exit;
} $apiKey=$allEnvVars['AI_API_KEY']??getenv('AI_API_KEY');
if (!$apiKey) {
    http_response_code(500);
    echo json_encode(['error'=>'Server misconfigured: missing AI_API_KEY']); exit;
} $context=stream_context_create(['http'=>[
    'method'=>'GET',
    'header'=>"Authorization: Bearer ".$apiKey."\r\nAccept: application/json\r\n",
    'ignore_errors'=>true,'protocol_version'=>'1.1',
]]); $result=@file_get_contents($apiBase.'/v1/models',false,$context);
if ($result===false) {
    http_response_code(502);
    echo json_encode(['error'=>'Upstream request failed']); exit;
} echo $result; exit;
