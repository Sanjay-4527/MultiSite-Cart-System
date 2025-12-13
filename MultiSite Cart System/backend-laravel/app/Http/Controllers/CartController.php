<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class CartController extends Controller
{
    private function getCartFromSession(): array
    {
        return session('cart', [
            'items' => [],
            'total' => 0,
        ]);
    }

    private function saveCartToSession(array $cart): void
    {
        session(['cart' => $cart]);
    }

    private function recalculateTotal(array &$cart): void
    {
        $total = 0;

        foreach ($cart['items'] as $item) {
            $total += $item['price'] * $item['quantity'];
        }

        $cart['total'] = $total;
    }

    public function getCart(): JsonResponse
    {
        $cart = $this->getCartFromSession();
        return response()->json($cart);
    }

    public function add(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'id'    => 'required|integer',
            'name'  => 'required|string',
            'price' => 'required|numeric',
        ]);

        $cart = $this->getCartFromSession();
        $id = $validated['id'];
        $found = false;

        foreach ($cart['items'] as &$item) {
            if ($item['id'] === $id) {
                $item['quantity'] += 1;
                $found = true;
                break;
            }
        }

        if (! $found) {
            $cart['items'][] = [
                'id'       => $validated['id'],
                'name'     => $validated['name'],
                'price'    => $validated['price'],
                'quantity' => 1,
            ];
        }

        $this->recalculateTotal($cart);
        $this->saveCartToSession($cart);

        return response()->json($cart);
    }

    public function remove(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'id' => 'required|integer',
        ]);

        $cart = $this->getCartFromSession();
        $id = $validated['id'];

        $cart['items'] = array_values(array_filter(
            $cart['items'],
            fn ($item) => $item['id'] !== $id
        ));

        $this->recalculateTotal($cart);
        $this->saveCartToSession($cart);

        return response()->json($cart);
    }

    public function clear(): JsonResponse
    {
        $cart = [
            'items' => [],
            'total' => 0,
        ];

        $this->saveCartToSession($cart);

        return response()->json($cart);
    }
}
