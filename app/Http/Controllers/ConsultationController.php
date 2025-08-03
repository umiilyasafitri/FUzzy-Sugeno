<?php

namespace App\Http\Controllers;

use App\Helpers\FuzzyHelper;
use App\Models\Symptom;
use Illuminate\Http\Request;

class ConsultationController extends Controller
{
    /**
     * Show the consultation form.
     */
    public function index()
    {
        $symptoms = Symptom::all();
        return view('consultation', compact('symptoms'));
    }

    /**
     * Process the diagnosis.
     */
    public function diagnose(Request $request)
    {
        $symptoms = Symptom::all();
        $validationRules = [];

        foreach ($symptoms as $symptom) {
            $validationRules["symptoms.{$symptom->id}"] = "required|numeric|min:{$symptom->min_range}|max:{$symptom->max_range}";
        }

        $validated = $request->validate($validationRules);

        $result = FuzzyHelper::calculateFuzzyResult($validated['symptoms']);
        $score = round($result['score'], 2);
        $status = FuzzyHelper::interpretHealthScore($score);

        return view('result', [
            'score' => $score,
            'status' => $status,
            'details' => $result['details'],
            'inputs' => $validated['symptoms'],
            'symptoms' => $symptoms,
        ]);
    }
}
