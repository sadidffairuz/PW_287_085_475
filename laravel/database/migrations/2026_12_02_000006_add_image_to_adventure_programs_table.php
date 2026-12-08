<?php
use Illuminate\Database\Migrations\Migration; use Illuminate\Database\Schema\Blueprint; use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up(): void { Schema::table('adventure_programs', function (Blueprint $table) { $table->string('image')->nullable()->after('daily_quota'); }); }
 public function down(): void { Schema::table('adventure_programs', function (Blueprint $table) { $table->dropColumn('image'); }); }
};
