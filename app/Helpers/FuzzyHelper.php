<?php

namespace App\Helpers;

use App\Models\Membership;
use App\Models\Rule;
use App\Models\Symptom;

class FuzzyHelper
{
    /**
     * Menghitung derajat keanggotaan untuk nilai gejala tertentu
     */
    public static function calculateMembership($value, $symptomId)
    {
        $memberships = Membership::where('symptom_id', $symptomId)->get();
        $degrees = [];

        foreach ($memberships as $m) {
            if ($m->type == 'low') {
                $degrees['low'] = ($value <= $m->min_val) ? 1 : (($value >= $m->max_val) ? 0 :
                        max(0, 1 - ($value - $m->min_val) / ($m->max_val - $m->min_val)));
            } elseif ($m->type == 'medium') {
                if ($value <= $m->min_val || $value >= $m->max_val) {
                    $degrees['medium'] = 0;
                } else {
                    $mid = ($m->min_val + $m->max_val) / 2;
                    if ($value <= $mid) {
                        $degrees['medium'] = ($value - $m->min_val) / ($mid - $m->min_val);
                    } else {
                        $degrees['medium'] = ($m->max_val - $value) / ($m->max_val - $mid);
                    }
                }
            } elseif ($m->type == 'high') {
                $degrees['high'] = ($value >= $m->max_val) ? 1 : (($value <= $m->min_val) ? 0 :
                        max(0, ($value - $m->min_val) / ($m->max_val - $m->min_val)));
            }
        }

        return $degrees;
    }

    /**
     * Menghitung hasil inferensi fuzzy Sugeno
     */
    public static function calculateFuzzyResult($inputValues)
    {
        // Simpan derajat keanggotaan untuk semua gejala
        $membershipDegrees = [];
        foreach ($inputValues as $symptomId => $value) {
            $membershipDegrees[$symptomId] = self::calculateMembership($value, $symptomId);
        }

        // Hitung alpha dan hasil akhir
        $rules = Rule::with('conditions')->get();
        $total = 0;
        $totalAlpha = 0;

        foreach ($rules as $rule) {
            $alpha = 1.0;
            $allConditionsMet = true;

            foreach ($rule->conditions as $condition) {
                // Pastikan gejala ini ada dalam input
                if (!isset($membershipDegrees[$condition->symptom_id][$condition->membership_type])) {
                    $allConditionsMet = false;
                    break;
                }

                $degree = $membershipDegrees[$condition->symptom_id][$condition->membership_type];
                $alpha = min($alpha, $degree); // Operator AND (minimum)
            }

            if ($allConditionsMet && $alpha > 0) {
                $total += $rule->output_value * $alpha;
                $totalAlpha += $alpha;
            }
        }

        $result = ($totalAlpha > 0) ? $total / $totalAlpha : 0;

        return [
            'score' => $result,
            'details' => [
                'membership_degrees' => $membershipDegrees,
                'total' => $total,
                'total_alpha' => $totalAlpha
            ]
        ];
    }

    /**
     * Membuat fungsi keanggotaan default untuk gejala baru
     */
    public static function generateDefaultMemberships($symptom)
    {
        $min = $symptom->min_range;
        $max = $symptom->max_range;
        $range = $max - $min;

        return [
            'low' => [
                'min_val' => $min,
                'max_val' => $min + ($range / 3)
            ],
            'medium' => [
                'min_val' => $min + ($range / 4),
                'max_val' => $min + ($range * 3 / 4)
            ],
            'high' => [
                'min_val' => $min + ($range * 2 / 3),
                'max_val' => $max
            ]
        ];
    }

    /**
     * Menginterpretasi skor kesehatan
     */
    public static function interpretHealthScore($score)
    {
        if ($score < 40) {
            return 'Buruk';
        } elseif ($score < 70) {
            return 'Sedang';
        } else {
            return 'Baik';
        }
    }
}
