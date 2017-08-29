<?php

namespace App\Http\Middleware;

use Illuminate\Config\Repository as Config;
use GuzzleHttp\Client;
use Closure;

class React
{
	/**
     * Request Path.
     * @var string
     */
    protected $path;

    /**
     * Request Query String.
     * @var array
     */
    protected $query;

    /**
     * Response Object.
     * @var \Illuminate\Http\Response
     */
    protected $response;

    /**
     * View Object.
     * @var \Illuminate\View\View
     */
    protected $view;

    /**
     * Config Object.
     * @var \Illuminate\Config\Repository
     */
    protected $config;

    /**
     * New React Compiler Middleware.
     *
     * @param  \Illuminate\Config\Repository  $config
     * @return void
     */
    public function __construct(Config $config)
    {
        $this->config = $config;
    }

    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle($request, Closure $next)
    {
		$this->path = $request->path();
		$this->query = $request->query();
		$this->response = $next($request);
		$this->view = $this->response->getOriginalContent();

		if (!is_a($this->view, 'Illuminate\View\View')) {
			throw new \InvalidArgumentException('React Compiler Middleware expects an instance of Illuminate\View\View.');
		}

		return $this->compile();
    }

    /**
     * Make an HTTP request to the React compiler. Return the
     * compiled view string.
     *
     * @return \Illuminate\Http\Response
     */
    protected function compile()
    {
        $content = $this->getResponse();
        $contents = !is_object($content) ? compact('content') : $content;
        foreach ($contents as $key => $value) {
            $this->view->with($key, $value);
        }
        return $this->response->setContent($this->view);
    }

    /**
     * Make HTTP request to the React compiler URL.
     *
     * @param  \GuzzleHttp\Client  $client
     * @return string|object|null
     */
    protected function getResponse(Client $client = null)
    {
        $client = $client ?: new Client;
        try {
            $content = $client->request('POST', $this->getCompilerUrl(), [
                'query' => $this->query,
                'json' => $this->view->getData(),
                'connect_timeout' => $this->config->get('react.connect_timeout', 0),
                'timeout' => $this->config->get('react.timeout', 0)
            ])
            ->getBody()
            ->getContents();

            if ($this->isJson($content)) {
                $content = json_decode($content);
            }
        } catch (Exception $e) {
            $content = null;
        }
        return $content;
    }

    /**
     * Get the React compiler URL.
     *
     * @return string
     */
    protected function getCompilerUrl()
    {
        $host = $this->config->get('react.host', 'localhost');
        $port = $this->config->get('react.port', 3000);
        $path = $this->path;
        if ($path and substr($path, 0, 1) !== '/') {
            $path = '/' . $path;
        }
        return $host . ':' . $port . $path;
    }

    /**
     * Is the given string JSON?
     *
     * @param  string  $string
     * @return boolean
     */
    protected function isJson($string)
    {
        json_decode($string);
        return json_last_error() == JSON_ERROR_NONE;
    }
}
