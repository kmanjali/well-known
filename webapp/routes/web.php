<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\FrontendController;
use App\Http\Controllers\Member\MemberController;
use App\Http\Controllers\Member\MemberProductController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\PaymentController;
use Illuminate\Support\Facades\Storage;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/
Route::get('/test-gcs-upload', function () {
    $fileContent = 'Test file upload at ' . now();
    $filePath = 'test/'.uniqid().'.txt';

    Storage::disk('gcs')->put($filePath, $fileContent);

    return 'File uploaded to GCS at path: ' . $filePath;
});
Route::match(['get','post'], 'apitest', [ProductController:: class, 'testFunciton']);
Route::match(['get','post'], '/', [FrontendController:: class, 'home']);
Route::get('products', [FrontendController:: class, 'products'])->name('products');
Route::match(['get','post'], 'product/select', [FrontendController:: class, 'productSelect'])->name('product.select');
Route::post('products/search', [FrontendController:: class, 'products'])->name('products.search');
Route::get('products/{category}', [FrontendController:: class, 'products'])->name('category.product');
Route::get('product/{slug}', [FrontendController:: class, 'productDetail'])->name('product.detail');

Route::get('cart', [FrontendController:: class, 'cart'])->name('cart');
Route::post('/add-to-cart', [CartController::class, 'addToCart'])->name('cart.add');
Route::get('/cart-items', [CartController::class, 'getCartItems'])->name('cart.items');
Route::post('/cart/update', [CartController::class, 'updateCart'])->name('cart.update');
Route::get('/cart-items-html', function () {
    return view('partials.cart')->render();
})->name('cart.items.html');
Route::post('/cart/remove', [CartController::class, 'removeItem'])->name('cart.remove');

Route::get('contact', [FrontendController:: class, 'contact'])->name('contact');
Route::get('about', [FrontendController:: class, 'about'])->name('about');

Route::get('blogs', [FrontendController:: class, 'blogs'])->name('blogs');
Route::get('blog-category/{slug}', [FrontendController:: class, 'blogs'])->name('blog-category');
Route::get('blog/{slug}', [FrontendController:: class, 'blogDetail'])->name('blog.detail');

Route::get('login', [LoginController:: class, 'login'])->name('login');
Route::post('login-request', [LoginController::class, 'loginRequest'])->name('login.request');
Route::get('register', [LoginController:: class, 'register'])->name('register');
Route::post('/ajax-register', [LoginController::class, 'ajaxRegister'])->name('registeration.request');
Route::get('logout', [LoginController:: class, 'logout'])->name('logout');

Route::post('/admin/products/preview-price', [ProductController::class, 'previewPrice'])->name('admin.products.preview-price');

/****************** Logged-in user Routes ********************/

Route::middleware([UserArea::class])->group(function(){

    Route::get('my-account', [MemberController::class, 'myAccount'])->name('my-account');
    Route::get('add-product', [MemberController::class, 'addProduct'])->name('member.product.add');
    Route::get('edit-product/{id}', [MemberController::class, 'editProduct'])->name('member.product.edit');
    Route::get('my-product/list', [MemberController::class, 'myProduct'])->name('member.product.list');
    Route::post('member/product/save', [MemberProductController::class, 'save'])->name('member.product.save');

    //Products
    Route::get('member/products/create', [MemberProductController::class, 'create'])->name('products.create');
    Route::get('member/products/create/options', [MemberProductController::class, 'options'])->name('products.create.option');
    Route::get('member/products/create/{id}', [MemberProductController::class, 'create'])->name('products.create.select');
    Route::post('member/products', [MemberProductController::class, 'store'])->name('products.store');
    Route::get('/products/brands/{categoryId}', [MemberProductController::class, 'getBrands'])->name('product.brand');
    Route::get('/products/models/{brandId}', [MemberProductController::class, 'getModels'])->name('product.model');
    Route::get('/products/styles/{modelId}', [MemberProductController::class, 'getStyles'])->name('product.style');
    Route::get('/products/sizes/{categoryId}', [MemberProductController::class, 'getSizes'])->name('product.size');
    Route::get('/products/conditions/{categoryId}', [MemberProductController::class, 'getConditions'])->name('product.condition');
    Route::get('/products/accessories/{categoryId}', [MemberProductController::class, 'getAccessories'])->name('product.accessary');

    Route::get('product/submit/success', [MemberProductController::class, 'thankYou'])->name('product.success');

    Route::get('member/profile', [MemberController::class, 'profile'])->name('member.profile');
    Route::post('member/profile/save', [MemberController::class, 'profileSave'])->name('member.profile.save');
    Route::get('member/password/change', [MemberController::class, 'password'])->name('member.password');
    Route::post('member/password/save', [AdminController::class,'profilePassword'])->name('member.password.save');

    Route::get('member/wishlist', [MemberController::class, 'wishlist'])->name('member.wishlist');
    Route::post('member/wishlist/save', [MemberController::class, 'wishlistSave'])->name('member.wishlist.save');
    Route::post('member/wishlist/remove', [MemberController::class, 'wishlistRemove'])->name('member.wishlist.remove');

    Route::get('member/my-orders', [MemberController::class, 'myOrders'])->name('user.orders');
    Route::get('member/order/view/{id}', [MemberController::class, 'orderDetail'])->name('user.order.detail');

    //Checkout
    Route::get('checkout', [CheckoutController::class, 'showCheckoutForm'])->name('checkout');
    Route::post('order/save', [CheckoutController::class, 'placeOrder'])->name('checkout.placeOrder');
    Route::get('thankyou', [CheckoutController::class, 'thankYou'])->name('thankyou');

    Route::get('member/purchased-history', [MemberController::class, 'purchaseHistory'])->name('purchased.history');

    //invoice PDF
    Route::get('invoice/{order_id}', [FrontendController::class, 'invoice']);
    Route::get('invoice-download/{order_id}', [FrontendController::class, 'invoiceDownload']);

});

