<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('niveles', function (Blueprint $table) {
            $table->id('idnivel');
            $table->unsignedBigInteger('idcargo');
            $table->string('nivel');
            $table->double('salario');  
            $table->timestamps();
        });
        DB::statement('ALTER TABLE niveles ADD CONSTRAINT check_salario_positivo CHECK (salario > 0)');
        DB::statement("ALTER TABLE niveles ADD CONSTRAINT check_niveles_validos CHECK (nivel IN ('1', '2','3','4'))");
        
        DB::statement("ALTER TABLE niveles ADD CONSTRAINT check_nivel_por_cargo CHECK (
                (idcargo = 1 AND nivel IN ('1', '2')) OR
                (idcargo = 2 AND nivel IN ('2', '3')) OR
                (idcargo = 3 AND nivel IN ('3', '4'))
            )
        ");

    }

    public function down(): void
    {
        Schema::dropIfExists('niveles');
    }
};
