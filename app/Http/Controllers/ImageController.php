<?php

namespace App\Http\Controllers;

use App\Exceptions\ImageNotStoredException;
use App\Models\Image;
use App\Http\Requests\StoreImageRequest;
use App\Http\Requests\UpdateImageRequest;
use Illuminate\Http\Request;

class ImageController extends Controller
{
    public function createImage(Request $request): Image
    {
        $request->validate([
            'image' => 'image|mimes:jpeg,jpg,png'
        ]);

        if($request->hasFile('image'))
        {
            $filename = 'journey_' . time() . '.' . $request->file('image')->getClientOriginalExtension();

            $path = $request->file('image')->storeAs('images', $filename, 'public');

            if($path)
            {

                $image_props = [
                    "filename" => $path,
                    "step_id" => $request->step_id !== "" || $request->step_id !== null ? $request->step_id : null
                ];

                $image = new Image($image_props);

                $image->save();
                $image->refresh();

                return $image;
            }
        }
        throw new ImageNotStoredException("Image could not be saved");
    }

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
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreImageRequest $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Image $image)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Image $image)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateImageRequest $request, Image $image)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Image $image)
    {
        //
    }
}
