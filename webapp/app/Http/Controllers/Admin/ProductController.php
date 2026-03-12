<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ProductImage;
use App\Models\Product;
use App\Models\Category;
use App\Models\Brand;
use App\Models\ProductModel;
use App\Models\Accessory;
use App\Models\Style;
use App\Models\Size;
use App\Models\SizeImage;
use App\Models\Condition;
use App\Models\ProductPhoto;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use App\Services\ClarifaiService;
use App\Models\ProductEmbedding;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use App\Services\ProductPricingService;
use DataTables;
use DB;

class ProductController extends Controller
{

    function add(){
        $data['categories'] = Category::where('parent_category', null)->get();
        $data['user_product'] = array();
        $data['sizes'] = Size::get();

        return view('admin.products.form', $data);
    }

    public function edit($id, ClarifaiService $clarifai)
    {

        $id = base64_decode($id);
        $product = Product::with('images')->findOrFail($id);

        $user_product = Product::select('products.accessory_ids', 'brands.name as brand_name', 'product_models.name as model_name', 'product_models.image as model_image', 'styles.name as style_name', 'styles.image as style_image', 'sizes.name as size_name', 'conditions.name as condition_name')
        ->leftJoin('brands', 'brands.id', '=', 'products.brand_id')
        ->leftJoin('product_models', 'product_models.id', '=', 'products.product_model_id')
        ->leftJoin('styles', 'styles.id', '=', 'products.style_id')
        ->leftJoin('sizes', 'sizes.id', '=', 'products.size_id')
        ->leftJoin('conditions', 'conditions.id', '=', 'products.condition_id')
        ->where('products.id', $id)
        ->first();

        $sizes = Size::get();
        $brands = Brand::where('category_id', $product->category)->get();
        $product_models = ProductModel::where('brand_id', $product->brand_id)->get();
        $styles = Style::where('model_id', $product->product_model_id)->get();

        if (!empty($user_product->accessory_ids)) {
            $accessaries = Accessory::whereIn('id', unserialize($user_product->accessory_ids))->get();
        } else {
            $accessaries = [];
        }

        $photos = ProductPhoto::where('product_id', $id)->get();

        $categories = Category::all();
        $subcategories = Category::where('parent_category', $product->category)->get();

        return view('admin.products.form', compact('product', 'user_product', 'photos', 'accessaries', 'categories', 'subcategories', 'brands', 'product_models', 'styles','sizes'));
    }

