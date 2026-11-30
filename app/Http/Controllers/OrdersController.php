<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreOrderRequest;
use App\Http\Requests\UpdateKarbarRequest;
use App\Http\Requests\UpdateOrderRequest;
use App\Models\karbars;
use App\Models\orders;
use App\Models\Rest;
use Illuminate\Http\Request;

class OrdersController extends Controller
{
    public function show()
    {
        $orders = Orders::all();
        return response()->json(['message'=>'List all karbars','data'=>$orders]);
    }

    public function store(StoreOrderRequest $request)
    {
        $orders = orders::create($request->validated());
        return response()->json(['message'=>'Order has been created']);
    }

    public function update(UpdateOrderRequest $request,orders $orders,$id)
    {
        $orders = orders::findOrFail($id);
        $orders->update($request->validated());
        return response()->json(['message'=>'Order has been updated']);

    }

    public function delete(Request $request,orders $orders,$id)
    {
        $orders = orders::findOrFail($id);
        $orders->delete($request->all());
        return response()->json(['message'=>'Order has been deleted']);
    }
    //
}
