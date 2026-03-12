<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Product;
use App\Models\Brand;
use App\Models\Condition;
use App\Models\product_variation;
use App\Models\ProductImage;
use App\Models\Category;
use App\Models\page;
use App\Models\review;
use App\Models\review_average;
use App\Models\shipping_charge;
use App\Models\order;
use App\Models\order_detail;
use App\Models\User;
use App\Models\user_address;
use App\Models\cart;
use App\Models\payment_gateway;
use App\Models\country;
use App\Models\state;
use App\Models\city;
use App\Models\wishlist;
use App\Models\coupon;
use App\Models\blog;
use App\Models\banner;
use App\Models\meta;
use App\Models\Box;
use App\Models\ProductPhoto;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Hash;

use App\Services\ClarifaiService;
use App\Services\XimilarService;
use App\Services\ImaggaService;
use App\Models\ProductEmbedding;
use Illuminate\Support\Facades\Http;

use Cookie;
use DB;
use Session;
use Location;
use DataTables;
use PDF;

class FrontendController extends Controller
{
    public function siteinfo(){
        $this->site_contact = DB::table('contact_details')->select('contact_details.*', 'logo_social_links.*')->join('logo_social_links', 'contact_details.id', '=', 'logo_social_links.id')->first();
    }
    function home(){
        /*$data['products'] = Product::select('products.*', 'product_photos.photo_type', 'product_photos.photo_path')
        ->leftJoin('product_photos', function($join) {
            $join->on('product_photos.product_id', '=', 'products.id')
                ->where('product_photos.photo_type', '=', 'front');
        })
        ->whereNotNull('products.slug')
        ->where('products.deleted', false)
        ->where('approved', true)
        ->orderBy('products.id', 'desc')
        ->limit(8)
        ->get();*/


        $data['categories'] = Category::where('featured', 1)->get();
        $data['banners'] = banner::get();
        $data['boxes'] = Box::get();
        $data['blogs'] = blog::select('blogs.*', 'blog_categories.category')
        ->join('blog_categories', 'blog_categories.id', '=', 'blogs.category_id')
        ->limit(3)
        ->get();

        return view('home', $data);
    }

    function page($slug){
        $data['page'] = page::where('slug', $slug)->first();
        if(empty($data['page']->id)){
            abort(404);
        }
        return view('page', $data);
    }

    function search2(Request $request){
        $products = product::select('products.*','categories.category', 'categories.category_slug')
        ->leftJoin('categories', 'products.product_category', '=', 'categories.id')->where('product_name', 'like', '%'.$request->keyword.'%')->paginate(24);

        $this->siteinfo();
        $site_contact = $this->site_contact;

        return view('search', array(
            'products' => $products
        ))->with('site_contact', $site_contact);
    }

    public function search(Request $request)
    {
        if ($request->has('search_text') && !empty($request->search_text)) {
            // ✅ Normal keyword search
            $products = Product::where('name', 'like', '%' . $request->search_text . '%')
                ->orWhere('description', 'like', '%' . $request->search_text . '%')
                ->get();
        } elseif ($request->hasFile('search_image')) {
            // ✅ Image search
            $path = $request->file('search_image')->store('searches', 'public');
            $imageUrl = asset('storage/' . $path);

            // Call ClarifaiService here
            $embedding = app(\App\Services\ClarifaiService::class)->getEmbeddingFromImage($imageUrl);

            // Match with stored product embeddings...
            $products = $this->matchProductsByEmbedding($embedding);
        } else {
            $products = collect();
        }

        return view('products.index', compact('products'));
    }

    public function searchByImage(Request $request)
    {
        $request->validate([
            'image' => 'required|image|max:4096',
        ]);

        $image = $request->file('image');

        // Upload temporarily
        $path = $image->store('search_images', 'public');

        $apiKey = env('IMAGGA_API_KEY');
        $apiSecret = env('IMAGGA_API_SECRET');

        // Get tags for uploaded image
        $response = Http::withBasicAuth($apiKey, $apiSecret)
            ->attach('image', file_get_contents($image), $image->getClientOriginalName())
            ->post('https://api.imagga.com/v2/tags');

        if (!$response->successful()) {
            return back()->with('error', 'Failed to analyze image.');
        }

        $tags = collect($response->json()['result']['tags'])
            ->pluck('tag.en')
            ->take(10)
            ->toArray();

        // Search by tag similarity
        $products = Product::where(function ($query) use ($tags) {
            foreach ($tags as $tag) {
                $query->orWhere('image_tags', 'like', "%{$tag}%");
            }
        })->get();

        $categories = Category::orderBy('category')->get();
        $brands = Brand::where('is_active', true)->where('deleted', false)->get();
        $conditions = Condition::get();

        return view('products', compact('products', 'categories', 'brands', 'conditions'));
    }

