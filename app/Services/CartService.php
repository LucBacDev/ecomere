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
    public static function getCartWithTotals($cart, $format = 'display')
    {
        if (empty($cart)) {
            return ['items' => [], 'total' => 0];
        }

        $products = Product::whereIn('id', array_keys($cart))->get()->keyBy('id');
        $cartItems = [];
        $total = 0;
        
        foreach ($cart as $productId => $quantity) {
            if (!isset($products[$productId])) {
                continue; // Skip orphaned products
            }
            
            $product = $products[$productId];
            $subtotal = (float) $product->price * $quantity;
            
            if ($format === 'display') {
                $cartItems[] = [
                    'product' => $product,
                    'quantity' => $quantity,
                    'subtotal' => $subtotal,
                ];
            } else {
                // 'order' format for storing in database
                $cartItems[$productId] = [
                    'name' => $product->name,
                    'price' => (float) $product->price,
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
    public static function validateCart($cart, $productsCollection = null)
    {
        if (empty($cart)) {
            return true;
        }

        // If products already fetched, reuse them (optimization)
        if ($productsCollection !== null) {
            $count = $productsCollection->whereIn('id', array_keys($cart))->count();
        } else {
            $count = Product::whereIn('id', array_keys($cart))->count();
        }
        
        return $count === count($cart);
    }

    /**
     * Get order items - delegates to getCartWithTotals with 'order' format
     * Eliminates code duplication
     */
    public static function getOrderItems($cart)
    {
        return self::getCartWithTotals($cart, 'order');
    }
}
