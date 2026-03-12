<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ProductImage;
use App\Models\Product;
use App\Models\User;
use App\Models\Category;
use App\Models\Wishlist;
use App\Models\Size;
use App\Models\Condition;
use App\Models\Accessory;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use DataTables;
use DB;

class MemberController extends Controller
{
    function myAccount(){
        $data['products'] = Product::select('products.*', 'categories.category')
        ->leftJoin('categories', 'products.category', '=', 'categories.id')
        ->where('added_by', Auth::id())
        ->orderBy('products.id', 'desc')
        ->limit(6)
        ->get();

        $vendorId = auth()->id();

        $data['orderItems'] = OrderItem::with(['order', 'product'])
        ->whereHas('product', function ($query) use ($vendorId) {
            $query->where('added_by', $vendorId);
        })
        ->latest()
        ->limit(5)
        ->get();

        $data['acount_balance'] = DB::table('order_items')
        ->join('products', 'order_items.product_id', '=', 'products.id')
        ->join('orders', 'order_items.order_id', '=', 'orders.id')
        ->where('products.added_by', $vendorId)
        ->where('orders.status', 'Success')
        ->sum(DB::raw('order_items.price * order_items.quantity'));

        $data['count_orders'] = OrderItem::with(['order', 'product'])
        ->whereHas('product', function ($query) use ($vendorId) {
            $query->where('added_by', $vendorId);
        })
        ->latest()
        ->count();

        $data['count_products'] = Product::where('added_by', Auth::id())->count();

        $data['count_wishlist'] = Wishlist::where('user_id', Auth::id())->count();

        $data['title'] = 'My Account';
        return view('member.my_account', $data);
    }

    function profile(){
        $data['user'] = User::where('id', Auth::id())->first();
        $data['title'] = 'My Profile';
        return view('member.profile', $data);
    }

    function profileSave(Request $request){
        $model = User::find(Auth::id());
        $model->first_name = $request->first_name;
        $model->last_name = $request->last_name;
        $model->email = $request->email;
        $model->phone = $request->phone;
        $success = $model->save();

        return response()->json(['success' => $success]);
    }

    function password(){
        $data['title'] = 'Change Password';
        return view('member.password', $data);
    }

    function addProduct(){
        $data['categories'] = Category::where('parent_category', null)->get();
        $data['sizes'] = Size::get();
        $data['conditions'] = Condition::get();
        $data['accessories'] = Accessory::get();
        $data['title'] = 'Add Product';
        return view('member.products.form', $data);
    }

    function myProduct(){
        $data['products'] = Product::select('products.*', 'categories.category', 'product_photos.photo_type', 'product_photos.photo_path')
        ->leftJoin('product_photos', function($join) {
            $join->on('product_photos.product_id', '=', 'products.id')
                ->where('product_photos.photo_type', '=', 'front');
        })
        ->leftJoin('categories', 'products.category', '=', 'categories.id')
        ->where('added_by', Auth::id())
        ->orderBy('products.id', 'desc')
        ->get();
        $data['title'] = 'My Products';
        return view('member.products.list', $data);
    }

    public function editProduct($id)
    {
        $id = base64_decode($id);
        $product = Product::with('images')->findOrFail($id);
        $categories = Category::all();
        $subcategories = Product::select('products.*', 'categories.category')->leftJoin('categories', 'products.category', '=', 'categories.id')->orderBy('id', 'desc')->get();
        $data['title'] = 'Edit Product';

        return view('member.products.form', compact('product', 'categories', 'subcategories'));
    }

    public function wishlist()
    {
        $data['products'] = Wishlist::with('product') // assuming you have a product relationship
            ->where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->paginate(9); // 9 items per page

        $data['title'] = 'Wishlist';
        return view('member.wishlist', $data);
    }

    public function wishlistSave(Request $request)
    {
        if (!Auth::check()) {
            return response()->json(['success' => false, 'message' => 'Unauthenticated'], 401);
        }

        $request->validate([
            'product_id' => 'required|exists:products,id'
        ]);

        $exists = Wishlist::where('user_id', Auth::id())
                        ->where('product_id', $request->product_id)
                        ->exists();

        if ($exists) {
            return response()->json(['success' => false, 'message' => 'Product already in wishlist.']);
        }

        Wishlist::create([
            'user_id' => Auth::id(),
            'product_id' => $request->product_id
        ]);

        return response()->json(['success' => true]);
    }

    public function wishlistRemove(Request $request)
    {
        $model = Wishlist::find($request->wishlist_id);
        $success = $model->delete();
        if($success){
            $message = 'Product has been removed from wishlist.';
        }else{
            $message = 'Failed to remove product from wishlist.';
        }

        return response()->json(['success' => $success, 'message' => $message]);
    }

    public function purchaseHistory()
    {
        $data['orders'] = Order::with(['items.product'])
            ->where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->get();
        $data['title'] = 'Purchased History';
        return view('member.purchase_history', $data);
    }

    public function myOrders()
    {
        $vendorId = auth()->id();

        $data['orderItems'] = OrderItem::with(['order', 'product'])
        ->whereHas('product', function ($query) use ($vendorId) {
            $query->where('added_by', $vendorId);
        })
        ->latest()
        ->get();
        $data['title'] = 'Orders';
        return view('member.orders.list', $data);
    }

    public function orderDetail($id)
    {
        $vendorId = auth()->id();
        $id = base64_decode($id);

        // Fetch the order and filter items to vendor's products only
        $order = Order::with(['user'])->findOrFail($id);

        // Get vendor-specific order items
        $items = $order->items()
            ->with('product')
            ->whereHas('product', function ($query) use ($vendorId) {
                $query->where('added_by', $vendorId);
            })->get();
            $title = 'Order Detail';

        return view('member.orders.view', compact('order', 'items', 'title'));
    }

}
