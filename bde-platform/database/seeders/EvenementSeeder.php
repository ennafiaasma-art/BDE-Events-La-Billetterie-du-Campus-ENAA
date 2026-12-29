<?php

namespace Database\Seeders;

use App\Models\Evenement;
use App\Models\User;
use Illuminate\Database\Seeder;

class EvenementSeeder extends Seeder
{
    public function run(): void
    {
        $adminId = User::where('role', 'admin')->value('id') ?? 1;

        $events = [
            [
                'titre' => "Soirée d'intégration ENAA",
                'description' => 'Rencontre annuelle des étudiants et du BDE',
                'date' => '2027-02-15',
                'heure' => '18:00',
                'lieu' => 'Amphithéâtre Principal',
                'prix' => 50,
                'capacite_max' => 120,
                'admin_id' => $adminId,
            ],
            [
                'titre' => 'Hackathon Campus ENAA',
                'description' => 'Compétition web et devops en équipe',
                'date' => '2027-03-10',
                'heure' => '09:00',
                'lieu' => 'Salle Conférences',
                'prix' => 0,
                'capacite_max' => 1,
                'admin_id' => $adminId,
            ],
        ];

        foreach ($events as $event) {
            Evenement::updateOrCreate(
                ['titre' => $event['titre']],
                $event
            );
        }
    }
}