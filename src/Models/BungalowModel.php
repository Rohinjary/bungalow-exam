<?php
declare(strict_types=1);

namespace Bungalows\Models;

use PDO;

class BungalowModel
{
    public function __construct(private PDO $db)
    {
    }

    public function trouver(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM bungalow WHERE id = ?');
        $stmt->execute([$id]);
        $bungalow = $stmt->fetch();
        return $bungalow ?: null;
    }
}