<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Reefer;
use Illuminate\Http\Request;

class ApiController extends Controller
{
    public function getProducts(Request $request)
    {
        $query = $request->get('query');
        $products = Product::where('name', 'LIKE', '%' . $query . '%')->get(['name', 'price', 'reefer_fee', 'id as productID']);
        return response()->json($products);
    }
    public function getReefs(Request $request)
    {
        $query = $request->get('query');
        $products = Reefer::where('name', 'LIKE', '%' . $query . '%')->get(['name','id as referID']);
        return response()->json($products);
    }
}
