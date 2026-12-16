<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Nama aset lama yang masih menggabungkan merk dan seri,
     * dipetakan ke [merk, seri] agar data lama tetap rapi.
     *
     * @var array<string, array{0: string, 1: string}>
     */
    private const BRAND_SERIES_MAP = [
        'Lenovo Idea Slim 3' => ['Lenovo', 'Idea Slim 3'],
        'ZYREX SKY232 mini' => ['ZYREX', 'SKY232 mini'],
        'ACER Z1402-3563' => ['ACER', 'Z1402-3563'],
        'HP 14-b009AU' => ['HP', '14-b009AU'],
        'TP-Link TL-WA801' => ['TP-Link', 'TL-WA801'],
        'TP-Link TL-WR820N' => ['TP-Link', 'TL-WR820N'],
        'TP-Link TL-WR840N' => ['TP-Link', 'TL-WR840N'],
        'Tenda N300' => ['Tenda', 'N300'],
        'Mecusy MW302R' => ['Mecusy', 'MW302R'],
        'Mikrotik 951-2n' => ['Mikrotik', '951-2n'],
        'Mikrotik HAP Lite' => ['Mikrotik', 'HAP Lite'],
        'D-link DGS-1100-05V2' => ['D-link', 'DGS-1100-05V2'],
        'UGreen NW167' => ['UGreen', 'NW167'],
        'Network Cable Tester UGreen NW167' => ['UGreen', 'Network Cable Tester NW167'],
        'Keyboard REXUS' => ['REXUS', 'Keyboard'],
    ];

    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('assets', function (Blueprint $table) {
            $table->string('brand')->nullable()->after('name');
        });

        foreach (self::BRAND_SERIES_MAP as $oldName => [$brand, $series]) {
            DB::table('assets')
                ->where('name', $oldName)
                ->update(['brand' => $brand, 'name' => $series]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        foreach (self::BRAND_SERIES_MAP as $oldName => [$brand, $series]) {
            DB::table('assets')
                ->where('brand', $brand)
                ->where('name', $series)
                ->update(['name' => $oldName]);
        }

        Schema::table('assets', function (Blueprint $table) {
            $table->dropColumn('brand');
        });
    }
};
