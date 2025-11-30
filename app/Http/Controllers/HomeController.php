<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $products = Product::with('category')->latest()->take(8)->get();
        $categories = Category::all();
        return view('home', compact('products', 'categories'));
    }

    public function sacs()
    {
        return $this->showCategoryPage('sacs');
    }

    public function sacsCouffins()
    {
        return $this->showCategoryPage('sacs-couffins');
    }

    public function bijoux()
    {
        return $this->showCategoryPage('bijoux');
    }

    public function boiteABijoux()
    {
        return $this->showCategoryPage('boite-a-bijoux');
    }

    public function chaussures()
    {
        return $this->showCategoryPage('chaussures');
    }

    public function montres()
    {
        return $this->showCategoryPage('montres');
    }

    public function makeupTools()
    {
        return $this->showCategoryPage('makeup-tools');
    }

    public function portefeuille()
    {
        return $this->showCategoryPage('portefeuille');
    }

    public function promos()
    {
        $products = Product::where('is_promotion', true)->get();
        return view('category.promos', compact('products'));
    }

    /**
     * Méthode helper pour afficher les pages de catégories
     */
    private function showCategoryPage($slug)
    {
        try {
            $category = Category::where('slug', $slug)->firstOrFail();
            $products = Product::where('category_id', $category->id)->get();
            return view("category.{$slug}", compact('products', 'category'));
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            // Si la catégorie n'existe pas, créer une catégorie par défaut
            $category = Category::create([
                'name' => $this->getCategoryNameFromSlug($slug),
                'slug' => $slug,
                'description' => 'Description à compléter'
            ]);
            $products = collect();
            return view("category.{$slug}", compact('products', 'category'));
        }
    }

    /**
     * Convertir le slug en nom de catégorie lisible
     */
    private function getCategoryNameFromSlug($slug)
    {
        $names = [
            'sacs' => 'Sacs',
            'sacs-couffins' => 'Sacs couffins',
            'bijoux' => 'Bijoux',
            'boite-a-bijoux' => 'Boîte à bijoux',
            'chaussures' => 'Chaussures',
            'montres' => 'Montres',
            'makeup-tools' => 'Makeup tools',
            'portefeuille' => 'Portefeuille',
        ];
        
        return $names[$slug] ?? ucfirst(str_replace('-', ' ', $slug));
    }
}