    public function save(Request $request, ClarifaiService $clarifai)
    {
        $isUpdate = !empty($request->id);
        $product = $isUpdate ? Product::find($request->id) : new Product;

        if (!$product) {
            return response()->json([
                'success' => false,
                'message' => 'Product not found for update.',
                'required' => false,
                'product_id' => false
            ]);
        }

        /* ===========================
        VALIDATION
        =========================== */
        if (empty($request->name) || empty($request->price)) {
            return response()->json([
                'success' => false,
                'required' => true,
                'product_id' => false
            ]);
        }

        /* ===========================
        BASIC PRODUCT DATA
        =========================== */
        // Basic product data (unchanged)
        $product->name        = $request->name;
        $product->slug        = Str::slug($request->name);
        $product->model       = $request->model;
        $product->quantity    = $request->quantity;
        $product->category    = $request->category;
        $product->subcategory = $request->subcategory;
        $product->brand_id    = $request->brand_id;
        $product->product_model_id = $request->product_model_id;
        $product->style_id    = $request->style_id;
        $product->size_id     = $request->size_id;
        $product->tax         = $request->tax;
        $product->short_description = $request->short_description;
        $product->description       = $request->description;
        $product->variation         = $request->filled('variation') ? 1 : 0;
        $product->meta_title        = $request->meta_title;
        $product->meta_description  = $request->meta_description;
        $product->meta_keywords     = $request->meta_keywords;

        // Pricing inputs – reuse the same logic
        $pricingProduct = $this->buildPricingProductFromRequest($request);

        // Copy these fields to the real product
        $product->price       = $pricingProduct->price;
        $product->conditions       = $pricingProduct->conditions;
        $product->age_group        = $pricingProduct->age_group;
        $product->odor_damage      = $pricingProduct->odor_damage;
        $product->has_original_bill= $pricingProduct->has_original_bill;
        $product->has_auth_card    = $pricingProduct->has_auth_card;
        $product->has_dust_bag     = $pricingProduct->has_dust_bag;
        $product->has_box          = $pricingProduct->has_box;
        $product->strap_missing    = $pricingProduct->strap_missing;
        $product->hardware_broken  = $pricingProduct->hardware_broken;
        $product->interior_stain   = $pricingProduct->interior_stain;
        $product->serial_missing   = $pricingProduct->serial_missing;

        // Calculate price with exactly the same values as preview
        $pricing = ProductPricingService::calculate($pricingProduct);

        $product->max_price   = $pricing['price'];
        $product->min_price   = $pricing['min_price'];
        $product->is_rejected = $pricing['status'] === 'rejected';

        // Condition FK – use same name as select
        $condition_id = Condition::where('name', $product->conditions)->value('id');
        $product->condition_id = $condition_id;
        $product->is_rejected  = $pricing['status'] === 'rejected';

        /* ===========================
        IMAGE HANDLING
        =========================== */
        $imageUrl = null;

        if ($request->hasFile('featured_image')) {
            if ($isUpdate && $product->featured_image && Storage::disk('public')->exists($product->featured_image)) {
                Storage::disk('public')->delete($product->featured_image);
            }

            $path = $request->file('featured_image')->store('products', 'public');
            $product->featured_image = $path;
            $imageUrl = asset('webapp/storage/app/public/' . $path);
        }

        /* ===========================
        META / ADMIN DATA
        =========================== */
        if (!$isUpdate) {
            $product->added_by = Auth::id();
        }

        $product->approved = (Auth::user()->role_id == 3) ? 0 : 1;

        /* ===========================
        SAVE PRODUCT
        =========================== */
        $product->save();
        $product_id = $product->id;

        /* ===========================
        IMAGE AI UPLOAD (OPTIONAL)
        =========================== */
        if (!empty($imageUrl) && $request->hasFile('featured_image')) {
            $this->uploadToImagga($product_id, $imageUrl, $request->file('featured_image'));
        }

        /* ===========================
        ADDITIONAL IMAGES
        =========================== */
        if ($request->hasFile('additional_images')) {

            // Upload first image to AI
            $firstImage = $request->file('additional_images')[0];
            $firstPath = $firstImage->store('products', 'public');
            $firstUrl  = asset('webapp/storage/app/public/' . $firstPath);

            $this->uploadToImagga($product_id, $firstUrl, $firstImage);

            // Save all images
            foreach ($request->file('additional_images') as $image) {
                $path = $image->store('products', 'public');

                ProductImage::create([
                    'product_id'    => $product_id,
                    'product_image' => $path,
                ]);
            }
        }

        return response()->json([
            'success'    => true,
            'required'   => false,
            'product_id' => $product_id,
            'updated'    => $isUpdate
        ]);
    }

    private function buildPricingProductFromRequest(Request $request): Product
    {
        $product = new Product();

        $product->price  = (float) $request->input('price', 0);
        $product->conditions  = strtolower(trim($request->input('conditions'))); // unified
        $product->age_group   = $request->input('age_group');
        $product->odor_damage = strtolower($request->input('odor_damage', 'none'));

        $product->brand_id = $request->input('brand_id');

        // Documentation
        $product->has_original_bill = $request->has('has_original_bill');
        $product->has_auth_card     = $request->has('has_auth_card');
        $product->has_dust_bag      = $request->has('has_dust_bag');
        $product->has_box           = $request->has('has_box');

        // Accessories
        $product->strap_missing     = $request->has('strap_missing');
        $product->hardware_broken   = $request->has('hardware_broken');
        $product->interior_stain    = $request->has('interior_stain');
        $product->serial_missing    = $request->has('serial_missing');

        return $product;
    }


