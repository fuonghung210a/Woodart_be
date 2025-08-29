<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Api\Controller;
use App\Http\Resources\ProductResource;
use App\Repositories\Pagination;
use App\Services\ProductService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    private ProductService $productService;

    public function __construct(ProductService $productService)
    {
        $this->productService = $productService;
    }

    /**
     * Display a listing of products with pagination and filters
     */
    public function index(Request $request): JsonResponse
    {
        try {
            $filters = [
                'page' => $request->query('page'),
                'search' => $request->query('search'),
                'is_published' => $request->query('is_published'),
                'category_id' => $request->query('category_id'),
                'sort_by' => $request->query('sort_by', 'created_at'),
                'sort_order' => $request->query('sort_order', 'desc')
            ];

            $filters = array_filter($filters, function ($value) {
                return $value !== null && $value !== '';
            });

            $perPage = min((int) $request->query('per_page', 15), 100);

            $showPublishedOnly = $request->query('published_only', false);

            if ($showPublishedOnly) {
                $products = $this->productService->getPublishedProducts($filters, $perPage);
            } else {
                $products = $this->productService->getProducts($filters, $perPage);
            }
            $paginate = new Pagination($products);


            return $this->response200(
                ProductResource::collection($paginate->getItems()),
                $paginate->getMeta()
            );
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Failed to retrieve products', 'error' => $e->getMessage()], 500);
        }
    }
}
