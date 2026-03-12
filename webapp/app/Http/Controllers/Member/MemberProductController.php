<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Brand;
use App\Models\ProductModel;
use App\Models\Style;
use App\Models\Size;
use App\Models\Condition;
use App\Models\Accessory;
use App\Models\SizeImage;
use App\Models\Product;
use App\Models\ProductPhoto;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use App\Services\ProductPricingService;

class MemberProductController extends Controller
{
    public function create(Request $request)
    {
        $productId = $request->id;
        $product = null;

        if ($productId) {
            $product = Product::select(
                    'products.id',
                    'products.price',
                    'products.category as category_id',
                    'products.brand_id',
                    'products.product_model_id',
                    'products.style_id',
                    'products.size_id'
                )
                ->leftJoin('categories', 'categories.id', '=', 'products.category')
                ->leftJoin('brands', 'brands.id', '=', 'products.brand_id')
                ->leftJoin('product_models', 'product_models.id', '=', 'products.product_model_id')
                ->leftJoin('styles', 'styles.id', '=', 'products.style_id')
                ->leftJoin('sizes', 'sizes.id', '=', 'products.size_id')
                ->where('products.id', $productId)
                ->first();
        }

        $categories = Category::select('categories.*', 'categories.category as name')->get();
        $accessories = Accessory::get();
        $conditions = Condition::get();
        $size_image = SizeImage::where('id', 1)->value('image');
        $title = 'Sell Product';

        return view('member.products.create', compact(
            'categories',
            'title',
            'accessories',
            'conditions',
            'size_image',
            'product'
        ));
    }

