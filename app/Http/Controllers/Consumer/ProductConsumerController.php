<?php

namespace App\Http\Controllers\Consumer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

use function GuzzleHttp\json_decode;

class ProductConsumerController extends Controller
{
    // public $apiUrl = env('API_URL_PRODUCT','http://localhost:8000/api/products');

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $response = Http::get(env('API_URL_PRODUCT'));
        $products = json_decode($response->body());
        // dd($products);exit;
        $i = 0;

        return view('products-consumer.index', compact('products', 'i'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('products-consumer.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        Http::post(env('API_URL_PRODUCT'), $request->all());

        return redirect()->route('products-consumer.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $product = json_decode(Http::get(env('API_URL_PRODUCT').'/'.$id));
        // dd($product);exit;

        return view('products-consumer.show', compact('product'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $product = Http::get(env('API_URL_PRODUCT').'/'.$id);
        //dd($product);exit;

        return view('products-consumer.edit', compact('product'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        Http::put(env('API_URL_PRODUCT').'/'.$id, $request->all());

        return redirect()->route('products-consumer.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        Http::delete(env('API_URL_PRODUCT').'/'.$id);

        return redirect()->route('products-consumer.index');
    }
}
