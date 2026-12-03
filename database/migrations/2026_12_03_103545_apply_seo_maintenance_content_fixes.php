<?php

use App\Cms\SeoMaintenanceContentPatch;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        config(['cms.og_on_save' => false]);

        SeoMaintenanceContentPatch::apply();
    }
};
