<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreRestRequest;
use App\Http\Requests\UpdateRestRequest;
use App\Models\Rest;
use Illuminate\Http\Request;

class RestController extends Controller
{
    public function show()
    {
        $Rests = Rest::all();
        return response()->json([
            'message' => 'food list',
            'Rests' => $Rests
        ]);
    }

    public function store(StoreRestRequest $request)
    {
        $rest = rest::create($request->validated());
        return response()->json(['message' => 'food has been added']);
    }

    public function update(UpdateRestRequest $request, rest $rest,$id)
    {
        $rest = rest::findOrFail($id);
        $rest->update($request->validated());
        return response()->json(['message' => 'food has been updated', 'Rest' => $rest]);
    }

    public function destroy(Request $request, rest $rest,$id)
    {
        $rest = rest::findOrFail($id);
        $rest->delete($request->all());
        return response()->json(['message' => 'food has been destroyed :)', 'Rest' => $rest]);
    }
    //
}
