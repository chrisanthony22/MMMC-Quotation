<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('services', fn (Blueprint $t) => $t->json('extra_uoms')->nullable());
        Schema::table('project_services', fn (Blueprint $t) => $t->json('multipliers')->nullable());

        if (Schema::hasColumn('services', 'multiplier_uom')) {
            foreach (DB::table('services')->whereNotNull('multiplier_uom')->get() as $s) {
                DB::table('services')->where('id', $s->id)
                    ->update(['extra_uoms' => json_encode([$s->multiplier_uom])]);
            }
            foreach (DB::table('project_services')->whereNotNull('multiplier_uom')->get() as $p) {
                DB::table('project_services')->where('id', $p->id)->update([
                    'multipliers' => json_encode([['uom' => $p->multiplier_uom, 'qty' => (float) $p->multiplier_qty]]),
                ]);
            }
        }

        $names = DB::table('services')->whereNotNull('uom')->distinct()->pluck('uom')->push('Day');
        foreach ($names as $name) {
            if ($name !== '' && ! DB::table('uoms')->where('name', $name)->exists()) {
                DB::table('uoms')->insert(['name' => $name, 'created_at' => now(), 'updated_at' => now()]);
            }
        }
    }

    public function down(): void
    {
        Schema::table('services', fn (Blueprint $t) => $t->dropColumn('extra_uoms'));
        Schema::table('project_services', fn (Blueprint $t) => $t->dropColumn('multipliers'));
    }
};