/****************** Admin Routes ********************/

Route::get('admin', [AdminController:: class, 'login']);
Route::post('admin_login_post', [AdminController:: class, 'loginPost'])->name('adminlogin.post');
Route::middleware([AdminArea::class])->group(function(){

    Route::get('dashboard', [AdminController:: class, 'dashboard']);
    Route::get('admin/user/list', [AdminController:: class, 'users'])->name('user.list');
    Route::get('/orders/{id}/invoice', [OrderController::class, 'generateInvoice'])->name('orders.invoice');

    //Product Routes
    Route::get('admin/product/form', [ProductController:: class, 'add'])->name('product.add');
    Route::get('admin/product/form/{id}', [ProductController:: class, 'edit'])->name('product.edit');
    Route::get('admin/product/list', [ProductController:: class, 'list'])->name('product.list');
    Route::get('admin/user-product/list', [ProductController:: class, 'userProducts'])->name('users.product.list');
    Route::get('admin/user-product/list/{user_id}', [ProductController:: class, 'userProducts'])->name('user.product.list');
    Route::post('admin/product/save', [ProductController::class, 'save'])->name('product.save');
    Route::post('admin/user-product/approve', [ProductController::class, 'productApprove'])->name('user.product.approve');
    Route::post('admin/product/delete', [ProductController::class, 'delete'])->name('product.delete');
    Route::get('admin/product/api/train', [ProductController:: class, 'trainImaggaIndex'])->name('api.train');
    Route::get('admin/product/api/trainings', [ProductController:: class, 'listImaggaTrainings'])->name('api.train.all');
    Route::get('admin/product/api/train/status', [ProductController:: class, 'checkImaggaTrainingStatus'])->name('api.train.status');

    //Brands
    Route::get('admin/product/brands', [ProductController:: class, 'brands'])->name('brands');
    Route::post('admin/product/brand/save', [ProductController:: class, 'brandSave'])->name('brand.save');
    Route::post('admin/product/brand/delete', [ProductController:: class, 'brandDelete'])->name('brand.delete');

    //Models
    Route::get('admin/product/models', [ProductController:: class, 'models'])->name('models');
    Route::get('admin/product/models/{brand_id}', [ProductController:: class, 'models'])->name('brand.models');
    Route::post('admin/product/model/save', [ProductController:: class, 'modelSave'])->name('model.save');
    Route::post('admin/product/model/delete', [ProductController:: class, 'modelDelete'])->name('model.delete');

    //Styles
    Route::get('admin/product/styles', [ProductController:: class, 'styles'])->name('styles');
    Route::get('admin/product/styles/{brand_id}', [ProductController:: class, 'styles'])->name('model.styles');
    Route::post('admin/product/style/save', [ProductController:: class, 'styleSave'])->name('style.save');
    Route::post('admin/product/style/delete', [ProductController:: class, 'styleDelete'])->name('style.delete');

    //Size
    Route::get('admin/product/sizes', [ProductController:: class, 'sizes'])->name('sizes');
    Route::post('admin/product/size/save', [ProductController:: class, 'sizeSave'])->name('size.save');
    Route::post('admin/product/size/delete', [ProductController:: class, 'sizeDelete'])->name('size.delete');
    Route::post('admin/product/size/image/save', [ProductController:: class, 'sizeImageSave'])->name('size.image.save');

    Route::get('/get-brands-by-category', [ProductController::class, 'getBrandsByCategory']);
    Route::get('/get-product-models-by-brand', [ProductController::class, 'getProductModelsByBrand']);
    Route::get('/get-styles-by-product-model', [ProductController::class, 'getStylesByProductModel']);

    //Boxes
    Route::get('admin/boxes', [AdminController:: class, 'boxes'])->name('boxes');
    Route::post('admin/box/save', [AdminController:: class, 'boxSave'])->name('box.save');
    Route::post('admin/box/delete', [AdminController:: class, 'boxDelete'])->name('box.delete');

    //Boxes
    Route::get('admin/banners', [AdminController:: class, 'banners'])->name('banners');
    Route::post('admin/banner/save', [AdminController:: class, 'bannerSave'])->name('banner.save');
    Route::post('admin/banner/delete', [AdminController:: class, 'bannerDelete'])->name('banner.delete');

    //Orders
    Route::get('admin/orders/list', [OrderController::class, 'list'])->name('admin.orders.list');
    Route::get('admin/orders/view/{id}', [OrderController::class, 'showOrderDetail'])->name('admin.orders.view');



    Route::match(['get','post'], 'admin/product_add', [AdminController:: class, 'productAdd']);
    Route::post('admin/add_product_post', [AdminController::class, 'productAddPost'])->name('product_add.post');
    Route::get('admin/products', [AdminController:: class, 'products'])->name('dashboard.products');
    Route::get('admin/product_manage', [AdminController:: class, 'productManage'])->name('dashboard.productmanage');
    Route::match(['get','post'], 'admin/product_edit/{id}', [AdminController::class, 'productEdit']);
    Route::post('admin/edit_product_post', [AdminController::class, 'productEditPost'])->name('product_edit.post');
    Route::post('admin/delete_product_post', [AdminController::class, 'productDeletePost'])->name('product_delete.post');
    Route::post('admin/delete_product_image_post', [AdminController::class, 'productImageDeletePost'])->name('product_image_delete.post');
    Route::get('admin/product_excel', [AdminController:: class, 'productExcel']);
    Route::post('product_import', [AdminController::class, 'productImport'])->name('product_import');
    Route::get('product_export', [AdminController::class, 'productExport'])->name('product_export');

    //Product category
    Route::get('admin/add_category', [AdminController:: class, 'categoryAdd']);
    Route::post('admin/add_single_category_request', [AdminController::class, 'singleCategoryAddRequest'])->name('singlecategoryadd.post');
    Route::post('admin/add_category_request', [AdminController::class, 'categoryAddRequest'])->name('multiplecategoryadd.post');
    Route::match(['get','post'], 'admin/category_edit/{id}', [AdminController:: class, 'categoryEdit']);
    Route::match(['get','post'], 'admin/subcategory_edit/{id}', [AdminController:: class, 'subCategoryEdit']);
    Route::post('admin/category_update_post', [AdminController::class, 'categoryUpdate'])->name('categoryupate.post');
    Route::post('admin/get_subcategory_request', [AdminController::class, 'getSubCategory'])->name('getsubcategory.post');
    Route::get('admin/manage_category', [AdminController:: class, 'categoryManage'])->name('dashboard.categories');
    Route::get('admin/manage_subcategory', [AdminController:: class, 'subCategoryManage'])->name('dashboard.subcategories');
    Route::post('admin/category_slug_post', [AdminController::class, 'categorySlug'])->name('slug.post');
    Route::post('admin/category_slug_verify_post', [AdminController::class, 'categorySlugVerify'])->name('slugverify.post');
    Route::post('admin/delete_category_post', [AdminController::class, 'categoryDeletePost'])->name('category_delete.post');
    Route::post('admin/featured_category_post', [AdminController::class, 'categoryFeatured'])->name('category_featured.post');


    //Blogs
    Route::match(['get','post'], 'admin/add_blog', [AdminController:: class, 'blogAdd']);
    Route::post('admin/add_blog_post', [AdminController:: class, 'blogAddPost'])->name('blog_add.post');
    Route::post('admin/blog_slug_post', [AdminController:: class, 'blogSlug'])->name('blogslug.post');
    Route::get('admin/manage_blog', [AdminController:: class, 'blogManage'])->name('dashboard.blogmanage');
    Route::match(['get','post'], 'admin/blog_edit/{id}', [AdminController:: class, 'blogUpdate']);
    Route::post('admin/edit_blog_post', [AdminController:: class, 'blogUpatePost'])->name('blog_edit.post');
    Route::post('admin/blog_delete_post', [AdminController:: class, 'blogDelete'])->name('blogdelete.post');
    Route::post('admin/blog_category_post', [AdminController:: class, 'blogCategoryPost'])->name('blogcategory.post');
    Route::get('admin/manage_blog_category', [AdminController:: class, 'blogCategoryManage'])->name('blogcategory.index');

    //pages routes
    Route::match(['get','post'], 'admin/page_add', [AdminController:: class, 'pageAdd']);
    Route::post('admin/page_add_post', [AdminController:: class, 'pageAddPost'])->name('page_add.post');
    Route::post('admin/page_edit_post', [AdminController:: class, 'pageEditPost'])->name('page_edit.post');
    Route::post('admin/page_slug_post', [AdminController:: class, 'pageSlug'])->name('pageslug.post');
    Route::get('admin/page_manage', [AdminController:: class, 'pageManage'])->name('dashboard.pagemanage');
    Route::post('admin/page_delete_post', [AdminController:: class, 'pageDelete'])->name('page_delete.post');
    Route::match(['get','post'], 'admin/page_edit/{id}', [AdminController:: class, 'pageUpdate']);

    Route::post('admin/upload_post', [AdminController:: class, 'imageUpload'])->name('ckeditor.upload');

    //Shipping routes
    Route::get('admin/add_shipping', [AdminController:: class, 'shippingAdd']);
    Route::post('admin/add_shipping_post', [AdminController:: class, 'shippingAddPost'])->name('addshipping.post');
    Route::post('admin/shipping_delete_post', [AdminController::class, 'shippingDelete'])->name('shippingdelete.post');

    //Coupon routes
    Route::get('admin/coupons', [AdminController:: class, 'couponAdd']);
    Route::post('admin/add_coupon_post', [AdminController:: class, 'couponAddPost'])->name('addcoupon.post');
    Route::post('admin/delete_coupon_post', [AdminController:: class, 'couponDeletePost'])->name('coupondelete.post');

    //Banner routes
    Route::match(['get','post'], 'admin/add_slider', [AdminController:: class, 'sliderAdd']);
    Route::match(['get','post'], 'admin/manage_slider', [AdminController:: class, 'sliderManage']);

    //Contact routes
    Route::get('admin/contact_detail', [AdminController:: class, 'contactDetail']);
    Route::post('admin/contact_detail_post', [AdminController::class, 'contactDetailPost'])->name('contactdetail.post');
    Route::match(['get','post'], 'admin/logo_and_social', [AdminController:: class, 'logoAndSocial']);

    //Metas routes
    Route::get('admin/add_meta', [AdminController:: class, 'addMeta']);
    Route::post('admin/add_meta_post', [AdminController::class, 'addMetaPost'])->name('metasadd.post');
    Route::post('admin/meta_slug_verify_post', [AdminController::class, 'metaSlugVerify'])->name('metaslugverify.post');
    Route::get('admin/manage_meta', [AdminController:: class, 'metasManage'])->name('dashboard.metas');
    Route::get('admin/edit_meta/{id}', [AdminController:: class, 'metasEdit']);
    Route::post('admin/manage_delete_post', [AdminController:: class, 'metasDelete'])->name('metadelete.post');

    //Payment Gateways
    Route::get('admin/payment_gateway', [AdminController:: class, 'paymentGateway']);
    Route::post('admin/gateway_keys_post', [AdminController:: class, 'paymentGatewayKeys'])->name('updatekeys.post');
    Route::post('admin/gateway_status_post', [AdminController:: class, 'paymentGatewayStatus'])->name('gateway_status.post');

    //profile
    Route::get('profile', [AdminController::class,'profile']);
    Route::post('profile_update_post', [AdminController::class,'profileUpdate'])->name('profile_update.post');
    Route::post('update_password_post', [AdminController::class,'profilePassword'])->name('change_password.post');


    //order
    Route::get('admin/orders', [AdminController:: class, 'orders'])->name('orders.index');
    Route::get('admin/order/{id}', [AdminController:: class, 'orderDetail']);

    //Others
    Route::match(['get','post'], 'admin/profile', [AdminController:: class, 'profile']);
    Route::post('admin/change_color_post', [AdminController::class, 'color'])->name('changecolor.post');
    Route::post('admin/change_setting_post', [AdminController::class, 'changeSetting'])->name('changesetting.post');
    Route::post('configuration_post', [AdminController::class,'configuration'])->name('configuration.post');

});


Route::get('category/{slug}', [FrontendController:: class, 'categoryProducts']);
Route::get('sub-category/{slug}', [FrontendController:: class, 'subCategoryProducts']);
Route::get('{slug}', [FrontendController:: class, 'page']);
