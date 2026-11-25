<?php 
  class BucketList {
    public function __construct(private readonly PDO $db) {}

    public function getAll(): array {
      $stmt = $this->db->prepare('SELECT * FROM bucket_list ORDER BY priority DESC, created_at DESC');
      $stmt->execute();

      return $stmt->fetchAll();
    }

    public function add(BucketListItem $item): bool {

      $stmt = $this->db->prepare(
          'INSERT INTO bucket_list (name, description, priority) VALUES (:name, :description, :priority)'
      );

      return $stmt->execute([
        'name' => trim($item->name),
        'description' => trim($item->description),
        'priority' => $item->priority
      ]);
    }

    public function delete(int $id): bool {
      $stmt = $this->db->prepare('DELETE FROM bucket_list WHERE id = :id');

      return $stmt->execute(['id' => $id]);
    }
  }