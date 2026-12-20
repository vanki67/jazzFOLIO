<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('sesiones_jwt', function (Blueprint $table) {
            $table->uuid('jti')->primary();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->integer('vence');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sesiones_jwt');
    }
};
