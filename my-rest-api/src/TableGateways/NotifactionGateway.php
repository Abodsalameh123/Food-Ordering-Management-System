<?php
namespace Src\TableGateways;

use PDO;

class NotifactionGateway
{
    private $db;

    public function __construct($db)
    {
        $this->db = $db;
    }

    public function findAll()
    {
        $statement = $this->db->query('SELECT * FROM notifications');

        return $statement->fetchAll(PDO::FETCH_ASSOC);
    }
    public function insert(array $input)
    {
        $statement = $this->db->prepare(
            'INSERT INTO notifications
        (order_id, title)
        VALUES
        (:order_id, :title)'
        );

        return $statement->execute([
            'order_id' => (int) $input['order_id'],
            'title' => $input['title']
        ]);
    }
    public function update($id)
    {
        $statement = $this->db->prepare(
            'UPDATE notifications
         SET is_read = 1
         WHERE id = :id'
        );

        return $statement->execute([
            'id' => (int) $id
        ]);
    }
}
