<?php

namespace App\Http\Controllers;

use App\Data\StoreData;
use Illuminate\Http\Request;

class StoreController extends Controller
{
    public function home()
    {
        return view('store.home', [
            'categories' => StoreData::categories(),
            'featured'   => StoreData::featured(),
            'popular'    => StoreData::popular(),
            'deal'       => StoreData::find('a-01'),
        ]);
    }

    public function shop(Request $request)
    {
        $query    = $request->input('q', '');
        $catId    = $request->input('cat', '');
        $sort     = $request->input('sort', 'featured');
        $minPrice = $request->input('min', 0);
        $maxPrice = $request->input('max', 99999);

        $products = StoreData::products();
        $categories = StoreData::categories();

        if ($query) {
            $products = array_values(array_filter($products, fn($p) => stripos($p['name'], $query) !== false));
        }
        if ($catId) {
            $products = array_values(array_filter($products, fn($p) => $p['cat'] === $catId));
        }
        if ($minPrice > 0 || $maxPrice < 99999) {
            $products = array_values(array_filter($products, fn($p) => $p['price'] >= $minPrice && $p['price'] <= $maxPrice));
        }

        usort($products, match($sort) {
            'price-asc'  => fn($a, $b) => $a['price'] - $b['price'],
            'price-desc' => fn($a, $b) => $b['price'] - $a['price'],
            'rating'     => fn($a, $b) => $b['rating'] <=> $a['rating'],
            'newest'     => fn($a, $b) => ($b['tag'] === 'NEW' ? 1 : 0) - ($a['tag'] === 'NEW' ? 1 : 0),
            default      => fn($a, $b) => 0,
        });

        $currentCat = $catId ? collect($categories)->firstWhere('id', $catId) : null;

        return view('store.shop', compact('products', 'categories', 'currentCat', 'query', 'catId', 'sort', 'minPrice', 'maxPrice'));
    }

    public function product(string $id)
    {
        $product = StoreData::find($id);

        if (! $product) {
            abort(404);
        }

        $categories = StoreData::categories();
        $cat = collect($categories)->firstWhere('id', $product['cat']);
        $related = array_values(array_filter(
            StoreData::products(),
            fn($p) => $p['cat'] === $product['cat'] && $p['id'] !== $id
        ));
        $related = array_slice($related, 0, 4);

        return view('store.product', compact('product', 'cat', 'related', 'categories'));
    }

    public function cart()
    {
        return view('store.cart');
    }

    public function checkout()
    {
        return view('store.checkout');
    }

    public function confirm(Request $request)
    {
        $order = $request->input('order', 'YT' . strtoupper(substr(md5(time()), 0, 6)));
        return view('store.confirm', compact('order'));
    }
}
