<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use Illuminate\Support\Facades\DB;

class HomeController extends Controller
{
    public function index()
    {
        $viewData = [];

        $viewData["title"] = "Home - MintyPulls";
        $viewData["products"] = Product::latest()->take(5)->get();

        return view('home.index')->with("viewData", $viewData);
    }

    public function about()
    {
        $viewData = [];

        $viewData["title"] = "About - MintyPulls";

        return view('home.about')->with("viewData", $viewData);
    }

    public function contact()
    {
        $viewData = [];

        $viewData["title"] = "Contact - MintyPulls";

        return view('home.contact')->with("viewData", $viewData);
    }

    public function products()
    {
        $viewData = [];

        $viewData["title"] = "Pokémon Card Collection";
        $viewData["products"] = Product::all();
        $viewData["weeklyPicks"] = Product::where('is_weekly_pick', 1)->take(5)->get();

        return view('home.products')->with("viewData", $viewData);
    }

    public function searchProducts(Request $request)
    {
        $query = $request->query('query');

        $viewData = [];

        $viewData["title"] = "Search Results";
        $viewData["products"] = Product::where('name', 'like', '%' . $query . '%')->get();
        $viewData["weeklyPicks"] = Product::where('is_weekly_pick', 1)->take(5)->get();

        return view('home.products')->with("viewData", $viewData);
    }

    public function filterPrice($order)
    {
        if ($order != 'asc' && $order != 'desc') {
            $order = 'asc';
        }

        $viewData = [];

        if ($order == 'asc') {
            $viewData["title"] = "Lowest Price Cards";
        } else {
            $viewData["title"] = "Highest Price Cards";
        }

        $viewData["products"] = Product::orderBy('price', $order)->get();
        $viewData["weeklyPicks"] = Product::where('is_weekly_pick', 1)->take(5)->get();

        return view('home.products')->with("viewData", $viewData);
    }

    public function sortLatest()
    {
        $viewData = [];

        $viewData["title"] = "Latest Cards";
        $viewData["products"] = Product::latest()->get();
        $viewData["weeklyPicks"] = Product::where('is_weekly_pick', 1)->take(5)->get();

        return view('home.products')->with("viewData", $viewData);
    }

    public function sortName()
    {
        $viewData = [];

        $viewData["title"] = "Cards by Name";
        $viewData["products"] = Product::orderBy('name', 'asc')->get();
        $viewData["weeklyPicks"] = Product::where('is_weekly_pick', 1)->take(5)->get();

        return view('home.products')->with("viewData", $viewData);
    }

    public function adminProducts()
    {
        if (!session()->has('admin_logged_in')) {
            return redirect()->route('admin.login')->with('error', 'Please login as admin first.');
        }

        $viewData = [];

        $viewData["title"] = "Manage Pokémon Cards";
        $viewData["products"] = Product::all();

        return view('home.admin-products')->with("viewData", $viewData);
    }

    public function create()
    {
        if (!session()->has('admin_logged_in')) {
            return redirect()->route('admin.login')->with('error', 'Please login as admin first.');
        }

        $viewData = [];

        $viewData["title"] = "Create Product";

        return view('home.create')->with("viewData", $viewData);
    }

    public function store(Request $request)
    {
        if (!session()->has('admin_logged_in')) {
            return redirect()->route('admin.login')->with('error', 'Please login as admin first.');
        }

        $imageName = null;

        if ($request->hasFile('image')) {
            $imageName = time() . '.' . $request->image->extension();
            $request->image->move(public_path('img'), $imageName);
        }

        Product::create([
            "name" => $request->name,
            "price" => preg_replace('/[^0-9]/', '', $request->price),
            "stock" => $request->stock,
            "image" => $imageName,
            "is_weekly_pick" => $request->has('is_weekly_pick') ? 1 : 0
        ]);

        return redirect()->route('admin.products')->with('success', 'Product added successfully!');
    }

    public function edit($id)
    {
        if (!session()->has('admin_logged_in')) {
            return redirect()->route('admin.login')->with('error', 'Please login as admin first.');
        }

        $viewData = [];

        $viewData["title"] = "Edit Product";
        $viewData["product"] = Product::findOrFail($id);

        return view('home.edit')->with("viewData", $viewData);
    }

    public function update(Request $request, $id)
    {
        if (!session()->has('admin_logged_in')) {
            return redirect()->route('admin.login')->with('error', 'Please login as admin first.');
        }

        $product = Product::findOrFail($id);

        $product->name = $request->name;
        $product->price = preg_replace('/[^0-9]/', '', $request->price);
        $product->stock = $request->stock;

        if ($request->hasFile('image')) {
            $imageName = time() . '.' . $request->image->extension();
            $request->image->move(public_path('img'), $imageName);

            $product->image = $imageName;
        }

        $product->is_weekly_pick = $request->has('is_weekly_pick') ? 1 : 0;

        $product->save();

        return redirect()->route('admin.products')->with('success', 'Product updated successfully!');
    }

