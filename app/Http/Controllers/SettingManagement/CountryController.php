<?php

// Source folder: app\Http\Controllers\SettingManagement\
namespace App\Http\Controllers\SettingManagement;

// Allow to use subfolders
use App\Http\Controllers\Controller;

// Use Models
use App\Models\Country; 

// Use Illuminates
use Illuminate\Http\Request;

// Main class
class CountryController extends Controller
{
    // ------------------------------
    // INDEX
    // ------------------------------
    public function index(Request $request, Country $country)
    {   
        // Base query using scope 'notDeleted' from the model
        $query = $country::notDeleted();

        // All Filters
        // Filter for name
        if ($request->filled('name')) {
            $query->where('name', 'like', '%' . $request->name . '%');
        }

        // Filter for is_active
        if ($request->filled('is_active')) {
            $query->where('is_active', (int) $request->is_active);
        }

        // Order
        $sort = $request->get('sort', 'id');
        $direction = $request->get('direction', 'asc');

        if (in_array($sort, ['id', 'name', 'is_active']) && in_array($direction, ['asc', 'desc'])) {
            $query->orderBy($sort, $direction);
        }

        // Pagination for 10 rows
        $countries = $query->paginate(10)->appends($request->all());
        
        // Return data to view
        return view('setting_management.countries.index', compact('countries'));
    }

    // ------------------------------
    // CREATE
    // ------------------------------
    public function create()
    {
        // Displays file create.blade.php
        return view('setting_management.countries.create');
    }

    // Action Insert data from view create.blade.php
    public function store(Request $request, Country $country)
    {   
        // Validate request data with rules on database
        $request->validate([
            'name' => 'required|max:255',
        ]);

        // Use only the columns to insert
        $data = $request->only([
            'name',
        ]);
        
        // Insert data for columns from array
        $country::create($data);
        
        // Do Insert for all columns on database
        // $cuntry::create($request->all());

        // Redirect to view with success message
        return redirect()
               ->route('setting_management.countries.index')
               ->with('success','Registro creado.');
        
    }

    // ------------------------------
    // SHOW
    // ------------------------------
    public function show(Country $country)
    {   
        // Displays file show.blade.php
        return view('setting_management.countries.show', compact('country'));
    }

    // ------------------------------
    // EDIT
    // ------------------------------
    public function edit(Country $country)
    {
        // Displays file edit.blade.php
        return view('setting_management.countries.edit', compact('country'));
    }

    // Action Update data from view edit.blade.php
    public function update(Request $request, Country $country)
    {
        // Validate the request data
        $request->validate([
            'name'      => 'required|string|max:255',
            'is_active' => 'required|boolean',
        ]);

        // Use only the columns to update
        $data = $request->only([
            'name',
            'is_active',
        ]);
        
        // Update data for columns from array
        $country->update($data);
        
        // Do Update for all columns on database
        // $country->update($request->all());

        // Redirect to view with success message
        return redirect()
               ->route('setting_management.countries.index')
               ->with('success', 'Registro actualizado');
    }

    // ------------------------------
    // DELETE
    // ------------------------------
    public function delete(Country $country)
    {
        // Displays file delete.blade.php
        return view('setting_management.countries.delete', compact('country'));
    }
    
    // Action Update column is_deleted (hide from view)
    public function deleteSave(Request $request, Country $country)
    {
        // Validate the request data
        $request->validate([
            'deleted_description' => 'required|string|max:500',
        ]);

        // Update the model with the validated data
        $country->update([
            'is_active' => false,
            'is_deleted' => true,
            'deleted_description' => $request->deleted_description,
        ]);

        return redirect()
               ->route('setting_management.countries.index')
               ->with('success', 'Registro eliminado');
    }

}