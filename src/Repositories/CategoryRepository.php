<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Database;
use App\Models\Category;
use PDO;

class CategoryRepository
{
    public function __construct() {}

    /** @return Category[] */
    public function findAllWithProductsCount(): array
    {
        $sql = "SELECT c.id, c.name, COUNT(pc.product_id) AS products_count
                FROM categories c
                LEFT JOIN product_category pc ON pc.category_id = c.id
                GROUP BY c.id
                ORDER BY c.id";
        $stmt = Database::get()->query($sql);
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $result = [];
        foreach ($rows as $row) {
            $result[] = new Category(
                (int) $row['id'],
                $row['name'],
                (int) $row['products_count'],
            );
        }
        return $result;
    }
}