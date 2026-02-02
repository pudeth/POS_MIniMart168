<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class POSController extends Controller
{
    public function index()
    {
        $products = Product::all();
        $categories = Category::all();
        $users = User::all();
        return view('pos.index', compact('products', 'categories', 'users'));
    }

    public function checkout(Request $request)
    {
        // Convert empty string user_id to null
        if ($request->has('user_id') && $request->user_id === '') {
            $request->merge(['user_id' => null]);
        }

        $request->validate([
            'items' => 'required|array',
            'items.*.id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
            'total' => 'required|numeric',
            'discount_percent' => 'nullable|integer|min:0|max:100',
            'discount_amount' => 'nullable|numeric',
            'points_redeemed' => 'nullable|numeric',
            'points_earned' => 'nullable|numeric',
            'user_id' => 'nullable|exists:users,id',
        ]);

        try {
            DB::beginTransaction();

            $order = Order::create([
                'total' => $request->total,
                'status' => 'completed',
                'user_id' => $request->user_id,
                'discount_percent' => $request->discount_percent ?? 0,
                'discount_amount' => $request->discount_amount ?? 0,
                'points_redeemed' => $request->points_redeemed ?? 0,
                'points_earned' => $request->points_earned ?? 0,
            ]);

            // Update user points if customer is selected
            if ($request->user_id) {
                $user = User::find($request->user_id);
                // Subtract redeemed points and add earned points
                $user->points = ($user->points - ($request->points_redeemed ?? 0)) + ($request->points_earned ?? 0);
                $user->save();
            }

            foreach ($request->items as $item) {
                $product = Product::find($item['id']);
                
                if ($product->stock < $item['quantity']) {
                    throw new \Exception("Insufficient stock for {$product->name}");
                }

                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $product->id,
                    'quantity' => $item['quantity'],
                    'price' => $product->price,
                ]);

                $product->decrement('stock', $item['quantity']);
            }

            DB::commit();
            return response()->json(['success' => true, 'message' => 'Order placed successfully']);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['success' => false, 'message' => $e->getMessage()], 400);
        }
    }

    public function searchCustomer(Request $request)
    {
        $phone = $request->query('phone');
        $user = User::where('phone', $phone)->first();
        
        if ($user) {
            return response()->json(['success' => true, 'found' => true, 'user' => $user]);
        }
        
        return response()->json(['success' => true, 'found' => false]);
    }

    public function storeCustomer(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20|unique:users,phone',
            'home_number' => 'nullable|string|max:50',
            'street_number' => 'nullable|string|max:50',
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'phone' => $validated['phone'] ?? null,
            'home_number' => $validated['home_number'] ?? null,
            'street_number' => $validated['street_number'] ?? null,
            'email' => $validated['phone'] ? $validated['phone'] . '@pos.local' : null,
            'password' => null,
            'points' => 0,
        ]);

        return response()->json(['success' => true, 'user' => $user]);
    }
}
