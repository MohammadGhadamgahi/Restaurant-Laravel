<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreKarbarRequest;
use App\Http\Requests\UpdateKarbarRequest;
use App\Models\karbars;
use App\Models\Rest;
use Illuminate\Http\Request;

class KarbarsController extends Controller
{
    public function show()
    {
        $karbars = karbars::all();
        return response()->json(
            [
                'message' => 'List all karbars',
                'data' => $karbars
            ]
        );

    }

    public function store(StoreKarbarRequest $request)
    {
        $karbars = karbars::create($request->validated());
        return response()->json(['message' => 'Karbar has been Added']);
    }

    public function update(UpdateKarbarRequest $request, karbars $karbars,$id){
        $karbars = karbars::findOrFail($id);
        $karbars->update($request->validated());
        return response()->json(['message' => 'Karbar has been Updated']);
    }

    public function delete(Request $request,Karbars $karbars,$id)
    {
        $karbars = karbars::findOrFail($id);
        $karbars->delete($request->all());
        return response()->json(['message' => 'Karbar has been Deleted']);
    }
    //
}
