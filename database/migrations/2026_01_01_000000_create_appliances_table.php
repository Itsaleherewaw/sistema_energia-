<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('appliances', function (Blueprint $t) {
            $t->id();
            $t->string('name');
            $t->unsignedInteger('quantity')->default(1);
            $t->decimal('power_w', 8, 2);          // potencia nominal (W)
            $t->decimal('hours', 6, 2);            // h por día de uso
            $t->unsignedTinyInteger('days_per_week')->default(7);
            $t->boolean('is_adjustable')->default(false); // equipo x a optimizar
            $t->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('appliances'); }
};
