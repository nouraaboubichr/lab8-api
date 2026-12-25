<?php
namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use App\Http\Requests\ProductStoreRequest;
use App\Http\Requests\ProductUpdateRequest;
use App\Http\Resources\ProductResource;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;

class ProductController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $maxRules = ['sometimes', 'numeric', 'min:0'];
        if ($request->filled('price_min')) { $maxRules[] = 'gte:price_min'; }
        $validated = $request->validate([
            'name' => 'sometimes|string|max:255',
            'price_min' => 'sometimes|numeric|min:0',
            'price_max' => $maxRules,
            'sort' => 'sometimes|string|max:100',
            'direction' => 'sometimes|in:asc,desc',
            'page' => 'sometimes|integer|min:1',
        ]);
        $query = Product::query();
        if (isset($validated['name'])) {
            $query->where('name', 'like', '%'.$validated['name'].'%');
        }
        if (isset($validated['price_min'])) {
            $query->where('price', '>=', $validated['price_min']);
        }
        if (isset($validated['price_max'])) {
            $query->where('price', '<=', $validated['price_max']);
        }
        $allowed = ['id', 'name', 'price', 'quantity', 'created_at'];
        $applied = [];
        $direction = $validated['direction'] ?? 'asc';
        foreach (explode(',', $validated['sort'] ?? 'id') as $field) {
            $field = trim($field);
            if (in_array($field, $allowed, true) && !in_array($field, $applied, true)) {
                $query->orderBy($field, $direction);
                $applied[] = $field;
            }
        }
        if (!in_array('id', $applied, true)) {
            $query->orderBy('id', 'asc');
        }
        return ProductResource::collection($query->paginate(10)->withQueryString())->response();
    }

    public function store(ProductStoreRequest $request): JsonResponse
    {
        $product = Product::create($request->validated());
        return (new ProductResource($product->fresh()))->response()->setStatusCode(201);
    }

    public function show(Product $product): JsonResponse
    {
        return (new ProductResource($product))->response();
    }

    public function update(ProductUpdateRequest $request, Product $product): JsonResponse
    {
        $product->update($request->validated());
        return (new ProductResource($product->fresh()))->response();
    }

    public function destroy(Product $product): Response
    {
        $product->delete();
        return response()->noContent();
    }
}
