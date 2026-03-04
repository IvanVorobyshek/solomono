<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Database;
use App\Models\Product;
use App\SortOrder;
use PDO;

class ProductRepository
{
    public function __construct() {}

    /** @return Product[] */
    public function findByCategory(int|null $categoryId, string $sort): array
    {
        $params = [];
        $sql = "SELECT p.id, p.name, p.price, p.created_at
                FROM products p";
        if ($categoryId !== null) {
            $sql .= " INNER JOIN product_category pc ON pc.product_id = p.id AND pc.category_id = ?";
            $params[] = $categoryId;
        }
        $sql .= SortOrder::orderByClause($sort);
        $stmt = Database::get()->prepare($sql);
        $stmt->execute($params);
        $result = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $result[] = new Product(
                (int) $row['id'],
                $row['name'],
                (float) $row['price'],
                $row['created_at'],
            );
        }
        return $result;
    }
}