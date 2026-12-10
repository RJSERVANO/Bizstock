<?php
declare(strict_types=1);

namespace BizStock\Http;

use BizStock\Http\Controllers\FoundationController;
use BizStock\Http\Controllers\PreviewController;
use BizStock\Support\Config;
use BizStock\Support\ApiInput;

final readonly class Application
{
    public function __construct(private Config $config) {}

    public function handle(string $method, string $uri, string $requestId): Response
    {
        $factory=new \BizStock\Support\PdoFactory($this->config,in_array($method,['GET','HEAD'],true));
        $sessions=new \BizStock\Support\SessionManager($this->config,$factory);
        $auth=new \BizStock\Services\AuthService($factory,$sessions);
        $response=$this->dispatch($method,$uri,$requestId,$factory,$sessions,$auth);
        if($method!=='GET'||$response->status!==200||!str_starts_with($response->headers['Content-Type']??'','text/html'))return $response;
        $requests=\BizStock\Support\InitialPageData::requests($response->body,$uri,$this->config->basePath);
        if (!$requests) return $response;
        // Let the preload scanner fetch assets during database reads. Publish forms and their
        // initial data together so controls cannot be used before their handlers are ready.
        $end = strrpos($response->body, '</body>');
        if ($end === false) return $response;
        $initialData = function () use ($requests, $requestId, $factory, $sessions, $auth): string {
            $read = function () use ($requests, $requestId, $factory, $sessions, $auth): array {
                $payload = [];
                foreach ($requests as $request) {
                    try {
                        $result = $this->dispatch('GET', $this->config->url('/api/v1'.$request), $requestId, $factory, $sessions, $auth);
                        if ($result->status === 200) $payload[$request] = json_decode($result->body, false, 512, JSON_THROW_ON_ERROR);
                    } catch (\Throwable) {
                        // The normal client GET supplies retry and error feedback for a failed read.
                    }
                }
                return $payload;
            };
            try {
                $payload = count($requests) === 2 && str_starts_with($requests[0], '/dashboard?')
                    ? \BizStock\Support\ReadSnapshot::run($factory->connection(), $read) : $read();
            } catch (\PDOException) {
                return ''; // Let the normal client read present the failure and retry controls.
            }
            if (!$payload) return '';
            $json = \BizStock\Support\Ui::escape(json_encode($payload, JSON_THROW_ON_ERROR | JSON_INVALID_UTF8_SUBSTITUTE));
            return '<template id="initial-page-data">'.$json.'</template>';
        };
        $tail = substr($response->body, $end);
        if (!$this->config->streamResponses) {
            return new Response(200, substr($response->body, 0, $end).$initialData().$tail, $response->headers);
        }
        $head = strpos($response->body, '</head>');
        $split = $head === false ? 0 : $head + strlen('</head>');
        $body = substr($response->body, $split, $end - $split);
        return new Response(200, substr($response->body, 0, $split), $response->headers, static fn() => $body.$initialData().$tail);
    }

    private function dispatch(string $method,string $uri,string $requestId,\BizStock\Support\PdoFactory $factory,\BizStock\Support\SessionManager $sessions,\BizStock\Services\AuthService $auth): Response
    {
        $path = explode('?', $uri, 2)[0];
        if ($path === '' || $path[0] !== '/' || preg_match('/[\x00-\x20\x7f]/', $path)) {
            throw new HttpException(400, 'BAD_REQUEST', 'Invalid request path.');
        }
        if ($this->config->basePath !== '') {
            if ($path === $this->config->basePath) {
                return new Response(308, '', ['Location' => $this->config->url('/')]);
            }
            if (!str_starts_with($path, $this->config->basePath . '/')) {
                throw new HttpException(404, 'NOT_FOUND', 'Route not found.');
            }
            $path = substr($path, strlen($this->config->basePath));
        }
        $preview = str_starts_with($path, '/preview/') && $this->config->environment !== 'production';
        $authController=new \BizStock\Http\Controllers\AuthController($auth,$sessions,$this->config);
        $lookups=new \BizStock\Http\Controllers\LookupController($auth,$sessions,new \BizStock\Services\LookupService($factory),$this->config);
        if($path==='/api/v1' || str_starts_with($path,'/api/v1/')){
            $router=new ApiRouter();
            $counts=new Controllers\StockCountController($factory,$auth,$sessions);
            $router->add('/api/v1/stock-counts',['GET','POST'],fn():Response=>$counts->handle($method,null,null,null,$uri,$requestId));
            $router->add('/api/v1/stock-counts/{id}',['GET'],fn(array $p):Response=>$counts->handle($method,$p['id'],null,null,$uri,$requestId));
            $router->add('/api/v1/stock-counts/{id}/lines/{product_id}',['PATCH'],fn(array $p):Response=>$counts->handle($method,$p['id'],$p['product_id'],null,$uri,$requestId));
            foreach(['submit','approve','cancel','return_to_draft'] as $action)$router->add('/api/v1/stock-counts/{id}/'.$action,['POST'],fn(array $p):Response=>$counts->handle($method,$p['id'],null,$action,$uri,$requestId));
            $router->add('/api/v1/analytics',['GET'],function()use($auth,$factory,$uri):Response{$actor=$auth->current();Authorization::requireRole($actor,['Admin','Staff']);$query=ApiInput::query(explode('?',$uri,2)[1]??'',['period','date_from','date_to','group','page','per_page']);$r=(new \BizStock\Services\AnalyticsService($factory->connection()))->read($query,$actor['role']);return Response::success($r['data'],$r['meta']);});
            $router->add('/api/v1/products/{id}/unit',['PATCH'],function(array $params)use($auth,$sessions,$factory,$uri,$requestId):Response{$actor=$auth->current();Authorization::requireRole($actor,['Admin']);$sessions->verifyCsrf();ApiInput::query(explode('?',$uri,2)[1]??'',[]);return Response::success((new \BizStock\Services\ProductService($factory->connection()))->classify($params['id'],ApiInput::body(['unit_code','expected_version']),$actor,$requestId));});
            $router->add('/api/v1/history/actors',['GET'],function()use($auth,$factory,$uri):Response{$actor=$auth->current();Authorization::requireRole($actor,['Admin','Staff']);$query=ApiInput::query(explode('?',$uri,2)[1]??'',['q','page','per_page','sort','direction']);$r=(new \BizStock\Repositories\HistoryActorRepository($factory->connection()))->listing($query);return Response::success($r['data'],$r['meta']);});
            $router->add('/api/v1/products/{id}/restore',['POST'],function(array $params)use($auth,$sessions,$factory,$uri,$requestId):Response{$actor=$auth->current();Authorization::requireRole($actor,['Admin']);$sessions->verifyCsrf();ApiInput::query(explode('?',$uri,2)[1]??'',[]);return Response::success((new \BizStock\Services\ProductService($factory->connection()))->restore($params['id'],ApiInput::body(['expected_version']),$actor,$requestId));});
            $images=new Controllers\ImageController($this->config,$factory,$auth,$sessions);
            $profile=new Controllers\ProfileController($factory,$auth,$sessions);
            $router->add('/api/v1/account/profile',['PATCH'],fn():Response=>$profile->handle($uri,$requestId));
            $router->add('/api/v1/account/photo',['GET','POST','DELETE'],fn():Response=>$images->handle($method,null,$uri,$requestId));
            $router->add('/api/v1/products/{id}/image',['GET','POST','DELETE'],fn(array $params):Response=>$images->handle($method,$params['id'],$uri,$requestId));
            $router->add('/api/v1/health',['GET','HEAD'],function()use($uri):Response{
                ApiInput::query(explode('?',$uri,2)[1]??'',[]);
                return (new FoundationController($this->config))->health();
            });
            foreach (['/api/v1/auth/csrf'=>'GET','/api/v1/auth/login'=>'POST','/api/v1/auth/logout'=>'POST',
                '/api/v1/auth/me'=>'GET','/api/v1/account/password'=>'PATCH'] as $route=>$verb) {
                $router->add($route,[$verb],function()use($authController,$route,$requestId,$uri):Response{
                    ApiInput::query(explode('?',$uri,2)[1]??'',[]);
                    return $authController->handle($route,$requestId);
                });
            }
            foreach (Authorization::plannedRoutes() as $route=>$permissions) {
                if(str_starts_with($route,'/api/v1/users')||$route==='/api/v1/audit-events'){$users=new Controllers\UserController($factory,$auth,$sessions);$router->add($route,array_keys($permissions),fn(array $params):Response=>$users->handle($method,$params['id']??null,$uri,$requestId,$route==='/api/v1/audit-events',str_ends_with($route,'/password-reset')));continue;}
                if(preg_match('~^/api/v1/reports/(inventory|transactions)$~D',$route,$reportRoute)){$reports=new Controllers\ReportController($factory,$auth);$report=$reportRoute[1];$router->add($route,['GET'],fn():Response=>$reports->handle($report,$uri));continue;}
                if($route==='/api/v1/dashboard'){$dashboard=new Controllers\DashboardController($factory,$auth);$router->add($route,['GET'],fn():Response=>$dashboard->handle($uri));continue;}
                if(in_array($route,['/api/v1/products','/api/v1/products/{id}'],true)) {
                    $products=new \BizStock\Http\Controllers\ProductController($factory,$auth,$sessions);
                    $router->add($route,array_keys($permissions),fn(array $params):Response=>$products->handle($method,$params['id']??null,$uri,$requestId));continue;
                }
                if(in_array($route,['/api/v1/transactions','/api/v1/transactions/{id}'],true)) {
                    $stock=new \BizStock\Http\Controllers\StockController($factory,$auth,$sessions);
                    $router->add($route,array_keys($permissions),fn(array $params):Response=>$stock->handle($method,$params['id']??null,$uri));continue;
                }
                if(preg_match('~^/api/v1/(categories|suppliers)(?:/\{id\})?$~D',$route,$lookup)) {
                    $resource=$lookup[1];
                    $router->add($route,array_keys($permissions),fn(array $params):Response=>$lookups->handle($resource,$method,$params['id']??null,$uri,$requestId));
                    continue;
                }
                $router->add($route,array_keys($permissions),function()use($auth,$sessions,$permissions,$method,$route,$uri):Response{
                    $user=$auth->current(); Authorization::requireRole($user,$permissions[$method]);
                    if (!in_array($method,['GET','HEAD'],true)) { $sessions->verifyCsrf(); }
                    if ($user['role']==='Viewer' && $route==='/api/v1/products') {
                        $query=ApiInput::query(explode('?',$uri,2)[1]??'',['q','category_id','supplier_id','active','stock_status','page','per_page','sort','direction']);
                        if (isset($query['supplier_id']) || in_array($query['sort']??'',['price','supplier_id','supplier_name'],true)) {
                            throw new HttpException(403,'FORBIDDEN','Access denied.');
                        }
                    }
                    if ($user['role']==='Staff' && $route==='/api/v1/transactions' && $method==='POST') {
                        $body=ApiInput::body(['product_id','type','quantity','notes','correction_of_transaction_id']);
                        if (array_key_exists('correction_of_transaction_id',$body)) { throw new HttpException(403,'FORBIDDEN','Access denied.'); }
                    }
                    throw new HttpException(404,'NOT_FOUND','Route not found.');
                });
            }
            return $router->dispatch($method,$path);
        }
        if(in_array($path,['/dashboard','/movements','/history','/reports/inventory','/reports/transactions','/users','/audit-events','/help','/analytics','/stock-counts'],true)){
            if(!in_array($method,['GET','HEAD'],true)){throw new HttpException(405,'METHOD_NOT_ALLOWED','Method not allowed.',[],['Allow'=>'GET, HEAD']);}
            return (new Controllers\BusinessPageController($this->config,$auth))->page(str_starts_with($path,'/reports/')?'reports':substr($path,1),$path==='/reports/transactions'?1:null,$uri);
        }
        if($path==='/products'||$path==='/products/new'||preg_match('~^/products/([1-9][0-9]*)/edit$~D',$path,$productPage)){
            if(!in_array($method,['GET','HEAD'],true)){throw new HttpException(405,'METHOD_NOT_ALLOWED','Method not allowed.',[],['Allow'=>'GET, HEAD']);}
            return (new Controllers\BusinessPageController($this->config,$auth))->page($path==='/products'?'products':'product-form',isset($productPage[1])?ApiInput::integer($productPage[1],'id',1):null,$uri);
        }
        if(in_array($path,['/categories','/suppliers'],true)) {
            if(!in_array($method,['GET','HEAD'],true)){throw new HttpException(405,'METHOD_NOT_ALLOWED','Method not allowed.',[],['Allow'=>'GET, HEAD']);}
            ApiInput::query(explode('?',$uri,2)[1]??'',[]); return $lookups->page(substr($path,1));
        }
        if (in_array($path,['/login','/account'],true)) {
            if (!in_array($method,['GET','HEAD'],true)) { throw new HttpException(405,'METHOD_NOT_ALLOWED','Method not allowed.',[],['Allow'=>'GET, HEAD']); }
            $query=ApiInput::query(explode('?',$uri,2)[1]??'',$path==='/login'?['role']:[]);
            $hint=isset($query['role'])?ApiInput::choice($query['role'],'role',['Admin','Staff','Viewer']):'';
            return $authController->page(substr($path,1),$hint);
        }
        if (!$preview && $path!=='/') {
            throw new HttpException(404, 'NOT_FOUND', 'Route not found.');
        }
        if (!in_array($method, ['GET', 'HEAD'], true)) {
            throw new HttpException(405,'METHOD_NOT_ALLOWED','Method not allowed.',[],['Allow'=>'GET, HEAD']);
        }
        if ($preview) {
            return (new PreviewController($this->config))->show($path, $uri);
        }
        $controller = new FoundationController($this->config,$auth);
        return $controller->home();
    }
}
