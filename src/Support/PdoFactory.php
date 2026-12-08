<?php
declare(strict_types=1);

namespace BizStock\Support;

use PDO;

final class PdoFactory
{
    private ?PDO $connection = null;
    private ?DatabasePlatform $platform = null;
    private ?PDO $session = null;

    public function __construct(private readonly Config $config,private readonly bool $readOnlyRequest=false) {}

    public function sharesReadOnlySession(): bool { return $this->readOnlyRequest && $this->config->sessionDriver==='database'; }
    public function sessionConnection(): PDO { return $this->session??=$this->freshConnection(); }

    public function connection(): PDO
    {
        if ($this->connection !== null) {
            return $this->connection;
        }
        return $this->connection = $this->sharesReadOnlySession() ? $this->sessionConnection() : $this->freshConnection();
    }

    public function freshConnection(): PDO
    {
        $started=hrtime(true);
        $options=[PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false, PDO::ATTR_STRINGIFY_FETCHES => false,
            PDO::ATTR_TIMEOUT => $this->config->dbTlsCa!=='' ? 15 : 5];
        if ($this->config->dbTlsCa!=='') {
            $options[\Pdo\Mysql::ATTR_SSL_CA]=$this->config->dbTlsCa;
            $options[\Pdo\Mysql::ATTR_SSL_VERIFY_SERVER_CERT]=true;
        }
        if ($this->config->perfTrace) { $options[PDO::ATTR_STATEMENT_CLASS]=[ProfiledStatement::class,[]]; }
        $class=$this->config->perfTrace?ProfiledPdo::class:PDO::class;
        $pdo = new $class(
            sprintf('mysql:host=%s;port=%d;dbname=%s;charset=utf8mb4',
                $this->config->dbHost, $this->config->dbPort, $this->config->dbName),
            $this->config->dbUser,
            $this->config->dbPassword,
            $options,
        );
        RequestProfile::connection((hrtime(true)-$started)/1e6);
        // Only constant connector metadata uses direct COM_QUERY. Application
        // statements retain native prepares, restored before exposing PDO.
        $pdo->setAttribute(PDO::ATTR_EMULATE_PREPARES,true);
        try {
        if ($this->config->dbTlsCa!=='') {
            $tls=$pdo->query("SHOW SESSION STATUS LIKE 'Ssl_cipher'")->fetch();
            if (!$tls || ($tls['Value']??'')==='') { throw new \RuntimeException('Database TLS is required.'); }
        }
        $server = $pdo->query('SELECT VERSION() AS version, @@version_comment AS comment')->fetch();
        $platform = DatabasePlatform::detect($server['version'], $server['comment'],
            $this->config->dbTarget, $this->config->environment);
        $platform->configure($pdo);
        $this->platform = $platform;
        } finally { $pdo->setAttribute(PDO::ATTR_EMULATE_PREPARES,false); }
        if ($this->config->dbTiming) {
            // Private operational timing only: never include SQL, addresses or credentials.
            error_log(json_encode(['event'=>'database.connection','configured_ms'=>round((hrtime(true)-$started)/1000000,2)],JSON_THROW_ON_ERROR));
        }
        return $pdo;
    }

    public function platform(): DatabasePlatform
    {
        $this->connection();
        return $this->platform;
    }
}