    public function previewPrice(Request $request)
    {
        $product = $this->buildPricingProductFromRequest($request);

        return response()->json(
            ProductPricingService::calculate($product)
        );
    }



    public function uploadToXimilar($imageUrl, $product_id){
    echo $imageUrl.' Start<br><pre>';

    $record = [
        "_id" => "product_" . $product_id,
        "_url" => $imageUrl,
        "Top Category" => "Bags",
        "Category" => "Bags",
    ];

    try {
        $response = Http::withHeaders([
            'authorization' => 'Token ' . env('XIMILAR_API_TOKEN'),
            'collection-id' => env('XIMILAR_COLLECTION_ID'),
            'content-type' => 'application/json',
        ])->post('https://api.ximilar.com/image_matching/v2/insert', [
            "records" => [$record],
        ]);

        echo 'Status: '.$response->status().'<br>';
        echo 'Body: <pre>'.print_r($response->body(), true).'</pre>';

        if ($response->successful()) {
            $responseData = $response->json();
            if (!empty($responseData['answer_records']) || !empty($responseData['status'])) {
                ProductEmbedding::create([
                    'product_id' => $product_id,
                    'api_id' => 2,
                    'embedding' => json_encode($responseData),
                ]);
                echo "Saved in DB.<br>";
            }
        } else {
            echo "API call failed.<br>";
            // Log or handle failed response here as necessary
        }
    } catch (\Exception $e) {
        echo "Exception: " . $e->getMessage() . "<br>";
    }
}



    public function uploadToImagga($product_id, $imageUrl, $image)
    {
        try {
            $imageFile = $image;
            $indexName = 'similarity_test_v1';

            $response = Http::withBasicAuth(env('IMAGGA_API_KEY'), env('IMAGGA_API_SECRET'))
                ->attach(
                    'image', file_get_contents($imageFile->getRealPath()), $imageFile->getClientOriginalName()
                )
                ->post("https://api.imagga.com/v2/categories/general_v3?save_id={$product_id}&save_index={$indexName}");

            \Log::info('Imagga API response status: ' . $response->status());
            \Log::info('Imagga API response body: ' . $response->body());

            $responseData = $response->json();

            // ✅ Use lowercase 'added_id' as per Imagga API response
            if (!empty($responseData['result']['added_id'])) {
                $entryId = $responseData['result']['added_id'];

                $product = Product::find($product_id);
                if ($product) {
                    $product->imagga_entry_id = $entryId;
                    $product->save();
                    \Log::info("Imagga entry_id saved successfully for product ID: {$product_id}");
                }
            } else {
                \Log::error('Imagga API failed to upload image for product ID: ' . $product_id);
            }
        } catch (\Exception $e) {
            \Log::error('Imagga upload exception: ' . $e->getMessage());
        }
    }

