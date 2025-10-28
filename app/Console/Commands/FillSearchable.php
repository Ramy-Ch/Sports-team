<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Annonce;
use Illuminate\Support\Facades\DB;

class FillSearchable extends Command
{
    protected $signature = 'searchable:fill';
    protected $description = 'Remplit la table searchable depuis les annonces existantes';

    public function handle()
    {
        $this->info('Début de la synchronisation...');

        $annonces = Annonce::all();

        foreach ($annonces as $annonce) {
            DB::table('searchable')->updateOrInsert(
                [
                    'searchable_type' => Annonce::class,
                    'searchable_id' => $annonce->id,
                ],
                [
                    'searchable_type' => Annonce::class,
                    'searchable_id' => $annonce->id,
                    'data' => json_encode([
                        'titre' => $annonce->titre,
                        'description' => $annonce->description,
                    ]),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );
        }

        $this->info('Synchronisation terminée : ' . $annonces->count() . ' annonces indexées.');
    }
}