    public function products(Request $request)
    {
        $query = Product::select(
                'products.*',
                'categories.category',
                'categories.category_slug',
                'product_photos.photo_type',
                'product_photos.photo_path'
            )
            ->leftJoin('categories', 'products.category', '=', 'categories.id')
            ->leftJoin('product_photos', function ($join) {
                $join->on('product_photos.product_id', '=', 'products.id')
                    ->where('product_photos.photo_type', '=', 'front');
            });

        // ✅ Category filter
        if (!empty($request->category)) {
            $query->where('categories.category_slug', $request->category);
        }

        // ✅ Text search
        if (!empty($request->search_text)) {
            $query->where(function ($q) use ($request) {
                $q->where('products.name', 'like', '%' . $request->search_text . '%')
                  ->orWhere('products.description', 'like', '%' . $request->search_text . '%');
            });
        }

        // ✅ Image search (Imagga)
        if ($request->hasFile('search_image')) {
            try {
                $indexName = 'similarity_test_v1'; // Your trained index name
                $searchImage = $request->file('search_image');

                // ✅ 1️⃣ Upload the search image to Imagga
                $uploadResponse = Http::withBasicAuth(env('IMAGGA_API_KEY'), env('IMAGGA_API_SECRET'))
                    ->attach('image', file_get_contents($searchImage->getRealPath()), $searchImage->getClientOriginalName())
                    ->post('https://api.imagga.com/v2/uploads');

                //\Log::info('Imagga Upload Response: ' . $uploadResponse->body());
                $uploadData = $uploadResponse->json();

                if (empty($uploadData['result']['upload_id'])) {
                    //\Log::error('Imagga upload failed.');
                } else {
                    $uploadId = $uploadData['result']['upload_id'];

                    // ✅ 2️⃣ (Optional) Retrain index if new images were added recently
                    $trainResponse = Http::withBasicAuth(env('IMAGGA_API_KEY'), env('IMAGGA_API_SECRET'))
                        ->put("https://api.imagga.com/v2/similar-images/categories/general_v3/{$indexName}");

                    //\Log::info('Imagga Train Response: ' . $trainResponse->body());

                    // ✅ 3️⃣ Get user-defined threshold (similarity distance)
                    // Smaller value → stricter match (e.g., 0.8 = more similar only)
                    //$threshold = $request->input('distance_threshold', 1.4); // default to 1.4
                    $threshold = 0.3;

                    // ✅ 4️⃣ Search similar images with threshold
                    $searchUrl = "https://api.imagga.com/v2/similar-images/categories/general_v3/{$indexName}";
                    $searchResponse = Http::withBasicAuth(env('IMAGGA_API_KEY'), env('IMAGGA_API_SECRET'))
                        ->get($searchUrl, [
                            'image_upload_id' => $uploadId,
                            'distance' => $threshold
                        ]);

                    \Log::info('Imagga Search Response: ' . $searchResponse->body());
                    $searchData = $searchResponse->json();

                    // ✅ Use correct key name: "images"
                    $matchedIds = collect($searchData['result']['images'] ?? [])
                        ->pluck('id')
                        ->map(fn($id) => (string)$id)
                        ->toArray();

                    if (!empty($matchedIds)) {
                        // ✅ 5️⃣ Map Imagga IDs to Product IDs in DB
                        $productIds = Product::whereIn('imagga_entry_id', $matchedIds)
                            ->pluck('id')
                            ->toArray();

                        if (!empty($productIds)) {
                            $query->whereIn('products.id', $productIds)
                                  ->orderByRaw("FIELD(products.id, " . implode(',', $productIds) . ")");
                        } else {
                            $query->whereRaw('1=0'); // No match in DB
                        }
                    } else {
                        $query->whereRaw('1=0'); // No matches from Imagga
                    }
                }
            } catch (\Exception $e) {
                \Log::error('Imagga image search error: ' . $e->getMessage());
            }
        }

        // ✅ Brand filter
        if (!empty($request->brands) && is_array($request->brands)) {
            $query->whereIn('products.brand_id', $request->brands);
        }

        // ✅ Condition filter
        if (!empty($request->conditions) && is_array($request->conditions)) {
            $query->whereIn('products.condition_id', $request->conditions);
        }

        // ✅ Price filter
        if ($request->filled('min_price')) {
            $query->where('products.price', '>=', $request->min_price);
        }
        if ($request->filled('max_price')) {
            $query->where('products.price', '<=', $request->max_price);
        }

        // ✅ Fetch products
        $products = $query->whereNotNull('products.slug')
            ->where('products.deleted', false)
            ->where('approved', true)
            ->orderBy('products.id', 'desc')
            ->paginate(24)
            ->withQueryString();

        $categories = Category::orderBy('category')->get();
        $brands = Brand::where('is_active', true)->where('deleted', false)->get();
        $conditions = Condition::get();

        return view('products', compact('products', 'categories', 'brands', 'conditions'));
    }

