<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class CheckoutController extends Controller
{
    /**
     * Afficher la page de checkout
     */
    public function index(Request $request)
    {
        $cartItems = session()->get('cart', []);
        
        if (empty($cartItems)) {
            return redirect()->route('home')->with('error', 'Votre panier est vide');
        }
        
        $total = 0;
        foreach ($cartItems as $item) {
            $total += $item['price'] * $item['quantity'];
        }
        
        return view('checkout.index', compact('cartItems', 'total'));
    }
    
    /**
     * Achat direct d'un produit
     */
    public function buyNow(Request $request, $productId)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1'
        ]);
        
        $product = Product::findOrFail($productId);
        
        // Vérifier le stock
        if ($product->stock < $request->quantity) {
            return back()->with('error', 'Stock insuffisant');
        }
        
        // Calculer le prix final
        $finalPrice = $product->discount_percentage > 0 
            ? $product->price - ($product->price * $product->discount_percentage / 100)
            : $product->price;
        
        // Créer un panier temporaire pour cet achat
        $cartItem = [
            'id' => $product->id,
            'name' => $product->name,
            'price' => $finalPrice,
            'quantity' => $request->quantity,
            'image' => $product->image,
        ];
        
        // Stocker dans la session
        session()->put('buy_now_item', $cartItem);
        
        // Rediriger vers la page de checkout - CORRECTION ICI
        return redirect()->route('checkout.buyNow.page');
    }
    
    /**
     * Checkout pour achat direct
     */
    public function buyNowCheckout()
    {
        $item = session()->get('buy_now_item');
        
        if (!$item) {
            return redirect()->route('home')->with('error', 'Aucun produit sélectionné');
        }
        
        $total = $item['price'] * $item['quantity'];
        
        return view('checkout.buy-now', compact('item', 'total'));
    }
    
    /**
     * Traiter la commande
     */
    public function processOrder(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'phone' => 'required|string',
            'address' => 'required|string',
            'city' => 'required|string',
            'postal_code' => 'required|string',
            'payment_method' => 'required|in:cod,card',
        ]);
        
        // Récupérer les items (panier ou achat direct)
        $items = session()->get('buy_now_item') 
                 ? [session()->get('buy_now_item')] 
                 : session()->get('cart', []);
        
        if (empty($items)) {
            return redirect()->route('home')->with('error', 'Aucun produit à commander');
        }
        
        // Calculer le total
        $total = 0;
        foreach ($items as $item) {
            $total += $item['price'] * $item['quantity'];
        }
        
        // TODO: Créer la commande dans la base de données
        // TODO: Envoyer email de confirmation
        // TODO: Réduire le stock des produits
        
        // Nettoyer la session
        session()->forget('buy_now_item');
        session()->forget('cart');
        
        return redirect()->route('order.success')->with('success', 'Votre commande a été passée avec succès!');
    }
    
    /**
     * Page de confirmation de commande
     */
    public function orderSuccess()
    {
        return view('checkout.success');
    }
}