 <!?php
    namespace App\Filters;

    use CodeIgniter\HTTP\RequestInterface;
    use CodeIgniter\HTTP\ResponseInterface;
    use CodeIgniter\Filters\FilterInterface;

    class Kors implements FilterInterface
    {
        public function before(RequestInterface $request, $arguments=null){
            
            header('Access-Control-Allow-Origin: http://localhost:5173');
            header('Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-with');
            header('Access-Control-Allow-Methods: GET, POST, OPTIONS, PUT, DELETE');
            
            if(strtoupper($request->getMethod())==='OPTIONS'){
                header('Access-Control-Allow-Origin: *');
                header('Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-with');
                header('Access-Control-Allow-Methods: GET, POST, OPTIONS, PUT, DELETE');
                exit();
            }
        }
        public function after(RequestInterface $request, ResponseInterface $response, $arguments=null)
        {

        }
    } 