    private function buildPricingProductFromRequest(Request $request): Product
    {
        $product = new Product();

        $product->price  = (float) $request->input('price', 0);
        $product->conditions  = strtolower(trim($request->input('conditions'))); // unified
        $product->purchased_year   = $request->input('purchased_year');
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

    public function options()
    {
        $title = 'Sell Product Options';
        return view('member.products.options', compact('title'));
    }

    public function getBrands($categoryId)
    {
        $brands = Brand::where('category_id', $categoryId)
            ->where('deleted', 0)
            ->where('is_active', true)
            ->get(['id', 'name', 'image']);
        return response()->json($brands);
    }

    public function getModels($brandId)
    {
        $models = ProductModel::where('brand_id', $brandId)
            ->where('deleted', 0)
            ->where('is_active', true)
            ->get(['id', 'name', 'image']);
        return response()->json($models);
    }

    public function getStyles($modelId)
    {
        $styles = Style::where('model_id', $modelId)
            ->where('deleted', 0)
            ->where('is_active', true)
            ->get(['id', 'name', 'image']);
        return response()->json($styles);
    }

    public function getSizes($categoryId)
    {
        $sizes = Size::get(['id', 'name']);
        return response()->json($sizes);
    }

    public function getConditions($categoryId)
    {
        $conditions = Condition::get(['id', 'name']);
        return response()->json($conditions);
    }

    public function getAccessories($categoryId)
    {
        //where('category_id', $categoryId)
        $accessories = Accessory::get(['id', 'name']);
        return response()->json($accessories);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_id' => 'required|integer|exists:categories,id',
            'brand_id' => 'required|integer|exists:brands,id',
            'input_model_id' => 'nullable|integer|exists:product_models,id',
            'input_style_id' => 'nullable|integer|exists:styles,id',
            'size_id' => 'nullable',
            'other_size' => 'nullable|string',
            'purchased_year' => 'nullable|integer',
            'conditions' => 'required',
            'odor_damage' => 'required',
            'accessory_ids' => 'nullable|array',
            'accessory_ids.*' => 'integer|exists:accessories,id',
            'additional_details' => 'nullable|string',
            'photos.front' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'photos.back' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'photos.bottom' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'photos.right_side' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'photos.left_side' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'photos.interior' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'photos.serial_number_or_proof_of_authenticity' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'photos.included_accessories' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        if($validated['size_id'] == 'Other'){
            $other_size = $validated['other_size'];
            $size_id = Size::where('name', $other_size)->value('id');
            if(empty($size_id)){
                $size_model = new Size;
                $size_model->name = $other_size;
                $size_model->approved = 0;
                $size_model->save();
                $size_id = $size_model->id;
            }
        }else{
            $size_id = $validated['size_id'];
        }

        $pricingProduct = $this->buildPricingProductFromRequest($request);
        $pricing = ProductPricingService::calculate($pricingProduct);
        $condition_id = Condition::where('name', $request->conditions)->value('id');

        if(!empty($request->id)){
            $base_price = Product::where('id', $request->id)->value('price');
        }else{
            $base_price = NULL;
        }

        // Create the product
        $product = Product::create([
            'category' => $validated['category_id'],
            'brand_id' => $validated['brand_id'],
            'product_model_id' => $validated['input_model_id'],
            'style_id' => $validated['input_style_id'],
            'size_id' => $size_id,

            'conditions' => $validated['conditions'],
            'purchased_year' => $validated['purchased_year'],
            'odor_damage' => $validated['odor_damage'],
            'has_original_bill' => $request->has_original_bill,
            'has_auth_card' => $request->has_auth_card,
            'has_dust_bag' => $request->has_dust_bag,
            'has_box' => $request->has_box,
            'strap_missing' => $request->strap_missing,
            'hardware_broken' => $request->hardware_broken,
            'interior_stain' => $request->interior_stain,
            'serial_missing' => $request->serial_missing,
            'condition_id' => $condition_id,

            'max_price' => $pricing['price'],
            'min_price' => $pricing['min_price'],
            'base_price' => $base_price,
            'price' => $base_price,
            'is_rejected' => $pricing['status'] === 'rejected',

            'accessory_ids' => serialize($validated['accessory_ids'] ?? []),
            'description' => $validated['additional_details'],
            'added_by' => Auth::id(),
        ]);

        // Handle photo uploads
        if (isset($validated['photos'])) {
            foreach ($validated['photos'] as $photoType => $photo) {
                $path = $photo->store('photos', 'public');
                ProductPhoto::create([
                    'product_id' => $product->id,
                    'photo_type' => $photoType,
                    'photo_path' => $path,
                ]);
            }
        }

        return response()->json(['message' => 'Product added successfully!', 'product_id' => $product->id], 201);
    }

    public function brandCheck($name, $category_id){
        $brand_id = Brand::where('name', trim($name))->value('id');
        if(empty($brand_id)){
            $model = new Brand;
            $model->name = $name;
            $model->category_id = $category_id;
            $model->is_active = 0;
            $model->save();
            $brand_id = $model->id;
        }
        return $brand_id;
    }

    public function modelCheck($name, $brand_id){
        $model_id = ProductModel::where('name', trim($name))->value('id');
        if(empty($model_id)){
            $model = new ProductModel;
            $model->name = $name;
            $model->brand_id = $brand_id;
            $model->is_active = 0;
            $model->save();
            $model_id = $model->id;
        }
        return $model_id;
    }

    public function styleCheck($name, $product_model_id){
        $style_id = Style::where('name', trim($name))->value('id');
        if(empty($style_id)){
            $model = new Style;
            $model->name = $name;
            $model->model_id = $product_model_id;
            $model->is_active = 0;
            $model->save();
            $style_id = $model->id;
        }
        return $style_id;
    }

    public function save(Request $request)
    {
        $brand_id = $this->brandCheck($request->brand, $request->category);
        $product_model_id = $this->modelCheck($request->model, $brand_id);
        $product_model_id = $this->modelCheck($request->model, $brand_id);
        $style_id = $this->styleCheck($request->style, $product_model_id);

        $model = new Product;
        $model->category = $request->category;
        $model->brand_id = $brand_id;
        $model->product_model_id = $product_model_id;
        $model->style_id = $style_id;
        $model->size_id = $request->size_id;
        $model->condition_id = $request->condition_id;
        $model->accessory_ids = serialize($validated['accessory_ids'] ?? []);
        $model->description = $request->additional_details;
        $model->added_by = Auth::id();
        $success = $model->save();

        if($success){
            if (isset($request->photos)) {
                foreach ($request->photos as $photoType => $photo) {
                    $path = $photo->store('photos', 'public');
                    ProductPhoto::create([
                        'product_id' => $model->id,
                        'photo_type' => $photoType,
                        'photo_path' => $path,
                    ]);
                }
            }
        }

        return response()->json(['success' => $success]);
    }

    function thankYou(){
        return view('member.products.thankyou');
    }

}
