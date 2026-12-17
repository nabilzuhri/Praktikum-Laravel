<?php

namespace App\Http\Controllers\Api;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Http\Controllers\Controller;
use App\Http\Resources\ProductResource;
use App\Models\Product;
use Illuminate\Http\JsonResponse;

class ProductApiController extends Controller
{
    // Menampilkan seluruh data produk
    public function index(): JsonResponse
    {
        $products = Product::with('category')
            ->orderBy('id', 'desc')
            ->get();

        return response()->json([
            'success' => true,
            'message' => 'Daftar data produk berhasil diambil',
            'total_data' => $products->count(),
            'data' => ProductResource::collection($products),
        ], 200);
    }

    // Menambahkan produk baru
    public function store(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'name_product' => 'required|string|min:4|max:150',
            'stock_product' => 'required|integer|min:0',
            'price_product' => 'required|numeric|min:0',
            'desc_product' => 'required|string',
            'id_category' => 'required|exists:category_product,id_category',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $validator->errors(),
            ], 422);
        }

        $product = Product::create($validator->validated());

        return response()->json([
            'success' => true,
            'message' => 'Data produk berhasil ditambahkan',
            'data' => new ProductResource($product->load('category')),
        ], 201);
    }

    // Menampilkan detail produk berdasarkan ID
    public function show($id): JsonResponse
    {
        $product = Product::with('category')->find($id);

        if (!$product) {
            return response()->json([
                'success' => false,
                'message' => 'Data produk dengan ID ' . $id . ' tidak ditemukan',
                'data' => null,
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Detail data produk berhasil diambil',
            'data' => new ProductResource($product),
        ], 200);
    }

    // Memperbarui data produk
    public function update(Request $request, $id): JsonResponse
    {
        $product = Product::find($id);

        if (!$product) {
            return response()->json([
                'success' => false,
                'message' => 'Data produk tidak ditemukan',
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'name_product' => 'sometimes|required|string|min:4|max:150',
            'stock_product' => 'sometimes|required|integer|min:0',
            'price_product' => 'sometimes|required|numeric|min:0',
            'desc_product' => 'sometimes|required|string',
            'id_category' => 'sometimes|required|exists:category_product,id_category',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $validator->errors(),
            ], 422);
        }

        $product->update($validator->validated());

        return response()->json([
            'success' => true,
            'message' => 'Data produk berhasil diperbarui',
            'data' => new ProductResource($product->load('category')),
        ], 200);
    }

    // Menghapus data produk
    public function destroy($id): JsonResponse
    {
        $product = Product::find($id);

        if (!$product) {
            return response()->json([
                'success' => false,
                'message' => 'Data produk tidak ditemukan',
            ], 404);
        }

        $product->delete();

        return response()->json([
            'success' => true,
            'message' => 'Data produk berhasil dihapus',
        ], 200);
    }
}
