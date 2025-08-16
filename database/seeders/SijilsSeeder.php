<?php

namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class SijilsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('sijils')->insert([
            [
                'custom_id'      => '101',
                'datemessage'    => '2025-04-01',
                'daterecieve'    => '2025-04-02',
                'datesent'       => '2025-04-03',
                'messagenumber'  => 'MSG-2025-001',
                'notes'          => 'Réunion prévue la semaine prochaine.',
                'receiverName'   => 'Ministère des Finances',
                'sendrName'      => 'Direction Générale',
                'status'         => 'completed',
                'subjectin'      => 'Demande de collaboration',
                'subjectout'     => 'Réponse à la demande',
                'subjectresult'  => 'Collaboration acceptée',
                'created_at'     => now(),
                'updated_at'     => now(),
                'user_id'        => 1, // <= Assure-toi que cet ID existe dans la table users
            ],
            [
                'custom_id'      => '102',
                'datemessage'    => '2025-04-05',
                'daterecieve'    => '2025-04-06',
                'datesent'       => '2025-04-07',
                'messagenumber'  => 'MSG-2025-002',
                'notes'          => 'A archiver.',
                'receiverName'   => 'Secrétariat Général',
                'sendrName'      => 'Agence Régionale',
                'status'         => 'pending',
                'subjectin'      => 'Rapport trimestriel',
                'subjectout'     => 'Confirmation de réception',
                'subjectresult'  => 'Rapport validé',
                'created_at'     => now(),
                'updated_at'     => now(),
                'user_id'        => 1, // <= Idem
            ],
            [
                'custom_id'      => '103',
                'datemessage'    => '2025-04-05',
                'daterecieve'    => '2025-04-06',
                'datesent'       => '2025-04-07',
                'messagenumber'  => 'MSG-2025-002',
                'notes'          => 'A archiver.',
                'receiverName'   => 'Secrétariat Général',
                'sendrName'      => 'Agence Régionale',
                'status'         => 'pending',
                'subjectin'      => 'Rapport trimestriel',
                'subjectout'     => 'Confirmation de réception',
                'subjectresult'  => 'Rapport validé',
                'created_at'     => now(),
                'updated_at'     => now(),
                'user_id'        => 1, // <= Idem
            ],
            [
                'custom_id'      => '103',
                'datemessage'    => '2025-04-05',
                'daterecieve'    => '2025-04-06',
                'datesent'       => '2025-04-07',
                'messagenumber'  => 'MSG-2025-002',
                'notes'          => 'A archiver.',
                'receiverName'   => 'Secrétariat Général',
                'sendrName'      => 'Agence Régionale',
                'status'         => 'pending',
                'subjectin'      => 'Rapport trimestriel',
                'subjectout'     => 'Confirmation de réception',
                'subjectresult'  => 'Rapport validé',
                'created_at'     => now(),
                'updated_at'     => now(),
                'user_id'        => 1, // <= Idem
            ],
        ]);


    }
}
