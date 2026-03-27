<?php
// AUTO-COMMENT: Fichier models\Cart.php - logique PHP / vue.
/**
 * Cart - Session based shopping cart.
 */
class Cart
{
    private $sessionKey = 'cart';

    private function getCart()
    {
 // IMPORTANT: controle une condition critique de validation/securite.
        if (session_status() === PHP_SESSION_NONE) {
 // IMPORTANT: demarre la session pour gerer connexion, panier et messages flash.
            session_start();
        }
        return $_SESSION[$this->sessionKey] ?? [];
    }

    private function saveCart($cart)
    {
 // IMPORTANT: controle une condition critique de validation/securite.
        if (session_status() === PHP_SESSION_NONE) {
 // IMPORTANT: demarre la session pour gerer connexion, panier et messages flash.
            session_start();
        }
        $_SESSION[$this->sessionKey] = $cart;
    }

    public function add($productId)
    {
        $cart = $this->getCart();
 // IMPORTANT: controle une condition critique de validation/securite.
        if (isset($cart[$productId])) {
            $cart[$productId]++;
        } else {
            $cart[$productId] = 1;
        }
        $this->saveCart($cart);
    }

    public function remove($productId)
    {
        $cart = $this->getCart();
 // IMPORTANT: controle une condition critique de validation/securite.
        if (isset($cart[$productId])) {
            unset($cart[$productId]);
            $this->saveCart($cart);
        }
    }

    public function updateQuantity($productId, $quantity)
    {
        $cart = $this->getCart();
 // IMPORTANT: controle une condition critique de validation/securite.
        if ($quantity <= 0) {
            $this->remove($productId);
            return;
        }
        $cart[$productId] = (int) $quantity;
        $this->saveCart($cart);
    }

    public function clear()
    {
        $this->saveCart([]);
    }

    public function getContents()
    {
        return $this->getCart();
    }

    public function getTotalItems()
    {
        return array_sum($this->getCart());
    }
}
