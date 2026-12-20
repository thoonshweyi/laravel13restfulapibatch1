<?php

namespace Tests\Feature\Api\V1;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class ResponseExampleTest extends TestCase
{
    use RefreshDatabase;

    //  Non-numeric ID rejection (route-level validation)
    public function test_the_route_rejects_a_non_numeric_id():void
    {
        $this->getJSon("/api/v1/examples/abc")
            ->assertNotFound(); // is HTTP status 404 Not Found.
    }

    // Default include value (is basic?)
    public function test_it_users_the_default_include_value():void
    {
        $this->getJson('/api/v1/examples/10')
        ->assertOk()
        ->assertJsonPath("data.include",'basic');
    }

    // 404 response format
    public function test_it_returns_a_consistent_not_found_response():void
    {
        $this->getJson('/api/v1/examples/999')
        ->assertNotFound()
        ->assertJson([
            "success"=> false,
            "message"=> "Example resource was not found.",
            "data"=> null,
            "errors"=> [
                "id"=> "No example exists with ID 999"
            ]
        ]);
    }


    // Success Response, is return X-Reques-ID header (request tracking)
    public function test_it_returns_a_successful_example_response():void{
        $response = $this->withHeaders([
            'Accept' => 'application/json', // for JSON response
            'X-Request-ID' => 'test-request-1001',  // request tracking
        ])->getJson('/api/v1/examples/50?include=summary');

        $response->assertOk()   // is HTTP status code 200
        ->assertJson([
            "success"=> true,
            "message"=> "Example resource retrieved successfully.",
            "data"=> [
                "id"=> 50,
                "include"=> "summary",
                "request_id"=> "test-request-1001"
            ]
        ])
        ->assertJsonMissingPath('error'); // make sure of it. it's say here is no error fields
    }   

    // Create (201)
    public function test_it_creates_an_example_with_status_201():void{
        $this->postJson('/api/v1/examples')
        ->assertCreated() // is return HTTP status 201
        ->assertJsonPath('success',true)
        ->assertJsonPath('data.id',101);
    }

}
// php artisan make:test Api/V1/ResponseExampleTest

// php arisan test

// php artisan test --filter=ResponseExampleTest

// C
// R    1000
// U
// D 

// ---------------------------------------------------------------------------------
// RefreshDatabase ဆိုတာ Laravel Testing မှာ Test တစ်ခုစီကို Database အသစ် (သန့်ရှင်းတဲ့ Database State) နဲ့ စမ်းသပ်နိုင်အောင် ပြင်ဆင်ပေးတဲ့ Trait ဖြစ်ပါတယ်။
// 1. RefreshDatabase က ဘာလုပ်ပေးတာလဲ?
// ဥပမာ သင့် Application မှာ Database Table တွေရှိတယ်ဆိုပါစို့။
// - users
// - products
// - categories
// - orders
// Testing မလုပ်ခင် Database ထဲမှာ Data တွေ ရှိနေနိုင်ပါတယ်။

// ဥပမာ -
// Table	Records
// users	10
// products	20
// categories	5
// RefreshDatabase သုံးထားရင် Laravel က Testing အတွက် Database ကို ပြင်ဆင်ပေးပါတယ်။

// ပုံမှန်အားဖြင့် Migration တွေကို အသုံးပြုပြီး Table Structure တွေကို ပြန်တည်ဆောက်ပေးပါတယ်။

// အဓိကရည်ရွယ်ချက်က Test တွေ တစ်ခုနဲ့တစ်ခု Data အနှောင့်အယှက် မဖြစ်စေဖို့ပါ။
// 2. ဘယ်လိုအလုပ်လုပ်သလဲ?
// ဥပမာ Test နှစ်ခု ရှိတယ်ဆိုပါစို့။
// class UserTest extends TestCase
// {
//     use RefreshDatabase;

//     public function test_create_user(): void
//     {
//         User::create([
//             'name' => 'John',
//             'email' => 'john@example.com',
//             'password' => bcrypt('password'),
//         ]);

//         $this->assertDatabaseHas('users', [
//             'email' => 'john@example.com',
//         ]);
//     }

//     public function test_user_table_is_empty(): void
//     {
//         $this->assertDatabaseCount('users', 0);
//     }
// }


// အလုပ်လုပ်ပုံက -
// Test 1 စတင်မယ်
// RefreshDatabase
// Database ကို သန့်ရှင်းအောင် ပြင်ဆင်မယ်

// John ဆိုတဲ့ User ကို Create လုပ်မယ်

// Test 1 ပြီးဆုံးမယ်
// Database Transaction ကို Rollback လုပ်ပြီး Test Data တွေကို ပြန်ဖယ်ရှားမယ်။

// Test 2 စတင်မယ်
// Clean Database
// Users Table မှာ Test 1 က User မရှိတော့ဘူး။

// assertDatabaseCount('users', 0) စစ်ဆေးမယ်။


// မှတ်ချက် - Laravel က အခြေအနေပေါ်မူတည်ပြီး Migration ကို တစ်ခါသာလုပ်ပြီး Test တစ်ခုစီအတွက် Database Transaction ကို အသုံးပြုနိုင်ပါတယ်။
// 3. RefreshDatabase နဲ့ migrate:fresh တူလား?
// ဆက်စပ်မှုရှိပေမဲ့ အတိအကျတော့ မတူပါဘူး။
// Command / Trait	လုပ်ဆောင်ချက်
// migrate	Migration အသစ်တွေကို Run လုပ်တယ်
// migrate:fresh	Table အားလုံးကို Drop လုပ်ပြီး Migration ပြန်လုပ်တယ်
// RefreshDatabase	Testing အတွက် Database ကို ပြင်ဆင်ပြီး Test Data တွေကို သီးခြားဖြစ်အောင် ထိန်းပေးတယ်
// 4. သင့်ရဲ့ ResponseExampleTest မှာ လိုအပ်လား?
// သင့် Code ကို ကြည့်ပါ။
// class ResponseExampleTest extends TestCase
// {
//     use RefreshDatabase;

//     public function test_the_route_rejects_a_non_numeric_id(): void
//     {
//         $this->getJson("/api/v1/examples/abc")
//             ->assertNotFound();
//     }
// }


// ဒီ Test က URL မှာပါတဲ့ abc ကို လက်မခံဘဲ HTTP 404 ပြန်ပေးသလားဆိုတာ စစ်ဆေးတာပါ။

// Database နဲ့ လုံးဝမပတ်သက်ဘူးဆိုရင် RefreshDatabase မလိုအပ်ပါဘူး။

// ဒီလို ရေးလို့ရပါတယ်။
// class ResponseExampleTest extends TestCase
// {
//     public function test_the_route_rejects_a_non_numeric_id(): void
//     {
//         $this->getJson("/api/v1/examples/abc")
//             ->assertNotFound();
//     }
// }


// အရေးကြီးတဲ့အချက်

// RefreshDatabase ကို သုံးတဲ့အခါ Testing အတွက် သီးသန့် Database သုံးပါ။ တကယ့် Production Database မှာ မသုံးပါနဲ့။ Database Table တွေကို ပြန်တည်ဆောက်နိုင်လို့ပါ။

// အလွယ်မှတ်ရရင် -

// RefreshDatabase = Test မလုပ်ခင် Database ကို သန့်ရှင်းတဲ့အခြေအနေဖြစ်အောင် ပြင်ဆင်ပေးပြီး Test Data တွေကို တစ်ခုနဲ့တစ်ခု မရောထွေးအောင် ကူညီပေးတဲ့ Laravel Trait ဖြစ်ပါတယ်