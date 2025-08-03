<?php

namespace App\Http\Controllers;

use App\Helpers\FuzzyHelper;
use App\Models\Membership;
use App\Models\Symptom;
use Illuminate\Http\Request;

class SymptomController extends Controller
{
    /**
     * Display a listing of the symptoms.
     */
    public function index()
    {
        $symptoms = Symptom::all();
        return view('admin.symptoms.index', compact('symptoms'));
    }

    /**
     * Show the form for creating a new symptom.
     */
    public function create()
    {
        return view('admin.symptoms.create');
    }

    /**
     * Store a newly created symptom in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'min_range' => 'required|numeric',
            'max_range' => 'required|numeric|gt:min_range',
        ]);

        $symptom = Symptom::create($validated);

        // Generate default membership functions
        $memberships = FuzzyHelper::generateDefaultMemberships($symptom);

        // Save membership functions
        foreach ($memberships as $type => $values) {
            Membership::create([
                'symptom_id' => $symptom->id,
                'type' => $type,
                'min_val' => $values['min_val'],
                'max_val' => $values['max_val'],
            ]);
        }

        return redirect()->route('symptoms.index')
            ->with('success', 'Gejala berhasil ditambahkan dengan fungsi keanggotaan default.');
    }

    /**
     * Show the form for editing the specified symptom.
     */
    public function edit(Symptom $symptom)
    {
        $symptom->load('memberships');
        return view('admin.symptoms.edit', compact('symptom'));
    }

    /**
     * Update the specified symptom in storage.
     */
    public function update(Request $request, Symptom $symptom)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'min_range' => 'required|numeric',
            'max_range' => 'required|numeric|gt:min_range',
            'memberships.*.type' => 'required|in:low,medium,high',
            'memberships.*.min_val' => 'required|numeric',
            'memberships.*.max_val' => 'required|numeric|gt:memberships.*.min_val',
        ]);

        $symptom->update([
            'name' => $validated['name'],
            'min_range' => $validated['min_range'],
            'max_range' => $validated['max_range'],
        ]);

        // Update membership functions
        if (isset($request->memberships)) {
            foreach ($request->memberships as $id => $data) {
                Membership::where('id', $id)->update([
                    'min_val' => $data['min_val'],
                    'max_val' => $data['max_val'],
                ]);
            }
        }

        return redirect()->route('symptoms.index')
            ->with('success', 'Gejala berhasil diperbarui.');
    }

    /**
     * Remove the specified symptom from storage.
     */
    public function destroy(Symptom $symptom)
    {
        // Delete associated memberships first
        $symptom->memberships()->delete();
        $symptom->delete();

        return redirect()->route('symptoms.index')
            ->with('success', 'Gejala berhasil dihapus.');
    }
}
