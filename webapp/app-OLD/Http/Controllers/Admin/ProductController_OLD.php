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
use App\Models\ProductPhoto;
use App\Models\VisionProductSet;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use App\Services\ClarifaiService;
use App\Models\ProductEmbedding;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Google\Cloud\Storage\StorageClient;
use Google\Cloud\Vision\V1\ProductSearchClient;
use Google\Cloud\Vision\V1\ProductSet;
use DataTables;
use DB;

class ProductController extends Controller
{
    public function testFunciton(){
        $client = new ProductSearchClient();
        $parent = $client->locationName(env('GOOGLE_CLOUD_PROJECT_ID'), 'asia-east1');
        $productSet = new ProductSet();
        $productSet->setDisplayName('Test set');

        $response = $client->createProductSet($parent, 'test_product_set_001', ['productSet' => $productSet]);
        print_r($response->getName());
        $client->close();
    }
    protected function storageClient()
    {
        return new StorageClient([
            'projectId' => env('GOOGLE_CLOUD_PROJECT_ID'),
            'keyFilePath' => env('GOOGLE_APPLICATION_CREDENTIALS'),
        ]);
    }

    function createProductSet($projectId, $location, $productSetId, $displayName) {
        $client = new ProductSearchClient();

        $formattedParent = $client->locationName($projectId, $location);

        $productSet = new ProductSet();
        $productSet->setDisplayName($displayName);

        $response = $client->createProductSet($formattedParent, $productSetId, $productSet);

        $client->close();

        return $response->getName(); // This is the full resource name of the Product Set
    }

    function createProduct($projectId, $location, $productId, $displayName, $productCategory) {
        $client = new ProductSearchClient();

        $formattedParent = $client->locationName($projectId, $location);

        $product = new \Google\Cloud\Vision\V1\Product();
        $product->setDisplayName($displayName);
        $product->setProductCategory($productCategory);

        $response = $client->createProduct(
            $parent,
            $productObj,
            ['productId' => $visionProductId]
        );

        $client->close();

        return $response->getName(); // Full resource name of the Product
    }

    function addProductToProductSet($projectId, $location, $productSetId, $productId) {
        $client = new ProductSearchClient();

        $formattedProductSet = $client->productSetName($projectId, $location, $productSetId);
        $formattedProduct = $client->productName($projectId, $location, $productId);

        $client->addProductToProductSet($formattedProductSet, $formattedProduct);

        $client->close();

        return "Product added to product set";
    }

    function add(){
        $data['categories'] = Category::where('parent_category', null)->get();
        $data['user_product'] = array();
        $data['sizes'] = Size::get();

        return view('admin.products.form', $data);
    }

    public function edit($id)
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

    public function googleSave($request, $product_id, $category){
        $projectId = env('GOOGLE_CLOUD_PROJECT_ID');
        $location = 'asia-east1';
        $productSetId = 'product_set_1001';
        $displayName = 'Handbags';

         // Check if product set exists locally
        $productSet = VisionProductSet::where('product_set_id', $productSetId)->first();

        if (!$productSet) {
            // Create product set on Google Vision
            $client = new ProductSearchClient();
            $parent = $client->locationName($projectId, $location);
            $productSetObj = new ProductSet();
$productSetObj->setDisplayName($displayName);

$response = $client->createProductSet(
    $parent,
    $productSetObj,
    ['productSetId' => $productSetId]
);


            $productSet = VisionProductSet::create([
                'product_set_id' => $productSetId,
                'display_name' => $displayName,
                'location' => $location,
                'resource_name' => $response->getName()
            ]);

            $client->close();
        }

        // Create Product in Google Vision
        $client = new ProductSearchClient();
        $parent = $client->locationName($projectId, $location);

        // Use your unique product id or generate string
        $visionProductId = "product_{$product_id}";

        $productObj = new \Google\Cloud\Vision\V1\Product();
        $productObj->setDisplayName($request->name);
        $productObj->setProductCategory($category);

        // Create product only if not exists (simple example)
        try {

            $visionProduct = $client->createProduct($parent, $productObj, $productId);
        } catch (Exception $e) {
            // Handle error or log if already exists
            $visionProduct = null;
        }

        // Add product to product set
        if ($visionProduct) {
            $client->addProductToProductSet(
                $client->productSetName($projectId, $location, $productSetId),
                $client->productName($projectId, $location, $visionProductId)
            );
        }

        $client->close();

        if ($visionProduct) {
            return $visionProduct->getName();
        }else{
            return NULL;
        }

    }

    protected function addReferenceImageToProduct($productId, $imageGcsPath)
    {
        $projectId = env('GOOGLE_CLOUD_PROJECT_ID');
        $location = 'asia-east1';
        $visionProductId = "product_{$productId}";

        $client = new ProductSearchClient();

        $productName = $client->productName($projectId, $location, $visionProductId);
        $referenceImageId = 'refimage_' . uniqid();

        $client->createReferenceImage(
            $productName,
            $referenceImageId,
            ['image_uri' => $imageGcsPath]
        );

        $client->close();
    }

