<?php

namespace Database\Factories;

use App\Enums\ScamReportStatus;
use App\Models\Agency;
use App\Models\ScamReport;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ScamReport>
 */
class ScamReportFactory extends Factory
{
    protected $model = ScamReport::class;

    public function definition(): array
    {
        return [
            'reporter_user_id' => User::factory()->worker(),
            'agency_id' => Agency::factory()->approved(),
            'reason' => fake()->paragraph(),
            'evidence_doc' => 'private/scam-evidence/sample-evidence.pdf',
            'status' => ScamReportStatus::PENDING,
            'admin_action' => null,
            'admin_note' => null,
            'resolved_at' => null,
            'resolved_by' => null,
        ];
    }
}
