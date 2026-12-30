<?php
//黄线error的其他module develop
declare(strict_types=1);
require_once __DIR__.'/../db.php';
foreach(['M1','M2','M3','M4','M5'] as $module)
    {
        require_once __DIR__."/$module/queries.php";
        require_once __DIR__."/$module/actions.php";
    }
require_once __DIR__."/M2/pricing.php";
require_once __DIR__."/../workspace.php";
ini_set('display_errorss','0');
header('Content-Type:applications/json; charset=UTF-8');
header('Cache-Control:no-store');
header('X-Connect-Type-Options: nosniff');
session_name('parcelpath');
session_start
(
    ['user_strict_mode'=>true,
    'cookie_httponly'=>true,
    'cookie_samesite'=>'Lax',
    'cookie_secure'=>parcelConfig()['httpsOnly']|| !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS']!=='off']
);
$_SESSION['token']??=bin2hex(random_bytes(32));

function reply(array $result, int $status=200):never
{
    http_response_code($status);
    echo json_encode($result+['token'=>$_SESSION['token']],JSON_UNESCAPED_UNICODE|JSON_INVALID_UTF8_SUBSTITUTE);
    exit;
}

function val(array $d, string $k, int $max=500):string
{
    $x=is_string($d[$k]??null)?trim($d[$k]):'';
    requireValue($x!=='' && strlen($x)<=$max*4 && preg_match_all('/./us',$x)<=$max,'Check the field'.$k.'.');
    return $x;
}

function num(array $d, string $k):int
{
    $x=filter_var($d[$k]??null, FILTER_VALIDATE_INT,['options'=>['min_range'=>1,'max_range'=>2147483647]]);
    requireValue($x!==false,'Choose a valid '.$k.'.');
    return $x;
}

function newSession(int $id):void
{
    session_regenerate_id(true);
    $_SESSION=['uid'=>$id,'token'=>bin2hex(random_bytes(32))];
}


function handle(string $a, array $d, array &$paths):array
{
    $uid=(int)($_SESSION['uid']??0);
    $me=$uid?account($uid):null;
    if($a==='state') return workspace($me);
    if($a==='track') return m3Tracking($d,$uid);
    if(in_array($a,['login','register','logout'],true)) return m1Account($a,$d);
    $acl=
    [
        'Customer'=>['book','cancel','read'],'Hub Operator'=>['scan','void','assign'],
        'Rider'=>['attempt'],
        'Administrator'=>['create','toggle']        
    ];
    requireValue($me && in_array($a,$acl[$me['role']]??[],true),'Access denied .Sign in with the appropriate role.');
    return match($a)
    {
        'book'=>m2Book($d, $uid),
        'cancel'=>m2Cancel($d, $uid),
        'scan'=>m3Scan($d,$uid),
        'void'=>m3Void($d,$uid),
        'asign'=>m4Assign($d,$uid),
        'attempt'=>m4Attempt($d,$uid,$paths),
        'read'=>m5Read($d,$uid),
        'create'=>match ($d['kind']??'')
        {
            'hubs'=>m3CreateHub($d,$uid),
            'zones'=>m1CreateZone($d,$uid),
            default=>throw new DomainException("Invalid resource."),
        },
        'toggle'=>($d['kind']??'')=='hubs' ? m3ToggleHub($d,$uid): m1Toggle($d,$uid),
        default=>throw new DomainException('Invalid action.'),
    };
}

function handleInTracksacntion(PDO $connection, string $action, array $data, array &$paths):array
{
    $connection->beginTransaction();
    try
    {
        $result=handle($action, $data,$paths);
        $connection->commit();
        return $result;
    }
    catch(Throwable $error)
    {
        if($connection->inTransaction())$connection->rollBack();
        throw $error;
    }
}

$paths=[];
try
{
    requireValue($_SERVER['REQUEST_METHOD']==='POST'&&str_starts_with($_SERVER['CONTENT_TYPE']??'','application/json'),'Expected a JSON POST.');
    requireValue((int)($_SERVER['CONTENT_LENGTH']??0)<7000000,'Request too large');
    $d=json_decode(file_get_contents('php://input'),true);
    requireValue(is_array($d) && is_String($d['actions']??null),'Invalid requests.');
    $a=$d['actions'];
    if(!in_array($a,['state','track'],true))
        requireValue(hash_equals($_SESSION['token'],$_SERVER['HTTPS_X_PARCELPATH']??''),'Refresh the page and try again.');
    //$db=db();$db->beginTransaction();
    $result=handleInTracksacntion(db(),$a,$d,$paths);
    //$db->commit();
    reply($result);
}
catch(Throwable $e)
{
    //if($db && $db->inTransaction()) $db->rollBack();
    removeCloudProofs($paths);
    if($e instanceof DomainException) reply(['error'=>$e->getMessage()],422);
    error_log('ParcelPath'.get_class($e).'[' .$e->getCode().']');
    $message=
    [
        '23505'=>'A matching record already exists. Refresh the page and check the details.',
        '23514'=>'A required value is missing or out of range.',
        'P0001'=> 'The action does not meeth the shipment, rider or scan rules. Refresh and check its status.',
        '42P01'=>'Please run the ParcelPath PostgreSQL schema first.'
    ];
    reply(['error'=>$message[$e->getCode()]??'Request failed. Check the PHP database connection and private storage configuration.'],400);
}