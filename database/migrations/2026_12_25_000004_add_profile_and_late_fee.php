<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('phone', 20)->nullable();
            $table->string('address', 500)->nullable();
        });
        Schema::table('rentals', function (Blueprint $table) {
            $table->date('returned_at')->nullable();
            $table->decimal('late_fee', 12, 2)->default(0);
        });
    }

    public function down(): void
    {
        Schema::table('users', fn (Blueprint $table) => $table->dropColumn(['phone', 'address']));
        Schema::table('rentals', fn (Blueprint $table) => $table->dropColumn(['returned_at', 'late_fee']));
    }
};
