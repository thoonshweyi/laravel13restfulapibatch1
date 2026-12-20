<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;

class ResponseExampleController extends ApiController
{
    public function show(Request $request,int $id):JsonResponse
    {
        if($id > 100){
            return $this->errorResponse(
                message: "Example resource was not found.",
                status: Response::HTTP_NOT_FOUND,
                errors: [
                    'id' => "No example exists with ID {$id}"
                ]

            );
        }
        return $this->successResponse(
            data: [
                'id' => $id,
                'include' => $request->query('include','basic'),
                'request_id' => $request->header('X-Request-ID','unknown')
            ],
            message: "Example resource retrieved successfully."
        );
    } 

    public function store():JsonResponse
    {
        return $this->successResponse(
            data: [
                'id' => 101,
                'status'=> 'draft',
            ],
            message: 'Example resource created successfully.',
            status: Response::HTTP_CREATED
        );
    }



}

// php artisan make:controller Api/V1/ResponseExampleController


//  $request->query('include','basic')
//  $request->query(key, default value)

// GET /api/v1/examples/100?include=posts&page=2
//     -----URL Path ------?--------query string--------

// Why 'include'?
    // to control Response size
    // GET /api/v1/users/5?include=basic    -> id,name
    // GET /api/v1/users/5?include=profile  -> id,name,email,phone
    // GET /api/v1/users/5?include=full     -> all

    // $allowed = ['name','email','phone','role']
    // $include = $request->query('include','basic');
    // $fields = match($include){
    //     'profile' => ['id','name','email','phone'],
    //     'full' => ['*'],
    //     default => ['id','name']
    // }
    // $user = User::select($fields)->findOrFail(5);

