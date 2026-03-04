<?php

declare(strict_types=1);

namespace App;

use App\Database;
use PDO;

class CategoryTreeBuilder
{
    public const DEFAULT_TABLE = 'categories_test';

    public function __construct() {}

    public function build(): array
    {
        $sql = "SELECT categories_id, parent_id FROM " . self::DEFAULT_TABLE;
        $stmt = Database::get()->query($sql);
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $byParent = [];
        foreach ($rows as $row) {
            $parentId = (int) $row['parent_id'];
            $categoryId = (int) $row['categories_id'];
            if (!isset($byParent[$parentId])) {
                $byParent[$parentId] = [];
            }
            $byParent[$parentId][] = $categoryId;
        }

        $rootIds = $byParent[0] ?? [];
        $tree = [];
        foreach ($rootIds as $id) {
            $tree[$id] = $this->buildNode($id, $byParent);
        }
        return $tree;
    }

    private function buildNode(int $id, array $byParent): array|int
    {
        $childIds = $byParent[$id] ?? [];
        if ($childIds === []) {
            return $id;
        }
        $node = [];
        foreach ($childIds as $childId) {
            $node[$childId] = $this->buildNode($childId, $byParent);
        }
        return $node;
    }
}