    public function productSelect(Request $request)
    {
        $query = Product::select(
                'products.*',
                'categories.category',
                'brands.name as brand_name',
                'product_models.name as model_name',
                'categories.category_slug',
                'product_photos.photo_type',
                'product_photos.photo_path'
            )
            ->leftJoin('categories', 'products.category', '=', 'categories.id')
            ->leftJoin('brands', 'products.brand_id', '=', 'brands.id')
            ->leftJoin('product_models', 'products.product_model_id', '=', 'product_models.id')
            ->leftJoin('product_photos', function ($join) {
                $join->on('product_photos.product_id', '=', 'products.id')
                    ->where('product_photos.photo_type', '=', 'front');
            });

        // ✅ Image search (Imagga)
        if ($request->hasFile('search_image')) {
            try {
                $indexName = 'similarity_test_v1'; // Your trained index name
                $searchImage = $request->file('search_image');

                // ✅ 1️⃣ Upload the search image to Imagga
                $uploadResponse = Http::withBasicAuth(env('IMAGGA_API_KEY'), env('IMAGGA_API_SECRET'))
                    ->attach('image', file_get_contents($searchImage->getRealPath()), $searchImage->getClientOriginalName())
                    ->post('https://api.imagga.com/v2/uploads');

                \Log::info('Imagga Upload Response: ' . $uploadResponse->body());
                $uploadData = $uploadResponse->json();

                if (empty($uploadData['result']['upload_id'])) {
                    \Log::error('Imagga upload failed.');
                } else {
                    $uploadId = $uploadData['result']['upload_id'];

                    // ✅ 2️⃣ (Optional) Retrain index if new images were added recently
                    $trainResponse = Http::withBasicAuth(env('IMAGGA_API_KEY'), env('IMAGGA_API_SECRET'))
                        ->put("https://api.imagga.com/v2/similar-images/categories/general_v3/{$indexName}");

                    \Log::info('Imagga Train Response: ' . $trainResponse->body());

                    // ✅ 3️⃣ Get user-defined threshold (similarity distance)
                    // Smaller value → stricter match (e.g., 0.8 = more similar only)
                    //$threshold = $request->input('distance_threshold', 1.4); // default to 1.4
                    $threshold = 0.3;

                    // ✅ 4️⃣ Search similar images with threshold
                    $searchUrl = "https://api.imagga.com/v2/similar-images/categories/general_v3/{$indexName}";
                    $searchResponse = Http::withBasicAuth(env('IMAGGA_API_KEY'), env('IMAGGA_API_SECRET'))
                        ->get($searchUrl, [
                            'image_upload_id' => $uploadId,
                            'distance' => $threshold
                        ]);

                    \Log::info('Imagga Search Response: ' . $searchResponse->body());
                    $searchData = $searchResponse->json();

                    // ✅ Use correct key name: "images"
                    $matchedIds = collect($searchData['result']['images'] ?? [])
                        ->pluck('id')
                        ->map(fn($id) => (string)$id)
                        ->toArray();

                    if (!empty($matchedIds)) {
                        // ✅ 5️⃣ Map Imagga IDs to Product IDs in DB
                        $productIds = Product::whereIn('imagga_entry_id', $matchedIds)
                            ->pluck('id')
                            ->toArray();

                        if (!empty($productIds)) {
                            $query->whereIn('products.id', $productIds)
                                  ->orderByRaw("FIELD(products.id, " . implode(',', $productIds) . ")");
                        } else {
                            $query->whereRaw('1=0'); // No match in DB
                        }
                    } else {
                        $query->whereRaw('1=0'); // No matches from Imagga
                    }
                }
            } catch (\Exception $e) {
                \Log::error('Imagga image search error: ' . $e->getMessage());
            }
            $products = $query->whereNotNull('products.slug')
            ->where('products.deleted', false)
            ->where('approved', true)
            ->orderBy('products.id', 'desc')
            ->get();

        }else{
            //$products = array();
            $products = $query->whereNotNull('products.slug')
            ->where('products.deleted', false)
            ->where('approved', true)
            ->orderBy('products.id', 'desc')
            ->get();
        }




        // ✅ Fetch products


        $categories = Category::orderBy('category')->get();
        $brands = Brand::where('is_active', true)->where('deleted', false)->get();
        $conditions = Condition::get();

        return view('member.products', compact('products'));
    }



    /**
     * Helper: Cosine Similarity
     */
    private function cosineSimilarity(array $vec1, array $vec2): float
    {
        // If vector lengths mismatch → return 0
        if (count($vec1) !== count($vec2)) {
            return 0.0;
        }

        $dot = 0.0;
        $normA = 0.0;
        $normB = 0.0;

        foreach ($vec1 as $i => $val) {
            $dot += $val * $vec2[$i];
            $normA += $val ** 2;
            $normB += $vec2[$i] ** 2;
        }

        if ($normA == 0 || $normB == 0) {
            return 0.0;
        }

        return $dot / (sqrt($normA) * sqrt($normB));
    }

