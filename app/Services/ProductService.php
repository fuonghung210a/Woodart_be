<?php

namespace App\Services;

use App\Events\NewProductNotification;
use App\Models\Product;
use App\Repositories\ProductRepository;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class ProductService
{
    private ProductRepository $productRepository;

    public function __construct(ProductRepository $productRepository)
    {
        $this->productRepository = $productRepository;
    }

    /**
     * Get paginated products with filters
     */
    public function getProducts(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        return $this->productRepository->getPaginatedProducts($filters, $perPage);
    }

    /**
     * Get published products only
     */
    public function getPublishedProducts(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        return $this->productRepository->getPublishedProducts($filters, $perPage);
    }

    /**
     * Get products by category
     */
    public function getProductsByCategory(int $categoryId, array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        return $this->productRepository->getProductsByCategory($categoryId, $filters, $perPage);
    }

    /**
     * Create a new product
     */
    public function createProduct(array $data): Product
    {
        $product = $this->productRepository->create($data);
        event(new NewProductNotification($product));
        return $product;
    }

    /**
     * Get single product
     */
    public function getProduct(int $id): ?Product
    {
        return $this->productRepository->find($id);
    }

    /**
     * Update product
     */
    public function updateProduct(int $id, array $data): bool
    {
        return $this->productRepository->update($id, $data);
    }

    /**
     * Delete product
     */
    public function deleteProduct(int $id): bool
    {
        return $this->productRepository->delete($id);
    }
}
