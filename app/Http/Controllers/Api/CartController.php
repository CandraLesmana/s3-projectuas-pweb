<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\CartItem;
use App\Models\Transaction;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CartController extends Controller
{
    public function index(): JsonResponse
    {
        $items = CartItem::query()->with('product')->oldest()->get();

        return response()->json([
            'items' => $items,
            'total' => $items->sum(fn (CartItem $item): int => $item->product->price * $item->quantity),
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'product_id' => ['required', 'integer', 'exists:products,id'],
            'quantity' => ['sometimes', 'integer', 'min:1'],
        ]);

        $item = CartItem::query()->firstOrNew(['product_id' => $validated['product_id']]);
        $item->quantity = ($item->quantity ?? 0) + ($validated['quantity'] ?? 1);
        $item->save();

        return response()->json($item->load('product'), 201);
    }

    public function update(Request $request, CartItem $cartItem): JsonResponse
    {
        $validated = $request->validate([
            'quantity' => ['required', 'integer', 'min:1'],
        ]);

        $cartItem->update($validated);

        return response()->json($cartItem->load('product'));
    }

    public function destroy(CartItem $cartItem): JsonResponse
    {
        $cartItem->delete();

        return response()->json(null, 204);
    }

    public function checkout(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'customer_name' => ['required', 'string', 'max:100'],
        ]);

        $items = CartItem::query()->with('product')->get();

        if ($items->isEmpty()) {
            return response()->json(['message' => 'Keranjang masih kosong.'], 422);
        }

        $transaction = DB::transaction(function () use ($items, $validated): Transaction {
            $lines = $items->map(fn (CartItem $item): array => [
                'name' => $item->product->name,
                'price' => $item->product->price,
                'quantity' => $item->quantity,
                'subtotal' => $item->product->price * $item->quantity,
            ]);

            $transaction = Transaction::query()->create([
                'customer_name' => $validated['customer_name'],
                'items' => $lines->all(),
                'total' => $lines->sum('subtotal'),
            ]);

            CartItem::query()->delete();

            return $transaction;
        });

        return response()->json([
            'transaction' => $transaction,
            'print_url' => route('transactions.print', $transaction),
        ], 201);
    }
}
