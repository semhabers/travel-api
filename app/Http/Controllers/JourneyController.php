<?php

namespace App\Http\Controllers;

use App\Exceptions\ImageNotStoredException;
use App\Models\Journey;
use App\Http\Requests\StoreJourneyRequest;
use App\Http\Requests\UpdateJourneyRequest;
use App\Models\Step;
use Eloquent;
use http\Env\Response;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

/**
 * JourneyController
 *
 * @mixin Eloquent
 */

class JourneyController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request): JsonResponse
    {
        $request->validate([
            'name' => 'required|string',
            'description' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,jpg,png'
        ]);

        $request_data = [
            'name' => $request->name,
            'description' => $request-> description
        ];

        $journey = new Journey($request_data);

        if($request->image) {
            try
            {
                $image_controller = new ImageController();

                $image = $image_controller->createImage($request);

                if ($image) {
                    $journey->Image()->associate($image);
                } else {
                    return response()->json([], 400);
                }
            } catch (ImageNotStoredException $exception) {
                return response()->json(["message" => "Journey could not be created"], 400);
            }
        }

        $saved = $journey->save();

        if($saved) return response()->json(["journey" => $journey], 200);

        return response()->json([], 400);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreJourneyRequest $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Journey $journey)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Journey $journey)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateJourneyRequest $request, Journey $journey)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Journey $journey)
    {
        //
    }
}