    public function trainImaggaIndex()
    {
        try {
            $indexName = 'similarity_test_v1'; // same index name used in upload

            $response = Http::withBasicAuth(env('IMAGGA_API_KEY'), env('IMAGGA_API_SECRET'))
                ->put("https://api.imagga.com/v2/similar-images/categories/general_v3/{$indexName}");

            \Log::info('Imagga Train Index Response: ' . $response->body());

            $responseData = $response->json();

            if (!empty($responseData['result']['ticket_id'])) {
                $ticketId = $responseData['result']['ticket_id'];

                // You can save this ticket ID somewhere (e.g. in DB or cache)
                \Log::info("Imagga index training started. Ticket ID: {$ticketId}");
                return $ticketId;
            } else {
                \Log::error('Failed to start Imagga index training.');
                return false;
            }
        } catch (\Exception $e) {
            \Log::error('Imagga train exception: ' . $e->getMessage());
            return false;
        }
    }
    public function listImaggaTrainings()
    {
        try {
            $response = Http::withBasicAuth(
                env('IMAGGA_API_KEY'),
                env('IMAGGA_API_SECRET')
            )->get('https://api.imagga.com/v2/trainings');

            Log::info('Imagga Trainings List Response: ' . $response->body());

            if ($response->successful()) {
                return $response->json();
            }

            Log::error('Failed to fetch Imagga trainings.');
            return false;

        } catch (\Exception $e) {
            Log::error('Imagga list trainings exception: ' . $e->getMessage());
            return false;
        }
    }
    //4728c33ab758053540eef99b5534d31a5964e556589ed11dcd484d981ff1556aad416af87d419c6909fbfa1cf8a00c0b549a
    public function checkImaggaTrainingStatus($ticketId='4728c33ab758053540eef99b5534d31a5964e556589ed11dcd484d981ff1556aad416af87d419c6909fbfa1cf8a00c0b549a')
    {
        try {
            $response = Http::withBasicAuth(env('IMAGGA_API_KEY'), env('IMAGGA_API_SECRET'))
                ->get("https://api.imagga.com/v2/tickets/{$ticketId}");

            \Log::info("Imagga Check Ticket Response for {$ticketId}: " . $response->body());

            $responseData = $response->json();

            if (!empty($responseData['result']['is_final']) && $responseData['result']['is_final'] === true) {
                $message = $responseData['result']['ticket_result']['message'] ?? 'Training finished.';
                \Log::info("Imagga index training completed: {$message}");
                return $message;
            } else {
                \Log::info("Imagga index training still in progress for ticket {$ticketId}");
                return 'Training still in progress';
            }
        } catch (\Exception $e) {
            \Log::error('Imagga check training exception: ' . $e->getMessage());
            return 'Error checking training status';
        }
    }

    function list(Request $request){

        if ($request->ajax() && $request->draw) {

         $data = Product::select('products.*', 'categories.category')
         ->join('users', 'users.id', '=','products.added_by')
         ->leftJoin('categories', 'products.category', '=', 'categories.id')
         ->where('role_id', '<', 3)
         ->where('products.deleted', false)
         ->orderBy('id', 'desc')->get();
         return Datatables::of($data)
                 ->addIndexColumn()
                 ->addColumn('image', function($row){
                     if(!empty($row->featured_image)){
                         $image = '<img src="'.asset('webapp/storage/app/public/' . $row->featured_image).'" class="img-thumbnail" style="height: 80px">';
                     }else{
                         $image = 'N/A';
                     }

                      return $image;
              })
              ->addColumn('tax', function($row){

                $tax = $row->tax;
                if(!empty($tax)){
                  $tax .= '%';
                }

                 return $tax;
         })
                 ->addColumn('date', function($row){

                     $date = date("d M Y", strtotime($row->created_at));

                      return $date;
              })
                 ->addColumn('action', function($row){

                     $btn = '<div class="dropdown">
                            <button class="btn btn-light dropdown-toggle" type="button" id="productActions' . $row->id . '" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="fa fa-ellipsis-v"></i>
                            </button>
                            <ul class="dropdown-menu" aria-labelledby="productActions' . $row->id . '">
                                <li>
                                    <a class="dropdown-item" href="' . url('admin/product/form/' . base64_encode($row->id)) . '">
                                        <i class="fa fa-edit me-2 text-primary"></i> Edit
                                    </a>
                                </li>
                                <li>
                                    <button class="dropdown-item text-danger" type="button" onclick="deleteConfirm(' . $row->id . ')">
                                        <i class="fa fa-trash me-2"></i> Delete
                                    </button>
                                </li>
                            </ul>
                        </div>';

                         return $btn;
                 })
                 ->rawColumns(['image','tax','date','action'])
                 ->make(true);
        }
        return view('admin.products.list');
     }

