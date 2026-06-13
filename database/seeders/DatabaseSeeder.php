<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Shop;

class DatabaseSeeder extends Seeder
{
    public function run()
    {

        Shop::whereIn('slug', ['warkop-budi-24-jam', 'rina-bakery'])
            ->update(['template_id' => 1]);


        Shop::whereIn('slug', [
            'butik-aminah',
            'joko-sepatu',
            'dewi-florist',
            'agus-sport',
            'bintang-petshop',
            'tb-makmur-jaya',
            'cantika-kosmetik'
        ])->update(['template_id' => 2]);


        Shop::whereIn('slug', ['andi-servis-hp'])
            ->update(['template_id' => 3]);

        $this->command->info('Kategori Template berhasil dibagikan ke 10 toko!');
    }
}
