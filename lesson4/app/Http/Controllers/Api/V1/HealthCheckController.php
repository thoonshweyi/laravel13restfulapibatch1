<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class HealthCheckController extends ApiController
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request):JsonResponse
    {
        return $this->successResponse(
            message: 'e-commerce API is running.',
            data: [
                'service' => 'e-commerce-api',
                'version' => 'v1',
                'time' => now()->toIso8601String()
            ]
        );
    }
}
// php artisan make:controller Api/V1/HealthCheckController --invokable

// Named Arguments PHP 8.0 +


// ----------------------------------------------------------------------------
// Invokable Controller ဆိုတာ Laravel မှာ method တစ်ခုပဲပါတဲ့ Controller ဖြစ်ပါတယ်။ Controller တစ်ခုမှာ __invoke() method ကို အသုံးပြုပြီး Request ကို handle လုပ်တာပါ။

// ပုံမှန် Controller နဲ့ အဓိကကွာခြားချက်က Controller တစ်ခုမှာ method အများကြီးရှိနိုင်သလား၊ method တစ်ခုပဲသုံးမလား ဆိုတာပါ။
// 1. ပုံမှန် Controller (Normal Controller)
// ပုံမှန် Controller မှာ action method အများကြီး ရေးနိုင်ပါတယ်။

// ဥပမာ -
// class ProductController extends Controller
// {
//     public function index()
//     {
//         return 'Product List';
//     }

//     public function show($id)
//     {
//         return 'Product Detail: ' . $id;
//     }

//     public function store(Request $request)
//     {
//         return 'Product Created';
//     }

//     public function update(Request $request, $id)
//     {
//         return 'Product Updated';
//     }
// }

// Route မှာ ဘယ် method ကိုခေါ်မယ်ဆိုတာ သတ်မှတ်ပေးရပါတယ်။
// Route::get('/products', [ProductController::class, 'index']);

// Route::get('/products/{id}', [ProductController::class, 'show']);

// Route::post('/products', [ProductController::class, 'store']);

// ဒီမှာ [ProductController::class, 'index'] ဆိုတာ ProductController ထဲက index() method ကို ခေါ်မယ်လို့ ဆိုလိုတာပါ။
// 2. Invokable Controller
// Invokable Controller မှာတော့ __invoke() method တစ်ခုပဲ အသုံးပြုပါတယ်။

// ဥပမာ -
// class HealthCheckController extends ApiController
// {
//     public function __invoke(Request $request): JsonResponse
//     {
//         return $this->successResponse(
//             message: 'e-commerce API is running.',
//             data: [
//                 'service' => 'e-commerce-api',
//                 'version' => 'v1',
//                 'time' => now()->toIso8601String()
//             ]
//         );
//     }
// }

// Route မှာ method name ထည့်စရာမလိုပါဘူး။
// Route::get('/health', HealthCheckController::class)
//     ->name('health');

// ဘာကြောင့်လဲဆိုတော့ Laravel က Controller class ကိုတွေ့တဲ့အခါ သူ့ရဲ့ __invoke() method ကို အလိုအလျောက် ခေါ်ပေးလို့ပါ။
// 3. နှစ်ခုရဲ့ ကွာခြားချက်
// Normal Controller	Invokable Controller
// Method အများကြီး ရှိနိုင်တယ်	__invoke() တစ်ခုကို အဓိကသုံးတယ်
// Route မှာ method name ထည့်ရတယ်	Controller class ပဲပေးရတယ်
// [Controller::class, 'index']	Controller::class
// CRUD operations တွေအတွက် သင့်တော်	Single-purpose action အတွက် သင့်တော်


// 4. ဘယ်အချိန်မှာ သုံးသင့်လဲ?
// Normal Controller သုံးသင့်တဲ့အခါ

// Product CRUD လိုမျိုး action အများကြီးရှိတဲ့အခါ။
// ProductController
// ├── index()
// ├── show()
// ├── store()
// ├── update()
// └── destroy()

// Invokable Controller သုံးသင့်တဲ့အခါ

// သီးခြားတာဝန်တစ်ခုတည်းရှိတဲ့အခါ။
// HealthCheckController
// └── __invoke()

// GenerateReportController
// └── __invoke()

// LogoutController
// └── __invoke()

// 5. မှတ်ထားရမယ့်အချက်
// PHP မှာ __invoke() က Magic Method တစ်ခုဖြစ်ပါတယ်။

// ဥပမာ Laravel နဲ့မဆိုင်ဘဲ ရိုးရိုး PHP မှာလည်း အသုံးပြုနိုင်ပါတယ်။
// class Hello
// {
//     public function __invoke()
//     {
//         return 'Hello World';
//     }
// }

// $hello = new Hello();

// echo $hello();

// Output:
// Hello World

// ဒီမှာ $hello() လို့ Object ကို function တစ်ခုလို ခေါ်လိုက်တာနဲ့ __invoke() ကို အလိုအလျောက် execute လုပ်ပါတယ်။

// အတိုချုပ်: သင့်ရဲ့ HealthCheckController က API health status ကို စစ်ဆေးပေးတဲ့ တာဝန်တစ်ခုပဲရှိတဲ့အတွက် Invokable Controller သုံးထားတာ မှန်ကန်တဲ့ design choice ဖြစ်ပါတယ်။