<?php

namespace Database\Seeders;

use App\Models\Sppd;
use App\Models\BiayaSppd;
use Database\Seeders\IkpSeeder;
use Database\Seeders\IksSeeder;
use Database\Seeders\ThrSeeder;
use Illuminate\Database\Seeder;
use Database\Seeders\MenuSeeder;
use Database\Seeders\SppdSeeder;
use Database\Seeders\UserSeeder;
use Database\Seeders\NaturaSeeder;
use Database\Seeders\RegionSeeder;
use Database\Seeders\SuplisiSeeder;
use Database\Seeders\TantiemSeeder;
use Database\Seeders\PesangonSeeder;
use Database\Seeders\BiayaSppdSeeder;
use Database\Seeders\JenisCutiSeeder;
use Database\Seeders\LevelSppdSeeder;
use Database\Seeders\ListPajakSeeder;
use Database\Seeders\MasterGajiSeeder;
use Database\Seeders\MasterKotaSeeder;
use Database\Seeders\PendMutasiSeeder;
use App\Http\Controllers\ThrController;
use Database\Seeders\DataPegawaiSeeder;
use Database\Seeders\DataPegawaiOrganikplntSeeder;
use Database\Seeders\StatusKawinSeeder;
use Database\Seeders\SppdApprovalSeeder;
use Database\Seeders\BantuanMutasiSeeder;
use Database\Seeders\PengaturanKppSeeder;
use Database\Seeders\ProsesPayrollSeeder;
use Database\Seeders\TunjanganCutiSeeder;
use Database\Seeders\UnitPelaksanaSeeder;
use Database\Seeders\SppdRincianBiayaSeeder;
use Database\Seeders\TunjanganWinduanSeeder;
use Database\Seeders\MasterMappingAkunSeeder;
use Database\Seeders\RiwayatKalkulasiPajakSeeder;
use Database\Seeders\DataMutasiPajakPegawaiSeeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        $this->call([
            UnitPelaksanaSeeder::class,
            UserSeeder::class,
            MenuSeeder::class,
            JenisCutiSeeder::class,
            PengaturanKppSeeder::class,
            MasterMappingAkunSeeder::class,
            RiwayatKalkulasiPajakSeeder::class,
            DataPegawaiSeeder::class,
            DataPegawaiOrganikplntSeeder::class,
            MasterGajiSeeder::class,
            ProsesPayrollSeeder::class,
            PendMutasiSeeder::class,
            SuplisiSeeder::class,
            ThrSeeder::class,
            TunjanganCutiSeeder::class,
            IksSeeder::class,
            IkpSeeder::class,
            TunjanganWinduanSeeder::class,
            NaturaSeeder::class,
            PesangonSeeder::class,
            TantiemSeeder::class,
            ListPajakSeeder::class,
            DataMutasiPajakPegawaiSeeder::class,
            LevelSppdSeeder::class,
            BiayaSppdSeeder::class,
            MasterKotaSeeder::class,
            StatusKawinSeeder::class,
            BantuanMutasiSeeder::class,
            SppdSeeder::class,
            SppdApprovalSeeder::class,
            SppdRincianBiayaSeeder::class,
        ]);
    }
}
