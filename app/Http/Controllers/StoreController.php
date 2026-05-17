<?php

namespace App\Http\Controllers;

use App\Data\StoreData;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;

class StoreController extends Controller
{
    public function home()
    {
        $categories = StoreData::categories();
        $featured = Product::active()->orderByDesc('reviews')->take(5)->get()->toArray();
        $popular = Product::active()->orderByDesc('rating')->skip(5)->take(8)->get()->toArray();
        $deal = Product::active()->find('a-01')?->toArray() ?? StoreData::find('a-01');

        return view('store.home', compact('categories', 'featured', 'popular', 'deal'));
    }

    public function shop(Request $request)
    {
        $query = $request->input('q', '');
        $catId = $request->input('cat', '');
        $sort = $request->input('sort', 'featured');
        $minPrice = (int) $request->input('min', 0);
        $maxPrice = (int) $request->input('max', 99999);

        $dbQuery = Product::active();

        if ($query) {
            $dbQuery->where('name', 'like', "%{$query}%");
        }
        if ($catId) {
            $dbQuery->where('cat', $catId);
        }
        if ($minPrice > 0 || $maxPrice < 99999) {
            $dbQuery->whereBetween('price', [$minPrice, $maxPrice]);
        }

        $dbQuery = match ($sort) {
            'price-asc' => $dbQuery->orderBy('price'),
            'price-desc' => $dbQuery->orderByDesc('price'),
            'rating' => $dbQuery->orderByDesc('rating'),
            'newest' => $dbQuery->orderByRaw("tag = 'NEW' DESC"),
            default => $dbQuery,
        };

        $products = $dbQuery->get()->toArray();
        $categories = StoreData::categories();
        $currentCat = $catId ? collect($categories)->firstWhere('id', $catId) : null;

        return view('store.shop', compact('products', 'categories', 'currentCat', 'query', 'catId', 'sort', 'minPrice', 'maxPrice'));
    }

    public function product(string $id)
    {
        $product = Product::active()->find($id)?->toArray();

        if (! $product) {
            abort(404);
        }

        $categories = StoreData::categories();
        $cat = collect($categories)->firstWhere('id', $product['cat']);
        $related = Product::active()
            ->where('cat', $product['cat'])
            ->where('id', '!=', $id)
            ->take(4)
            ->get()
            ->toArray();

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

    public function placeOrder(Request $request)
    {
        $items = $request->input('items', []);
        $subtotal = (int) $request->input('subtotal', 0);
        $shipping = (int) $request->input('shipping', 0);
        $tax = (int) $request->input('tax', 0);

        $orderNumber = 'YT'.strtoupper(substr(md5(uniqid()), 0, 6));

        $order = Order::create([
            'order_number' => $orderNumber,
            'user_id' => auth()->id(),
            'status' => 'pending',
            'customer_name' => $request->input('name', 'Guest'),
            'customer_email' => $request->input('email', ''),
            'customer_phone' => $request->input('phone'),
            'shipping_address' => [
                'address' => $request->input('address'),
                'city' => $request->input('city'),
                'state' => $request->input('state'),
                'zip' => $request->input('zip'),
            ],
            'shipping_method' => $request->input('shipping_method', 'standard'),
            'payment_method' => $request->input('payment_method', 'card'),
            'subtotal' => $subtotal,
            'shipping_cost' => $shipping,
            'tax' => $tax,
            'total' => $subtotal + $shipping + $tax,
        ]);

        foreach ($items as $item) {
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $item['id'] ?? null,
                'name' => $item['name'] ?? '',
                'price' => (int) ($item['price'] ?? 0),
                'qty' => (int) ($item['qty'] ?? 1),
                'image' => $item['image'] ?? null,
                'opts' => $item['opts'] ?? [],
            ]);
        }

        return redirect()->route('store.confirm', ['order' => $orderNumber]);
    }

    public function confirm(Request $request)
    {
        $order = $request->input('order', 'YT'.strtoupper(substr(md5(time()), 0, 6)));

        return view('store.confirm', compact('order'));
    }
}
