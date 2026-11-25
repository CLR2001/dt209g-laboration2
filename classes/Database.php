<?php
  class Database {
    private ?mysqli $connection = null;

    public function __construct(private readonly array $config) {}

    public function connect(): mysqli 
    {
      if ($this->connection !== null) {
        return $this->connection;
      }

      $db = new mysqli(
        $this->config['host'],
        $this->config['user'],
        $this->config['pass'],
        $this->config['name']
      );

      if ($db->connect_error) {
          throw new RuntimeException('Databasanslutningen misslyckades: ' . $db->connect_error);
      }

      $db->set_charset('utf8mb4');
      $this->connection = $db;

      return $this->connection;
    }

    public function disconnect(): void {
      if ($this->connection !== null) {
        $this->connection->close();
        $this->connection = null;
      }
    }
  }
?>