<?php
declare(strict_types=1);

namespace Tensekai\Adapters\Symfony;

use Symfony\Component\HttpFoundation\Request;

/** @internal Buffered snapshot ABI: only inside an independently qualified Zend/K128 world.
 * The engine owns admission, verified restoration and retirement on failure.
 * This is not a general persistent PHP loop or the native SAPI serve() path.
 */
final class SnapshotDispatcher
{
    public static function dispatch(\Symfony\Component\HttpKernel\Kernel $kernel, string $method,string $uri,string $body,array $headers, ?callable $resetCount=null):array{
        $server=['SERVER_PROTOCOL'=>'HTTP/1.1','SERVER_NAME'=>'localhost','SERVER_PORT'=>80,'HTTP_HOST'=>'localhost','REMOTE_ADDR'=>'127.0.0.1'];
        $cookies=[];$form=[];
        foreach($headers as [$name,$value]){
            $key=strtoupper(str_replace('-','_',$name));
            if($key==='CONTENT_TYPE'||$key==='CONTENT_LENGTH')$server[$key]=$value;
            else $server['HTTP_'.$key]=$value;
            if($key==='COOKIE')foreach(explode(';',$value) as $part){
                $kv=explode('=',trim($part),2);
                if(count($kv)===2)$cookies[urldecode($kv[0])]=urldecode($kv[1]);
            }
        }
        if($method==='POST'&&str_starts_with($server['CONTENT_TYPE']??'','application/x-www-form-urlencoded'))parse_str($body,$form);
        $request=Request::create($uri,$method,$form,$cookies,[],$server,$body);
        static $detail=null;$detail??=getenv('TENSEI_DETAIL')==='1';
        if($detail){
            $before=$resetCount ? $resetCount() : 0;$t=hrtime(true);
        }
        $response=$kernel->handle($request);
        if($detail)$handle=hrtime(true)-$t;
        $streamed=false;
        try {
            if(!is_string($response->getContent())){
                if(!function_exists('tensekai_snapshot_stream'))throw new \RuntimeException('Streaming unsupported');
                if($request->isMethod('HEAD')||in_array($response->getStatusCode(),[204,205,304],true)){
                    $content='';
                }else{
                    $out=[];
                    foreach($response->headers->all() as $name=>$values)foreach($values as $value)$out[]=[$name,$value];
                    $streamed=true;
                    $ok=\tensekai_snapshot_stream($response->getStatusCode(),$out,static fn()=>$response->sendContent());
                    $content='';
                    if(!$ok)$out=[];
                }
            }
        } finally {
            if($detail)$t=hrtime(true);
            $kernel->terminate($request,$response);
            if($detail){$terminate=hrtime(true)-$t;$resets=$resetCount ? $resetCount()-$before : 0;}
        }
        if($streamed&&!$ok)return [500,[],''];
        if(!$streamed){
            $content=$response->getContent();
            if(!is_string($content))$content='';
            $out=[];
            foreach($response->headers->all() as $name=>$values)foreach($values as $value)$out[]=[$name,$value];
        }
        return $detail?[$response->getStatusCode(),$out,$content,[$handle,$terminate,$resets]]:[$response->getStatusCode(),$out,$content];
    }
}
