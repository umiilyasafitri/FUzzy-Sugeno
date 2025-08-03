<?php

namespace Database\Seeders;

use App\Models\Membership;
use App\Models\Rule;
use App\Models\RuleCondition;
use App\Models\Symptom;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        // Create admin user
        User::create([
            'name' => 'Administrator',
            'email' => 'admin@example.com',
            'password' => Hash::make('password'),
        ]);

        // Create sample symptoms
        $symptom1 = Symptom::create([
            'name' => 'Persentase Daun Berbercak',
            'min_range' => 0,
            'max_range' => 100,
        ]);

        $symptom2 = Symptom::create([
            'name' => 'Persentase Tanaman Layu',
            'min_range' => 0,
            'max_range' => 100,
        ]);

        $symptom3 = Symptom::create([
            'name' => 'Jumlah Hama per Tanaman',
            'min_range' => 0,
            'max_range' => 50,
        ]);

        // Create memberships for symptom 1
        Membership::create([
            'symptom_id' => $symptom1->id,
            'type' => 'low',
            'min_val' => 0,
            'max_val' => 30,
        ]);

        Membership::create([
            'symptom_id' => $symptom1->id,
            'type' => 'medium',
            'min_val' => 20,
            'max_val' => 70,
        ]);

        Membership::create([
            'symptom_id' => $symptom1->id,
            'type' => 'high',
            'min_val' => 60,
            'max_val' => 100,
        ]);

        // Create memberships for symptom 2
        Membership::create([
            'symptom_id' => $symptom2->id,
            'type' => 'low',
            'min_val' => 0,
            'max_val' => 30,
        ]);

        Membership::create([
            'symptom_id' => $symptom2->id,
            'type' => 'medium',
            'min_val' => 20,
            'max_val' => 70,
        ]);

        Membership::create([
            'symptom_id' => $symptom2->id,
            'type' => 'high',
            'min_val' => 60,
            'max_val' => 100,
        ]);

        // Create memberships for symptom 3
        Membership::create([
            'symptom_id' => $symptom3->id,
            'type' => 'low',
            'min_val' => 0,
            'max_val' => 10,
        ]);

        Membership::create([
            'symptom_id' => $symptom3->id,
            'type' => 'medium',
            'min_val' => 5,
            'max_val' => 25,
        ]);

        Membership::create([
            'symptom_id' => $symptom3->id,
            'type' => 'high',
            'min_val' => 20,
            'max_val' => 50,
        ]);

        // Create sample rules
        $rules = [
            // Rule 1: IF Daun Berbercak is LOW AND Tanaman Layu is LOW AND Jumlah Hama is LOW THEN 90 (Sehat)
            [
                'output_value' => 90,
                'conditions' => [
                    ['symptom_id' => $symptom1->id, 'membership_type' => 'low'],
                    ['symptom_id' => $symptom2->id, 'membership_type' => 'low'],
                    ['symptom_id' => $symptom3->id, 'membership_type' => 'low'],
                ],
            ],

            // Rule 2: IF Daun Berbercak is LOW AND Tanaman Layu is MEDIUM THEN 70 (Cukup Sehat)
            [
                'output_value' => 70,
                'conditions' => [
                    ['symptom_id' => $symptom1->id, 'membership_type' => 'low'],
                    ['symptom_id' => $symptom2->id, 'membership_type' => 'medium'],
                ],
            ],

            // Rule 3: IF Daun Berbercak is MEDIUM AND Tanaman Layu is LOW THEN 80 (Cukup Sehat)
            [
                'output_value' => 80,
                'conditions' => [
                    ['symptom_id' => $symptom1->id, 'membership_type' => 'medium'],
                    ['symptom_id' => $symptom2->id, 'membership_type' => 'low'],
                ],
            ],

            // Rule 4: IF Daun Berbercak is MEDIUM AND Tanaman Layu is MEDIUM THEN 60 (Sedang)
            [
                'output_value' => 60,
                'conditions' => [
                    ['symptom_id' => $symptom1->id, 'membership_type' => 'medium'],
                    ['symptom_id' => $symptom2->id, 'membership_type' => 'medium'],
                ],
            ],

            // Rule 5: IF Daun Berbercak is HIGH OR Tanaman Layu is HIGH OR Jumlah Hama is HIGH THEN 30 (Buruk)
            [
                'output_value' => 30,
                'conditions' => [
                    ['symptom_id' => $symptom1->id, 'membership_type' => 'high'],
                ],
            ],
            [
                'output_value' => 30,
                'conditions' => [
                    ['symptom_id' => $symptom2->id, 'membership_type' => 'high'],
                ],
            ],
            [
                'output_value' => 30,
                'conditions' => [
                    ['symptom_id' => $symptom3->id, 'membership_type' => 'high'],
                ],
            ],

            // Rule 6: IF Jumlah Hama is MEDIUM THEN 50 (Sedang)
            [
                'output_value' => 50,
                'conditions' => [
                    ['symptom_id' => $symptom3->id, 'membership_type' => 'medium'],
                ],
            ],
        ];

        // Create rules
        foreach ($rules as $ruleData) {
            $rule = Rule::create(['output_value' => $ruleData['output_value']]);

            foreach ($ruleData['conditions'] as $condition) {
                RuleCondition::create([
                    'rule_id' => $rule->id,
                    'symptom_id' => $condition['symptom_id'],
                    'membership_type' => $condition['membership_type'],
                ]);
            }
        }
    }
}
