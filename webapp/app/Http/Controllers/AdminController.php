<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\product;
use App\Models\currency;
use App\Models\ProductImage;
use App\Models\product_variation;
use App\Models\product_price;
use App\Models\Category;
use App\Models\banner;
use App\Models\contact_detail;
use App\Models\logo_social_link;
use App\Models\meta;
use App\Models\shipping_charge;
use App\Models\blog;
use App\Models\page;
use App\Models\admin;
use App\Models\User;
use App\Models\coupon;
use App\Models\coupon_type;
use App\Models\Box;
use App\Models\payment_gateway;
use App\Models\timeline;
use Illuminate\Support\Str;
use App\Models\order;
use App\Models\order_detail;
use App\Models\blog_category;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

use DataTables;
use Cookie;
use DB;

use Maatwebsite\Excel\Facades\Excel;
use App\Imports\ProductImport;
use App\Exports\ProductExport;

class AdminController extends Controller
{

    function login(){
      return view('login');
    }

    public function loginPost(Request $request)
    {
        // Validate input
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'password' => 'required|min:4',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        // Attempt to log in with default 'web' guard
        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials)) {
            return response()->json(['success' => true]);
        }

        return response()->json(['success' => false], 401);
    }

    function dashboard(){
        return view('admin.dashboard');
    }

    function users(Request $request){

        if ($request->ajax() && $request->draw) {

         $data = User::where('role_id', 3)
         ->orderBy('id', 'desc')->get();
         return Datatables::of($data)
            ->addIndexColumn()
            ->addColumn('name', function($row){
                $text = $row->first_name.' '.$row->last_name;

                return $text;
            })
        ->addColumn('date', function($row){
            $date = date("d M Y", strtotime($row->created_at));
            return $date;
        })
                 ->addColumn('action', function($row){

                     $btn = '<a href="'.route('user.product.list', $row->id).'" class="btn btn-primary btn-sm">Products</a>';

                         return $btn;
                 })
                 ->rawColumns(['image','date','action'])
                 ->make(true);
        }
        return view('admin.users.list');
     }

    /**************** Products *********************/



      function productDeletePost(Request $request){
        $image = Product::select('featured_image')->where('id', $request->id)->first();
        $featured_image = $image->featured_image;
        $product =  Product::find($request->id);
          $deleted = $product->delete();
          if($deleted){
            $success = true;
            if(!empty($featured_image)){
               unlink(public_path('/assets/dashboard/images/products/'.$featured_image));
            }
            $additional_images = ProductImage::where('product_id', $request->id)->get();
            if(!empty($additional_images) && count($additional_images) > 0){
              foreach($additional_images as $item){
                unlink(public_path('/assets/dashboard/images/products/'.$item->product_image));
              }
              ProductImage::where('product_id', $request->id)->delete();
            }
          }else{
            $success = false;
          }

          return response()->json(array(
            'success' => $success
          ));
      }

      function productImageDeletePost(Request $request){

        $image =  ProductImage::find($request->id);
          $deleted = $image->delete();
          if($deleted){
            $success = true;
            if(!empty($request->image)){
               unlink(public_path('/assets/dashboard/images/products/'.$request->image));
            }
          }else{
            $success = false;
          }

          return response()->json(array(
            'success' => $success
          ));
      }

      function productEdit(Request $request){
        $product = Product::where('id', base64_decode($request->id))->first();
        $variations = product_variation::get();
        $variation_prices = product_price::where('product_id', base64_decode($request->id))->get();
         $categories = Category::get();
          return view('admin.product_edit', array(
            'categories' => $categories,
            'product' => $product,
            'variations' => $variations,
            'variation_prices' => $variation_prices
        ));
      }

      function productEditPost(Request $request){
        if(empty($request->product_name) || empty($request->product_model) || empty($request->product_quantity) || empty($request->product_category) || empty($request->product_price) || empty($request->product_short_description)){
          $required = true;
          $success = false;
        }else{

              $required = false;

              $delimiter = '-';
              $str = $request->product_name;
              $slug = strtolower(trim(preg_replace('/[\s-]+/', $delimiter, preg_replace('/[^A-Za-z0-9-]+/', $delimiter, preg_replace('/[&]/', 'and', preg_replace('/[\']/', '', iconv('UTF-8', 'ASCII//TRANSLIT', $str))))), $delimiter));

              if($request->file('featured_image')){
                  $image = $request->file('featured_image');
                  $featured_image = time().date('ymd').rand(1000, 9999).'.'.$image->getClientOriginalExtension();
                  $destinationPath = public_path('/assets/dashboard/images/products');
                  $image->move($destinationPath, $featured_image);
                  if(!empty($request->old_image)){
                    unlink(public_path('/assets/dashboard/images/products/'.$request->old_image));
                  }
              }

              $product = Product::find($request->product_id);
              $product->product_name = $request->product_name;
              $product->product_slug = $slug;
              $product->product_model = $request->product_model;
              $product->product_quantity = $request->product_quantity;
              $product->product_category = $request->product_category;
              $product->product_subcategory = $request->product_subcategory;
              $product->product_price = $request->product_price;
              $product->product_sale_price = $request->product_sale_price;
              $product->tax = $request->tax;
              if($request->file('featured_image')){
                $product->featured_image = $featured_image;
              }
              $product->product_short_description = $request->product_short_description;
              $product->product_description = $request->product_description;
              if(!empty($request->variation)){
                $product->variation = 1;
              }
              $product->meta_title = $request->meta_title;
              $product->meta_description = $request->meta_description;
              $product->meta_keywords = $request->meta_keywords;
              $inserted = $product->save();
              $product_id = $product->id;

              if($request->file('additional_images')){
                foreach($request->file('additional_images') as $image){
                  $product_image = time().date('ymd').rand(1000, 9999).'.'.$image->getClientOriginalExtension();
                  $destinationPath = public_path('/assets/dashboard/images/products');
                  $image->move($destinationPath, $product_image);
                  $product_image_arr[] = $product_image;
                }

                for($i=0; $i < count($product_image_arr); $i++):
                    $procut_images = new ProductImage;
                    $procut_images->product_id = $product_id;
                    $procut_images->product_image = $product_image_arr[$i];
                    $img2 = $procut_images->save();
                endfor;
                }

              if($inserted){
                $success = true;
              }else{
                $success = false;
              }

            }

            return response()->json(array(
              'success' => $success,
              'required' => $required
            ));
      }

      function productExcel(){
        return view('admin.product_excel');
      }

        public function productExport(Request $request)
      {
              //return Excel::download(new ProductsExport, 'products.xlsx');
              if($request->has('name')){
                  return Excel::download(new ProductExport, $request->name.'.xlsx');
              }elseif($request->has('productname')){
                  return Excel::download(new ProductExport, $request->productname.'.xlsx');
              }else{
                  return Excel::download(new ProductExport, 'products.xlsx');
              }

      }

      public function productImport(Request $request)
      {
          Excel::import(new ProductImport, $request->formData);
          //$request->session()->flash('import_success', 'Product has been imported successfully.');
          //return back();

          return response()->json(array(
            'success' => true
          ));
      }

      function categoryAdd(){
          $categories = Category::where('parent_category', null)->get();
          return view('admin.category_add', ['categories' => $categories]);
      }

      /*************************** Categories ***************************/

      public function singleCategoryAddRequest(Request $request)
    {
        $success = false;
        $existed = false;

        // Determine parent category based on cat_type
        $p_id = null;
        if ($request->cat_type == 2) {
            $p_id = $request->parentcategory;
        } elseif ($request->cat_type == 3) {
            $p_id = $request->subcategory;
        }

        // Check if category already exists
        if (Category::where('category', $request->newcategory)->exists()) {
            $existed = '<li>' . e($request->newcategory) . '</li>';
        } else {
            // Generate slug
            $slug = Str::slug($request->newcategory);

            // If slug already exists, append or increment number
            if (Category::where('category_slug', $slug)->exists()) {
                $latestSlug = Category::where('category', $request->newcategory)
                    ->orderByDesc('id')
                    ->value('category_slug');

                $slugParts = explode('-', $latestSlug);
                $lastPart = end($slugParts);

                if (is_numeric($lastPart)) {
                    $slugParts[count($slugParts) - 1] = (int)$lastPart + 1;
                    $slug = implode('-', $slugParts);
                } else {
                    $slug .= '-1';
                }
            }

            // Handle image upload
            $category_image = null;
            if ($request->hasFile('category_image')) {
                $category_image = $request->file('category_image')->store('categories', 'public');
            }

            // Save new category
            $category = new Category();
            $category->category = $request->newcategory;
            $category->category_slug = $slug;
            $category->parent_category = $p_id;
            $category->image = $category_image;
            $success = $category->save();
        }

        return response()->json([
            'success' => $success,
            'existed' => $existed,
        ]);
    }

      function categoryAddRequest(Request $request){
          if($request->cat_type == 2){
            $p_id = $request->parentcategory;
          }elseif($request->cat_type == 3){
            $p_id = $request->subcategory;
          }else{
            $p_id = NULL;
          }

          $categories = preg_replace('/\s+/', ' ', $request->newcategory);
          $categories = str_replace(", ",",",$categories);
          $category_arr = explode(',', $categories);
          $count = count($category_arr);

          $success = false;
          $existed = false;
          for($i=0; $i<$count; $i++):

          //if(category::where('category', $category_arr[$i] )->where('parent_category', $p_id)->exists()){
          if(category::where('category', $category_arr[$i] )->exists()){

            $existed .= '<li>'.$category_arr[$i].'</li>';

          }else{

            $delimiter = '-';
            $str = $category_arr[$i];
            $slug = strtolower(trim(preg_replace('/[\s-]+/', $delimiter, preg_replace('/[^A-Za-z0-9-]+/', $delimiter, preg_replace('/[&]/', 'and', preg_replace('/[\']/', '', iconv('UTF-8', 'ASCII//TRANSLIT', $str))))), $delimiter));

              if(category::where('category_slug', $slug )->exists()){

                $category_data = category::select('category_slug')->where('category', $category_arr[$i])->orderBy('id', 'desc')->first();
                $slug_arr = explode('-', $category_data->category_slug);
                $val = count($slug_arr) - 1;
                $num = $slug_arr[$val];

                if(is_numeric($num)){
                    $slug_arr[$val] = $num + 1;
                    $slug = implode('-', $slug_arr);
                }else{
                    $slug = implode('-', $slug_arr);
                    $slug .= '-1';
                }
            }

          $category_obj =  new Category;
          $category_obj->category = $category_arr[$i];
          $category_obj->category_slug = $slug;
          $category_obj->parent_category = $p_id;
          $inserted = $category_obj->save();

          if($inserted){
            $success = true;
          }
        }

        endfor;

          return response()->json(array(
            'success' => $success,
            'existed' => $existed
          ));

        }

        function getSubCategory(Request $request){
          $categories = category::where('parent_category', $request->category)->get();

          $subcategory = '<option value="">Select</option>';
          foreach($categories as $category){
            $subcategory .= '<option value="'.$category->id.'">'.$category->category.'</option>';
          }

          return response()->json(array(
            'sucategories' => $subcategory
          ));
        }

        function color(Request $request){
                $color = $request->color;
                Cookie::queue('color', $color, 525600);

                return response()->json(array(
                  'success' => true
                ));
        }

        function changeSetting(Request $request){
          if($request->value == 1){
            $key = $request->key;
            Cookie::queue($key, 1, 525600);
          }else{
            Cookie::queue(
              Cookie::forget($request->key)
            );
          }

                return response()->json(array(
                  'success' => true
                ));
        }

        function categoryManage(Request $request){
          if ($request->ajax() && $request->draw) {

            $data = category::where('parent_category', null)->get();
            return Datatables::of($data)
                    ->addIndexColumn()

                    ->addColumn('image', function($row){
                      if(!empty($row->image)){
                        $image = '<img src="'.asset('webapp/storage/app/public/' . $row->image).'" class="img-table">';
                      }else{
                        $image = 'No Image';
                      }

                       return $image;
               })
               ->addColumn('featured', function($row){
                if(empty($row->featured)){
                  $icon = '<a href="#" class="btn" onclick="return featured('.$row->id.', 1)"><i class="fa fa-star-o" aria-hidden="true"></i></a>';
                }else{
                    $icon = '<div class="d-none">Featured</div><a href="#" class="btn" onclick="return featured('.$row->id.', 0)"><i class="fa fa-star" aria-hidden="true"></i></a>

                    ';
                }

                      return $icon;
                })
                    ->addColumn('date', function($row){

                        $date = date("d M Y", strtotime($row->created_at));

                         return $date;
                 })
                    ->addColumn('action', function($row){
                      $image = "'".$row->image."'";
                        $btn = '<a href="'.url('admin/category_edit/'.base64_encode($row->id)).'" class="btn btn-info btn-sm" data-toggle="tooltip" data-original-title="Edit"><i class="fa fa-pencil font-14"></i></a>
                                <button class="btn btn-danger btn-sm" data-toggle="tooltip" data-original-title="Delete" onclick="return deletecategory('.$row->id.','.$image.')"><i class="fa fa-trash font-14"></i></button>';

                            return $btn;
                    })
                    ->rawColumns(['featured','image','date','action'])
                    ->make(true);
        }

          return view('admin.category_manage');
        }

        function categoryFeatured(Request $request){
          $count = category::where('featured', 1)->count();
          if($count < 6 || empty($request->value)){
            $category = category::find($request->id);
            $category->featured = $request->value;
            $updated = $category->save();
            if($updated){
                $success = true;
            }else{
                $success = false;
            }
            $count = false;
          }else{
            $count = true;
            $success = false;
          }

          return response()->json(array(
              'success' => $success,
              'count' => $count
          ));
      }

        public function categoryDeletePost(Request $request)
        {
            $category = Category::findOrFail($request->id);

            // Check for sub-categories
            $hasSubCategory = Category::where('parent_category', $category->id)->exists();

            if ($hasSubCategory) {
                return response()->json([
                    'success' => false,
                    'exist' => true
                ]);
            }

            // Delete associated image from storage
            if (!empty($category->image) && Storage::disk('public')->exists($category->image)) {
                Storage::disk('public')->delete($category->image);
            }

            $deleted = $category->delete();

            return response()->json([
                'success' => $deleted,
                'exist' => false
            ]);
        }

        function subCategoryManage(Request $request){
          if ($request->ajax() && $request->draw) {

            $data = DB::table('categories as c1')
            ->join('categories as c2', 'c1.id', '=', 'c2.parent_category')
            ->select('c1.*', 'c2.category as sub_category', 'c2.id as cat_id')->get();
            return Datatables::of($data)
                    ->addIndexColumn()
                    ->addColumn('date', function($row){

                        $date = date("d M Y", strtotime($row->created_at));

                         return $date;
                 })
                    ->addColumn('action', function($row){

                        $btn = '<a href="'.url('admin/subcategory_edit/{'.base64_encode($row->cat_id).'}').'" class="btn btn-info btn-sm" data-toggle="tooltip" data-original-title="Edit"><i class="fa fa-pencil font-14"></i></a>
                                <button class="btn btn-danger btn-sm" data-toggle="tooltip" data-original-title="Delete" onclick="return deletecategory('.$row->cat_id.')"><i class="fa fa-trash font-14"></i></button>';

                            return $btn;
                    })
                    ->rawColumns(['image','date','action'])
                    ->make(true);
        }

          return view('admin.category_sub_manage');
        }

        function categorySlug(Request $request){
          $delimiter = '-';
            $str = $request->category;
            $slug = strtolower(trim(preg_replace('/[\s-]+/', $delimiter, preg_replace('/[^A-Za-z0-9-]+/', $delimiter, preg_replace('/[&]/', 'and', preg_replace('/[\']/', '', iconv('UTF-8', 'ASCII//TRANSLIT', $str))))), $delimiter));

            if(category::where('category_slug', $slug )->exists()){
              $category_data = category::select('category_slug')->where('category', $request->category)->orderBy('id', 'desc')->first();
              $slug_arr = explode('-', $category_data->category_slug);
              $val = count($slug_arr) - 1;
              $num = $slug_arr[$val];

              if(is_numeric($num)){
                  $slug_arr[$val] = $num + 1;
                  $slug = implode('-', $slug_arr);
              }else{
                  $slug = implode('-', $slug_arr);
                  $slug .= '-1';
              }
          }


            return response()->json(array(
              'slug' => $slug
            ));
        }

        function categorySlugVerify(Request $request){
          $delimiter = '-';
            $str = $request->slug;
            $slug = strtolower(trim(preg_replace('/[\s-]+/', $delimiter, preg_replace('/[^A-Za-z0-9-]+/', $delimiter, preg_replace('/[&]/', 'and', preg_replace('/[\']/', '', iconv('UTF-8', 'ASCII//TRANSLIT', $str))))), $delimiter));
            $req_slug = $slug;

            if(category::where('category_slug', $slug )->exists()){
              $category_data = category::select('category_slug')->where('category', $request->category)->orderBy('id', 'desc')->first();

              if(empty($category_data->category_slug)){

                $slug_arr = explode('-', $slug);
                $val = count($slug_arr) - 1;
                $num = $slug_arr[$val];

                if(is_numeric($num)){
                  $slug = str_replace("-".$num,"",$slug);
                }
                $category_data = category::select('category_slug')->where('category_slug', 'like', $slug.'%')->orderBy('id', 'desc')->first();
              }
              $slug_arr = explode('-', $category_data->category_slug);
              $val = count($slug_arr) - 1;
              $num = $slug_arr[$val];

              if(is_numeric($num)){
                  $slug_arr[$val] = $num + 1;
                  $slug = implode('-', $slug_arr);
              }else{
                  $slug = implode('-', $slug_arr);
                  $slug .= '-1';
              }

              $exist = true;
          }else{
            $exist = false;
          }


            return response()->json(array(
              'exist' => $exist,
              'req_slug' => $req_slug,
              'suggestion' => $slug
            ));
        }

        function categoryEdit(Request $request){
          $category = category::where('id', base64_decode($request->id))->first();

          return view('admin.category_edit', ['category' => $category]);
        }

        function subCategoryEdit(Request $request){
          $category = category::where('id', base64_decode($request->id))->first();

          return view('admin.category_sub_edit', ['category' => $category]);
        }

        public function categoryUpdate(Request $request)
        {
            $category = Category::findOrFail($request->id);

            $category_image = null;

            // Handle image upload
            if ($request->hasFile('category_image')) {
                $image = $request->file('category_image');

                // Delete old image if exists
                if (!empty($category->image) && Storage::disk('public')->exists($category->image)) {
                    Storage::disk('public')->delete($category->image);
                }

                // Store new image
                $category_image = $image->store('categories', 'public'); // saved in storage/app/public/categories
                $category->image = $category_image;
            }

            // Update name and slug
            $category->category = $request->category;

            if (!empty($request->slug)) {
                $category->category_slug = Str::slug($request->slug); // optional: sanitize slug
            }

            $success = $category->save();

            return response()->json([
                'success' => $success,
                'category_image' => $category_image,
            ]);
        }

        function sliderAdd(Request $request){
          if($request->isMethod('POST')){
            if($request->has('site_image')){
              foreach($request->file('site_image') as $image){
                $banner_image = time().date('ymd').rand().'.'.$image->getClientOriginalExtension();
                $destinationPath = public_path('/assets/dashboard/images/banner');
                $image->move($destinationPath, $banner_image);
                $banner_image_arr[] = $banner_image;
              }

              for($exp=0; $exp < count($banner_image_arr); $exp++):
                  $letters = new banner;
                  $letters->banner = $banner_image_arr[$exp];
                  $inserted = $letters->save();
              endfor;

              if($inserted){
                $request->session()->flash('success', 'Banner image(s) has bee added successfully.');
              }else{
                $request->session()->flash('success', 'Something went wrong. Could not add Banner image(s)!');
              }
           }
          }

          $banners = banner::get();
          return view('admin.sliderAdd', ['banners' => $banners]);
        }



        function contactDetail(){
          $contact = contact_detail::first();
          return view('admin.contact_detail', ['contact' => $contact]);
        }

        function contactDetailPost(Request $request){
          $email = preg_replace('/\s+/', ' ', $request->email);
          $email = str_replace(", ",",",$email);

          $phone = preg_replace('/\s+/', ' ', $request->phone);
          $phone = str_replace(", ",",",$phone);

          if(contact_detail::where('id', 1)->exists()){
            $contact = contact_detail::find(1);
          }else{
            $contact = new contact_detail;
          }
            $contact->email = $email;
            $contact->phone = $phone;
            $contact->state = $request->state;
            $contact->city = $request->city;
            $contact->street_address = $request->street_address;
            $contact->map = $request->map;
            $inserted = $contact->save();
          if($inserted){
            $success = true;
          }else{
            $success = false;
          }

          return response()->json(array(
            'success' => $success
          ));
        }

        function logoAndSocial(Request $request){
          if($request->isMethod('POST')){
            if($request->has('logo')){
              $image = $request->file('logo');
              $logo = time().date('ymd').rand().'.'.$image->getClientOriginalExtension();
              $destinationPath = public_path('/assets/dashboard/images/banner');
              $saved = $image->move($destinationPath, $logo);
              if($saved){
                if (!empty($request->old_logo)) {
                    $oldLogoPath = public_path('/assets/dashboard/images/banner/' . $request->old_logo);
                    if (file_exists($oldLogoPath)) {
                        unlink($oldLogoPath);
                    }
                }
              }
            }

            if(logo_social_link::where('id', 1)->exists()){
              $links = logo_social_link::find(1);
            }else{
              $links = new logo_social_link;
            }
            $links->facebook = $request->facebook;
            $links->twitter = $request->twitter;
            $links->linkedin = $request->linkedin;
            $links->instagram = $request->instagram;
            $links->youtube = $request->youtube;
            if($request->has('logo')){
              $links->logo = $logo;
            }
            $inserted = $links->save();

            if($inserted){
              $request->session()->flash('success', 'Links has been updated successfully.');
            }else{
              $request->session()->flash('failed', 'Something went wrong. Links could not be updated!');
            }
          }

          $link = logo_social_link::first();
          return view('admin.logo_and_social', ['link' => $link]);
        }

        function addMeta(){
          return view('admin.meta_add');
        }

        function addMetaPost(Request $request){
          if(!empty($request->id)){
            $meta = meta::find($request->id);
          }else{
            $meta = new meta;
          }
          $meta->page_slug = $request->slug;
          $meta->meta_title = $request->meta_title;
          $meta->meta_description = $request->meta_description;
          $meta->meta_keywords = $request->meta_keywords;
          $inserted = $meta->save();
          if($inserted){
            $success = true;
          }else{
            $success = false;
          }

          return response()->json(array(
            'success' => $success
          ));
        }

        function metaSlugVerify(Request $request){
          if(meta::where('page_slug', $request->slug)->exists()){
            $exist = true;
          }else{
            $exist = false;
          }

          return response()->json(array(
            'exist' => $exist
          ));
        }

        function metasManage(Request $request){
          if ($request->ajax() && $request->draw) {

            $data = meta::get();
            return Datatables::of($data)
                    ->addIndexColumn()
                    ->addColumn('date', function($row){

                        $date = date("d M Y", strtotime($row->created_at));

                         return $date;
                 })
                 ->addColumn('action', function($row){

                  $btn = '<a href="'.url('admin/edit_meta/{'.base64_encode($row->id).'}').'" class="btn btn-info btn-sm" data-toggle="tooltip" data-original-title="Edit"><i class="fa fa-pencil font-14"></i></a>
                          <button class="btn btn-danger btn-sm" data-toggle="tooltip" data-original-title="Delete" onclick="return deletemeta('.$row->id.')"><i class="fa fa-trash font-14"></i></button>';

                      return $btn;
              })
                    ->rawColumns(['date','action'])
                    ->make(true);
        }
           return view('admin.meta_manage');
        }

        function metasEdit(Request $request){
          $meta = meta::where('id', base64_decode($request->id))->first();
          return view('admin.metaEdit', ['meta' => $meta]);
        }

        function metasDelete(Request $request){
          $meta = meta::find($request->id);
          $deleted = $meta->delete();
          if($deleted){
            $success = true;
          }else{
            $success = false;
          }

          return response()->json(array(
            'success' => $success
          ));
        }

        function shippingAdd(Request $request){
          $charges = shipping_charge::select('shipping_charges.*', 'shpping_types.shipping_type as shipping')->join('shpping_types', 'shipping_charges.shipping_type','=','shpping_types.id')->get();
          $types = DB::table('shpping_types')->get();
          return view('admin.shipping_add', array(
            'charges' => $charges,
            'types' => $types
          ));
        }

        function shippingAddPost(Request $request){
          if(!empty($request->id)){
          $shipping = shipping_charge::find($request->id);
          }else{
            $shipping = new shipping_charge;
          }
          $shipping->shipping_type = $request->type;
          $shipping->min_price = $request->min_price;
          $shipping->max_price = $request->max_price;
          $shipping->charges = $request->charges;
          $inserted = $shipping->save();
          if($inserted){
            $success = true;
          }else{
            $success = false;
          }

          return response()->json(array(
            'success' => $success
          ));
        }

        function shippingDelete(Request $request){
          $shipping = shipping_charge::find($request->id);
          $deleted = $shipping->delete();
          if($deleted){
            $success = true;
          }else{
            $success = false;
          }

          return response()->json(array(
            'success' => $success
          ));

        }

        function pageAdd(){
          return view('admin.page_add');
      }

      function imageUpload(Request $request){ //image upload for ckeditor
        if($request->file('upload')) {

          $originName = $request->file('upload')->getClientOriginalName();

          $fileName = pathinfo($originName, PATHINFO_FILENAME);

          $extension = $request->file('upload')->getClientOriginalExtension();

          $fileName = $fileName.'_'.time().'.'.$extension;



          $request->file('upload')->move(public_path('assets/dashboard/images/pages'), $fileName);



          $CKEditorFuncNum = $request->input('CKEditorFuncNum');

          $url = asset('assets/dashboard/images/pages/'.$fileName);

          $msg = 'Image uploaded successfully';

          $response = "<script>window.parent.CKEDITOR.tools.callFunction($CKEditorFuncNum, '$url', '$msg')</script>";



          @header('Content-type: text/html; charset=utf-8');

          echo $response;

      }
      }

      function pageAddPost(Request $request){
        if(empty($request->title) || empty($request->url) || empty($request->description) || !$request->has('featured_image')){
          $required = true;
          $success = false;
        }else{
          $required = false;
          if ($request->hasFile('featured_image')) {
                // Delete old image if updating
                if (!empty($request->id) && $model->image && Storage::disk('public')->exists($model->image)) {
                    Storage::disk('public')->delete($model->image);
                }

                $featured_image_path = $request->file('featured_image')->store('pages', 'public');
            }

            $slug = Str::slug($request->title);

            $page = new page;
            $page->title = $request->title;
            $page->slug = $slug;
            $page->description = $request->description;
            if(!empty($featured_image_path)){
                $page->featured_image = $featured_image_path;
            }
            $page->meta_title = $request->meta_title;
            $page->meta_description = $request->meta_description;
            $page->meta_keywords = $request->meta_keywords;
            $success = $page->save();
        }

        return response()->json(array(
          'success' => $success,
          'required' => $required
        ));

      }

      function pageEditPost(Request $request){
        if(empty($request->title) || empty($request->url) || empty($request->description)){
          $required = true;
          $success = false;
        }else{
          $required = false;
            if ($request->hasFile('featured_image')) {
                // Delete old image if updating
                if (!empty($request->old_image) && Storage::disk('public')->exists($request->old_image)) {
                    Storage::disk('public')->delete($request->old_image);
                }

                $featured_image_path = $request->file('featured_image')->store('pages', 'public');
            }

            $slug = Str::slug($request->title);

            $page = page::find($request->page_id);
            $page->title = $request->title;
            $page->slug = $slug;
            $page->description = $request->description;
            if(!empty($featured_image_path)){
                $page->featured_image = $featured_image_path;
            }
            $page->meta_title = $request->meta_title;
            $page->meta_description = $request->meta_description;
            $page->meta_keywords = $request->meta_keywords;
            $success = $page->save();
        }

        return response()->json(array(
          'success' => $success,
          'required' => $required
        ));

      }

      function pageSlug(Request $request){
        $delimiter = '-';
        if(!empty($request->slug)){
          $str = $request->slug;
        }else{
          $str = $request->title;
        }
          $slug = strtolower(trim(preg_replace('/[\s-]+/', $delimiter, preg_replace('/[^A-Za-z0-9-]+/', $delimiter, preg_replace('/[&]/', 'and', preg_replace('/[\']/', '', iconv('UTF-8', 'ASCII//TRANSLIT', $str))))), $delimiter));
          $req_slug = $slug;

          if(page::where('slug', $slug )->exists()){
            $page_data = page::select('slug')->where('title', $request->title)->orderBy('id', 'desc')->first();

            if(empty($page_data->slug)){

              $slug_arr = explode('-', $slug);
              $val = count($slug_arr) - 1;
              $num = $slug_arr[$val];

              if(is_numeric($num)){
                $slug = str_replace("-".$num,"",$slug);
              }
              $page_data = category::select('slug')->where('slug', 'like', $slug.'%')->orderBy('id', 'desc')->first();
            }
            $slug_arr = explode('-', $page_data->slug);
            $val = count($slug_arr) - 1;
            $num = $slug_arr[$val];

            if(is_numeric($num)){
                $slug_arr[$val] = $num + 1;
                $slug = implode('-', $slug_arr);
            }else{
                $slug = implode('-', $slug_arr);
                $slug .= '-1';
            }

            $exist = true;
        }else{
          $exist = false;
        }


          return response()->json(array(
            'exist' => $exist,
            'slug' => $req_slug,
            'suggestion' => $slug
          ));
      }

      function pageManage(Request $request){
        if ($request->ajax() && $request->draw) {
            $data = page::select('*');
            return Datatables::of($data)
                    ->addIndexColumn()
                    ->addColumn('date', function($row){

                        $date = date_format($row->created_at,"d M Y");

                         return $date;
                 })
                    ->addColumn('action', function($row){
                      $image = "'".$row->featured_image."'";
                      $btn = '<a href="'.url('admin/page_edit/'.base64_encode($row->id)).'" class="btn btn-info btn-sm" data-toggle="tooltip" data-original-title="Edit"><i class="fa fa-pencil font-14"></i></a>
                      <button class="btn btn-danger btn-sm" data-toggle="tooltip" data-original-title="Delete" onclick="return deletepage('.$row->id.','.$image.')"><i class="fa fa-trash font-14"></i></button>';

                  return $btn;
                    })
                    ->rawColumns(['date','action'])
                    ->make(true);
        }
        return view('admin.page_manage');
    }

    function pagedelete(Request $request){
      $page = page::find($request->id);
      $deleted = $page->delete();
      if($deleted){
        $success = true;
        if(!empty($request->image)){
          unlink(public_path('/assets/dashboard/images/pages/'.$request->image));
        }

      }else{
        $success = false;
      }

      return response()->json(array(
        'success' => $success
      ));
    }

    function pageUpdate(Request $request){

      $page = page::where('id', base64_decode($request->id))->first();

      return view('admin.page_edit', ['page' => $page]);
    }

        function blogAdd(){
          $categories = blog_category::get();
          return view('admin.blog_add', ['categories' => $categories]);
      }

      function blogAddPost(Request $request){

        if(empty($request->title) || empty($request->url) || empty($request->description) || !$request->file('featured_image') || empty($request->author) || empty($request->category)){
          $success = false;
          $required = true;
        }else{
          $required = false;

          if($request->file('featured_image')){
            $image = $request->file('featured_image');
            $featured_image = time().date('ymd').rand(1000,9999).'.'.$image->getClientOriginalExtension();
            $destinationPath = public_path('/assets/dashboard/images/blogs');
            $image->move($destinationPath, $featured_image);
          }else{
              $featured_image = null;
          }

          $delimiter = '-';
          if(!empty($request->url)){
              $str = $request->url;
          }else{
              $str = $request->title;
          }
          $slug = strtolower(trim(preg_replace('/[\s-]+/', $delimiter, preg_replace('/[^A-Za-z0-9-]+/', $delimiter, preg_replace('/[&]/', 'and', preg_replace('/[\']/', '', iconv('UTF-8', 'ASCII//TRANSLIT', $str))))), $delimiter));

          $blog = new blog;
          $blog->title = $request->title;
          $blog->slug = $slug;
          $blog->description = $request->description;
          $blog->featured_image = $featured_image;
          $blog->author = $request->author;
          $blog->category_id = $request->category;
          $blog->meta_title = $request->meta_title;
          $blog->meta_description = $request->meta_description;
          $blog->meta_keywords = $request->meta_keywords;
          $inserted = $blog->save();
          if($inserted){
            $success = true;
          }else{
            $success = false;
          }
        }

        return response()->json(array(
          'success' => $success,
          'required' => $required
        ));
      }

      function blogSlug(Request $request){
        $delimiter = '-';
        if(!empty($request->slug)){
          $str = $request->slug;
        }else{
          $str = $request->title;
        }
          $slug = strtolower(trim(preg_replace('/[\s-]+/', $delimiter, preg_replace('/[^A-Za-z0-9-]+/', $delimiter, preg_replace('/[&]/', 'and', preg_replace('/[\']/', '', iconv('UTF-8', 'ASCII//TRANSLIT', $str))))), $delimiter));
          $req_slug = $slug;

          if(blog::where('slug', $slug )->exists()){
            $blog_data = blog::select('slug')->where('title', $request->title)->orderBy('id', 'desc')->first();

            if(empty($blog_data->slug)){

              $slug_arr = explode('-', $slug);
              $val = count($slug_arr) - 1;
              $num = $slug_arr[$val];

              if(is_numeric($num)){
                $slug = str_replace("-".$num,"",$slug);
              }
              $blog_data = category::select('slug')->where('slug', 'like', $slug.'%')->orderBy('id', 'desc')->first();
            }
            $slug_arr = explode('-', $blog_data->slug);
            $val = count($slug_arr) - 1;
            $num = $slug_arr[$val];

            if(is_numeric($num)){
                $slug_arr[$val] = $num + 1;
                $slug = implode('-', $slug_arr);
            }else{
                $slug = implode('-', $slug_arr);
                $slug .= '-1';
            }

            $exist = true;
        }else{
          $exist = false;
        }


          return response()->json(array(
            'exist' => $exist,
            'slug' => $req_slug,
            'suggestion' => $slug
          ));
      }

      function blogManage(Request $request){
        if ($request->ajax() && $request->draw) {
            $data = blog::select('blogs.*', 'blog_categories.category')->leftJoin('blog_categories', 'blogs.category_id', '=', 'blog_categories.id')->get();
            return Datatables::of($data)
                    ->addIndexColumn()
                    ->addColumn('date', function($row){

                        $date = date_format($row->created_at,"d M Y");

                         return $date;
                 })
                    ->addColumn('action', function($row){
                      $image = "'".$row->featured_image."'";
                      $btn = '<a href="'.url('admin/blog_edit/'.base64_encode($row->id)).'" class="btn btn-info btn-sm" data-toggle="tooltip" data-original-title="Edit"><i class="fa fa-pencil font-14"></i></a>
                      <button class="btn btn-danger btn-sm" data-toggle="tooltip" data-original-title="Delete" onclick="return deleteblog('.$row->id.','.$image.')"><i class="fa fa-trash font-14"></i></button>';

                  return $btn;
                    })
                    ->rawColumns(['date','action'])
                    ->make(true);
        }
        return view('admin.blog_manage');
    }

    function blogUpdate(Request $request){

      $blog = blog::where('id', base64_decode($request->id))->first();
      $categories = blog_category::get();

      return view('admin.blog_update', array(
        'blog' => $blog,
        'categories' => $categories
      ));
    }

    function blogUpatePost(Request $request){

      if(empty($request->title) || empty($request->description) || empty($request->author) || empty($request->category)){
        $success = false;
        $required = true;
      }else{
        $required = false;

        if($request->file('featured_image')){
          $image = $request->file('featured_image');
          $featured_image = time().date('ymd').rand(1000,9999).'.'.$image->getClientOriginalExtension();
          $destinationPath = public_path('/assets/dashboard/images/blogs');
          $image->move($destinationPath, $featured_image);

          if(!empty($request->old_image)){
            unlink(public_path('/assets/dashboard/images/blogs/'.$request->old_image));
          }

        }

        $blog = blog::find($request->blog_id);
        $blog->title = $request->title;
        $blog->description = $request->description;
        if($request->file('featured_image')){
          $blog->featured_image = $featured_image;
        }
        $blog->author = $request->author;
        $blog->category_id = $request->category;
        $blog->meta_title = $request->meta_title;
        $blog->meta_description = $request->meta_description;
        $blog->meta_keywords = $request->meta_keywords;
        $inserted = $blog->save();
        if($inserted){
          $success = true;
        }else{
          $success = false;
        }
      }

      return response()->json(array(
        'success' => $success,
        'required' => $required
      ));
    }

    function blogdelete(Request $request){
      $blog = blog::find($request->id);
      $deleted = $blog->delete();
      if($deleted){
        $success = true;
        if(!empty($request->image)){
          unlink(public_path('/assets/dashboard/images/blogs/'.$request->image));
        }

      }else{
        $success = false;
      }

      return response()->json(array(
        'success' => $success
      ));
    }

    function blogCategoryManage(Request $request){
      if ($request->ajax() && $request->draw) {
          $data = blog_category::get();
          return Datatables::of($data)
                  ->addIndexColumn()
                  ->addColumn('last_update', function($row){

                      $date = date_format($row->updated_at,"d M Y");

                       return $date;
               })
               ->addColumn('date', function($row){

                $date = date_format($row->created_at,"d M Y");

                 return $date;
         })
                  ->addColumn('action', function($row){
                    $category = "'".$row->category."'";
                    $data = '<input type="hidden" id="meta_title_'.$row->id.'" value="'.$row->meta_title.'">';
                    $data .= '<input type="hidden" id="meta_description_'.$row->id.'" value="'.$row->meta_description.'">';
                    $data .= '<input type="hidden" id="meta_keywords_'.$row->id.'" value="'.$row->meta_keywords.'">';
                    $data .= '<button type="button" class="btn btn-info btn-sm" onclick="return editblogcategory('.$row->id.','.$category.');" data-bs-toggle="modal" data-bs-target="#editcategory"><i class="fa fa-pencil" aria-hidden="true"></i></button>
                    <button class="btn btn-danger btn-sm" data-toggle="tooltip" data-original-title="Delete" onclick="return deleteblogcategory('.$row->id.')"><i class="fa fa-trash font-14"></i></button>';

                return $data;
                  })
                  ->rawColumns(['last_update','date','action'])
                  ->make(true);
      }
      return view('admin.blog_category_manage');
  }

    function blogCategoryPost(Request $request){

        $exist = false;
        $delimiter = '-';

        if(!empty($request->category_delete)){ //delete request from delete script
          if(blog::where('category_id', $request->category_delete)->exists()){ //checking if blog exist in category before deleting
            $exist = true;
          }else{
            $category = blog_category::find($request->category_delete);
            $result = $category->delete();
          }
        }else{

            if(!empty($request->id)){ //update request from update script

                $category = blog_category::find($request->id);
                $category->category = $request->category;
                if(!empty($request->slug_update)){
                  $category->slug = strtolower(trim(preg_replace('/[\s-]+/', $delimiter, preg_replace('/[^A-Za-z0-9-]+/', $delimiter, preg_replace('/[&]/', 'and', preg_replace('/[\']/', '', iconv('UTF-8', 'ASCII//TRANSLIT', $request->category))))), $delimiter));
                }
                $category->meta_title = $request->meta_title;
                $category->meta_description = $request->meta_description;
                $category->meta_keywords = $request->meta_keywords;
                $result = $category->save();

            }else{
              //Insert request from insert script
              if(blog_category::where('category', $request->category)->exists()){
                $exist = true;
                $success = false;
              }else{
                $category = new blog_category;
                $category->category = $request->category;
                $category->slug = strtolower(trim(preg_replace('/[\s-]+/', $delimiter, preg_replace('/[^A-Za-z0-9-]+/', $delimiter, preg_replace('/[&]/', 'and', preg_replace('/[\']/', '', iconv('UTF-8', 'ASCII//TRANSLIT', $request->category))))), $delimiter));
                $category->meta_title = $request->meta_title;
                $category->meta_description = $request->meta_description;
                $category->meta_keywords = $request->meta_keywords;
                $result = $category->save();
              }
            }

        }


        if(!empty($result)){
          $success = true;
        }else{
          $success = false;
        }

        return response()->json(array(
          'success' => $success,
          'exist' => $exist
        ));
    }

    function profile(){
      $user = User::where('id', Auth::id())->first();
      return view('admin.profile', ['user' => $user]);
  }

  public function profileUpdate(Request $request)
{
    $user = Auth::user();
    $user->first_name = $request->first_name;
    $user->last_name = $request->last_name;
    $user->email = $request->email;
    $updated = $user->save();

    if ($updated) {
        // Refresh the auth session with updated user info
        Auth::setUser($user);

        return response()->json(['success' => true]);
    }

    return response()->json(['success' => false]);
}

  public function profilePassword(Request $request)
    {
        $request->validate([
            'old_password' => 'required',
            'new_password' => 'required|min:4', // expects new_password_confirmation
        ]);

        $user = Auth::user();

        // Check if old password is correct
        if (Hash::check($request->old_password, $user->password)) {
            // Update to new hashed password
            $user->password = Hash::make($request->new_password);
            $updated = $user->save();

            return response()->json([
                'success' => $updated,
                'password_check' => false,
            ]);
        } else {
            return response()->json([
                'success' => false,
                'password_check' => true, // means old password didn't match
            ]);
        }
    }

    function couponAdd(Request $request){
      //$charges = coupon::get();
      $coupons = coupon::select('coupons.*', 'coupon_types.type')->join('coupon_types', 'coupons.amount_type','=','coupon_types.id')->get();
      $coupon_types = coupon_type::get();
      return view('admin.coupon', array(
        'coupons' => $coupons,
        'coupon_types' => $coupon_types
      ));
    }

    function couponAddPost(Request $request){
      if(!empty($request->id)){
      $coupon = coupon::find($request->id);
      }else{
        $coupon = new coupon;
      }
      $coupon->name = $request->name;
      $coupon->amount_type = $request->type;
      $coupon->amount = $request->amount;
      $inserted = $coupon->save();
      if($inserted){
        $success = true;
      }else{
        $success = false;
      }

      return response()->json(array(
        'success' => $success
      ));
    }

    function couponDeletePost(Request $request){
      $coupon =  coupon::find($request->id);
      $deleted = $coupon->delete();
      if($deleted){
        $success = true;
      }else{
        $success = false;
      }

      return response()->json(array(
        'success' => $success
      ));
    }

    function paymentGateway(){
      $gateways = payment_gateway::get();
      return view('admin.payment_gateway', ['gateways' => $gateways]);
    }

    function paymentGatewayStatus(Request $request){
      $check = payment_gateway::where('id', $request->id)->first();
      if(empty($check->private_key) || empty($check->secret_key)){
        $keys_missing = true;
        $success = false;
      }else{
        $gateway = payment_gateway::find($request->id);
        $gateway->status = $request->status;
        $updated = $gateway->save();
        if($updated){
          $success = true;
        }else{
          $success = false;
        }
        $keys_missing = false;
      }

      return response()->json(array(
        'success' => $success,
        'keys_missing' => $keys_missing
      ));
    }

    function paymentGatewayKeys(Request $request){
      $gateway = payment_gateway::find($request->id);
      $gateway->private_key = $request->private;
      $gateway->secret_key = $request->secret;
      $updated = $gateway->save();
      if($updated){
        $success = true;
      }else{
        $success = false;
      }

      return response()->json(array(
        'success' => $success
      ));
    }


  function configuration(Request $request){
    $color = $request->color;
    if(!empty($request->status)){
      $color = 'default';
    }
    Cookie::queue('sidebar', $color, 525600);

    return response()->json(array(
      'success' => true
    ));
  }

  function orders(Request $request){

    if ($request->ajax() && $request->draw) {

      $data = order::get();
      return Datatables::of($data)
            ->addIndexColumn()
            ->addColumn('payment', function($row){

              $amount = '$'.$row->payment;

                return $amount;
        })
            ->addColumn('date', function($row){

                $date = date("d M Y", strtotime($row->created_at));

                  return $date;
          })
          ->addColumn('status', function($row){

            if($row->status == 1){
              $status = 'Processing';
            }elseif($row->status == 2){
              $status = '<span class="text-danger">Failed</span>';
            }else{
              $status = '<span class="text-success">Success</span>';
            }
              return $status;
      })
            ->addColumn('action', function($row){
                $btn = '<a href="'.url('admin/order/'.base64_encode($row->id)).'" class="btn btn-info btn-sm" data-toggle="tooltip" data-original-title="View"><i class="fa fa-eye" aria-hidden="true"></i></button>';
                    return $btn;
            })
            ->rawColumns(['status','date','action'])
            ->make(true);
      }
    return view('admin.orders');
  }

  function orderDetail(Request $request){
    order::where('orders.id', base64_decode($request->id))->update(['viewed' => 1]);
    $order = order::select('orders.*', 'payment_states.state as payment_status', 'states.state_name', 'countries.country_name')
    ->join('payment_states', 'orders.status', '=', 'payment_states.id')
    ->join('states', 'orders.state', '=', 'states.id')
    ->join('countries', 'orders.country', '=', 'countries.id')
    ->where('orders.id', base64_decode($request->id))->first();

    $product_detail = unserialize($order->product);
    for($i=0; $i<count($product_detail); $i++){
      $product_data = explode('|', $product_detail[$i]);
      $product_ids[] = $product_data[0];
    }

    $products = Product::select('id', 'product_name', 'product_slug', 'featured_image')->whereIn('id', $product_ids)->get();

    return view('admin.order_detail', array(
      'order' => $order,
      'products' => $products
    ));
  }

  function boxes(Request $request, $model_id = null){
        if ($request->ajax() && $request->draw) {
         $data = Box::orderBy('boxes.id', 'desc')->get();
         return Datatables::of($data)
            ->addIndexColumn()
            ->addColumn('name', function($row){
                $text = '<span class="name_'.$row->id.'">'.$row->title.'</span>';
                return $text;
              })
              ->addColumn('description', function($row){
                $text = '<span class="description_'.$row->id.'">'.$row->description.'</span>';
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
                 ->rawColumns(['name','image', 'description','date','action'])
                 ->make(true);
        }
        return view('admin.home.boxes');
     }
     function boxSave(Request $request){
        if(!empty($request->id)){
            $model = Box::find($request->id);
        }else{
            $model = new Box;
        }
        if ($request->hasFile('featured_image')) {
            // Delete old image if updating
            if (!empty($request->id) && $model->image && Storage::disk('public')->exists($model->image)) {
                Storage::disk('public')->delete($model->image);
            }

            $featured_image_path = $request->file('featured_image')->store('home', 'public');
            $model->image = $featured_image_path;
        }
        $model->title = $request->name;
        $model->description = $request->description;
        $success = $model->save();

        return response()->json(array(
            'success' => $success
        ));
    }
    function boxDelete(Request $request){
        $model = Box::find($request->id);
        $success = $model->delete();

        return response()->json(array(
            'success' => $success
        ));
    }

    function banners(Request $request, $model_id = null){
        if ($request->ajax() && $request->draw) {
         $data = banner::orderBy('banners.id', 'desc')->get();
         return Datatables::of($data)
            ->addIndexColumn()
            ->addColumn('name', function($row){
                $text = '<span class="name_'.$row->id.'">'.$row->heading.'</span>';
                return $text;
              })
              ->addColumn('sub_head', function($row){
                $text = '<span class="sub_head_'.$row->id.'">'.$row->sub_heading.'</span>';
                return $text;
              })
              ->addColumn('description', function($row){
                $text = '<span class="description_'.$row->id.'">'.$row->description.'</span>';
                return $text;
              })
              ->addColumn('image', function($row){
                if(!empty($row->banner)){
                    $image = '<img src="'.asset('webapp/storage/app/public/' . $row->banner).'" class="img-thumbnail" style="height: 80px">';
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
                 ->rawColumns(['name','image','sub_head', 'description','date','action'])
                 ->make(true);
        }
        return view('admin.home.banners');
     }
     function bannerSave(Request $request){
        if(!empty($request->id)){
            $model = banner::find($request->id);
        }else{
            $model = new banner;
        }
        if ($request->hasFile('featured_image')) {
            // Delete old image if updating
            if (!empty($request->id) && $model->image && Storage::disk('public')->exists($model->image)) {
                Storage::disk('public')->delete($model->image);
            }

            $featured_image_path = $request->file('featured_image')->store('banners', 'public');
            $model->banner = $featured_image_path;
        }
        $model->heading = $request->name;
        $model->sub_heading = $request->sub_head;
        $model->description = $request->description;
        $success = $model->save();

        return response()->json(array(
            'success' => $success
        ));
    }
    function bannerDelete(Request $request){
        $banner = banner::find($request->id);

        if (!$banner) {
            return response()->json(['success' => false, 'message' => 'Banner not found']);
        }

        // Delete image from storage
        if ($banner->banner && Storage::disk('public')->exists($banner->banner)) {
            Storage::disk('public')->delete($banner->banner);
        }

        // Delete record from database
        $deleted = $banner->delete();

        return response()->json([
            'success' => $deleted
        ]);
    }


}
