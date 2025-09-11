<?php

namespace App\Http\Controllers\AuthManagement;

use App\Http\Controllers\Controller;
use App\Models\Profile; 
use Illuminate\Http\Request;

class ProfileController extends Controller
{
    // ------------------------------
    // INDEX
    // ------------------------------
    public function index(Request $request, Profile $profile)
    {   
        $query = $profile::notDeleted();

        if ($request->filled('name')) {
            $query->where('name', 'like', '%' . $request->name . '%');
        }

        if ($request->filled('is_active')) {
            $query->where('is_active', (int) $request->is_active);
        }

        $sort = $request->get('sort', 'id');
        $direction = $request->get('direction', 'asc');

        if (in_array($sort, ['id', 'name', 'is_active']) && in_array($direction, ['asc', 'desc'])) {
            $query->orderBy($sort, $direction);
        }

        $profiles = $query->paginate(10)->appends($request->all());
        
        return view('auth_management.profiles.index', compact('profiles'));
    }

    // ------------------------------
    // CREATE
    // ------------------------------
    public function create()
    {
        return view('auth_management.profiles.create');
    }

    public function store(Request $request, Profile $profile)
    {   
        $request->validate([
            'name' => 'required|max:255',
        ]);

        $data = $request->only(['name']);
        
        $profile::create($data);

        return redirect()
               ->route('auth_management.profiles.index')
               ->with('success','Registro creado.');
    }

    // ------------------------------
    // SHOW
    // ------------------------------
    public function show(Profile $profile)
    {   
        return view('auth_management.profiles.show', compact('profile'));
    }

    // ------------------------------
    // EDIT
    // ------------------------------
    public function edit(Profile $profile)
    {
        return view('auth_management.profiles.edit', compact('profile'));
    }

    public function update(Request $request, Profile $profile)
    {
        $request->validate([
            'name'      => 'required|string|max:255',
            'is_active' => 'required|boolean',
        ]);

        $data = $request->only(['name', 'is_active']);
        
        $profile->update($data);

        return redirect()
               ->route('auth_management.profiles.index')
               ->with('success', 'Registro actualizado');
    }

    // ------------------------------
    // DELETE
    // ------------------------------
    public function delete(Profile $profile)
    {
        return view('auth_management.profiles.delete', compact('profile'));
    }
    
    public function deleteSave(Request $request, Profile $profile)
    {
        $request->validate([
            'deleted_description' => 'required|string|max:500',
        ]);

        $profile->update([
            'is_active' => false,
            'is_deleted' => true,
            'deleted_description' => $request->deleted_description,
        ]);

        return redirect()
               ->route('auth_management.profiles.index')
               ->with('success', 'Registro eliminado');
    }
}
