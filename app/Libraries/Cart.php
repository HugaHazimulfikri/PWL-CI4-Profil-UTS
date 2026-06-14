<?php

namespace App\Libraries;

/**
 * Custom Session-based Cart Library for CodeIgniter 4
 */
class Cart
{
    protected $session;
    protected $cartKey = 'session_cart';

    public function __construct()
    {
        $this->session = \Config\Services::session();
        if (!$this->session->has($this->cartKey)) {
            $this->session->set($this->cartKey, []);
        }
    }

    /**
     * Get all items in the cart
     */
    public function contents(): array
    {
        return $this->session->get($this->cartKey) ?? [];
    }

    /**
     * Add an item or items to the cart
     * 
     * @param array $item Expects keys: id, qty, price, name, weight (optional)
     */
    public function add(array $item): bool
    {
        if (empty($item) || !isset($item['id'])) {
            return false;
        }

        $cart = $this->contents();
        $id = $item['id'];

        $weight = isset($item['weight']) ? (int)$item['weight'] : 1000;

        if (isset($cart[$id])) {
            $cart[$id]['qty'] += isset($item['qty']) ? (int)$item['qty'] : 1;
            $cart[$id]['subtotal'] = $cart[$id]['qty'] * $cart[$id]['price'];
        } else {
            $qty = isset($item['qty']) ? (int)$item['qty'] : 1;
            $price = isset($item['price']) ? (float)$item['price'] : 0.0;
            $cart[$id] = [
                'id'       => $id,
                'name'     => $item['name'] ?? 'Product ' . $id,
                'qty'      => $qty,
                'price'    => $price,
                'weight'   => $weight,
                'subtotal' => $qty * $price,
            ];
        }

        $this->session->set($this->cartKey, $cart);
        return true;
    }

    /**
     * Get the total price of all items in the cart
     */
    public function total(): float
    {
        $cart = $this->contents();
        $total = 0.0;
        foreach ($cart as $item) {
            $total += $item['subtotal'];
        }
        return $total;
    }

    /**
     * Get the total weight of all items in the cart in grams
     */
    public function totalWeight(): int
    {
        $cart = $this->contents();
        $totalWeight = 0;
        foreach ($cart as $item) {
            $totalWeight += ($item['weight'] * $item['qty']);
        }
        return $totalWeight;
    }

    /**
     * Clear the cart
     */
    public function destroy(): void
    {
        $this->session->set($this->cartKey, []);
    }
}