    public function userProducts(Request $request, $user_id = null)
    {
        if ($request->ajax() && $request->draw) {

            $query = Product::select('products.*', 'categories.category')
                ->join('users', 'users.id', '=', 'products.added_by')
                ->leftJoin('categories', 'products.category', '=', 'categories.id')
                ->where('role_id', '=', 3)
                ->where('products.deleted', false);

            if ($user_id) {
                $query->where('products.added_by', $user_id);
            }

            $data = $query->orderBy('products.id', 'desc')->get();

            return Datatables::of($data)
                ->addIndexColumn()
                ->addColumn('image', function($row){
                    if (!empty($row->featured_image)) {
                        return '<img src="'.asset('webapp/storage/app/public/' . $row->featured_image).'" class="img-thumbnail" style="height: 80px">';
                    }
                    return 'N/A';
                })
                ->addColumn('approved', function($row){
                    $check = $row->approved == 1 ? 'checked' : '';
                    $label = $row->approved == 1
                        ? '<span class="text-success fw-bold">Approved</span>'
                        : '<span class="text-danger fw-bold">Pending</span>';
                    $statusVal = $row->approved == 1 ? 0 : 1;

                    return '<span class="d-none">'.$row->approved.'</span>
                            <div class="form-check form-switch">
                                <input id="user_'.$row->id.'" class="form-check-input" type="checkbox" onclick="return status_change('.$row->id.','.$statusVal.')" '.$check.'>
                                <label class="form-check-label" for="user_'.$row->id.'">'.$label.'</label>
                            </div>';
                })
                ->addColumn('tax', fn($row) => !empty($row->tax) ? $row->tax.'%' : '')
                ->addColumn('date', fn($row) => date("d M Y", strtotime($row->created_at)))
                ->addColumn('action', function($row){
                    return '<div class="dropdown">
                        <button class="btn btn-light dropdown-toggle" type="button" id="productActions' . $row->id . '" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="fa fa-ellipsis-v"></i>
                        </button>
                        <ul class="dropdown-menu" aria-labelledby="productActions' . $row->id . '">
                            <li>
                                <a class="dropdown-item" href="' . url('admin/product/form/' . base64_encode($row->id)) . '">
                                    <i class="fa fa-edit me-2 text-primary"></i> Edit
                                </a>
                            </li>
                            <li>
                                <button class="dropdown-item text-danger" type="button" onclick="deleteConfirm(' . $row->id . ')">
                                    <i class="fa fa-trash me-2"></i> Delete
                                </button>
                            </li>
                        </ul>
                    </div>';
                })
                ->rawColumns(['image', 'tax', 'date', 'approved', 'action'])
                ->make(true);
        }

        if ($user_id) {
            return view('admin.products.user_specific_products', compact('user_id'));
        } else {
            return view('admin.products.user_products');
        }
    }

     function delete(Request $request){
        $model = Product::find($request->id);
        $model->deleted = 1;
        $success = $model->save();

        return response()->json(array(
            'success' => $success
        ));
    }

     public function permanentDelete(Request $request)
    {
        $product = Product::with('images')->find($request->id);

        if (!$product) {
            return response()->json(['success' => false, 'message' => 'Product not found']);
        }

        // Delete featured image if it exists
        if ($product->featured_image && Storage::disk('public')->exists($product->featured_image)) {
            Storage::disk('public')->delete($product->featured_image);
        }

        // Delete additional images
        if ($product->images && $product->images->count()) {
            foreach ($product->images as $image) {
                if (Storage::disk('public')->exists($image->product_image)) {
                    Storage::disk('public')->delete($image->product_image);
                }
            }
            // Delete image records from DB
            ProductImage::where('product_id', $product->id)->delete();
        }

        // Finally, delete the product
        $deleted = $product->delete();

        return response()->json([
            'success' => $deleted,
        ]);
    }

    function productApprove(Request $request){
        $model = Product::find($request->id);
        $model->approved = $request->status;
        $success = $model->save();

        return response()->json(array(
            'success' => $success
        ));
    }

