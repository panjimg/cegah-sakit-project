<?php

namespace Database\Seeders;

use App\Models\Disease;
use App\Models\PreventionStep;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class PreventionStepSeeder extends Seeder
{
    public function run(): void
    {
        $preventionGroups = HealthContentCatalog::preventionGroups();

        DB::transaction(function () use ($preventionGroups) {
            foreach (HealthContentCatalog::diseases() as $record) {
                $steps = $preventionGroups[$record['prevention_group']] ?? null;

                if (! is_array($steps) || count($steps) < 5) {
                    throw new RuntimeException('Minimal lima langkah pencegahan belum tersedia untuk '.$record['name'].'.');
                }

                $disease = Disease::query()->where('slug', $record['slug'])->firstOrFail();
                PreventionStep::query()->where('disease_id', $disease->id)->delete();

                foreach (array_values($steps) as $index => $step) {
                    PreventionStep::query()->create([
                        'disease_id' => $disease->id,
                        'step_order' => $index + 1,
                        'title' => $step[0],
                        'description' => $step[1],
                    ]);
                }
            }
        });
    }
}
