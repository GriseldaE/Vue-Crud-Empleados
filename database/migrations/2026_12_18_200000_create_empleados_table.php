<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('empleados', function (Blueprint $table) {
            $table->id('idempleado');

            // Datos personales
            $table->string('nombre');
            $table->string('primer_apellido');
            $table->string('segundo_apellido'); 
            $table->string('email')->unique();

            // Llaves foráneas 
            $table->unsignedBigInteger('idcargo');
            $table->unsignedBigInteger('idnivel');

            $table->foreign('idcargo')->references('idcargo')->on('cargos');
            $table->foreign('idnivel')->references('idnivel')->on('niveles');

           
            $table->date('fecha_contratacion');
            $table->string('foto')->nullable(); // max 2mb

            // Registro y borrado suave
            $table->timestamps();
            $table->softDeletes();
        });
        DB::statement("ALTER TABLE empleados ADD CONSTRAINT check_nombre_no_vacio CHECK (TRIM(nombre) <> '')");
        DB::statement("ALTER TABLE empleados ADD CONSTRAINT check_apellido_no_vacio CHECK (TRIM(primer_apellido) <> '')");
        DB::statement("ALTER TABLE empleados ADD CONSTRAINT check_segundo_apellido_no_vacio CHECK (TRIM(segundo_apellido) <> '')");
        DB::statement("ALTER TABLE empleados ADD CONSTRAINT check_email_no_vacio CHECK (TRIM(email) <> '')");
    }

    public function down(): void
    {
        Schema::dropIfExists('empleados');
    }
};