    private function normalizeVector(array $v): array
    {
        $v = array_map('floatval', $v);
        $sum = array_sum(array_map(fn($x) => $x * $x, $v));
        $norm = sqrt($sum);

        if ($norm <= 1e-10) {
            Log::warning('Zero or near-zero vector detected');
            return $v;
        }

        return array_map(fn($x) => $x / $norm, $v);
    }





    public function productDetail($slug)
    {

        $data['products'] = Product::select('products.*', 'product_photos.photo_type', 'product_photos.photo_path')
        ->leftJoin('product_photos', function($join) {
            $join->on('product_photos.product_id', '=', 'products.id')
                ->where('product_photos.photo_type', '=', 'front');
        })
        ->where('products.deleted', false)
        ->where('approved', true)
        ->orderBy('products.id', 'desc')
        ->whereNotNull('products.slug')
        ->limit(8)
        ->get();

        $product = Product::select('products.*', 'product_photos.photo_type', 'product_photos.photo_path')
        ->leftJoin('product_photos', function($join) {
            $join->on('product_photos.product_id', '=', 'products.id')
                ->where('product_photos.photo_type', '=', 'front');
        })
        ->where('slug', $slug)->firstOrFail();

        if($product->approved == false || $product->deleted == true){
            return redirect()->route('products');
        }

        $additionalImages = ProductImage::where('product_id', $product->id)->get();

        return view('product_detail', compact('product', 'additionalImages'));
    }

    function contact(){
        $data['site'] = DB::table('contact_details')
        ->join('logo_social_links', 'logo_social_links.id', '=', 'contact_details.id')
        ->first();
        return view('contact', $data);
    }

    function about(){
        $data['blogs'] = blog::select('blogs.*', 'blog_categories.category')
        ->join('blog_categories', 'blog_categories.id', '=', 'blogs.category_id')
        ->limit(3)
        ->get();
        return view('about', $data);
    }

    function blogs(Request $request){
        $blogs = blog::select('blogs.*', 'blog_categories.category')
        ->join('blog_categories', 'blog_categories.id', '=', 'blogs.category_id');
        if(!empty($request->slug)){
            $category_id = DB::table('blog_categories')->where('slug', $request->slug)->value('id');
            $blogs = $blogs->where('category_id', $category_id);
        }
        $data['blogs'] = $blogs->paginate(24);

        return view('blogs', $data);
      }

      function blogDetail(Request $request){
        $blog = blog::select('blogs.*', 'blog_categories.category')
        ->join('blog_categories', 'blog_categories.id', '=', 'blogs.category_id')
        ->where('blogs.slug', $request->slug)
        ->first();



        return view('blog_detail', array(
            'blog' => $blog
        ));
      }

    function cart(){
        $cartItems = [];
        $total = 0;

        if (Auth::check()) {
            $cartItems = Cart::with('product')->where('user_id', Auth::id())->get();
            foreach ($cartItems as $item) {
                $price = $item->product->sale_price ?? $item->product->price;
                $item->subtotal = $price * $item->quantity;
                $total += $item->subtotal;
            }
        } else {
            $sessionCart = Session::get('cart', []);
            foreach ($sessionCart as $productId => $qty) {
                $product = Product::find($productId);
                if ($product) {
                    $price = $product->sale_price ?? $product->price;
                    $cartItems[] = (object)[
                        'product' => $product,
                        'quantity' => $qty,
                        'subtotal' => $price * $qty,
                    ];
                    $total += $price * $qty;
                }
            }
        }

        return view('cart', compact('cartItems', 'total'));
    }


    function productlayoutPost(Request $request){
        $layout = $request->layout;
        Cookie::queue('layout', $layout, 525600);

        return response()->json(array(
          'success' => true
        ));
    }

    function categoryProducts(Request $request){
        $products = product::select('products.*','categories.category', 'categories.category_slug')
        ->leftJoin('categories', 'products.product_category', '=', 'categories.id')->where('categories.category_slug', $request->slug)->paginate(24);
        if(!empty($products) && count($products) > 0){
            $category_name = $products[0]['category'];
        }else{
            $data = category::select('category')->where('category_slug', $request->slug)->first();
            $category_name = $data->category;
        }

        $this->siteinfo();
        $site_contact = $this->site_contact;

        return view('category_products', array(
            'products' => $products,
            'category_name' => $category_name
        ))->with('site_contact', $site_contact);
    }
    function subCategoryProducts(Request $request){
        $products = product::select('products.*','categories.category', 'categories.category_slug')
        ->leftJoin('categories', 'products.product_subcategory', '=', 'categories.id')->where('categories.category_slug', $request->slug)->paginate(24);
        if(!empty($products) && count($products) > 0){
            $category_name = $products[0]['category'];
        }else{
            $data = category::select('category')->where('category_slug', $request->slug)->first();
            $category_name = $data->category;
        }

        $this->siteinfo();
        $site_contact = $this->site_contact;

        return view('category_products', array(
            'products' => $products,
            'category_name' => $category_name
        ))->with('site_contact', $site_contact);
    }

