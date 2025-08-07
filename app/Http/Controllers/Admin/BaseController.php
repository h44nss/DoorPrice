<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class BaseController extends Controller
{
    /**
     * Model class name
     */
    protected $model;

    /**
     * Resource name for routes and messages
     */
    protected $resource;

    /**
     * Validation rules for store/update
     */
    protected $validationRules = [];

    /**
     * Validation messages
     */
    protected $validationMessages = [];

    /**
     * Fields to be stored when creating/updating
     */
    protected $fillableFields = [];

    /**
     * Relations to be loaded with the model
     */
    protected $withRelations = [];

    /**
     * Display a listing of the resource.
     */
    public function index(...$params)
    {
        // This method can be overridden in child controllers
        // to handle additional parameters
        $models = $this->model::with($this->withRelations)
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return view("admin.{$this->resourcePlural()}.index", [
            Str::plural($this->resource) => $models
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(...$params)
    {
        // This method can be overridden in child controllers
        // to handle additional parameters
        return view("admin.{$this->resourcePlural()}.create");
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, ...$params)
    {
        // This method can be overridden in child controllers
        // to handle additional parameters
        $validated = $request->validate($this->validationRules, $this->validationMessages);

        // Handle file uploads if needed
        $validated = $this->handleFileUploads($request, $validated);

        $model = $this->model::create($validated);

        return redirect()->route("admin.{$this->resourcePlural()}.index")
            ->with('success', ucfirst($this->resource) . ' berhasil disimpan.');
    }

    /**
     * Display the specified resource.
     */
    public function show($id, ...$params)
    {
        // This method can be overridden in child controllers
        // to handle additional parameters
        $model = $this->model::with($this->withRelations)->findOrFail($id);

        return view("admin.{$this->resourcePlural()}.show", [
            $this->resource => $model
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id, ...$params)
    {
        // This method can be overridden in child controllers
        // to handle additional parameters
        $model = $this->model::findOrFail($id);

        return view("admin.{$this->resourcePlural()}.edit", [
            $this->resource => $model
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id, ...$params)
    {
        // This method can be overridden in child controllers
        // to handle additional parameters
        $model = $this->model::findOrFail($id);

        $validated = $request->validate($this->validationRules, $this->validationMessages);

        // Handle file uploads if needed
        $validated = $this->handleFileUploads($request, $validated);

        $model->update($validated);

        return redirect()->route("admin.{$this->resourcePlural()}.index")
            ->with('success', ucfirst($this->resource) . ' berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id, ...$params)
    {
        // This method can be overridden in child controllers
        // to handle additional parameters
        $model = $this->model::findOrFail($id);
        $model->delete();

        return redirect()->route("admin.{$this->resourcePlural()}.index")
            ->with('success', ucfirst($this->resource) . ' berhasil dihapus!');
    }

    /**
     * Handle file uploads
     */
    protected function handleFileUploads(Request $request, array $validated)
    {
        // This method can be overridden in child controllers
        // to handle specific file upload logic
        return $validated;
    }

    /**
     * Get plural form of resource name
     */
    protected function resourcePlural()
    {
        return Str::plural($this->resource);
    }
}