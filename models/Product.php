<?php

namespace App;

use DomainException;
use PDO;
use Throwable;

/**
 * @phpstan-type ProductData array{sku: string, name: string, category: string, price: string, minimum_stock: int}
 * @phpstan-type ProductRow array{
 *     id: int, sku: string, name: string, category: string, price: string, minimum_stock: int, stock: int
 * }
 * @phpstan-type MovementRow array{
 *     kind: string, stock_before: int, stock_after: int, reason: string, operator: string, created_at: string
 * }
 */
final class Product
{
    private const CATALOG = 'SELECT id, sku, name, category, price, minimum_stock, stock FROM products';

    private const MAX_STOCK = 2_147_483_647;

    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    /** @param ProductData $data */
    public function create(array $data): int
    {
        $stmt = $this->db->prepare(
            'INSERT INTO products (sku, name, category, price, minimum_stock, stock)
             VALUES (:sku, :name, :category, :price, :minimum_stock, 0)
             RETURNING id'
        );
        $stmt->execute($this->catalogParams($data));
        return (int) $stmt->fetchColumn();
    }

    /** @param ProductData $data */
    public function update(int $id, array $data): bool
    {
        $stmt = $this->db->prepare(
            'UPDATE products SET sku = :sku, name = :name, category = :category,
                                  price = :price, minimum_stock = :minimum_stock
             WHERE id = :id'
        );
        $stmt->execute(['id' => $id] + $this->catalogParams($data));
        return $stmt->rowCount() === 1;
    }

    /** @return ProductRow|false */
    public function find(int $id): array|false
    {
        $stmt = $this->db->prepare(self::CATALOG . ' WHERE id = :id');
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    }

    /** @return list<ProductRow> */
    public function search(string $q, string $category, bool $low): array
    {
        $q = trim($q);
        $filters = [];
        $params = [];
        if ($q !== '') {
            $filters[] = '(strpos(lower(sku), lower(:sku_query)) > 0 OR strpos(lower(name), lower(:name_query)) > 0)';
            $params = ['sku_query' => $q, 'name_query' => $q];
        }
        if ($category !== '') {
            $filters[] = 'category = :category';
            $params['category'] = $category;
        }
        if ($low) {
            $filters[] = 'stock <= minimum_stock';
        }

        $sql = self::CATALOG;
        if ($filters !== []) {
            $sql .= ' WHERE ' . implode(' AND ', $filters);
        }
        $stmt = $this->db->prepare($sql . ' ORDER BY lower(name), id');
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    /** @return list<string> */
    public function categories(): array
    {
        $stmt = $this->db->query('SELECT DISTINCT category FROM products ORDER BY category');
        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    }

    /** @return list<MovementRow> */
    public function history(int $id): array
    {
        $stmt = $this->db->prepare(
            'SELECT pm.kind, pm.stock_before, pm.stock_after, pm.reason, s.username AS operator, pm.created_at
             FROM product_movements pm
             JOIN staff_users s ON s.id = pm.staff_id
             WHERE pm.product_id = :id
             ORDER BY pm.created_at DESC, pm.id DESC'
        );
        $stmt->execute(['id' => $id]);
        return $stmt->fetchAll();
    }

    public function movement(
        int $product,
        string $kind,
        int $quantity,
        string $reason,
        int $staff,
        ?int $expectedStock = null
    ): void {
        if (!in_array($kind, ['entry', 'exit', 'adjustment'], true)) {
            throw new DomainException('El tipo de movimiento no es válido.');
        }
        if ($quantity < 0 || ($quantity === 0 && $kind !== 'adjustment')) {
            throw new DomainException('La cantidad debe ser positiva en entradas y salidas, y no negativa en ajustes.');
        }
        if ($quantity > self::MAX_STOCK) {
            throw new DomainException('La cantidad supera el máximo de existencias permitido.');
        }
        if (trim($reason) === '') {
            throw new DomainException('Indica el motivo del movimiento.');
        }

        $this->db->beginTransaction();
        try {
            $stmt = $this->db->prepare('SELECT stock FROM products WHERE id = :id FOR UPDATE');
            $stmt->execute(['id' => $product]);
            $before = $stmt->fetchColumn();
            if ($before === false) {
                throw new DomainException('El producto no existe.');
            }

            $after = $this->stockAfter($kind, (int) $before, $quantity, $expectedStock);
            $stmt = $this->db->prepare('UPDATE products SET stock = :stock WHERE id = :id');
            $stmt->execute(['stock' => $after, 'id' => $product]);

            $stmt = $this->db->prepare(
                'INSERT INTO product_movements
                    (product_id, kind, stock_before, stock_after, reason, staff_id, created_at)
                 VALUES (:product, :kind, :before, :after, :reason, :staff, clock_timestamp())'
            );
            $stmt->execute([
                'product' => $product,
                'kind' => $kind,
                'before' => $before,
                'after' => $after,
                'reason' => $reason,
                'staff' => $staff,
            ]);
            $this->db->commit();
        } catch (Throwable $error) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            throw $error;
        }
    }

    /**
     * @param 'entry'|'exit'|'adjustment' $kind
     */
    private function stockAfter(string $kind, int $before, int $quantity, ?int $expectedStock): int
    {
        if ($kind === 'adjustment') {
            if ($expectedStock === null) {
                throw new DomainException('Indica las existencias consultadas antes del ajuste.');
            }
            if ($before !== $expectedStock) {
                throw new DomainException('Las existencias cambiaron. Actualiza la ficha antes de ajustar.');
            }
            if ($before === $quantity) {
                throw new DomainException('El ajuste debe cambiar las existencias.');
            }
            return $quantity;
        }
        if ($kind === 'exit') {
            if ($quantity > $before) {
                throw new DomainException('No hay existencias suficientes para registrar la salida.');
            }
            return $before - $quantity;
        }
        if ($quantity > self::MAX_STOCK - $before) {
            throw new DomainException('La entrada supera el máximo de existencias permitido.');
        }
        return $before + $quantity;
    }

    /**
     * @param ProductData $data
     * @return ProductData
     */
    private function catalogParams(array $data): array
    {
        return [
            'sku' => $data['sku'],
            'name' => $data['name'],
            'category' => $data['category'],
            'price' => $data['price'],
            'minimum_stock' => $data['minimum_stock'],
        ];
    }
}