    function aboutus(){
        //Cookie::queue(Cookie::forget('cart'));
        $this->siteinfo();
        $site_contact = $this->site_contact;

        return view('about_us')->with('site_contact', $site_contact);
    }

    function addToCart(Request $request){

        if(!empty(session('user_id'))){
            if(!empty($request->price_id)){
                $cart_data = cart::where('user_id', session('user_id'))->where('product_id', $request->id)->where('variation_id', $request->price_id)->first();
            }else{
                $cart_data = cart::where('user_id', session('user_id'))->where('product_id', $request->id)->first();
            }
            if(!empty($request->qty)){
                $qty = $request->qty;
                if(!empty($cart_data)){
                    $qty = $cart_data->qty + $qty;
                }
            }else{
                if(!empty($cart_data)){
                    $qty = $cart_data->qty + 1;
                }else{
                    $qty = 1;
                }
            }
            if(!empty($cart_data)){
                $cart_obj = cart::find($cart_data->id);
            }else{
                $cart_obj = new cart;
            }
            $cart_obj->user_id = session('user_id');
            $cart_obj->product_id = $request->id;
            $cart_obj->variation_id = $request->price_id;
            $cart_obj->qty = $qty;
            $cart_obj->save();

        }else{
            $add = false;
            if(empty($request->price_id)){
                $product = product::select('id' ,'product_name', 'product_slug', 'product_price', 'featured_image')->where('id', $request->id)->first();
            }else{
                $product = product::select('products.id' ,'products.product_name', 'products.product_slug', 'products.product_price', 'products.featured_image','product_prices.id as price_id','product_prices.price','product_prices.sale_price')
                ->join('product_prices', 'products.id', '=', 'product_prices.product_id')
                ->where('products.id', $request->id)
                ->where('product_prices.id', $request->price_id)
                ->first();
            }

            if($request->hasCookie('cart')){
                $carts=$request->cookie('cart');
                $carts=json_decode($carts);
                foreach($carts as $cart):
                    if(!empty($request->qty)){
                        $qty = $request->qty;
                    }else{
                        $qty = 1;
                    }
                    if(!empty($request->price_id)){ //if product is variation product
                        $variation_id = $cart->variation_id; //price table id
                        if($cart->product_id == $product->id && $cart->variation_id == $product->price_id){ //To check if product and its variation id already exist
                            $qty = $cart->qty + $qty;
                            $add = true;
                        }else{
                            $qty = $cart->qty;
                        }
                    }else{ //if product is regular product
                        $variation_id = NULL;
                        if($cart->product_id == $product->id){
                            $qty = $cart->qty + $qty;
                            $add = true;
                        }else{
                            $qty = $cart->qty;
                        }
                    }

                    //updating quantity of previously added product
                    $cartproduct[] = ['product_id'=>$cart->product_id,'variation_id'=>$variation_id,'product_name'=>$cart->product_name,'product_slug'=>$cart->product_slug,'product_price'=>$cart->product_price,'featured_image'=>$cart->featured_image,'qty'=>$qty];
                endforeach;
            }
            if(!$add){ //new product adding to cart using cookie
                if(!empty($request->qty)){
                    $qty = $request->qty;
                }else{
                    $qty = 1;
                }
                if(!empty($product->price)){//variation price
                    if(!empty($product->sale_price)){
                        $product_price = $product->sale_price;
                    }else{
                        $product_price = $product->price;
                    }
                    $variation_id = $request->price_id;
                }else{ //regular price
                    $product_price = $product->product_price;
                    $variation_id = NULL;
                }
                $cartproduct[] = ['product_id'=>$product->id,'variation_id'=>$variation_id,'product_name'=>$product->product_name,'product_slug'=>$product->product_slug,'product_price'=>$product_price,'featured_image'=>$product->featured_image,'qty'=>$qty];
            }
            $cart=json_encode($cartproduct);
            Cookie::queue('cart', $cart, 525600);
        }

        return response()->json(array(
            'success' => true
          ));
    }

    function removeFromCart(Request $request){

        if(!empty(session('user_id'))){
            cart::where('user_id', session('user_id'))->where('id', $request->id)->delete();
        }else{
            if($request->hasCookie('cart')){

                $carts=$request->cookie('cart');
                $carts=json_decode($carts);
                foreach($carts as $cart):
                    if($cart->product_id != $request->id){
                        $cartproduct[] = ['product_id'=>$cart->product_id,'variation_id'=>$cart->variation_id, 'product_name'=>$cart->product_name,'product_slug'=>$cart->product_slug,'product_price'=>$cart->product_price,'featured_image'=>$cart->featured_image,'qty'=>$cart->qty];
                    }
                endforeach;
                if(empty($cartproduct)){
                    Cookie::queue(Cookie::forget('cart'));
                }else{
                    $cart=json_encode($cartproduct);
                    Cookie::queue('cart', $cart, 525600);
                }
            }
        }

        return response()->json(array(
            'success' => true
          ));
    }

