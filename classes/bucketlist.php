<?php 
  require_once __DIR__ . '/BucketListItem.php';
  require_once __DIR__ . '/Database.php';

  class BucketList {
    public function __construct(private readonly PDO $db) {}

    public function getAll(): array {
      $sql = 'SELECT * FROM bucket_list';
    }

    public function add(BucketListItem $item): bool {

      $sql = 'INSERT INTO bucketlist (name, description, priority) VALUES (:name, :description, :priority)';

      

      return true;
    }

    public function delete(int $id): bool {

      return true;
    }
  }
?>  