    function brands(Request $request){
        $categories = Category::whereNull('parent_category')->get();
        if ($request->ajax() && $request->draw) {

         $data = Brand::select('brands.*', 'categories.category')
         ->join('categories', 'brands.category_id', '=', 'categories.id')
         ->where('brands.deleted', false)
         ->orderBy('brands.id', 'desc')->get();
         return Datatables::of($data)
            ->addIndexColumn()
            ->addColumn('image', function($row){
                if(!empty($row->image)){
                    $image = '<img src="'.asset('webapp/storage/app/public/' . $row->image).'" class="img-thumbnail" style="height: 80px">';
                }else{
                    $image = 'N/A';
                }

                return $image;
              })
            ->addColumn('name', function($row){
                $text = '<span class="name_'.$row->id.'">'.$row->name.'</span>';
                return $text;
              })
            ->addColumn('date', function($row){
                $date = date("d M Y", strtotime($row->created_at));
                return $date;
            })
                 ->addColumn('action', function($row){

                     $btn = '<div class="dropdown">
                            <button class="btn btn-light dropdown-toggle" type="button" id="productActions' . $row->id . '" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="fa fa-ellipsis-v"></i>
                            </button>
                            <ul class="dropdown-menu" aria-labelledby="productActions' . $row->id . '">
                                <li>
                                    <a class="dropdown-item" href="'.route('brand.models', $row->id).'">
                                        <i class="fa fa-plus me-2 text-success"></i> Add Model
                                    </a>
                                </li>
                                <li>
                                    <button class="dropdown-item" onclick="return update_fn('.$row->id.','.$row->category_id.')">
                                        <i class="fa fa-edit me-2 text-primary"></i> Edit
                                    </button>
                                </li>
                                <li>
                                    <button class="dropdown-item text-danger" type="button" onclick="deleteConfirm(' . $row->id . ')">
                                        <i class="fa fa-trash me-2"></i> Delete
                                    </button>
                                </li>
                            </ul>
                        </div>';

                         return $btn;
                 })
                 ->rawColumns(['name','image','date','action'])
                 ->make(true);
        }
        return view('admin.products.brands', ['categories' => $categories]);
     }
     function brandSave(Request $request){
        if(!empty($request->id)){
            $model = Brand::find($request->id);
        }else{
            $model = new Brand;
        }
        if ($request->hasFile('featured_image')) {
            // Delete old image if updating
            if (!empty($request->id) && $model->image && Storage::disk('public')->exists($model->image)) {
                Storage::disk('public')->delete($model->image);
            }

            $featured_image_path = $request->file('featured_image')->store('brands', 'public');
            $model->image = $featured_image_path;
        }
        $model->name = $request->name;
        $model->category_id = $request->category_id;
        $success = $model->save();

        return response()->json(array(
            'success' => $success
        ));
    }
    function brandDelete(Request $request){
        $model = Brand::find($request->id);
        $model->deleted = 1;
        $success = $model->save();

        return response()->json(array(
            'success' => $success
        ));
    }

    function models(Request $request, $brand_id = null){
        if ($request->ajax() && $request->draw) {
         $data = ProductModel::select('product_models.*', 'brands.name as brand_name')
         ->join('brands', 'brands.id', '=', 'product_models.brand_id');
         if(!empty($brand_id)){
            $data = $data->where('product_models.brand_id', $brand_id);
         }
         $data = $data->where('product_models.deleted', false)
         ->orderBy('product_models.id', 'desc')->get();
         return Datatables::of($data)
            ->addIndexColumn()
            ->addColumn('name', function($row){
                $text = '<span class="name_'.$row->id.'">'.$row->name.'</span>';
                return $text;
              })
              ->addColumn('image', function($row){
                if(!empty($row->image)){
                    $image = '<img src="'.asset('webapp/storage/app/public/' . $row->image).'" class="img-thumbnail" style="height: 80px">';
                }else{
                    $image = 'N/A';
                }

                return $image;
              })
            ->addColumn('date', function($row){
                $date = date("d M Y", strtotime($row->created_at));
                return $date;
            })
                 ->addColumn('action', function($row){

                     $btn = '<div class="dropdown">
                            <button class="btn btn-light dropdown-toggle" type="button" id="productActions' . $row->id . '" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="fa fa-ellipsis-v"></i>
                            </button>
                            <ul class="dropdown-menu" aria-labelledby="productActions' . $row->id . '">
                                <li>
                                    <a class="dropdown-item" href="'.route('model.styles', $row->id).'">
                                        <i class="fa fa-plus me-2 text-success"></i> Add Style
                                    </a>
                                </li>
                                <li>
                                    <button class="dropdown-item" onclick="return update_fn('.$row->id.','.$row->brand_id.')">
                                        <i class="fa fa-edit me-2 text-primary"></i> Edit
                                    </button>
                                </li>
                                <li>
                                    <button class="dropdown-item text-danger" type="button" onclick="deleteConfirm(' . $row->id . ')">
                                        <i class="fa fa-trash me-2"></i> Delete
                                    </button>
                                </li>
                            </ul>
                        </div>';

                         return $btn;
                 })
                 ->rawColumns(['name','image','date','action'])
                 ->make(true);
        }
        if ($brand_id) {
            $brand = Brand::where('id', $brand_id)->first();
            return view('admin.products.brand_specific_models', compact('brand_id', 'brand'));
        } else {
            return view('admin.products.models');
        }
     }
     function modelSave(Request $request){
        if(!empty($request->id)){
            $model = ProductModel::find($request->id);
        }else{
            $model = new ProductModel;
        }
        if ($request->hasFile('featured_image')) {
            // Delete old image if updating
            if (!empty($request->id) && $model->image && Storage::disk('public')->exists($model->image)) {
                Storage::disk('public')->delete($model->image);
            }

            $featured_image_path = $request->file('featured_image')->store('models', 'public');
            $model->image = $featured_image_path;
        }
        $model->name = $request->name;
        $model->brand_id = $request->brand_id;
        $success = $model->save();

        return response()->json(array(
            'success' => $success
        ));
    }
    function modelDelete(Request $request){
        $model = ProductModel::find($request->id);
        $model->deleted = 1;
        $success = $model->save();

        return response()->json(array(
            'success' => $success
        ));
    }