    function addReview(Request $request){
        if(empty($request->email)){
            $check = review::select('id')->where('user_id', session('user_id'))->where('product_id', $request->id)->first();
        }else{
            $check = review::select('id')->where('email', $request->email)->where('product_id', $request->id)->first();
        }

        if(!empty($check->id)){
            $review = review::find($check->id);
        }else{
            $review = new review;
        }
        $review->user_id = session('user_id');
        $review->product_id = $request->id;
        $review->name = $request->name;
        $review->email = $request->email;
        $review->title = $request->title;
        $review->description = $request->description;
        $review->rating = $request->rating;
        $inserted = $review->save();
        if($inserted){

            $count = review::where('product_id', $request->id)->count();
            $avg = review::where('product_id', $request->id)->avg('rating');

            $update_data = array(
                'rating_avg' => round($avg,2),
                'rating_count' => $count
            );
            product::where('id', $request->id)->update($update_data);

            $success = true;
        }else{
            $success = false;
        }

        return response()->json(array(
            'success' => $success
        ));

    }

    function getShipping(Request $request){
        $shipping = shipping_charge::select('id' ,'charges')->where('id', $request->id)->first();
        $shipping_price = $shipping->charges;

        if(!empty(session('user_id'))){
            $request->session()->put('shipping', $shipping->id);
        }else{
            Cookie::queue('shipping', $shipping->id, 525600);
        }

        return response()->json(array(
            'shipping' => $shipping_price
        ));
    }

    function loginRequired(){
        if(!empty(session('user_id'))){
            return redirect()->to(url('/'));
        }

        $this->siteinfo();
        $site_contact = $this->site_contact;

        return view('login_required')->with('site_contact', $site_contact);
    }

    function states(Request $request){
        $states = state::where('country_id', $request->id)->get();
        $data = '<option value="">Select</option>';
        foreach($states as $state){
            $data .= '<option value="'.$state->id.'">'.$state->state_name.'</option>';
        }

        return response()->json(array(
            'list' => $data
        ));
    }

    function addressAdd(Request $request){

        $locationData = Location::get('https://'.$request->ip());
        /*echo '---<br>';
        print_r($locationData);
        echo '<br>---<br>';*/
        $countries = country::get();
        if(!empty($locationData->countryName)){
            foreach($countries as $country){
                if($country->country_name == $locationData->countryName){
                    $states = state::where('country_id', $country->id)->get();
                }
            }
        }else{
            $states = null;
        }

        $user = User::select('email', 'phone')->where('id', session('user_id'))->first();

        $this->siteinfo();
        $site_contact = $this->site_contact;

        return view('address_add', array(
            'locationData' => $locationData,
            'countries' => $countries,
            'states' => $states,
            'user' => $user
        ))->with('site_contact', $site_contact);
    }

    function addressAddPost(Request $request){
        if(user_address::where('user_id', session('user_id'))->exists()){
            $default_address = 0;
        }else{
            $default_address = 1;
        }
        $address = new user_address;
        $address->user_id = session('user_id');
        $address->name = $request->name;
        $address->email = $request->email;
        $address->phone = $request->phone;
        $address->country = $request->country;
        $address->street_address = $request->street_address;
        $address->city = $request->city;
        $address->state = $request->state;
        $address->postcode = $request->postcode;
        $address->postcode = $default_address;
        $inserted = $address->save();
        if($inserted){
            $success = true;
        }else{
            $success = false;
        }

        return response()->json(array(
            'success' => $success
        ));
    }

    function addressSetPost(Request $request){
        $address = user_address::find($request->id);
        $address->default_address = 1;
        $updated = $address->save();
        if($updated){
            $success = true;
            $data_update = array(
                'default_address' => 0
            );
            user_address::where('user_id', session('user_id'))->where('id', '!=', $request->id)->update($data_update);
        }else{
            $success = false;
        }

        return response()->json(array(
            'success' => true
        ));
    }

