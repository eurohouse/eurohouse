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
            $lines=file($file->getPathname(),FILE_IGNORE_NEW_LINES|FILE_SKIP_EMPTY_LINES); foreach ($lines as $line) {
                $line=trim($line);
                if ($line===''||strpos($line,'#')===0||strpos($line,'=')===false) {
		    continue;
                } list($name,$value)=explode('=',$line,2);
                $name=trim($name); $value=trim($value);
                if (stripos($name,'export ')===0) {
                    $name=trim(substr($name,7));
                } if ((substr($value,0,1)==='"'&&substr($value,-1)==='"')||
                    (substr($value,0,1)==="'"&&substr($value,-1)==="'")) {
                    $value=substr($value,1,-1);
                } putenv("$name=$value"); $variables[$name]=$value;
            }
        }
    } $_ENV=array_replace($_ENV,$variables);
    $_SERVER=array_replace($_SERVER,$variables);
    return $variables;
} $allEnvVars=loadAllEnvFiles(__DIR__);
if (function_exists('opcache_invalidate')) {
    opcache_invalidate(__FILE__, true);
} header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');
if ($_SERVER['REQUEST_METHOD']!=='POST') {
    http_response_code(405);
    echo json_encode(['error'=>'Method not allowed']);
    exit;
} $input=json_decode(file_get_contents('php://input'),true);
if (json_last_error()!==JSON_ERROR_NONE||!is_array($input)||!isset($input['endpoint'])) {
    http_response_code(400);
    echo json_encode(['error'=>'Invalid input']);
    exit;
} $endpoint=trim((string)($input['endpoint']??''));
if ($endpoint===''||!preg_match('/^[A-Za-z0-9_\/\-:.]+$/',$endpoint)) {
    http_response_code(400);
    echo json_encode(['error'=>'Invalid endpoint format']);
    exit;
} $model=trim((string)($input['model']??''));
if ($model==='') {
    http_response_code(400);
    echo json_encode(['error'=>'Missing required field: model']);
    exit;
} $rawInput=$input['input']??'';
$query=is_string($rawInput)?trim($rawInput):'';
if ($query==='') {
    http_response_code(400);
    echo json_encode(['error'=>'Missing required field: input']);
    exit;
} $options=[]; if (is_array($input['options']??null)) {
    foreach ($input['options'] as $v) {
        if (is_string($v)&&trim($v)!=='') {
            $options[]=['name'=>trim($v),'description'=>trim($v)];
        } elseif (is_array($v)) {
            $name=trim((string)($v['text']??$v['name']??$v['option']??''));
            if ($name!=='') {
                $desc=trim((string)($v['description']??$v['desc']??$name));
                $options[]=['name'=>$name,'description'=>$desc];
            }
        }
    }
} $apiBase=rtrim($allEnvVars['AI_API_BASE_URL']??getenv('AI_API_BASE_URL')??'','/');
if (!$apiBase) {
    http_response_code(500);
    echo json_encode(['error'=>'Server misconfigured: missing AI_API_BASE_URL']);
    error_log('AI_API_BASE_URL not set'); exit;
} $apiKey=$allEnvVars['AI_API_KEY']??getenv('AI_API_KEY');
if (!$apiKey) {
    http_response_code(500);
    echo json_encode(['error'=>'Server misconfigured: missing AI_API_KEY']);
    error_log('AI_API_KEY not set'); exit;
} $apiUrl=$apiBase.'/'.ltrim($endpoint,'/');
if (count($options)>0) {
    $criteria=[]; foreach ($options as $opt) {
        $criteria[$opt['name']]=$opt['description'];
    } $question = [
        'type'=>'choice',
        'instructions'=>'Analyze the state and pick exactly one option from the criteria list. Reply with the chosen option name only.',
        'criteria'=>$criteria,
    ];
} else {
    $question=[
        'type'=>'noul',
        'instructions'=>'Analyze the state and provide a decision. Reply briefly and to the point.',
    ];
} $payloadArr=[
    'model'=>$model,
    'state'=>$query,
    'questions'=>['decision'=>$question,],
]; $payload=json_encode($payloadArr,JSON_UNESCAPED_UNICODE);
$headers=[
    'Content-Type: application/json',
    'Authorization: Bearer '.$apiKey,
    'HTTP-Referer: '.($_SERVER['HTTP_REFERER']??''),
    'X-Title: Eurohouse UX/UI',
    'Content-Length: '.strlen($payload),
]; $optionsCtx=[
    'http'=>[
        'method'=>'POST','header'=>implode("\r\n", $headers),
        'content'=>$payload,'ignore_errors'=>true,'protocol_version'=>1.1,
    ],
]; $result=@file_get_contents($apiUrl,false,stream_context_create($optionsCtx));
$headersResp=$http_response_header??[];
$httpCode=500; foreach ($headersResp as $header) {
    if (stripos($header,'HTTP/')===0) {
        $parts=explode(' ',$header,3);
        if (count($parts)>=2&&is_numeric($parts[1])) {
            $httpCode=(int)$parts[1]; break;
        }
    }
} error_log('[decisions] URL: '.$apiUrl.' | HTTP '.$httpCode.' | body: '.substr((string)$result,0,1000));
if ($result===false) {
    $error=error_get_last(); http_response_code(502);
    echo json_encode([
        'error'=>'Upstream request failed',
        'details'=>$error?($error['message']??'Unknown error'):'Unknown error',
    ]); exit;
} if ($httpCode<200||$httpCode>=300) {
    http_response_code($httpCode);
    echo ($result!==''&&$result!==null)
        ?$result
        :json_encode(['error'=>'Upstream returned HTTP '.$httpCode.' with empty body','url'=>$apiUrl]);
    exit;
} $data=json_decode($result,true);
if (json_last_error()!==JSON_ERROR_NONE) {
    http_response_code(502);
    echo json_encode(['error'=>'Invalid JSON from upstream']);
    exit;
}
function mdEscape($s): string {
    return str_replace('|','\\|',(string)$s);
}
function parseDecisionObject(array $dec): ?array {
    if (!isset($dec['type'])) return null;
    if ($dec['type']==='choice') {
        $value=$dec['choice']??$dec['selected']??null;
        if ($value!==null) {
            return [
                'decision'=>(string)$value,
                'confidence'=>isset($dec['confidence'])?(float)$dec['confidence']:null,
                'probabilities'=>is_array($dec['probabilities']??null)?$dec['probabilities']:[],
            ];
        } return null;
    } if ($dec['type']==='noul') {
        if (isset($dec['text'])&&is_string($dec['text'])) {
            return ['decision'=>$dec['text'],'confidence'=>isset($dec['confidence'])?(float)$dec['confidence']:null,'probabilities'=>[]];
        } if (isset($dec['answer'])&&is_string($dec['answer'])) {
            return ['decision'=>$dec['answer'],'confidence'=>isset($dec['confidence'])?(float)$dec['confidence']:null,'probabilities'=>[]];
        } $value=$dec['noul']??null;
        if ($value===null) {
            foreach ($dec as $k=>$v) {
                if ($k!=='type') { $value=$v; break; }
            }
        } return [
            'decision'=>(string)$value,'confidence'=>null,'probabilities'=>[],
        ];
    } return null;
}
function parseDecisionReply(array $data): array {
    if (isset($data['answers'])&&is_array($data['answers'])) {
        if (isset($data['answers']['decision'])&&is_array($data['answers']['decision'])) {
            $parsed=parseDecisionObject($data['answers']['decision']);
            if ($parsed!==null) return $parsed;
        } foreach ($data['answers'] as $qa) {
            if (is_array($qa)) {
                $parsed=parseDecisionObject($qa);
                if ($parsed!==null) return $parsed;
            }
        }
    } if (isset($data['decision'])&&is_string($data['decision'])) {
        return ['decision'=>$data['decision'],'confidence'=>isset($data['confidence'])?(float)$data['confidence']:null,'probabilities'=>[]];
    } if (isset($data['text'])&&is_string($data['text'])) {
        return ['decision'=>$data['text'],'confidence'=>isset($data['confidence'])?(float)$data['confidence']:null,'probabilities'=>[]];
    } if (isset($data['decision'])&&is_array($data['decision'])) {
        $parsed=parseDecisionObject($data['decision']);
        if ($parsed!==null) return $parsed;
        return ['decision'=>json_encode($data['decision'],JSON_UNESCAPED_UNICODE),'confidence'=>null,'probabilities'=>[]];
    } if (isset($data['answers'])&&is_string($data['answers'])) {
        return ['decision'=>$data['answers'],'confidence'=>isset($data['confidence'])?(float)$data['confidence']:null,'probabilities'=>[]];
    } if (isset($data['results'])&&is_string($data['results'])) {
        return ['decision'=>$data['results'],'confidence'=>null,'probabilities'=>[]];
    } if (isset($data['state'])&&!isset($data['decision'])) {
        return ['decision'=>is_string($data['state'])?$data['state']:json_encode($data['state'],JSON_UNESCAPED_UNICODE),'confidence'=>null,'probabilities'=>[]];
    } return [
        'decision'=>is_string($data['text']??null)?$data['text']:json_encode($data,JSON_UNESCAPED_UNICODE),
        'confidence'=>null,'probabilities'=>[],
    ];
}
function buildDecisionMarkdown(string $query,array $parsed): string {
    $lines=[];
    $lines[]='**Question:** '.mdEscape($query);
    $lines[]='';
    $lines[]='**Selected option:** '.mdEscape($parsed['decision']);
    $probs=$parsed['probabilities']??[];
    if (is_array($probs)&&count($probs)>0) {
        arsort($probs); $rank=1;
        $lines[]='';
        $lines[]='| Rank | Option | Score | Probability |';
        $lines[]='|---|---|---|---|';
        foreach ($probs as $name=>$prob) {
            $lines[]='| '.$rank.' | '.mdEscape($name).' | '.round((float)$prob*100,2).'% | '.round((float)$prob,4).' |';
            $rank++;
        }
    }
    return implode("\n",$lines);
} $parsed=parseDecisionReply($data);
$parsed['reasoning']=isset($data['reasoning'])?(string)$data['reasoning']:'';
$markdown=buildDecisionMarkdown($query,$parsed);
echo json_encode([
    'decision'=>$parsed['decision'],
    'reasoning'=>$parsed['reasoning'],
    'confidence'=>$parsed['confidence'],
    'markdown'=>$markdown,
    'raw'=>$data,
],JSON_UNESCAPED_UNICODE);
exit;
