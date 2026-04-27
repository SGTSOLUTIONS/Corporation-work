<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Imports\PropertiesImport;
use App\Models\Citizen;
use App\Models\PropertiesMaster;
use Illuminate\Support\Facades\Validator;
use Maatwebsite\Excel\Facades\Excel;

class PropertiesController extends Controller
{
       public function index(Request $request)
    {
        $query = PropertiesMaster::query();

        // Advanced Filters
        if ($request->filled('assessment')) {
            $query->where('assessment', 'like', '%' . $request->assessment . '%');
        }

        if ($request->filled('zone')) {
            $query->where('zone', $request->zone);
        }

        if ($request->filled('ward_no')) {
            $query->where('ward_no', 'like', '%' . $request->ward_no . '%');
        }

        if ($request->filled('owner_name')) {
            $query->where('owner_name', 'like', '%' . $request->owner_name . '%');
        }

        if ($request->filled('corporation')) {
            $query->where('corporation', $request->corporation);
        }

        if ($request->filled('road_name')) {
            $query->where('road_name', 'like', '%' . $request->road_name . '%');
        }

        if ($request->filled('phone_number')) {
            $query->where('phone_number', 'like', '%' . $request->phone_number . '%');
        }

        if ($request->filled('new_door_no')) {
            $query->where('new_door_no', 'like', '%' . $request->new_door_no . '%');
        }

        // Numeric Range Filters
        if ($request->filled('plot_area_min')) {
            $query->where('plot_area', '>=', $request->plot_area_min);
        }

        if ($request->filled('plot_area_max')) {
            $query->where('plot_area', '<=', $request->plot_area_max);
        }

        if ($request->filled('half_year_tax_min')) {
            $query->where('half_year_tax', '>=', $request->half_year_tax_min);
        }

        if ($request->filled('half_year_tax_max')) {
            $query->where('half_year_tax', '<=', $request->half_year_tax_max);
        }

        if ($request->filled('balance_min')) {
            $query->where('balance', '>=', $request->balance_min);
        }

        if ($request->filled('balance_max')) {
            $query->where('balance', '<=', $request->balance_max);
        }

        // Sorting
        $sortBy = $request->get('sort_by', 'id');
        $sortOrder = $request->get('sort_order', 'desc');
        $query->orderBy($sortBy, $sortOrder);

        // Get filter options for dropdowns
        $zones = PropertiesMaster::distinct()->pluck('zone')->filter()->values();
        $corporations = PropertiesMaster::distinct()->pluck('corporation')->filter()->values();
        $wards = PropertiesMaster::distinct()->pluck('ward_no')->filter()->values();

        // Paginate results
        $perPage = $request->get('per_page', 15);
        $properties = $query->paginate($perPage)->withQueryString();

        // Get statistics
        $statistics = [
            'total' => PropertiesMaster::count(),
            'total_plot_area' => PropertiesMaster::sum('plot_area'),
            'total_tax' => PropertiesMaster::sum('half_year_tax'),
            'total_balance' => PropertiesMaster::sum('balance'),
        ];

        if ($request->ajax()) {
            return response()->json([
                'properties' => $properties,
                'statistics' => $statistics,
                'zones' => $zones,
                'corporations' => $corporations,
                'wards' => $wards,
            ]);
        }

        return view('admin.properties.index', compact('properties', 'zones', 'corporations', 'wards', 'statistics', 'request'));
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'assessment' => 'required|string|unique:properties_master,assessment',
            'zone' => 'required|string',
            'ward_no' => 'required|string',
            'owner_name' => 'required|string',
            'road_name' => 'required|string',
            'new_door_no' => 'required|string',
            'corporation' => 'required|string',
            'phone_number' => 'nullable|digits_between:10,15',
            'plot_area' => 'nullable|numeric|min:0',
            'half_year_tax' => 'nullable|numeric|min:0',
            'balance' => 'nullable|numeric',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $property = PropertiesMaster::create($request->all());

            return response()->json([
                'success' => true,
                'message' => 'Property created successfully',
                'data' => $property
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ], 500);
        }
    }

    public function show($id)
    {
        try {
            $property = PropertiesMaster::findOrFail($id);
            return response()->json([
                'success' => true,
                'data' => $property
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Property not found'
            ], 404);
        }
    }

    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'assessment' => 'required|string|unique:properties_master,assessment,' . $id,
            'zone' => 'required|string',
            'ward_no' => 'required|string',
            'owner_name' => 'required|string',
            'road_name' => 'required|string',
            'new_door_no' => 'required|string',
            'corporation' => 'required|string',
            'phone_number' => 'nullable|digits_between:10,15',
            'plot_area' => 'nullable|numeric|min:0',
            'half_year_tax' => 'nullable|numeric|min:0',
            'balance' => 'nullable|numeric',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $property = PropertiesMaster::findOrFail($id);
            $property->update($request->all());

            return response()->json([
                'success' => true,
                'message' => 'Property updated successfully',
                'data' => $property
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ], 500);
        }
    }

    public function destroy($id)
    {
        try {
            $property = PropertiesMaster::findOrFail($id);
            $property->delete();

            return response()->json([
                'success' => true,
                'message' => 'Property deleted successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ], 500);
        }
    }

    public function bulkDelete(Request $request)
    {
        try {
            $ids = $request->ids;
            PropertiesMaster::whereIn('id', $ids)->delete();

            return response()->json([
                'success' => true,
                'message' => count($ids) . ' properties deleted successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ], 500);
        }
    }
    public function importPropertiesPost(Request $request)
    {
        $request->validate([
            'import_file' => 'required|file|mimes:csv,xlsx,xls|max:5120'
        ]);

        try {
            $import = new PropertiesImport();
            Excel::import($import, $request->file('import_file'));

            $statistics = $import->getStatistics();

            return response()->json([
                'success' => true,
                'message' => "Imported: {$statistics['imported']}, Updated: {$statistics['updated']}, Skipped: {$statistics['skipped']}",
                'data' => $statistics
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Import failed: ' . $e->getMessage()
            ], 500);
        }
    }
    public function getproperties()
    {

        $properties = PropertiesMaster::get();

        return response()->json([
            'success' => true,
            'properties' => $properties
        ]);
    }
    public function searchProperty(Request $request)
{
    $query = $request->input('query');



    $properties = PropertiesMaster::where('assessment', 'like', '%' . $query . '%')
        ->limit(10)
        ->get(['assessment', 'owner_name']);

    return response()->json([
        'success' => true,
        'properties' => $properties
    ]);
}
}
