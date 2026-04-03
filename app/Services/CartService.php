<?php

namespace App\Services;

use App\Models\Product;

class CartService
{
    /**
     * Calculate cart totals with products from database
     * Batch fetch all products to avoid N+1 queries
     * Returns detailed items with product objects for display
     */
    /**
     * Calculate cart totals with products from database
     */
    public static function getCartWithTotals(array $cart, string $format = 'display'): array
    {
        if (empty($cart)) {
            return ['items' => [], 'total' => 0];
        }

        // Extract product IDs from composite keys (id_size)
        $productIds = [];
        foreach (array_keys($cart) as $cartKey) {
            $parts = explode('_', $cartKey);
            $productIds[] = $parts[0];
        }

        $products = Product::whereIn('id', array_unique($productIds))->get()->keyBy('id');
        $cartItems = [];
        $total = 0;
        
        foreach ($cart as $cartKey => $quantity) {
            $parts = explode('_', $cartKey);
            $productId = $parts[0];
            $size = $parts[1] ?? 'S'; // Fallback gracefully
            
            if (!isset($products[$productId])) {
                continue; // Skip orphaned products
            }
            
            $product = $products[$productId];
            $subtotal = (float) $product->price * $quantity;
            
            if ($format === 'display') {
                $cartItems[] = [
                    'cartKey'  => $cartKey,
                    'product'  => $product,
                    'size'     => $size,
                    'quantity' => $quantity,
                    'subtotal' => $subtotal,
                ];
            } else {
                // 'order' format for storing in database
                $cartItems[$cartKey] = [
                    'name' => $product->name,
                    'price' => (float) $product->price,
                    'size' => $size,
                    'quantity' => $quantity,
                ];
            }
            
            $total += $subtotal;
        }

        return ['items' => $cartItems, 'total' => round($total, 2)];
    }

    /**
     * Verify all cart items exist in database
     * Optimized to avoid redundant queries when called with products array
     */
    /**
     * Verify all cart items exist in database
     */
    public static function validateCart(array $cart, $productsCollection = null): bool
    {
        if (empty($cart)) {
            return true;
        }

        $productIds = [];
        foreach (array_keys($cart) as $cartKey) {
            $parts = explode('_', $cartKey);
            $productIds[] = $parts[0];
        }

        // If products already fetched, reuse them (optimization)
        if ($productsCollection !== null) {
            $count = $productsCollection->whereIn('id', array_unique($productIds))->count();
        } else {
            $count = Product::whereIn('id', array_unique($productIds))->count();
        }
        
        return $count === count(array_unique($productIds));
    }

    /**
     * Get order items - delegates to getCartWithTotals with 'order' format
     * Eliminates code duplication
     */
    /**
     * Get order items
     */
    public static function getOrderItems(array $cart): array
    {
        return self::getCartWithTotals($cart, 'order');
    }
}
