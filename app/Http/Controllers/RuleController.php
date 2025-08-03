<?php

namespace App\Http\Controllers;

use App\Models\Rule;
use App\Models\RuleCondition;
use App\Models\Symptom;
use Illuminate\Http\Request;

class RuleController extends Controller
{
    /**
     * Display a listing of the rules.
     */
    public function index()
    {
        $rules = Rule::with('conditions.symptom')->get();
        return view('admin.rules.index', compact('rules'));
    }

    /**
     * Show the form for creating a new rule.
     */
    public function create()
    {
        $symptoms = Symptom::all();
        $membershipTypes = ['low', 'medium', 'high'];
        return view('admin.rules.create', compact('symptoms', 'membershipTypes'));
    }

    /**
     * Store a newly created rule in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'output_value' => 'required|numeric|min:0|max:100',
            'conditions' => 'required|array|min:1',
            'conditions.*.symptom_id' => 'required|exists:symptoms,id',
            'conditions.*.membership_type' => 'required|in:low,medium,high',
        ]);

        $rule = Rule::create([
            'output_value' => $validated['output_value'],
        ]);

        foreach ($validated['conditions'] as $condition) {
            RuleCondition::create([
                'rule_id' => $rule->id,
                'symptom_id' => $condition['symptom_id'],
                'membership_type' => $condition['membership_type'],
            ]);
        }

        return redirect()->route('rules.index')
            ->with('success', 'Aturan berhasil ditambahkan.');
    }

    /**
     * Show the form for editing the specified rule.
     */
    public function edit(Rule $rule)
    {
        $rule->load('conditions.symptom');
        $symptoms = Symptom::all();
        $membershipTypes = ['low', 'medium', 'high'];
        return view('admin.rules.edit', compact('rule', 'symptoms', 'membershipTypes'));
    }

    /**
     * Update the specified rule in storage.
     */
    public function update(Request $request, Rule $rule)
    {
        $validated = $request->validate([
            'output_value' => 'required|numeric|min:0|max:100',
            'conditions' => 'required|array|min:1',
            'conditions.*.id' => 'nullable|exists:rule_conditions,id',
            'conditions.*.symptom_id' => 'required|exists:symptoms,id',
            'conditions.*.membership_type' => 'required|in:low,medium,high',
        ]);

        $rule->update([
            'output_value' => $validated['output_value'],
        ]);

        // Delete old conditions
        $rule->conditions()->delete();

        // Create new conditions
        foreach ($validated['conditions'] as $condition) {
            RuleCondition::create([
                'rule_id' => $rule->id,
                'symptom_id' => $condition['symptom_id'],
                'membership_type' => $condition['membership_type'],
            ]);
        }

        return redirect()->route('rules.index')
            ->with('success', 'Aturan berhasil diperbarui.');
    }

    /**
     * Remove the specified rule from storage.
     */
    public function destroy(Rule $rule)
    {
        // Delete associated conditions first
        $rule->conditions()->delete();
        $rule->delete();

        return redirect()->route('rules.index')
            ->with('success', 'Aturan berhasil dihapus.');
    }
}
