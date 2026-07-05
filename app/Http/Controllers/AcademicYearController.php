<?php

namespace App\Http\Controllers;

use App\Models\AcademicYear;
use Illuminate\Http\Request;

class AcademicYearController extends Controller
{
    public function index()
    {
        return AcademicYear::all();
    }

    public function show($id)
    {
        return AcademicYear::findOrFail($id);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string',
            'start_year' => 'required|integer',
            'end_year' => 'required|integer',
        ]);

        return AcademicYear::create($data);
    }

    public function update(Request $request, $id)
    {
        $year = AcademicYear::findOrFail($id);

        $data = $request->validate([
            'name' => 'sometimes|string',
            'start_year' => 'sometimes|integer',
            'end_year' => 'sometimes|integer',
        ]);

        $year->update($data);

        return $year;
    }

    public function destroy($id)
    {
        $year = AcademicYear::findOrFail($id);
        $year->delete();

        return response()->json(['message' => 'Academic year deleted']);
    }
}