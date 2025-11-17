<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('event_reports', function (Blueprint $table) {
            $table->longText('objective')->nullable()->after('organization');
            $table->longText('results')->nullable()->after('objective');
            $table->longText('recommandations')->nullable()->after('results');
            $table->longText('proceedings')->nullable()->after('recommandations');
            $table->text('evaluation')->nullable()->after('proceedings');
            $table->text('difficulties')->nullable()->after('evaluation');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('event_reports', function (Blueprint $table) {
            
            if (Schema::hasColumn('event_reports', 'objective')) {
                $table->dropColumn('objective');
            }

            if (Schema::hasColumn('event_reports', 'results')) {
                $table->dropColumn('results');
            }

            if (Schema::hasColumn('event_reports', 'recommandations')) {
                $table->dropColumn('recommandations');
            }

            if (Schema::hasColumn('event_reports', 'proceedings')) {
                $table->dropColumn('proceedings');
            }

            if (Schema::hasColumn('event_reports', 'evaluation')) {
                $table->dropColumn('evaluation');
            }

            if (Schema::hasColumn('event_reports', 'difficulties')) {
                $table->dropColumn('difficulties');
            }
        });
    }
};
