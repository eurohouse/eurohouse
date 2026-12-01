<?php
function loadAllEnvFiles(string $baseDir): array {
    $variables=[]; if (!is_dir($baseDir)) {
        error_log('Warning: Base directory not found at '.$baseDir);
        return $variables;
    } $iterator=new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator($baseDir,FilesystemIterator::SKIP_DOTS),
        RecursiveIteratorIterator::SELF_FIRST
    ); foreach ($iterator as $file) {
        if ($file->getFilename()==='.env'&&$file->isFile()) {
            $lines=file($file->getPathname(),FILE_IGNORE_NEW_LINES|FILE_SKIP_EMPTY_LINES);
            foreach ($lines as $line) {
                $line=trim($line);
                if ($line===''||strpos($line,'#')===0||strpos($line,'=')===false) {
                    continue;
                } list($name,$value)=explode('=',$line,2);
                $name=trim($name); $value=trim($value);
                if (stripos($name,'export ')===0) {
                    $name=substr($name,7);
                    $name=trim($name);
                } if ((substr($value,0,1)==='"'&&substr($value,-1)==='"')
		||(substr($value,0,1)==="'"&&substr($value,-1)==="'")) {
                    $value=substr($value,1,-1);
                } putenv("$name=$value");
                $variables[$name]=$value;
            }
        }
    } $_ENV=array_replace($_ENV, $variables);
    $_SERVER=array_replace($_SERVER, $variables);
    return $variables;
} $allEnvVars=loadAllEnvFiles(__DIR__);
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');
if ($_SERVER['REQUEST_METHOD']!=='POST') {
    http_response_code(405); echo json_encode(['error'=>'Method not allowed']); exit;
} $input=json_decode(file_get_contents('php://input'),true);
if (json_last_error()!==JSON_ERROR_NONE||!isset($input['endpoint'])) {
    http_response_code(400);
    echo json_encode(['error'=>'Invalid input']); exit;
} $endpoint=trim($input['endpoint']??''); if ($endpoint==='') {
    http_response_code(400);
    echo json_encode(['error'=>'Missing required field: endpoint']); exit;
} if (!preg_match('/^[A-Za-z0-9_\/\-:.]+$/',$endpoint)) {
    http_response_code(400);
    echo json_encode(['error'=>'Invalid endpoint format']); exit;
} $model=trim($input['model']??''); if ($model==='') {
    http_response_code(400);
    echo json_encode(['error'=>'Missing required field: model']); exit;
} $rawInput=$input['input']??$input['text']??null;
if ($rawInput===null||(is_string($rawInput)&&trim($rawInput)==='')) {
    http_response_code(400);
    echo json_encode(['error'=>'Missing required field: input']); exit;
} if (is_string($rawInput)) { $rawInput=[$rawInput]; }
if (!is_array($rawInput)) {
    http_response_code(400);
    echo json_encode(['error'=>'Field input must be a string or an array of strings']); exit;
} foreach ($rawInput as $item) {
    if (!is_string($item)) {
        http_response_code(400);
        echo json_encode(['error'=>'Field input must be a string or an array of strings']); exit;
    }
} $apiBase=rtrim($allEnvVars['AI_API_BASE_URL']??getenv('AI_API_BASE_URL')??'','/');
if (!$apiBase) {
    http_response_code(500);
    echo json_encode(['error'=>'Server misconfigured: missing AI_API_BASE_URL']);
    error_log('AI_API_BASE_URL not set'); exit;
} $apiUrl=$apiBase.'/'.ltrim($endpoint,'/');
$payloadArr=['model'=>$model,'input'=>$rawInput];
if (array_key_exists('query',$input)) { $payloadArr['query']=(string)$input['query']; }
$inputType=trim($input['input_type']??'');
if ($inputType!==''&&in_array($inputType,['query','document'],true)) {
    $payloadArr['input_type']=$inputType;
} if (!empty($input['dimensions'])) {
    $payloadArr['dimensions']=(int)$input['dimensions'];
} if (!empty($input['encoding_format'])) {
    $payloadArr['encoding_format']=$input['encoding_format'];
} if (!empty($input['user'])) { $payloadArr['user']=$input['user']; }
$payload=json_encode($payloadArr,JSON_UNESCAPED_UNICODE);
$apiKey=$allEnvVars['AI_API_KEY']??getenv('AI_API_KEY'); if (!$apiKey) {
    http_response_code(500);
    echo json_encode(['error'=>'Server misconfigured: missing AI_API_KEY']);
    error_log('AI_API_KEY not set'); exit;
} $headers=['Content-Type: application/json'];
$headers[]='Authorization: Bearer '.$apiKey;
$headers[]='HTTP-Referer: '.($_SERVER['HTTP_REFERER']??'');
$headers[]='X-Title: Eurohouse UX/UI';
$headers[]='Content-Length: '.strlen($payload); $options=[
    'http'=>[
        'method'=>'POST','header'=>$headers,'content'=>$payload,
        'ignore_errors'=>true,'protocol_version'=>'1.1',
    ],
]; $result=@file_get_contents($apiUrl,false,stream_context_create($options));
$headersResp=$http_response_header??[]; $httpCode=500;
foreach ($headersResp as $header) {
    if (stripos($header,'HTTP/')===0) {
        $parts=explode(' ',$header,3);
        if (count($parts)>=2&&is_numeric($parts[1])) {
            $httpCode=(int)$parts[1]; break;
        }
    }
} if ($result===false) {
    $error=error_get_last(); http_response_code(502); echo json_encode([
        'error'=>'Upstream request failed',
        'details'=>$error?($error['message']??'Unknown error'):'Unknown error',
    ]); error_log('Stream error to embeddings API: '.($error['message']??'Unknown')); exit;
} if ($httpCode!==200) {
    http_response_code($httpCode); echo $result; exit;
} $data=json_decode($result,true);
if (json_last_error()!==JSON_ERROR_NONE) {
    http_response_code(502); echo json_encode(['error'=>'Invalid JSON from upstream']); exit;
} function parseEmbeddingsReply(array $data): array {
    if (isset($data['data'])&&is_array($data['data'])) {
        $embeddings=[];
        foreach ($data['data'] as $item) {
            $embeddings[]=$item['embedding']??null;
        } return ['embeddings'=>$embeddings];
    } if (isset($data['embedding'])&&is_array($data['embedding'])) {
        return ['embeddings'=>[$data['embedding']]];
    } return ['embeddings'=>[]];
} $parsed=parseEmbeddingsReply($data);
echo json_encode(['embeddings'=>$parsed['embeddings'],'raw'=>$data],JSON_UNESCAPED_UNICODE); exit;
