protected $routeMiddleware = [
    'auth' => \App\Http\Middleware\Authenticate::class,
    'checkLogin' => \App\Http\Middleware\CheckLogin::class,
];

