<?php

namespace App;

use DomainException;
use PDOException;

final class ProductController
{
    /** @var array<string, int> */
    private const TEXT_LIMITS = ['sku' => 40, 'name' => 120, 'category' => 80];

    private Product $products;

    public function __construct()
    {
        $this->products = new Product();
    }

    public function index(): void
    {
        $this->renderIndex();
    }

    public function show(): void
    {
        $this->renderProduct((int) $_GET['id']);
    }

    public function store(): void
    {
        $this->save(null);
    }

    public function update(): void
    {
        $this->save((int) $_POST['id']);
    }

    public function moveStock(): void
    {
        $id = (int) $_POST['id'];
        $values = $this->postValues(['kind', 'quantity', 'reason', 'expected_stock']);
        $kind = $values['kind'];
        $quantity = $this->stockValue($values['quantity']);
        $expectedStock = $this->stockValue($values['expected_stock']);
        if (
            !in_array($kind, ['entry', 'exit', 'adjustment'], true)
            || $quantity === null || ($quantity === 0 && $kind !== 'adjustment')
            || ($kind === 'adjustment' && $expectedStock === null)
            || !$this->validText($values['reason'], 200)
        ) {
            $this->renderProduct(
                $id,
                movementValues: $values,
                movementError: 'Revisa el tipo, la cantidad y el motivo. Solo los ajustes permiten cero unidades.',
                status: 422
            );
            return;
        }

        try {
            $this->products->movement(
                $id,
                $kind,
                $quantity,
                $values['reason'],
                (int) $_SESSION['staff'],
                $expectedStock
            );
        } catch (DomainException $error) {
            $this->renderProduct($id, movementValues: $values, movementError: $error->getMessage(), status: 409);
            return;
        }

        redirectTo('controller=product&action=show&id=' . $id . '&success=stock');
    }

    private function save(?int $id): void
    {
        $values = $this->postValues(['sku', 'name', 'category', 'price', 'minimum_stock']);
        $minimum = $this->stockValue($values['minimum_stock']);
        $price = str_replace(',', '.', $values['price']);
        foreach (self::TEXT_LIMITS as $key => $limit) {
            if (!$this->validText($values[$key], $limit)) {
                $this->catalogError(
                    $id,
                    $values,
                    'Revisa el SKU, el nombre y la categoría y sus límites de longitud.',
                    422
                );
                return;
            }
        }
        if ($minimum === null || preg_match('/\A[0-9]{1,8}(?:\.[0-9]{1,2})?\z/', $price) !== 1) {
            $this->catalogError(
                $id,
                $values,
                'Indica un precio no negativo de hasta ocho cifras enteras y dos decimales, '
                    . 'y un stock mínimo entero válido.',
                422
            );
            return;
        }

        $data = [
            'sku' => $values['sku'],
            'name' => $values['name'],
            'category' => $values['category'],
            'price' => $price,
            'minimum_stock' => $minimum,
        ];

        try {
            if ($id === null) {
                $productId = $this->products->create($data);
            } else {
                $productId = $id;
                if (!$this->products->update($id, $data)) {
                    abortRequest(404, 'Producto no encontrado.');
                }
            }
        } catch (PDOException $exception) {
            if ($exception->getCode() !== '23505') {
                throw $exception;
            }
            $this->catalogError($id, $values, 'Ya existe un producto con ese SKU.', 409);
            return;
        }

        $result = $id === null ? 'created' : 'updated';
        redirectTo('controller=product&action=show&id=' . $productId . '&success=' . $result);
    }

    /** @param array<string, string> $values */
    private function catalogError(?int $id, array $values, string $error, int $status): void
    {
        if ($id === null) {
            $this->renderIndex($values, $error, $status);
            return;
        }
        $this->renderProduct($id, $values, $error, status: $status);
    }

    /** @param array<string, string> $values */
    private function renderIndex(array $values = [], string $error = '', int $status = 200): void
    {
        $q = $_GET['q'] ?? '';
        $category = $_GET['category'] ?? '';
        $lowFilter = $_GET['low'] ?? '';
        if (
            !is_string($q) || preg_match('/\A[^\x00]{0,120}\z/u', $q) !== 1
            || !is_string($category) || preg_match('/\A[^\x00]{0,80}\z/u', $category) !== 1
            || !in_array($lowFilter, ['', '1'], true)
        ) {
            abortRequest(422, 'Revisa los filtros de productos.');
        }
        $q = trim($q);
        $category = trim($category);
        $low = $lowFilter === '1';
        $products = $this->products->search($q, $category, $low);
        $categories = $this->products->categories();
        http_response_code($status);
        require __DIR__ . '/../views/products/index.php';
    }

    /**
     * @param array<string, string>|null $formData
     * @param array<string, string> $movementValues
     */
    private function renderProduct(
        int $productId,
        ?array $formData = null,
        string $formError = '',
        array $movementValues = [],
        string $movementError = '',
        int $status = 200
    ): void {
        $product = $this->products->find($productId);
        if ($product === false) {
            abortRequest(404, 'Producto no encontrado.');
        }
        $formData ??= $product;
        if (
            ($movementValues['kind'] ?? '') === 'adjustment'
            && $this->stockValue($movementValues['expected_stock'] ?? '') !== $product['stock']
        ) {
            $movementValues['quantity'] = '';
        }
        $history = $this->products->history($productId);
        http_response_code($status);
        require __DIR__ . '/../views/products/show.php';
    }

    /**
     * @param list<string> $keys
     * @return array<string, string>
     */
    private function postValues(array $keys): array
    {
        $values = [];
        foreach ($keys as $key) {
            $values[$key] = trim($_POST[$key] ?? '', " \t\r\n");
        }
        return $values;
    }

    private function validText(string $value, int $limit): bool
    {
        return preg_match('/\A[^\x00-\x1F\x7F]{1,' . $limit . '}\z/u', $value) === 1;
    }

    private function stockValue(string $value): ?int
    {
        if (preg_match('/\A[0-9]+\z/', $value) !== 1) {
            return null;
        }
        $number = filter_var(ltrim($value, '0') ?: '0', FILTER_VALIDATE_INT, ['options' => [
            'min_range' => 0,
            'max_range' => 2_147_483_647,
        ]]);
        return $number === false ? null : $number;
    }
}
