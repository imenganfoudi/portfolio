<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Hero;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class HeroController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
       
       
     $hero = Hero::firstOrCreate(
    ['id' => 1],
    [
        'title' => 'Titre par défaut',
        'slogan' => 'Bienvenue sur mon site', // obligatoire
        'btn_link' => '#', // recommandé
        'btn_content' => 'Voir plus', //  recommandé
        'image' => 'default.jpg'
    ]
);

        return view('admin.hero.index', compact('hero'));
    }

    /**
     * Show the form for editing the specified resource.
     */
   public function edit(string $id)
{
    $hero = Hero::findOrFail($id);
    $title = "Admin - Edit Hero"; // ← add this line
    return view('admin.hero.edit', compact('hero', 'title'));
}

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Hero $hero)
    {
        // validation
        $data = $request->validate([
            'title' => 'nullable|string',
            'slogan' => 'nullable|string',
            'btn_link' => 'nullable|string',
            'btn_content' => 'nullable|string',
            'image' => 'nullable|image',
        ]);

        // upload image
        if ($request->hasFile('image')) {

         
            if ($hero->image) {
                Storage::delete($hero->image);
            }

           
           $data['image'] = $request->file('image')->store('hero', 'public');
        }

        // update
        $hero->update($data);

        return redirect()->route('admin.heroes.index')
            ->with('success', 'Hero updated successfully');
    }
}