    function styles(Request $request, $model_id = null){
        if ($request->ajax() && $request->draw) {
         $data = Style::select('styles.*', 'product_models.name as model_name')
         ->join('product_models', 'product_models.id', '=', 'styles.model_id');
         if(!empty($model_id)){
            $data = $data->where('styles.model_id', $model_id);
         }
         $data = $data->where('styles.deleted', false)
         ->orderBy('styles.id', 'desc')->get();
         return Datatables::of($data)
            ->addIndexColumn()
            ->addColumn('name', function($row){
                $text = '<span class="name_'.$row->id.'">'.$row->name.'</span>';
                return $text;
              })
              ->addColumn('image', function($row){
                if(!empty($row->image)){
                    $image = '<img src="'.asset('webapp/storage/app/public/' . $row->image).'" class="img-thumbnail" style="height: 80px">';
                }else{
                    $image = 'N/A';
                }

                return $image;
              })
            ->addColumn('date', function($row){
                $date = date("d M Y", strtotime($row->created_at));
                return $date;
            })
                 ->addColumn('action', function($row){

                     $btn = '<div class="dropdown">
                            <button class="btn btn-light dropdown-toggle" type="button" id="productActions' . $row->id . '" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="fa fa-ellipsis-v"></i>
                            </button>
                            <ul class="dropdown-menu" aria-labelledby="productActions' . $row->id . '">
                                <li>
                                    <a class="dropdown-item" href="'.route('model.styles', $row->id).'">
                                        <i class="fa fa-plus me-2 text-success"></i> Add Style
                                    </a>
                                </li>
                                <li>
                                    <button class="dropdown-item" onclick="return update_fn('.$row->id.','.$row->model_id.')">
                                        <i class="fa fa-edit me-2 text-primary"></i> Edit
                                    </button>
                                </li>
                                <li>
                                    <button class="dropdown-item text-danger" type="button" onclick="deleteConfirm(' . $row->id . ')">
                                        <i class="fa fa-trash me-2"></i> Delete
                                    </button>
                                </li>
                            </ul>
                        </div>';

                         return $btn;
                 })
                 ->rawColumns(['name','image','date','action'])
                 ->make(true);
        }
        if ($model_id) {
            $model = ProductModel::where('id', $model_id)->first();
            return view('admin.products.model_specific_styles', compact('model_id', 'model'));
        } else {
            return view('admin.products.styles');
        }
     }
     function styleSave(Request $request){
        if(!empty($request->id)){
            $model = Style::find($request->id);
        }else{
            $model = new Style;
        }
        if ($request->hasFile('featured_image')) {
            // Delete old image if updating
            if (!empty($request->id) && $model->image && Storage::disk('public')->exists($model->image)) {
                Storage::disk('public')->delete($model->image);
            }

            $featured_image_path = $request->file('featured_image')->store('styles', 'public');
            $model->image = $featured_image_path;
        }
        $model->name = $request->name;
        $model->model_id = $request->model_id;
        $success = $model->save();

        return response()->json(array(
            'success' => $success
        ));
    }
    function styleDelete(Request $request){
        $model = Style::find($request->id);
        $model->deleted = 1;
        $success = $model->save();

        return response()->json(array(
            'success' => $success
        ));
    }

