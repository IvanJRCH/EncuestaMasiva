<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('encuesta', function (Blueprint $table) {
            $table->id();
            $table->string("EsustedresidentedeCharallave")->default("");
            $table->string("QuetanamenudovisitaCharallave")->default("");
            $table->string("Cualessurangodeedad")->default("");
            $table->string("paraqueusaelinternet")->default("");
            $table->string("paraqueusaelinternetotro")->default("");
            $table->string("tienecontratadounserviciodeinternetensuhogaronegocio")->default("");
            $table->string("actualproveedordeserviciodeinternet")->default("");
            $table->string("OtroproveedorlocalEspecifique")->default("");
            $table->string("Quetipodeconexiontienecontratada")->default("");
            $table->string("quetansatisfechoesta")->default("");
            $table->string("CualdelossiguientesaspectoseselMASimportante")->default("");
            $table->string("Quevelocidaddeconexion")->default("");
            $table->string("Estariadispuestoacambiarseaunnuevoproveedor")->default("");
            $table->string("Siunnuevoproveedorabrierauncentro")->default("");
            $table->string("estadispuestoapagarmensualmente")->default("");
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('encuesta');
    }
};
