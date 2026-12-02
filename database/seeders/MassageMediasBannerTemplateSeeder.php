<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MassageMediasBannerTemplateSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('massage_medias')
        ->where('banner_group', '1')
        ->where('template', '1')
        ->where('position', 9)
        ->delete();

        DB::table('massage_medias')->insert([
            [
                'type'      => 0,
                'banner_group'  => '1',
                'path'      => 'massageProfile/images/template/banner/default/mc_banner_1.jpg',
                'template'     => '1',
                'position' => 9,
                'created_at'=> now(),
                'updated_at'=> now(),
            ],
            [
                'type'      => 0,
                'banner_group'  => '1',
                'path'      => 'massageProfile/images/template/banner/default/mc_banner_2.jpg',
                'template'     => '1',
                'position' => 9,
                'created_at'=> now(),
                'updated_at'=> now(),
            ],
            [
                'type'      => 0,
                'banner_group'  => '1',
                'path'      => 'massageProfile/images/template/banner/default/mc_banner_3.jpg',
                'template'     => '1',
                'position' => 9,
                'created_at'=> now(),
                'updated_at'=> now(),
            ],
            [
                'type'      => 0,
                'banner_group'  => '1',
                'path'      => 'massageProfile/images/template/banner/default/mc_banner_4.jpg',
                'template'     => '1',
                'position' => 9,
                'created_at'=> now(),
                'updated_at'=> now(),
            ],
            [
                'type'      => 0,
                'banner_group'  => '1',
                'path'      => 'massageProfile/images/template/banner/default/mc_banner_5.jpg',
                'template'     => '1',
                'position' => 9,
                'created_at'=> now(),
                'updated_at'=> now(),
            ],
            [
                'type'      => 0,
                'banner_group'  => '1',
                'path'      => 'massageProfile/images/template/banner/default/mc_banner_6.jpg',
                'template'     => '1',
                'position' => 9,
                'created_at'=> now(),
                'updated_at'=> now(),
            ],
            [
                'type'      => 0,
                'banner_group'  => '1',
                'path'      => 'massageProfile/images/template/banner/default/mc_banner_7.jpg',
                'template'     => '1',
                'position' => 9,
                'created_at'=> now(),
                'updated_at'=> now(),
            ],
            [
                'type'      => 0,
                'banner_group'  => '1',
                'path'      => 'massageProfile/images/template/banner/default/mc_banner_8.jpg',
                'template'     => '1',
                'position' => 9,
                'created_at'=> now(),
                'updated_at'=> now(),
            ],
            [
                'type'      => 0,
                'banner_group'  => '1',
                'path'      => 'massageProfile/images/template/banner/default/mc_banner_9.jpg',
                'template'     => '1',
                'position' => 9,
                'created_at'=> now(),
                'updated_at'=> now(),
            ],
            [
                'type'      => 0,
                'banner_group'  => '1',
                'path'      => 'massageProfile/images/template/banner/default/mc_banner_10.jpg',
                'template'     => '1',
                'position' => 9,
                'created_at'=> now(),
                'updated_at'=> now(),
            ],
            [
                'type'      => 0,
                'banner_group'  => '1',
                'path'      => 'massageProfile/images/template/banner/default/mc_banner_11.jpg',
                'template'     => '1',
                'position' => 9,
                'created_at'=> now(),
                'updated_at'=> now(),
            ],
        ]);
    }
}