    function checkout(Request $request){
        if(!cart::where('user_id', session('user_id'))->exists()){
            return redirect()->back();
        }elseif(!user_address::where('user_id', session('user_id'))->exists()){
            return redirect()->to(url('add_address'));
        }

        $payment_gateways = payment_gateway::where('status', 1)->get();
        $addresses = user_address::select('user_addresses.*', 'countries.country_name', 'states.state_name')
        ->join('countries', 'user_addresses.country', '=', 'countries.id')
        ->join('states', 'user_addresses.state', '=', 'states.id')
        ->where('user_addresses.user_id', session('user_id'))->get();
        $coupon = coupon::where('applied_by', session('user_id'))->whereNull('used')->orWhere('used', '<', 1)->first();
        $cart_data = cart::select('carts.*', 'products.product_slug', 'products.product_name', 'products.product_price', 'products.featured_image')
                    ->join('products', 'carts.product_id', '=', 'products.id')
                    ->where('user_id', session('user_id'))->get();

        if(!empty(session('shipping'))){
            $shipping = shipping_charge::select('id' ,'charges')->where('id', session('shipping'))->first();
        }else{
            $shipping = shipping_charge::select('shipping_charges.*', 'shpping_types.shipping_type as shipping')->join('shpping_types', 'shipping_charges.shipping_type','=','shpping_types.id')->get();
        }

         /*** Add New address start ***/
        $locationData = Location::get('https://'.$request->ip());
        $countries = country::get();
        if(!empty($locationData->countryName)){
            foreach($countries as $country){
                if($country->country_name == $locationData->countryName){
                    $states = state::where('country_id', $country->id)->get();
                }
            }
        }else{
            $states = null;
        }

        /*** Add New address end ***/

        $this->siteinfo();
        $site_contact = $this->site_contact;

        return view('checkout', array(
            'shipping' => $shipping,
            'cart_data' => $cart_data,
            'payment_gateways' => $payment_gateways,
            'locationData' => $locationData,
            'countries' => $countries,
            'states' => $states,
            'addresses' => $addresses,
            'coupon' => $coupon
        ))->with('site_contact', $site_contact);
    }

    function checkoutPost(Request $request){
        if(!empty(session('user_id'))){

            $carts = cart::where('user_id', session('user_id'))->get();

            foreach($carts as $cart){
                $total_price = $total_price + ($cart->product_price * $cart->qty);
            }

            if(!empty(request()->cookie('shipping')) && request()->cookie('shipping') > 0){
                $shpping = shipping_charge::select('id' ,'charges')->where('id', session('shipping'))->first();

                $shipping = $shpping->charges;
            }else{
                $shipping = 0;
            }

        }else{
            $carts=request()->cookie('cart');
            $carts=json_decode($carts);

            $total_price = 0;
            foreach($carts as $cart){
                $total_price = $total_price + ($cart->product_price * $cart->qty);
            }

            if(!empty(request()->cookie('shipping')) && request()->cookie('shipping') > 0){
                $shpping = shipping_charge::select('id' ,'charges')->where('id', request()->cookie('shipping'))->first();
                $shipping = $shpping->charges;
            }else{
                $shipping = 0;
            }

            if($request->create_account){
                $email = User::select('id')->where('email', $request->email)->first();
                if(empty($email->id)){
                    $user = new User;
                    $user->name = $request->name;
                    $user->email = $request->email;
                    $user->password = $request->password;
                    $user->phone = $request->phone;
                    $user->save();
                    $user_id = $user->id;

                    $address = new user_address;
                    if(!empty($user_id )){
                        $address->user_id = $user_id;
                    }
                    $address->country = $request->country;
                    $address->street_address = $request->street_address;
                    $address->city = $request->city;
                    $address->state = $request->state;
                    $address->postcode = $request->postcode;
                    $address->save();
                }
            }else{
                $user_id = null;
            }
        }

        $order = new order;
        $order->user_id = $user_id;
        $order->name = $request->name;
        $order->company = $request->company_name;
        $order->country = $request->country;
        $order->street_address = $request->street_address;
        $order->city = $request->city;
        $order->state = $request->state;
        $order->postcode = $request->postcode;
        $order->phone = $request->phone;
        $order->email = $request->email;
        $order->order_note = $request->order_note;
        $order->payment = $total_price;
        $order->shipping = $shipping;
        $inserted = $order->save();

        if($inserted){
            $success = true;
        }else{
            $success = false;
        }

        return response()->json(array(
            'success' => $success
        ));
    }

    function searchPost(Request $request){
        $products = product::where('product_name', 'like', '%'.$request->keyword.'%')->get();

        $data = '<ul>';
        foreach($products as $product){
            $data .= '<li><a href="'.url('product/'.$product->product_slug).'">'.$product->product_name.'</a></li>';
        }
        $data .= '</ul>';

        return response()->json(array(
            'result' => $data
        ));
    }




    function coupon(Request $request){

            $updated = coupon::where('name', $request->coupon)->whereNull('applied_by')->orWhere('applied_by', '<', 1)->update(['applied_by' => session('user_id')]);

        if($updated){
            //if(coupon::where('name', '!=', $request->coupon)->where('applied_by', session('id'))->whereNull('used')->orWhere('used', '<', 1)->exists()){
                coupon::where('name', '!=', $request->coupon)->where('applied_by', session('user_id'))->whereNull('used')->orWhere('used', '<', 1)->update(['applied_by' => NULL]);
            //}
            //$coupon = coupon::where('name', $request->coupon)->first();
            //$request->session()->put('coupon_amount', $coupon->amount);
            //$request->session()->put('coupon_type', $coupon->amount_type);
          $success = true;
        }else{
          $success = false;
        }

        return response()->json(array(
          'success' => $success
        ));
      }