    public function delete($id)
    {
        if (!session()->has('admin_logged_in')) {
            return redirect()->route('admin.login')->with('error', 'Please login as admin first.');
        }

        Product::destroy($id);

        return redirect()->route('admin.products')->with('success', 'Product deleted successfully!');
    }

    public function addToCart($id)
    {
        $product = Product::findOrFail($id);

        if ($product->stock <= 0) {
            return redirect()->route('home.products')->with('error', 'Sorry, this card is out of stock.');
        }

        $cart = session()->get('cart', []);

        if (isset($cart[$id])) {
            if ($cart[$id]['quantity'] >= $product->stock) {
                return redirect()->route('cart.index')->with('error', 'You cannot add more than the available stock.');
            }

            $cart[$id]['quantity']++;
            $cart[$id]['stock'] = $product->stock;
        } else {
            $cart[$id] = [
                "id" => $product->id,
                "name" => $product->name,
                "price" => $product->price,
                "stock" => $product->stock,
                "image" => $product->image,
                "quantity" => 1
            ];
        }

        session()->put('cart', $cart);

        return redirect()->route('home.products')->with('success', 'Product added to cart!');
    }

    public function cart()
    {
        $viewData = [];

        $viewData["title"] = "Shopping Cart";
        $viewData["cart"] = session()->get('cart', []);

        return view('home.cart')->with("viewData", $viewData);
    }

    public function updateCart(Request $request, $id)
    {
        $cart = session()->get('cart', []);

        if (isset($cart[$id])) {
            $product = Product::findOrFail($id);

            if ($product->stock <= 0) {
                unset($cart[$id]);
                session()->put('cart', $cart);

                return redirect()->route('cart.index')->with('error', 'This product is out of stock and has been removed from your cart.');
            }

            $quantity = (int) $request->quantity;

            if ($quantity < 1) {
                $quantity = 1;
            }

            if ($quantity > $product->stock) {
                $quantity = $product->stock;
            }

            $cart[$id]['quantity'] = $quantity;
            $cart[$id]['stock'] = $product->stock;
            $cart[$id]['price'] = $product->price;
            $cart[$id]['name'] = $product->name;
            $cart[$id]['image'] = $product->image;

            session()->put('cart', $cart);
        }

        return redirect()->route('cart.index')->with('success', 'Cart updated successfully!');
    }

    public function removeCart($id)
    {
        $cart = session()->get('cart', []);

        if (isset($cart[$id])) {
            unset($cart[$id]);
            session()->put('cart', $cart);
        }

        return redirect()->route('cart.index')->with('success', 'Product removed from cart!');
    }

    public function checkout(Request $request)
    {
        $cart = session()->get('cart', []);

        if (count($cart) == 0) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty.');
        }

        $paymentMethod = $request->payment_method;
        $total = 0;
        $purchasedItems = [];

        try {
            DB::transaction(function () use ($cart, &$total, &$purchasedItems) {
                foreach ($cart as $id => $item) {
                    $product = Product::where('id', $id)->lockForUpdate()->firstOrFail();

                    if ($product->stock < $item["quantity"]) {
                        throw new \Exception('Stock for ' . $product->name . ' is not enough.');
                    }

                    $subtotal = $product->price * $item["quantity"];
                    $total += $subtotal;

                    $purchasedItems[$id] = [
                        "id" => $product->id,
                        "name" => $product->name,
                        "price" => $product->price,
                        "image" => $product->image,
                        "quantity" => $item["quantity"],
                        "subtotal" => $subtotal
                    ];

                    $product->stock = $product->stock - $item["quantity"];
                    $product->save();
                }
            });
        } catch (\Exception $e) {
            return redirect()->route('cart.index')->with('error', $e->getMessage());
        }

        session()->forget('cart');

        return redirect()->route('cart.index')
            ->with('checkout_success', 'Checkout success using ' . $paymentMethod . '!')
            ->with('purchased_items', $purchasedItems)
            ->with('order_total', $total)
            ->with('payment_method', $paymentMethod);
    }

    public function orderConfirmation()
    {
        $viewData = [];

        $viewData["title"] = "Order Confirmation";

        return view('home.order-confirmation')->with("viewData", $viewData);
    }

    public function adminLoginPage()
    {
        return view('home.admin-login');
    }

    public function adminLogin(Request $request)
    {
        $adminUsername = "admin";
        $adminPassword = "mintypulls123";

        if ($request->username == $adminUsername && $request->password == $adminPassword) {
            session()->put('admin_logged_in', true);

            return redirect()->route('admin.products')->with('success', 'Welcome to MintyPulls Admin!');
        }

        return redirect()->route('admin.login')->with('error', 'Username or password is incorrect.');
    }

    public function adminLogout()
    {
        session()->forget('admin_logged_in');

        return redirect()->route('admin.login')->with('success', 'You have been logged out.');
    }
}