    function sizes(Request $request){
        if ($request->ajax() && $request->draw) {
         $data = Size::select('sizes.*')->where('sizes.deleted', false)
         ->orderBy('sizes.id', 'desc')->get();
         return Datatables::of($data)
            ->addIndexColumn()
            ->addColumn('name', function($row){
                $text = '<span class="name_'.$row->id.'">'.$row->name.'</span>';
                return $text;
              })
            ->addColumn('date', function($row){
                $date = date("d M Y", strtotime($row->created_at));
                return $date;
            })
                 ->addColumn('action', function($row){

                     $btn = '<div class="dropdown">
                            <button class="btn btn-light dropdown-toggle" type="button" id="productActions' . $row->id . '" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="fa fa-ellipsis-v"></i>
                            </button>
                            <ul class="dropdown-menu" aria-labelledby="productActions' . $row->id . '">
                                <li>
                                    <button class="dropdown-item" onclick="return update_fn('.$row->id.')">
                                        <i class="fa fa-edit me-2 text-primary"></i> Edit
                                    </button>
                                </li>
                                <li>
                                    <button class="dropdown-item text-danger" type="button" onclick="deleteConfirm(' . $row->id . ')">
                                        <i class="fa fa-trash me-2"></i> Delete
                                    </button>
                                </li>
                            </ul>
                        </div>';

                         return $btn;
                 })
                 ->rawColumns(['name','date','action'])
                 ->make(true);
        }
         return view('admin.products.sizes');
     }
     function sizeSave(Request $request){
        if(!empty($request->id)){
            $model = Size::find($request->id);
        }else{
            $model = new Size;
        }
        $model->name = $request->name;
        $success = $model->save();

        return response()->json(array(
            'success' => $success
        ));
    }
    function sizeDelete(Request $request){
        $model = Size::find($request->id);
        $model->deleted = 1;
        $success = $model->save();

        return response()->json(array(
            'success' => $success
        ));
    }
    function sizeImageSave(Request $request){
        if ($request->hasFile('featured_image')) {
            // Delete old image if updating
            if (!empty($request->id) && $model->image && Storage::disk('public')->exists($model->image)) {
                Storage::disk('public')->delete($model->image);
            }

            $featured_image_path = $request->file('featured_image')->store('sizes', 'public');
        }
        if(SizeImage::where('id', 1)->exists()){
            $model = SizeImage::find(1);
        }else{
            $model = new SizeImage;
        }
        $model->image = $featured_image_path;
        $success = $model->save();

        return response()->json(array(
            'success' => $success
        ));
    }

    // Fetch brands based on category_id
    public function getBrandsByCategory(Request $request)
    {
        $categoryId = $request->category_id;
        $brands = Brand::where('category_id', $categoryId)->get();
        return response()->json($brands);
    }

    // Fetch product models based on brand_id
    public function getProductModelsByBrand(Request $request)
    {
        $brandId = $request->brand_id;
        $productModels = ProductModel::where('brand_id', $brandId)->get();
        return response()->json($productModels);
    }

    // Fetch styles based on product_model_id
    public function getStylesByProductModel(Request $request)
    {
        $productModelId = $request->product_model_id;
        $styles = Style::where('model_id', $productModelId)->get();
        return response()->json($styles);
    }


}