      function orderSuccess(){

        $this->siteinfo();
        $site_contact = $this->site_contact;

        return view('order_success')->with('site_contact', $site_contact);
    }

    function orderFailed(){

        $this->siteinfo();
        $site_contact = $this->site_contact;

        return view('order_failed')->with('site_contact', $site_contact);
    }

    function orderHistory(Request $request){
       $orders = order::paginate(24);
        $this->siteinfo();
        $site_contact = $this->site_contact;

        return view('order_history', ['orders' => $orders])->with('site_contact', $site_contact);
    }

    function orderDetail(Request $request){

        $order = order::select('orders.*', 'states.state_name', 'countries.country_name')
        ->join('states', 'orders.state','=', 'states.id')
        ->join('countries', 'orders.country','=', 'countries.id')
        ->where('orders.order_id', base64_decode($request->order_id))
        ->first();
        echo base64_decode($request->order_id);

        $product_detail = unserialize($order->product);
        for($i=0; $i<count($product_detail); $i++){
            $product_data = explode('|', $product_detail[$i]);
            $product_ids[] = $product_data[0];
        }

        $products = product::select('id', 'product_name', 'product_slug', 'featured_image')->whereIn('id', $product_ids)->get();

        $this->siteinfo();
        $site_contact = $this->site_contact;

        return view('order_detail', array(
            'order' => $order,
            'products' => $products
          ))->with('site_contact', $site_contact);
    }

    public function invoice(Request $request){
        $order = order::select('orders.*', 'states.state_name', 'countries.country_name')
        ->join('states', 'orders.state','=', 'states.id')
        ->join('countries', 'orders.country','=', 'countries.id')
        ->where('orders.order_id', base64_decode($request->order_id))
        ->first();

        $product_detail = unserialize($order->product);
        for($i=0; $i<count($product_detail); $i++){
            $product_data = explode('|', $product_detail[$i]);
            $product_ids[] = $product_data[0];
        }

        $products = product::select('id', 'product_name', 'product_slug', 'featured_image')->whereIn('id', $product_ids)->get();

        $this->siteinfo();
        $siteinfo = $this->site_contact;


        return view('pdf.invoice',  array(
            'order' => $order,
            'products' => $products,
            'siteinfo' => $siteinfo
          ));
    }

    public function invoiceDownload(Request $request){
        $order = order::select('orders.*', 'states.state_name', 'countries.country_name')
        ->join('states', 'orders.state','=', 'states.id')
        ->join('countries', 'orders.country','=', 'countries.id')
        ->where('orders.order_id', base64_decode($request->order_id))
        ->first();

        $product_detail = unserialize($order->product);
        for($i=0; $i<count($product_detail); $i++){
            $product_data = explode('|', $product_detail[$i]);
            $product_ids[] = $product_data[0];
        }

        $products = product::select('id', 'product_name', 'product_slug', 'featured_image')->whereIn('id', $product_ids)->get();

        $this->siteinfo();
        $siteinfo = $this->site_contact;

        $phone = explode(',', $siteinfo->phone);
        if(!empty($siteinfo->phone)){
            $phone_data = '';
            for($i=0; $i<count($phone); $i++){
              if($i > 0){
                $phone_data .= '&nbsp;';
                }
                $phone_data .= '<a href="tel:'.preg_replace('/[^A-Za-z0-9\-]/', '', str_replace('-', '', filter_var(trim($phone[$i]), FILTER_SANITIZE_NUMBER_INT))).'">'.trim($phone[$i]).'</a>';
            }
        }

        $email = explode(',', $siteinfo->email);
        if(!empty($siteinfo->email)){
            $email_data = '';
            for($i=0; $i<count($email); $i++){
              if($i > 0){
                $email_data .= '&nbsp;';
                }
                $email_data .= '<a href="tel:'.trim($email[$i]).'">'.trim($email[$i]).'</a>';
            }
        }

        $data = [
            'logo' => $siteinfo->logo,
            'street_address' => $siteinfo->street_address,
            'city' => $siteinfo->city,
            'state' => $siteinfo->state,
            'phone_data' => $siteinfo->phone,
            'email_data' => $siteinfo->email,
            'order_id' => $order->order_id,
            'payment_id' => $order->payment_id,
            'order_name' => $order->name,
            'order_street_address' => $order->street_address,
            'order_city' => $order->city,
            'order_state_name' => $order->state_name,
            'order_country_name' => $order->country_name,
            'order_postcode' => $order->postcode,
            'order_email' => $order->email,
            'order_created_at' => $order->updated_at,
            'products' => $products,
            'order_product' => $order->product,
            'coupon_amount' => $order->coupon_amount,
            'shipping' => $order->shipping,
            'order_total' => $order->payment
        ];
        $pdf = PDF::loadView('pdf.invoice_download', $data)->setPaper('a4', 'landscape');
        return $pdf->download('invoice.pdf');
    }

    function paypal(){
        return view('paypal');
    }



}
