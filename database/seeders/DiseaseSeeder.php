<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Disease;
use Illuminate\Database\Seeder;
use RuntimeException;

class DiseaseSeeder extends Seeder
{
    public function run(): void
    {
        $sources = HealthContentCatalog::sources();

        foreach (HealthContentCatalog::diseases() as $record) {
            $category = Category::query()->where('slug', $record['category'])->firstOrFail();
            $source = $sources[$record['source']] ?? null;

            if (! $source) {
                throw new RuntimeException('Sumber referensi belum dikonfigurasi untuk '.$record['name'].'.');
            }

            Disease::query()->updateOrCreate(
                ['slug' => $record['slug']],
                [
                    'category_id' => $category->id,
                    'name' => $record['name'],
                    'summary' => $record['summary'],
                    'causes' => $record['causes'],
                    'transmission' => $record['transmission'],
                    'symptoms' => $record['symptoms'],
                    'risk_groups' => $record['risk_groups'],
                    'when_to_see_doctor' => $record['when_to_see_doctor'],
                    'urgency_level' => $record['urgency_level'],
                    'status' => 'published',
                    'references' => [
                        ['title' => 'WHO: '.$source[0], 'url' => $source[1]],
                        [
                            'title' => 'Kementerian Kesehatan RI: konfirmasikan pedoman dan program nasional terbaru.',
                            'url' => 'https://www.kemkes.go.id/',
                        ],
                    ],
                ]
            );
        }
    }
}