    public function save(Request $request, ClarifaiService $clarifai)
    {
        $isUpdate = !empty($request->id);
        $required = false;
        $product = $isUpdate ? Product::find($request->id) : new Product;

        if (!$product) {
            return response()->json([
                'success' => false,
                'message' => 'Product not found for update.',
                'required' => false,
                'product_id' => false
            ]);
        }

        // Basic validation
        $requiredFields = ['name', 'price'];
        foreach ($requiredFields as $field) {
            if (empty($request->$field)) {
                return response()->json([
                    'success' => false,
                    'required' => true,
                    'product_id' => false
                ]);
            }
        }

        // Slug
        $slug = Str::slug($request->name);

        // Handle featured image
         if ($request->hasFile('featured_image')) {

            //Upload to google cloud
            $bucketName = env('GOOGLE_CLOUD_STORAGE_BUCKET');
            $bucket = $this->storageClient()->bucket($bucketName);
            $file = $request->file('featured_image');
            $fileName = 'products/' . uniqid() . '_' . $file->getClientOriginalName();

            // Upload WITHOUT predefinedAcl for uniform bucket-level access
            $object = $bucket->upload(
                fopen($file->getRealPath(), 'r'),
                [
                    'name' => $fileName,
                    // Do NOT set 'predefinedAcl'
                ]
            );
            $cloudPath = $object->name();


            // Delete old image from local storage if updating
            if ($isUpdate && $product->featured_image && Storage::disk('public')->exists($product->featured_image)) {
                Storage::disk('public')->delete($product->featured_image);
            }

            // Store image locally (public disk)
            $localPath = $request->file('featured_image')->store('products', 'public');

            // Save one path in database or both (depends on your use case)
            // Example saving Google Cloud Storage path
            $product->featured_image = $localPath;
            $product->featured_image_cloud = $cloudPath;
        }


        // Assign values
        $product->name = $request->name;
        $product->slug = $slug;
        $product->model = $request->model;
        $product->quantity = $request->quantity;
        $product->category = $request->category;
        $product->subcategory = $request->subcategory;
        $product->brand_id = $request->brand_id;
        $product->product_model_id = $request->product_model_id;
        $product->style_id = $request->style_id;
        $product->size_id = $request->size_id;
        $product->price = $request->price;
        $product->sale_price = $request->sale_price;
        $product->tax = $request->tax;
        $product->short_description = $request->short_description;
        $product->description = $request->description;
        $product->variation = $request->filled('variation') ? 1 : 0;
        $product->meta_title = $request->meta_title;
        $product->meta_description = $request->meta_description;
        $product->meta_keywords = $request->meta_keywords;
        if(empty($request->id)){
            $product->added_by = Auth::id();
        }
        if(Auth::user()->role_id == 3){
            $product->approved = 0;
        }else{
            $product->approved = 1;
        }

        $inserted = $product->save();
        $product_id = $product->id;

        if (!empty($cloudPath)){
            $cloudPath = 'gs://' . env('GOOGLE_CLOUD_STORAGE_BUCKET') . '/' . $cloudPath;
            $category = Category::where('id', $request->category)->value('category_slug');
            $vision_product_resource = $this->googleSave($request, $product_id, $category);
            $this->addReferenceImageToProduct($product_id, $cloudPath);
            $model = Product::find($product_id);
            $model->vision_product_resource = $vision_product_resource;
            $model->save();
        }

        // Handle additional images (for both insert & update)
        if ($request->hasFile('additional_images')) {
            foreach ($request->file('additional_images') as $image) {
                $path = $image->store('products', 'public');
                ProductImage::create([
                    'product_id' => $product_id,
                    'product_image' => $path,
                ]);
            }
        }

        return response()->json([
            'success' => $inserted,
            'required' => false,
            'product_id' => $product_id,
            'updated' => $isUpdate
        ]);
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
        ])->post('https://api.ximilar.com/image_matching/v2/v2/insert', [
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



    public function uploadToImagga($localFilePath)
    {
        try {
            // 1. Upload image
            $uploadResponse = Http::withBasicAuth(env('IMAGGA_API_KEY'), env('IMAGGA_API_SECRET'))
                ->attach('image', file_get_contents($localFilePath), basename($localFilePath))
                ->post("https://api.imagga.com/v2/uploads");

            $uploadData = $uploadResponse->json();
            if(!empty($uploadData)){
            Log::info("Imagga upload response", $uploadData);
            }

            if (!isset($uploadData['result']['upload_id'])) {
                throw new \Exception("Upload failed: " . json_encode($uploadData));
            }

            $uploadId = $uploadData['result']['upload_id'];

            // 2. Create collection (idempotent - create once)
            $collectionName = "products";
            $collectionResponse = Http::withBasicAuth(env('IMAGGA_API_KEY'), env('IMAGGA_API_SECRET'))
                ->asForm() // Imagga expects form-data, not JSON
                ->post("https://api.imagga.com/v2/collections", [
                    'name' => $collectionName
                ]);
if(!empty($collectionResponse->json())){
            Log::info("Created collection {$collectionName}", $collectionResponse->json());
}

            // 3. Index uploaded image into collection
            $indexResponse = Http::withBasicAuth(env('IMAGGA_API_KEY'), env('IMAGGA_API_SECRET'))
                ->asForm()
                ->post("https://api.imagga.com/v2/collections/{$collectionName}/images", [
                    'upload_id' => $uploadId
                ]);
if(!empty($indexResponse->json())){
            Log::info("Imagga index response", $indexResponse->json());
}

            $indexData = $indexResponse->json();

            if (!isset($indexData['status']['type']) || $indexData['status']['type'] !== 'success') {
                if(!empty($indexData)){
                Log::error("Imagga indexing failed", $indexData);
                }
                return false;
            }

            // 4. Save to DB
            $productImage = new ProductImage();
            $productImage->file_name = basename($localFilePath);
            $productImage->upload_id = $uploadId;
            $productImage->collection_name = $collectionName;
            $productImage->save();

            return $productImage;

        } catch (\Exception $e) {
            Log::error("Imagga save error: " . $e->getMessage());
            return false;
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
