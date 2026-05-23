<?php

namespace App\Http\Controllers;
use App;
use Validator;
use DataTables;
use Storage;
use Log;
use Illuminate\Http\Request;

class ControllerEncuenta extends Controller
{
    public function ControllerEncuentaf (Request $request) {

        $validator = Validator::make(request()->all(), [
            'EsustedresidentedeCharallave' => 'required|string|min:2|max:255',
            'QuetanamenudovisitaCharallave' => 'nullable|string|min:2|max:255',
            'Cualessurangodeedad' => 'required|string|min:2|max:255',
            'paraqueusaelinternet' => 'nullable|string|min:2|max:255',
            'paraqueusaelinternetotro' => 'nullable|string|min:2|max:255',
            'tienecontratadounserviciodeinternetensuhogaronegocio' => 'required|string|min:2|max:255',
            'actualproveedordeserviciodeinternet' => 'nullable|string|min:2|max:255',
            'OtroproveedorlocalEspecifique' => 'nullable|string|min:2|max:255',
            'Quetipodeconexiontienecontratada' => 'nullable|string|min:2|max:255',
            'quetansatisfechoesta' => 'nullable|string|min:2|max:255',
            'CualdelossiguientesaspectoseselMASimportante' => 'required|string|min:2|max:255',
            'Quevelocidaddeconexion' => 'required|string|min:2|max:255',
            'Estariadispuestoacambiarseaunnuevoproveedor' => 'required|string|min:2|max:255',
            'Siunnuevoproveedorabrierauncentro' => 'required|string|min:2|max:255',
            'estadispuestoapagarmensualmente' => 'required|string|min:2|max:255'
        ]);
  
        if($validator->fails()){
            return response()->json([
                'res' => false,
                'msg' => implode(', ', $validator->errors()->all() )
            ], 400);
        }

        $encuesta = new App\Models\Encuesta;
        $encuesta->EsustedresidentedeCharallave = $request->EsustedresidentedeCharallave;
        if(empty($request->QuetanamenudovisitaCharallave)==false) $encuesta->QuetanamenudovisitaCharallave = $request->QuetanamenudovisitaCharallave;
        $encuesta->Cualessurangodeedad = $request->Cualessurangodeedad;
        if(empty($request->paraqueusaelinternet)==false) $encuesta->paraqueusaelinternet = $request->paraqueusaelinternet;
        if(empty($request->paraqueusaelinternetotro)==false) $encuesta->paraqueusaelinternetotro = $request->paraqueusaelinternetotro;
        $encuesta->tienecontratadounserviciodeinternetensuhogaronegocio = $request->tienecontratadounserviciodeinternetensuhogaronegocio;
        if(empty($request->actualproveedordeserviciodeinternet)==false) $encuesta->actualproveedordeserviciodeinternet = $request->actualproveedordeserviciodeinternet;
        if(empty($request->OtroproveedorlocalEspecifique)==false) $encuesta->OtroproveedorlocalEspecifique = $request->OtroproveedorlocalEspecifique;
        if(empty($request->Quetipodeconexiontienecontratada)==false) $encuesta->Quetipodeconexiontienecontratada = $request->Quetipodeconexiontienecontratada;
        if(empty($request->quetansatisfechoesta)==false) $encuesta->quetansatisfechoesta = $request->quetansatisfechoesta;
        $encuesta->CualdelossiguientesaspectoseselMASimportante = $request->CualdelossiguientesaspectoseselMASimportante;
        $encuesta->Quevelocidaddeconexion = $request->Quevelocidaddeconexion;
        $encuesta->Estariadispuestoacambiarseaunnuevoproveedor = $request->Estariadispuestoacambiarseaunnuevoproveedor;
        $encuesta->Siunnuevoproveedorabrierauncentro = $request->Siunnuevoproveedorabrierauncentro;
        $encuesta->estadispuestoapagarmensualmente = $request->estadispuestoapagarmensualmente;
        $encuesta->save();

        return response()->json([
            'res' => true,
            'msg' => 'ok'
        ]);
    }

    public function MostraEncuesta (Request $request) {
        if ($request->ajax()) {

            $re = App\Models\Encuesta::select('*');

            $dataTable = DataTables::of($re)->make();

            return $dataTable;
        }else{
            return response()->json(['message' => 'No se detectó ninguna solicitud AJAX.'], 400);
        }
    }


