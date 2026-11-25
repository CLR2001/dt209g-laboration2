<?php
  class Database {
    private ?PDO $connection = null;

    public function __construct(private readonly array $config) {}

    public function connect(): PDO 
    {
      if ($this->connection !== null) {
        return $this->connection;
      }

      $dsn = sprintf(
        'mysql:host=%s;dbname=%s;charset=utf8mb4',
        $this->config['host'],
        $this->config['name']
      );

      try {
        $this->connection = new PDO(
          $dsn,
          $this->config['user'],
          $this->config['pass'],
          [
              PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
              PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
              PDO::ATTR_EMULATE_PREPARES => false,
          ]
        );
      } catch (PDOException $event) {
        throw new RuntimeException('Databasanslutningen misslyckades: ' . $event->getMessage(), 0, $event);
      }

      return $this->connection;
    }

    public function disconnect(): void {
        $this->connection = null;
    }
  }
?>