<?php
declare(strict_types=1);

function parcelConfig():array
{
    static $config=null;
    if($config !==null) return $config;

    $localFile=__DIR__.'/config/local.php';
    $useLocal = in_array(PHP_SAPI,['cli','cli-server'],true) && getenv('RENDER') !== 'true' && is_file($localFile);
    $local=[];
    $error='';
    if($useLocal)
        {
            try
            {
                $values=require $localFile;
                if(!is_array($values))
                    {
                        throw new UnexpectedValueException();
                    }
                $local=$values;
            }
            catch(Throwable $e)
            {
                $error = 'Check config.local.php. It must return a php array';
            }
        }

    $read=static function (string $key) use ($useLocal,$local):string
    {
        $value=$useLocal ? ($local[$key]??'') : getenv($key);
        return is_String($value) || is_int($value)? (string)$value:'';
    };
    $dsn =trim($read('PP_DSN'));
    if($dsn!=='')
        {
            $user=trim($read('PP_USER'));
            $password=$read('PP_PASSWORD');
            if(!str_starts_with($dsn, 'pgsql:') || !preg_match('/(?:^pgsql:|;)\s*host\s*=\s*[^;\s]+/i', $dsn))
                {
                    $erroe='PP_DSN must start with pgsql: and specify a host';
                }
            elseif($user === '' || $password==='')
                {
                    $error='Set PP_USER and PP_PASSWORD together with PP_DSN';
                }
        }
    else
        {
            $host = trim($read('DB_HOST'));
            $port = trim($read('DB_PORT')) ?: '5432';
            $database = trim($read('DB_DATABASE')) ?: 'postgres';
            $user = trim($read('DB_USERNAME'));
            $password = $read('DB_PASSWORD');

            if ($error === '') 
                {
                    if ($host === '' || $user === '' || $password === '') 
                        {
                            $error = 'Set DB_HOST, DB_USERNAME and DB_PASSWORD, or use PP_DSN, PP_USER and PP_PASSWORD.';
                        } 
                        elseif (!preg_match('/^[a-z0-9._-]+$/iD', $host) || !preg_match('/^[a-z0-9_-]+$/iD', $database)) 
                            {
                                $error = 'Check DB_HOST and DB_DATABASE. Use the pooler hostname without a URL, port or path.';
                            } 
                        elseif (!preg_match('/^[0-9]{1,5}$/D', $port) || (int)$port < 1 || (int)$port > 65535) 
                            {
                                $error = 'Check DB_PORT. Session pooler normally uses 5432.';
                            } 
                        else 
                            {
                                $dsn = "pgsql:host={$host};port={$port};dbname={$database};sslmode=require";
                            }
                    }
        }

    return $config = 
    [
        'dsn' => $dsn,
        'user' => $user,
        'password' => $password,
        'storageUrl' => rtrim(trim($read('PP_SUPABASE_URL')), '/'),
        'storageKey' => trim($read('PP_STORAGE_KEY')),
        'proofBucket' => 'parcelpath-proofs',
        'httpsOnly' => $read('PP_HTTPS_ONLY') === '1',
        'timezone' => 'Asia/Kuala_Lumpur',
        'configError' => $error,
        'source' => $useLocal ? 'config.local.php' : 'environment',
    ];
}