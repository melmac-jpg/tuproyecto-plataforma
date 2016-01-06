<?php

namespace App\Handlers\Events;

use Illuminate\Contracts\Auth\Guard;
use Illuminate\Session\DatabaseSessionHandler;
use Illuminate\Database\ConnectionInterface;
use Illuminate\Contracts\Container\Container;

use Session, Request;

class SessionDatabaseHandler extends DatabaseSessionHandler
{
    /**
     * The container instance.
     *
     * @var \Illuminate\Contracts\Container\Container
     */
    protected $container;

    /**
     * Create a new database session handler instance.
     *
     * @param  \Illuminate\Database\ConnectionInterface  $connection
     * @param  string  $table
     * @param  \Illuminate\Contracts\Container\Container|null  $container
     * @return void
     */
    public function __construct(ConnectionInterface $connection, $table, Container $container = null)
    {
        $this->table = $table;
        $this->container = $container;
        $this->connection = $connection;
    }

    /**
     * {@inheritDoc}
     */
    public function write($sessionId, $data)
    {
        $payload = $this->getDefaultPayload($data);
        if ($this->exists) {
            $this->getQuery()->where('id', $sessionId)->update($payload);
        } else {
            $payload['id'] = $sessionId;
            $this->getQuery()->insert($payload);
        }
        $this->exists = true;
    }

    /**
     * Get the default paylaod for the session.
     *
     * @param  string  $data
     * @return array
     */
    protected function getDefaultPayload($data)
    {
        $payload = ['payload' => base64_encode($data), 'last_activity' => time()];
        if (! $container = $this->container) {
            return $payload;
        }
        if ($container->bound(Guard::class)) {
            $payload['codigo_usuario'] = $container->make(Guard::class)->id();
        }
        if ($container->bound('request')) {
            $payload['ip_address'] = $container->make('request')->ip();
            $payload['user_agent'] = substr(
                (string) $container->make('request')->header('User-Agent'), 0, 500
            );
        }
        return $payload;
    }
}