    public function Grafica ( Request $request ) {

        $encuesta = App\Models\Encuesta::get();

        $EsustedresidentedeCharallaveSi = 0;
        $EsustedresidentedeCharallaveNo = 0;

        $QuetanamenudovisitaCharallaveDiariamente = 0;
        $QuetanamenudovisitaCharallaveSemanalmente = 0;
        $QuetanamenudovisitaCharallaveMensualmente = 0;

        $CualessurangodeedadMenosde18  = 0;
        $Cualessurangodeedad18_25   = 0;
        $Cualessurangodeedad26_35  = 0;
        $Cualessurangodeedad36_45  = 0;
        $Cualessurangodeedad46_60  = 0;
        $CualessurangodeedadMasde60  = 0;

        $paraqueusaelinternetTrabajo = 0;
        $paraqueusaelinternetEstudios = 0;
        $paraqueusaelinternetEntretenimiento = 0;
        $paraqueusaelinternetTareas = 0;
        $paraqueusaelinternetOtros = array_values( array_unique ( array_column( $encuesta->toArray(), 'paraqueusaelinternetotro' ) ) );


        $tienecontratadounserviciodeinternetensuhogaronegocioSi = 0;
        $tienecontratadounserviciodeinternetensuhogaronegocioNo = 0;


        $actualproveedordeserviciodeinternetCANTV = 0;
        $actualproveedordeserviciodeinternetMovistar = 0;
        $actualproveedordeserviciodeinternetInter = 0;
        $actualproveedordeserviciodeinternetNetUno = 0;
        $actualproveedordeserviciodeinternetOtroproveedorlocal = 0;
        $actualproveedordeserviciodeinternetNoestoyseguro = 0;
        $actualproveedordeserviciodeinternetOtros = array_values( array_unique ( array_column( $encuesta->toArray(), 'OtroproveedorlocalEspecifique' ) ) );



        $QuetipodeconexiontienecontratadaFibra = 0;
        $QuetipodeconexiontienecontratadaCable = 0;
        $QuetipodeconexiontienecontratadaADSL = 0;
        $QuetipodeconexiontienecontratadaInalambrico = 0;
        $QuetipodeconexiontienecontratadaDatos = 0;


        $quetansatisfechoesta1 = 0;
        $quetansatisfechoesta2 = 0;
        $quetansatisfechoesta3 = 0;
        $quetansatisfechoesta4 = 0;
        $quetansatisfechoesta5 = 0;


        $CualdelossiguientesaspectoseselMASimportanteVelocidad = 0;
        $CualdelossiguientesaspectoseselMASimportanteEstabilidad = 0;
        $CualdelossiguientesaspectoseselMASimportantePrecio = 0;
        $CualdelossiguientesaspectoseselMASimportanteCalidad = 0;
        $CualdelossiguientesaspectoseselMASimportanteTecnologia = 0;
        

        $QuevelocidaddeconexionMenosde10Mbps = 0;
        $Quevelocidaddeconexion10_50Mbps = 0;
        $Quevelocidaddeconexion51_100Mbps = 0;
        $QuevelocidaddeconexionMasde100Mbps = 0;
        $QuevelocidaddeconexionNose = 0;


        $Estariadispuestoacambiarseaunnuevoproveedordefinitivamente = 0;
        $Estariadispuestoacambiarseaunnuevoproveedorsielprecio = 0;
        $EstariadispuestoacambiarseaunnuevoproveedorQuizas = 0;
        $EstariadispuestoacambiarseaunnuevoproveedorNo = 0;


        $SiunnuevoproveedorabrierauncentroMuyutil = 0;
        $SiunnuevoproveedorabrierauncentroAlgoutil = 0;
        $SiunnuevoproveedorabrierauncentroPocoutil = 0;
        $SiunnuevoproveedorabrierauncentroIndiferente = 0;


        $estadispuestoapagarmensualmenteMenosde20 = 0;
        $estadispuestoapagarmensualmente20_35 = 0;
        $estadispuestoapagarmensualmente36_50 = 0;
        $estadispuestoapagarmensualmenteMasde50 = 0;


        for( $i = 0; $i < $encuesta->count(); $i++ ) {

            if( $encuesta[$i]->EsustedresidentedeCharallave == "Si" ) {
                $EsustedresidentedeCharallaveSi += 1;
            }

            if( $encuesta[$i]->EsustedresidentedeCharallave =="No" ) {
                $EsustedresidentedeCharallaveNo += 1;
            }

            if( $encuesta[$i]->QuetanamenudovisitaCharallave == "Diariamente" ) {
                $QuetanamenudovisitaCharallaveDiariamente += 1;
            }

            if( $encuesta[$i]->QuetanamenudovisitaCharallave == "Semanalmente" ) {
                $QuetanamenudovisitaCharallaveSemanalmente += 1;
            }

            if( $encuesta[$i]->QuetanamenudovisitaCharallave == "Mensualmente" ) {
                $QuetanamenudovisitaCharallaveMensualmente += 1;
            }

            // ***********
            if( $encuesta[$i]->Cualessurangodeedad == "Menos de 18 años" ) {
                $CualessurangodeedadMenosde18 += 1;
            }

            if( $encuesta[$i]->Cualessurangodeedad == "18 - 25 años" ) {
                $Cualessurangodeedad18_25 += 1;
            }

            if( $encuesta[$i]->Cualessurangodeedad == "26 - 35 años" ) {
                $Cualessurangodeedad26_35 += 1;
            }

            if( $encuesta[$i]->Cualessurangodeedad == "36 - 45 años" ) {
                $Cualessurangodeedad36_45 += 1;
            }

            if( $encuesta[$i]->Cualessurangodeedad == "46 - 60 años" ) {
                $Cualessurangodeedad46_60 += 1;
            }

            if( $encuesta[$i]->Cualessurangodeedad == "Más de 60 años" ) {
                $CualessurangodeedadMasde60 += 1;
            }
            // ***


            if( str_contains( $encuesta[$i]->paraqueusaelinternet, "Trabajo / Teletrabajo" ) ) {
                $paraqueusaelinternetTrabajo += 1;
            }

            if( str_contains( $encuesta[$i]->paraqueusaelinternet, "Estudios / Educación en línea") ) {
                $paraqueusaelinternetEstudios += 1;
            }

            if( str_contains( $encuesta[$i]->paraqueusaelinternet, "Entretenimiento") ) {
                $paraqueusaelinternetEntretenimiento += 1;
            }

            if( str_contains( $encuesta[$i]->paraqueusaelinternet, "Tareas básicas (Correo, Banca, Búsqueda de información)") ) {
                $paraqueusaelinternetTareas += 1;
            }
            /// ************

            if( $encuesta[$i]->tienecontratadounserviciodeinternetensuhogaronegocio == "Si" ) {
                $tienecontratadounserviciodeinternetensuhogaronegocioSi += 1;
            }

            if( $encuesta[$i]->tienecontratadounserviciodeinternetensuhogaronegocio == "No" ) {
                $tienecontratadounserviciodeinternetensuhogaronegocioNo += 1;
            }


            // *********

            if( $encuesta[$i]->actualproveedordeserviciodeinternet == "CANTV" ) {
                $actualproveedordeserviciodeinternetCANTV += 1;
            }

            if( $encuesta[$i]->actualproveedordeserviciodeinternet == "Movistar" ) {
                $actualproveedordeserviciodeinternetMovistar += 1;
            }

            if( $encuesta[$i]->actualproveedordeserviciodeinternet == "Inter" ) {
                $actualproveedordeserviciodeinternetInter += 1;
            }

            if( $encuesta[$i]->actualproveedordeserviciodeinternet == "NetUno" ) {
                $actualproveedordeserviciodeinternetNetUno += 1;
            }

            if( $encuesta[$i]->actualproveedordeserviciodeinternet == "Otroproveedorlocal" ) {
                $actualproveedordeserviciodeinternetOtroproveedorlocal += 1;
            }

            if( $encuesta[$i]->actualproveedordeserviciodeinternet == "No estoy seguro/a" ) {
                $actualproveedordeserviciodeinternetNoestoyseguro += 1;
            }
            /// ***************

            if( $encuesta[$i]->Quetipodeconexiontienecontratada == "Fibra Óptica (FTTH)" ) {
                $QuetipodeconexiontienecontratadaFibra += 1;
            }

            if( $encuesta[$i]->Quetipodeconexiontienecontratada == "Cable coaxial (HFC)" ) {
                $QuetipodeconexiontienecontratadaCable += 1;
            }

            if( $encuesta[$i]->Quetipodeconexiontienecontratada == "ADSL/Línea telefónica" ) {
                $QuetipodeconexiontienecontratadaADSL += 1;
            }

            if( $encuesta[$i]->Quetipodeconexiontienecontratada == "Inalámbrico / Radio Enlace" ) {
                $QuetipodeconexiontienecontratadaInalambrico += 1;
            }

            if( $encuesta[$i]->Quetipodeconexiontienecontratada == "Datos Móviles (4G/5G)" ) {
                $QuetipodeconexiontienecontratadaDatos += 1;
            }
            /// ****************

            if( $encuesta[$i]->quetansatisfechoesta == "1 (Muy insatisfecho)" ) {
                $quetansatisfechoesta1 += 1;
            }
            if( $encuesta[$i]->quetansatisfechoesta == "2 (Insatisfecho)" ) {
                $quetansatisfechoesta2 += 1;
            }
            if( $encuesta[$i]->quetansatisfechoesta == "3 (Neutral)" ) {
                $quetansatisfechoesta3 += 1;
            }
            if( $encuesta[$i]->quetansatisfechoesta == "4 (Satisfecho)" ) {
                $quetansatisfechoesta4 += 1;
            }
            if( $encuesta[$i]->quetansatisfechoesta == "5 (Muy satisfecho)" ) {
                $quetansatisfechoesta5 += 1;
            }

            /// ********************

            if( $encuesta[$i]->CualdelossiguientesaspectoseselMASimportante == "Velocidad de subida y bajada (Ancho de banda)" ) {
                $CualdelossiguientesaspectoseselMASimportanteVelocidad += 1;
            }
            if( $encuesta[$i]->CualdelossiguientesaspectoseselMASimportante == "Estabilidad y confiabilidad (que no se caiga)" ) {
                $CualdelossiguientesaspectoseselMASimportanteEstabilidad += 1;
            }
            if( $encuesta[$i]->CualdelossiguientesaspectoseselMASimportante == "Precio de la mensualidad" ) {
                $CualdelossiguientesaspectoseselMASimportantePrecio += 1;
            }
            if( $encuesta[$i]->CualdelossiguientesaspectoseselMASimportante == "Calidad del soporte técnico/Atención al cliente" ) {
                $CualdelossiguientesaspectoseselMASimportanteCalidad += 1;
            }
            if( $encuesta[$i]->CualdelossiguientesaspectoseselMASimportante == "Tecnología (e.g., Fibra Óptica)" ) {
                $CualdelossiguientesaspectoseselMASimportanteTecnologia += 1;
            }
            // **********

            if( $encuesta[$i]->Quevelocidaddeconexion == "Menos de 10 Mbps (Uso básico)" ) {
                $QuevelocidaddeconexionMenosde10Mbps += 1;
            }
            if( $encuesta[$i]->Quevelocidaddeconexion == "10 - 50 Mbps (Uso moderado)" ) {
                $Quevelocidaddeconexion10_50Mbps += 1;
            }
            if( $encuesta[$i]->Quevelocidaddeconexion == "51 - 100 Mbps (Streaming HD, teletrabajo)" ) {
                $Quevelocidaddeconexion51_100Mbps += 1;
            }
            if( $encuesta[$i]->Quevelocidaddeconexion == "Más de 100 Mbps (Uso intensivo, múltiples dispositivos)" ) {
                $QuevelocidaddeconexionMasde100Mbps += 1;
            }
            if( $encuesta[$i]->Quevelocidaddeconexion == "No sé / No me importa la velocidad, sino la estabilidad." ) {
                $QuevelocidaddeconexionNose += 1;
            }

            // ***************


            if( $encuesta[$i]->Estariadispuestoacambiarseaunnuevoproveedor == "Sí, definitivamente" ) {
                $Estariadispuestoacambiarseaunnuevoproveedordefinitivamente += 1;
            }
            if( $encuesta[$i]->Estariadispuestoacambiarseaunnuevoproveedor == "Sí, si el precio es competitivo" ) {
                $Estariadispuestoacambiarseaunnuevoproveedorsielprecio += 1;
            }
            if( $encuesta[$i]->Estariadispuestoacambiarseaunnuevoproveedor == "Quizás, necesito más información" ) {
                $EstariadispuestoacambiarseaunnuevoproveedorQuizas += 1;
            }
            if( $encuesta[$i]->Estariadispuestoacambiarseaunnuevoproveedor == "No, estoy satisfecho con mi proveedor actual" ) {
                $EstariadispuestoacambiarseaunnuevoproveedorNo += 1;
            }

            /// ***********

            if( $encuesta[$i]->Siunnuevoproveedorabrierauncentro == "Muy útil, es una excelente ubicación." ) {
                $SiunnuevoproveedorabrierauncentroMuyutil += 1;
            }
            if( $encuesta[$i]->Siunnuevoproveedorabrierauncentro == "Algo útil, me da confianza." ) {
                $SiunnuevoproveedorabrierauncentroAlgoutil += 1;
            }
            if( $encuesta[$i]->Siunnuevoproveedorabrierauncentro == "Poco útil, prefiero la atención remota." ) {
                $SiunnuevoproveedorabrierauncentroPocoutil += 1;
            }
            if( $encuesta[$i]->Siunnuevoproveedorabrierauncentro == "Indiferente." ) {
                $SiunnuevoproveedorabrierauncentroIndiferente += 1;
            }

            // */***** */

            if( $encuesta[$i]->estadispuestoapagarmensualmente == "Menos de $20" ) {
                $estadispuestoapagarmensualmenteMenosde20 += 1;
            }
            if( $encuesta[$i]->estadispuestoapagarmensualmente == "$20 - $35" ) {
                $estadispuestoapagarmensualmente20_35 += 1;
            }
            if( $encuesta[$i]->estadispuestoapagarmensualmente == "$36 - $50" ) {
                $estadispuestoapagarmensualmente36_50 += 1;
            }
            if( $encuesta[$i]->estadispuestoapagarmensualmente == "Más de $50" ) {
                $estadispuestoapagarmensualmenteMasde50 += 1;
            }


        }   
        


        return [
            "res" => true,
            "msg" => [
                "EsustedresidentedeCharallaveSi"  =>  $EsustedresidentedeCharallaveSi,
                "EsustedresidentedeCharallaveNo"  =>  $EsustedresidentedeCharallaveNo,
                "QuetanamenudovisitaCharallaveDiariamente"  =>  $QuetanamenudovisitaCharallaveDiariamente,
                "QuetanamenudovisitaCharallaveSemanalmente"  =>  $QuetanamenudovisitaCharallaveSemanalmente,
                "QuetanamenudovisitaCharallaveMensualmente"  =>  $QuetanamenudovisitaCharallaveMensualmente,
                "CualessurangodeedadMenosde18"  =>  $CualessurangodeedadMenosde18 ,
                "Cualessurangodeedad18_25"  =>  $Cualessurangodeedad18_25  ,
                "Cualessurangodeedad26_35"  =>  $Cualessurangodeedad26_35 ,
                "Cualessurangodeedad36_45"  =>  $Cualessurangodeedad36_45 ,
                "Cualessurangodeedad46_60"  =>  $Cualessurangodeedad46_60 ,
                "CualessurangodeedadMasde60"  =>  $CualessurangodeedadMasde60 ,
                "paraqueusaelinternetTrabajo"  =>  $paraqueusaelinternetTrabajo,
                "paraqueusaelinternetEstudios"  =>  $paraqueusaelinternetEstudios,
                "paraqueusaelinternetEntretenimiento"  =>  $paraqueusaelinternetEntretenimiento,
                "paraqueusaelinternetTareas"  =>  $paraqueusaelinternetTareas,
                "paraqueusaelinternetOtros"  =>  $paraqueusaelinternetOtros,
                "tienecontratadounserviciodeinternetensuhogaronegocioSi"  =>  $tienecontratadounserviciodeinternetensuhogaronegocioSi,
                "tienecontratadounserviciodeinternetensuhogaronegocioNo"  =>  $tienecontratadounserviciodeinternetensuhogaronegocioNo,
                "actualproveedordeserviciodeinternetCANTV"  =>  $actualproveedordeserviciodeinternetCANTV,
                "actualproveedordeserviciodeinternetMovistar"  =>  $actualproveedordeserviciodeinternetMovistar,
                "actualproveedordeserviciodeinternetInter"  =>  $actualproveedordeserviciodeinternetInter,
                "actualproveedordeserviciodeinternetNetUno"  =>  $actualproveedordeserviciodeinternetNetUno,
                "actualproveedordeserviciodeinternetOtroproveedorlocal"  =>  $actualproveedordeserviciodeinternetOtroproveedorlocal,
                "actualproveedordeserviciodeinternetNoestoyseguro"  =>  $actualproveedordeserviciodeinternetNoestoyseguro,
                "actualproveedordeserviciodeinternetOtros"  =>  $actualproveedordeserviciodeinternetOtros,
                "QuetipodeconexiontienecontratadaFibra"  =>  $QuetipodeconexiontienecontratadaFibra,
                "QuetipodeconexiontienecontratadaCable"  =>  $QuetipodeconexiontienecontratadaCable,
                "QuetipodeconexiontienecontratadaADSL"  =>  $QuetipodeconexiontienecontratadaADSL,
                "QuetipodeconexiontienecontratadaInalambrico"  =>  $QuetipodeconexiontienecontratadaInalambrico,
                "QuetipodeconexiontienecontratadaDatos"  =>  $QuetipodeconexiontienecontratadaDatos,
                "quetansatisfechoesta1"  =>  $quetansatisfechoesta1,
                "quetansatisfechoesta2"  =>  $quetansatisfechoesta2,
                "quetansatisfechoesta3"  =>  $quetansatisfechoesta3,
                "quetansatisfechoesta4"  =>  $quetansatisfechoesta4,
                "quetansatisfechoesta5"  =>  $quetansatisfechoesta5,
                "CualdelossiguientesaspectoseselMASimportanteVelocidad"  =>  $CualdelossiguientesaspectoseselMASimportanteVelocidad,
                "CualdelossiguientesaspectoseselMASimportanteEstabilidad"  =>  $CualdelossiguientesaspectoseselMASimportanteEstabilidad,
                "CualdelossiguientesaspectoseselMASimportantePrecio"  =>  $CualdelossiguientesaspectoseselMASimportantePrecio,
                "CualdelossiguientesaspectoseselMASimportanteCalidad"  =>  $CualdelossiguientesaspectoseselMASimportanteCalidad,
                "CualdelossiguientesaspectoseselMASimportanteTecnologia"  =>  $CualdelossiguientesaspectoseselMASimportanteTecnologia,
                "QuevelocidaddeconexionMenosde10Mbps"  =>  $QuevelocidaddeconexionMenosde10Mbps,
                "Quevelocidaddeconexion10_50Mbps"  =>  $Quevelocidaddeconexion10_50Mbps,
                "Quevelocidaddeconexion51_100Mbps"  =>  $Quevelocidaddeconexion51_100Mbps,
                "QuevelocidaddeconexionMasde100Mbps"  =>  $QuevelocidaddeconexionMasde100Mbps,
                "QuevelocidaddeconexionNose"  =>  $QuevelocidaddeconexionNose,
                "Estariadispuestoacambiarseaunnuevoproveedordefinitivamente"  =>  $Estariadispuestoacambiarseaunnuevoproveedordefinitivamente,
                "Estariadispuestoacambiarseaunnuevoproveedorsielprecio"  =>  $Estariadispuestoacambiarseaunnuevoproveedorsielprecio,
                "EstariadispuestoacambiarseaunnuevoproveedorQuizas"  =>  $EstariadispuestoacambiarseaunnuevoproveedorQuizas,
                "EstariadispuestoacambiarseaunnuevoproveedorNo"  =>  $EstariadispuestoacambiarseaunnuevoproveedorNo,
                "SiunnuevoproveedorabrierauncentroMuyutil"  =>  $SiunnuevoproveedorabrierauncentroMuyutil,
                "SiunnuevoproveedorabrierauncentroAlgoutil"  =>  $SiunnuevoproveedorabrierauncentroAlgoutil,
                "SiunnuevoproveedorabrierauncentroPocoutil"  =>  $SiunnuevoproveedorabrierauncentroPocoutil,
                "SiunnuevoproveedorabrierauncentroIndiferente"  =>  $SiunnuevoproveedorabrierauncentroIndiferente,
                "estadispuestoapagarmensualmenteMenosde20"  =>  $estadispuestoapagarmensualmenteMenosde20,
                "estadispuestoapagarmensualmente20_35"  =>  $estadispuestoapagarmensualmente20_35,
                "estadispuestoapagarmensualmente36_50"  =>  $estadispuestoapagarmensualmente36_50,
                "estadispuestoapagarmensualmenteMasde50"  =>  $estadispuestoapagarmensualmenteMasde50,
            ]
        ];

    }

}
