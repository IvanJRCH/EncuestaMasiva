<script>

// todo este software fue programado por ivanjrch 
// www.linkedin.com/in/ivan-r-26502431a

import { Section, TableHeader } from "flowbite-svelte-blocks";
import { ChevronDownOutline } from "flowbite-svelte-icons";
import { onMount, onDestroy } from 'svelte';
import JSConfetti from 'js-confetti';
import { Notyf } from 'notyf';
let notyf = new Notyf();
let { csrf, empresas} = $props();
import { Label, Input, Spinner, Button, Radio, GradientButton, Checkbox, Select, Textarea } from "flowbite-svelte";

const jsConfetti = new JSConfetti();

let seccion = $state(0);

let EsustedresidentedeCharallave = $state("");
let QuetanamenudovisitaCharallave = $state("");
let Cualessurangodeedad = $state("");

let Trabajo = $state(false);
let Estudios = $state(false);
let Entretenimiento = $state(false);
let Tareas = $state(false);
let otros = $state(false);
let otrosEspecifique = $state("");
let tienecontratadounserviciodeinternetensuhogaronegocio = $state("");
let actualproveedordeserviciodeinternet = $state("");
let OtroproveedorlocalEspecifique = $state("");
let Quetipodeconexiontienecontratada = $state("");
let quetansatisfechoesta = $state("");
let CualdelossiguientesaspectoseselMASimportante = $state("");
let Quevelocidaddeconexion = $state("");
let Estariadispuestoacambiarseaunnuevoproveedor = $state("");
let Siunnuevoproveedorabrierauncentro = $state("");
let estadispuestoapagarmensualmente = $state("");
let paraqueusaelinternet = $state("");
let paraqueusaelinternetotro = $state("");
let cargando = $state(false);

onMount( () => {
	if( localStorage.getItem("completo") ) {
		seccion = 13;
	}
} );

async function EnviarEncuesta () {

	let f = new FormData();
	f.append("_token",csrf);
	f.append("EsustedresidentedeCharallave",EsustedresidentedeCharallave);
	f.append("QuetanamenudovisitaCharallave",QuetanamenudovisitaCharallave);
	f.append("Cualessurangodeedad",Cualessurangodeedad);
	f.append("paraqueusaelinternet",paraqueusaelinternet);
	f.append("paraqueusaelinternetotro",paraqueusaelinternetotro);
	f.append("tienecontratadounserviciodeinternetensuhogaronegocio",tienecontratadounserviciodeinternetensuhogaronegocio);
	f.append("actualproveedordeserviciodeinternet",actualproveedordeserviciodeinternet);
	f.append("OtroproveedorlocalEspecifique",OtroproveedorlocalEspecifique);
	f.append("Quetipodeconexiontienecontratada",Quetipodeconexiontienecontratada);
	f.append("quetansatisfechoesta",quetansatisfechoesta);
	f.append("CualdelossiguientesaspectoseselMASimportante",CualdelossiguientesaspectoseselMASimportante);
	f.append("Quevelocidaddeconexion",Quevelocidaddeconexion);
	f.append("Estariadispuestoacambiarseaunnuevoproveedor",Estariadispuestoacambiarseaunnuevoproveedor);
	f.append("Siunnuevoproveedorabrierauncentro",Siunnuevoproveedorabrierauncentro);
	f.append("estadispuestoapagarmensualmente",estadispuestoapagarmensualmente);

	cargando = true;
	let req = await fetch("/nuevaEncuesta",{
		method: 'POST',
		body: f
	});
	cargando = false;

	if( req.status == 200 ) {
		let resp = await req.json();

		if( resp.res == true ) {
			seccion = 13;
			jsConfetti.addConfetti();
			localStorage.setItem("completo","si");
		}else{
			notyf.error("Ocurrio un error al enviar la encuesta, intentalo de nuevo.");
		}
	}else{
		notyf.error("Ocurrio un error al enviar la encuesta, intentalo de nuevo.");
	}
}

</script>

{#if seccion == 0}
<div class="flex items-center justify-center justify-self-center min-h-screen md:w-3/4 w-full ml-auto mr-auto">
<Section class="m-4 w-full">
  <h2 class="mb-4 text-4xl font-bold text-gray-900 dark:text-white">Encuesta de Mercado para Servicio de Internet<br>(Charallave - C.C. Ciudad Tamanaco)</h2>
  <small><b>Objetivo:</b> Conocer las necesidades y preferencias de conexión a internet de los residentes y visitantes de Charallave, especialmente en relación con el Centro Comercial Ciudad Tamanaco, para el lanzamiento de un nuevo proveedor de servicios.</small>
  <div class="mt-5">
    <div class="grid">

	<div class="flex items-center justify-center">
      <GradientButton onclick={()=>{
		seccion = 1;
	  }} color="cyanToBlue">Iniciar Encuesta</GradientButton>
	</div>

    </div>
  </div>
</Section>
</div>
{/if}

{#if seccion == 1}
<div class="flex items-center justify-center justify-self-center min-h-screen ">
<Section class="m-4 w-full">
  <h2 class="mb-4 text-4xl font-bold text-gray-900 dark:text-white">¿Es usted residente de Charallave?</h2>
  <small>Sección 1: Datos de Perfil</small>
  <div class="mt-5">
    <div class="grid">

	<div class="gap-6 text-4xl" >
		<Radio class="w-[20px] h-[20px]" name="EsustedresidentedeCharallave" value="Si" bind:group={EsustedresidentedeCharallave}>
			<span class="text-2xl">Si</span>
		</Radio>
		<Radio class="w-[20px] h-[20px]" name="EsustedresidentedeCharallave" value="No" bind:group={EsustedresidentedeCharallave}>
			<span class="text-2xl">No</span>
		</Radio>
	</div>
	{#if EsustedresidentedeCharallave=="No"}
 	
	<div class="gap-6 text-4xl pl-8 mt-4" >
		<h3 class="mb-4 text-lg font-bold text-gray-900 dark:text-white">¿Qué tan a menudo visita Charallave/este C.C.?</h3>
		
		<div class="mt-4">
		<Radio class="w-[20px] h-[20px]" name="QuetanamenudovisitaCharallave" value="Diariamente" bind:group={QuetanamenudovisitaCharallave}>
			<span class="text-2xl">Diariamente</span>
		</Radio>
		</div>
		<div class="mt-4">
		<Radio class="w-[20px] h-[20px]" name="QuetanamenudovisitaCharallave" value="Semanalmente" bind:group={QuetanamenudovisitaCharallave}>
			<span class="text-2xl">Semanalmente</span>
		</Radio>
		</div>
		<div class="mt-4">
		<Radio class="w-[20px] h-[20px]" name="QuetanamenudovisitaCharallave" value="Mensualmente" bind:group={QuetanamenudovisitaCharallave}>
			<span class="text-2xl">Mensualmente</span>
		</Radio>
		</div>
	</div>
	{/if}

	{#if EsustedresidentedeCharallave=="Si"}
	<div class="flex items-end justify-end">
      <GradientButton onclick={()=>{
		seccion = 2;
	  }} outline color="cyanToBlue">Siguiente</GradientButton>
	</div>
	{/if}

	{#if EsustedresidentedeCharallave=="No" && QuetanamenudovisitaCharallave.length > 0}
	<div class="flex items-end justify-end">
      <GradientButton onclick={()=>{
		seccion = 2;
	  }} outline color="cyanToBlue">Siguiente</GradientButton>
	</div>
	{/if}

    </div>
  </div>
</Section>
</div>
{/if}


{#if seccion == 2}
<div class="flex items-center justify-center justify-self-center min-h-screen ">
<Section class="m-4 w-full">
  <h2 class="mb-4 text-4xl font-bold text-gray-900 dark:text-white">¿Cuál es su rango de edad?</h2>
  <small></small>
  <div class="mt-5">
    <div class="grid">

	<div class="gap-6 text-4xl" >
		<div class="mt-2">
		<Radio class="w-[20px] h-[20px]" name="Cualessurangodeedad" value="Menos de 18 años" bind:group={Cualessurangodeedad}>
			<span class="text-2xl">Menos de 18 años</span>
		</Radio>
		</div>
		<div class="mt-2">
		<Radio class="w-[20px] h-[20px]" name="Cualessurangodeedad" value="18 - 25 años" bind:group={Cualessurangodeedad}>
			<span class="text-2xl">18 - 25 años</span>
		</Radio>
		</div>
		<div class="mt-2">
		<Radio class="w-[20px] h-[20px]" name="Cualessurangodeedad" value="26 - 35 años" bind:group={Cualessurangodeedad}>
			<span class="text-2xl">26 - 35 años</span>
		</Radio>
		</div>
		<div class="mt-2">
		<Radio class="w-[20px] h-[20px]" name="Cualessurangodeedad" value="36 - 45 años" bind:group={Cualessurangodeedad}>
			<span class="text-2xl">36 - 45 años</span>
		</Radio>
		</div>
		<div class="mt-2">
		<Radio class="w-[20px] h-[20px]" name="Cualessurangodeedad" value="46 - 60 años" bind:group={Cualessurangodeedad}>
			<span class="text-2xl">46 - 60 años</span>
		</Radio>
		</div>
		<div class="mt-2">
		<Radio class="w-[20px] h-[20px]" name="Cualessurangodeedad" value="Más de 60 años" bind:group={Cualessurangodeedad}>
			<span class="text-2xl">Más de 60 años</span>
		</Radio>
		</div>
	</div>

	{#if Cualessurangodeedad.length>0}
	<div class="flex items-end justify-end">
      <GradientButton onclick={()=>{
		seccion = 3;
	  }} outline color="cyanToBlue">Siguiente</GradientButton>
	</div>
	{/if}

    </div>
  </div>
</Section>
</div>
{/if}


{#if seccion == 3}
<div class="flex items-center justify-center justify-self-center min-h-screen ">
<Section class="m-4 w-full">
  <h2 class="mb-4 text-3xl font-bold text-gray-900 dark:text-white">¿Para qué usa principalmente el servicio de internet en su hogar/negocio?</h2>
  <small></small>
  <div class="mt-5">
    <div class="grid">
	
	<div class="gap-6 text-4xl" >
		<div class="rounded-sm border border-gray-200 dark:border-gray-700 bg-white">
			<Checkbox bind:checked={Trabajo} classes={{ div: "w-full p-4" }}>Trabajo / Teletrabajo</Checkbox>
		</div>
		<div class="rounded-sm border border-gray-200 dark:border-gray-700 bg-white">
			<Checkbox bind:checked={Estudios} classes={{ div: "w-full p-4" }}>Estudios / Educación en línea</Checkbox>
		</div>
		<div class="rounded-sm border border-gray-200 dark:border-gray-700 bg-white">
			<Checkbox bind:checked={Entretenimiento} classes={{ div: "w-full p-4" }}>Entretenimiento (Streaming, Redes Sociales, Videojuegos)</Checkbox>
		</div>
		<div class="rounded-sm border border-gray-200 dark:border-gray-700 bg-white">
			<Checkbox bind:checked={Tareas} classes={{ div: "w-full p-4" }}>Tareas básicas (Correo, Banca, Búsqueda de información)</Checkbox>
		</div>
		<div class="rounded-sm border border-gray-200 dark:border-gray-700 bg-white">
			<Checkbox bind:checked={otros} onchange={()=>{
				if(otros==false) otrosEspecifique="";
			}} classes={{ div: "w-full p-4" }}>Otros
				<Input id="otrosEspecifique" bind:value={otrosEspecifique} class="ml-2" onclick={()=>{otros=true;}} placeholder="Especifique"></Input>
			</Checkbox>
			
		</div>
	</div>

	{#if Trabajo || Estudios || Entretenimiento || Tareas || otros }
	<div class="flex items-end justify-end mt-2">
      <GradientButton onclick={()=>{
		if( otros && otrosEspecifique.length <= 0 ) {
			document.getElementById("otrosEspecifique").focus();
			return;
		}

		let listaUsos = [];
		if( Trabajo == true ) {
			listaUsos.push( "Trabajo / Teletrabajo" );
		}
		if( Estudios == true ) {
			listaUsos.push( "Estudios / Educación en línea" );
		}
		if( Entretenimiento == true ) {
			listaUsos.push( "Entretenimiento" );
		}
		if( Tareas == true ) {
			listaUsos.push( "Tareas básicas (Correo, Banca, Búsqueda de información)" );
		}
		if( otros == true ) {
			listaUsos.push( otrosEspecifique );
		}

		paraqueusaelinternetotro = otrosEspecifique;
		paraqueusaelinternet = listaUsos.join(", ");

		seccion = 4;
	  }} outline color="cyanToBlue">Siguiente</GradientButton>
	</div>
	{/if}

    </div>
  </div>
</Section>
</div>
{/if}


{#if seccion == 4}
<div class="flex items-center justify-center justify-self-center min-h-screen ">
<Section class="m-4 w-full">
  <h2 class="mb-4 text-3xl font-bold text-gray-900 dark:text-white">Actualmente, ¿tiene contratado un servicio<br>de internet en su hogar o negocio?</h2>
  <small>Sección 2: Uso y Satisfacción Actual del Servicio</small>
  <div class="mt-5">
    <div class="grid">
	
	<div class="gap-6 text-4xl" >
	
		<Radio class="w-[20px] h-[20px]" name="tienecontratadounserviciodeinternetensuhogaronegocio" value="Si" bind:group={tienecontratadounserviciodeinternetensuhogaronegocio}>
			<span class="text-2xl">Si</span>
		</Radio>
		<Radio class="w-[20px] h-[20px]" name="tienecontratadounserviciodeinternetensuhogaronegocio" value="No" bind:group={tienecontratadounserviciodeinternetensuhogaronegocio}>
			<span class="text-2xl">No</span>
		</Radio>
		
	</div>

	{#if tienecontratadounserviciodeinternetensuhogaronegocio.length }
	<div class="flex items-end justify-end mt-2">
      <GradientButton onclick={()=>{
		if( tienecontratadounserviciodeinternetensuhogaronegocio == "Si" ) {
			seccion = 5;
		}
		if( tienecontratadounserviciodeinternetensuhogaronegocio == "No" ) {
			seccion = 8;
		}
	  }} outline color="cyanToBlue">Siguiente</GradientButton>
	</div>
	{/if}

    </div>
  </div>
</Section>
</div>
{/if}


{#if seccion == 5}
<div class="flex items-center justify-center justify-self-center min-h-screen ">
<Section class="m-4 w-full">
  <h2 class="mb-4 text-3xl font-bold text-gray-900 dark:text-white">¿Quién es su actual proveedor de servicio de internet (ISP)?</h2>
  <small>Sección 2: Uso y Satisfacción Actual del Servicio</small>
  <div class="mt-5">
    <div class="grid">
	
	<div class="gap-6 text-2xl" >
		
		<div class="rounded-sm border border-gray-200 dark:border-gray-700 bg-white p-2">
		<Radio class="w-[20px] h-[20px]" name="actualproveedordeserviciodeinternet" value="CANTV" bind:group={actualproveedordeserviciodeinternet}>
			<span class="text-2xl">CANTV</span>
		</Radio>
		</div>
		<div class="rounded-sm border border-gray-200 dark:border-gray-700 bg-white p-2">
		<Radio class="w-[20px] h-[20px]" name="actualproveedordeserviciodeinternet" value="Movistar" bind:group={actualproveedordeserviciodeinternet}>
			<span class="text-2xl">Movistar</span>
		</Radio>
		</div>
		<div class="rounded-sm border border-gray-200 dark:border-gray-700 bg-white p-2">
		<Radio class="w-[20px] h-[20px]" name="actualproveedordeserviciodeinternet" value="Inter" bind:group={actualproveedordeserviciodeinternet}>
			<span class="text-2xl">Inter</span>
		</Radio>
		</div>
		<div class="rounded-sm border border-gray-200 dark:border-gray-700 bg-white p-2">
		<Radio class="w-[20px] h-[20px]" name="actualproveedordeserviciodeinternet" value="NetUno" bind:group={actualproveedordeserviciodeinternet}>
			<span class="text-2xl">NetUno</span>
		</Radio>
		</div>
		<div class="rounded-sm border border-gray-200 dark:border-gray-700 bg-white p-2">
		<Radio class="w-[20px] h-[20px] grid grid-2" name="actualproveedordeserviciodeinternet" value="Otroproveedorlocal" bind:group={actualproveedordeserviciodeinternet}>
			<span class="text-2xl w-95">Otro Proveedor Local</span>
			<Input id="OtroproveedorlocalEspecifique" bind:value={OtroproveedorlocalEspecifique} class="ml-2" onclick={()=>{actualproveedordeserviciodeinternet="Otroproveedorlocal";}} placeholder="Especifique"></Input>
		</Radio>
		</div>
		<div class="rounded-sm border border-gray-200 dark:border-gray-700 bg-white p-2">
		<Radio class="w-[20px] h-[20px]" name="actualproveedordeserviciodeinternet" value="No estoy seguro/a" bind:group={actualproveedordeserviciodeinternet}>
			<span class="text-2xl">No estoy seguro/a</span>
		</Radio>
		</div>
		
	</div>

	{#if actualproveedordeserviciodeinternet.length > 0 }
	<div class="flex items-end justify-end mt-2">
      <GradientButton onclick={()=>{
		if( actualproveedordeserviciodeinternet == "Otroproveedorlocal" ) {
			if( OtroproveedorlocalEspecifique.length <= 0 ) {
				document.getElementById("OtroproveedorlocalEspecifique").focus();
				return;
			}
		}
		seccion = 6;
	  }} outline color="cyanToBlue">Siguiente</GradientButton>
	</div>
	{/if}

    </div>
  </div>
</Section>
</div>
{/if}


{#if seccion == 6}
<div class="flex items-center justify-center justify-self-center min-h-screen ">
<Section class="m-4 w-full">
  <h2 class="mb-4 text-3xl font-bold text-gray-900 dark:text-white">¿Qué tipo de conexión tiene contratada?</h2>
  <small></small>
  <div class="mt-5">
    <div class="grid">
	
	<div class="gap-6 text-3xl" >
		
		<div class="p-2">
		<Radio class="w-[20px] h-[20px]" name="Quetipodeconexiontienecontratada" value="Fibra Óptica (FTTH)" bind:group={Quetipodeconexiontienecontratada}>
			<span class="text-2xl">Fibra Óptica (FTTH)</span>
		</Radio>
		</div>
		<div class="p-2">
		<Radio class="w-[20px] h-[20px]" name="Quetipodeconexiontienecontratada" value="Cable coaxial (HFC)" bind:group={Quetipodeconexiontienecontratada}>
			<span class="text-2xl">Cable coaxial (HFC)</span>
		</Radio>
		</div>
		<div class="p-2">
		<Radio class="w-[20px] h-[20px]" name="Quetipodeconexiontienecontratada" value="ADSL/Línea telefónica" bind:group={Quetipodeconexiontienecontratada}>
			<span class="text-2xl">ADSL/Línea telefónica</span>
		</Radio>
		</div>
		<div class="p-2">
		<Radio class="w-[20px] h-[20px]" name="Quetipodeconexiontienecontratada" value="Inalámbrico / Radio Enlace" bind:group={Quetipodeconexiontienecontratada}>
			<span class="text-2xl">Inalámbrico / Radio Enlace</span>
		</Radio>
		</div>
		<div class="p-2">
		<Radio class="w-[20px] h-[20px]" name="Quetipodeconexiontienecontratada" value="Datos Móviles (4G/5G)" bind:group={Quetipodeconexiontienecontratada}>
			<span class="text-2xl">Datos Móviles (4G/5G)</span>
		</Radio>
		</div>
		
	</div>

	{#if Quetipodeconexiontienecontratada.length > 0 }
	<div class="flex items-end justify-end mt-2">
      <GradientButton onclick={()=>{
		seccion = 7;
	  }} outline color="cyanToBlue">Siguiente</GradientButton>
	</div>
	{/if}

    </div>
  </div>
</Section>
</div>
{/if}


{#if seccion == 7}
<div class="flex items-center justify-center justify-self-center min-h-screen ">
<Section class="m-4 w-full">
  <h2 class="mb-4 text-3xl font-bold text-gray-900 dark:text-white">En una escala del 1 al 5, ¿qué tan satisfecho<br>está con la CALIDAD/ESTABILIDAD de su servicio actual?</h2>
  <small></small>
  <div class="mt-5">
    <div class="grid">
	
	<div class="gap-6 text-3xl" >
		
		<div class="p-2">
		<Radio class="w-[20px] h-[20px]" name="quetansatisfechoesta" value="1 (Muy insatisfecho)" bind:group={quetansatisfechoesta}>
			<span class="text-2xl">1 (Muy insatisfecho)</span>
		</Radio>
		</div>
		<div class="p-2">
		<Radio class="w-[20px] h-[20px]" name="quetansatisfechoesta" value="2 (Insatisfecho)" bind:group={quetansatisfechoesta}>
			<span class="text-2xl">2 (Insatisfecho)</span>
		</Radio>
		</div>
		<div class="p-2">
		<Radio class="w-[20px] h-[20px]" name="quetansatisfechoesta" value="3 (Neutral)" bind:group={quetansatisfechoesta}>
			<span class="text-2xl">3 (Neutral)</span>
		</Radio>
		</div>
		<div class="p-2">
		<Radio class="w-[20px] h-[20px]" name="quetansatisfechoesta" value="4 (Satisfecho)" bind:group={quetansatisfechoesta}>
			<span class="text-2xl">4 (Satisfecho)</span>
		</Radio>
		</div>
		<div class="p-2">
		<Radio class="w-[20px] h-[20px]" name="quetansatisfechoesta" value="5 (Muy satisfecho)" bind:group={quetansatisfechoesta}>
			<span class="text-2xl">5 (Muy satisfecho)</span>
		</Radio>
		</div>
		
	</div>

	{#if quetansatisfechoesta.length > 0 }
	<div class="flex items-end justify-end mt-2">
      <GradientButton onclick={()=>{
		seccion = 8;
	  }} outline color="cyanToBlue">Siguiente</GradientButton>
	</div>
	{/if}

    </div>
  </div>
</Section>
</div>
{/if}


{#if seccion == 8}
<div class="flex items-center justify-center justify-self-center min-h-screen ">
<Section class="m-4 w-full">
  <h2 class="mb-4 text-3xl font-bold text-gray-900 dark:text-white">¿Cuál de los siguientes aspectos es el MÁS<br>importante para usted al elegir un servicio de internet?</h2>
  <small>Sección 3: Necesidades y Oportunidades del Nuevo Servicio</small>
  <div class="mt-5">
    <div class="grid">
	
	<div class="gap-6 text-3xl" >
		
		<div class="p-2">
		<Radio class="w-[20px] h-[20px]" name="CualdelossiguientesaspectoseselMASimportante" value="Velocidad de subida y bajada (Ancho de banda)" bind:group={CualdelossiguientesaspectoseselMASimportante}>
			<span class="text-2xl">Velocidad de subida y bajada (Ancho de banda)</span>
		</Radio>
		</div>
		<div class="p-2">
		<Radio class="w-[20px] h-[20px]" name="CualdelossiguientesaspectoseselMASimportante" value="Estabilidad y confiabilidad (que no se caiga)" bind:group={CualdelossiguientesaspectoseselMASimportante}>
			<span class="text-2xl">Estabilidad y confiabilidad (que no se caiga)</span>
		</Radio>
		</div>
		<div class="p-2">
		<Radio class="w-[20px] h-[20px]" name="CualdelossiguientesaspectoseselMASimportante" value="Precio de la mensualidad" bind:group={CualdelossiguientesaspectoseselMASimportante}>
			<span class="text-2xl">Precio de la mensualidad</span>
		</Radio>
		</div>
		<div class="p-2">
		<Radio class="w-[20px] h-[20px]" name="CualdelossiguientesaspectoseselMASimportante" value="Calidad del soporte técnico/Atención al cliente" bind:group={CualdelossiguientesaspectoseselMASimportante}>
			<span class="text-2xl">Calidad del soporte técnico/Atención al cliente</span>
		</Radio>
		</div>
		<div class="p-2">
		<Radio class="w-[20px] h-[20px]" name="CualdelossiguientesaspectoseselMASimportante" value="Tecnología (e.g., Fibra Óptica)" bind:group={CualdelossiguientesaspectoseselMASimportante}>
			<span class="text-2xl">Tecnología (e.g., Fibra Óptica)</span>
		</Radio>
		</div>
		
	</div>

	{#if CualdelossiguientesaspectoseselMASimportante.length > 0 }
	<div class="flex items-end justify-end mt-2">
      <GradientButton onclick={()=>{
		seccion = 9;
	  }} outline color="cyanToBlue">Siguiente</GradientButton>
	</div>
	{/if}

    </div>
  </div>
</Section>
</div>
{/if}


{#if seccion == 9}
<div class="flex items-center justify-center justify-self-center min-h-screen ">
<Section class="m-4 w-full">
  <h2 class="mb-4 text-3xl font-bold text-gray-900 dark:text-white">¿Qué velocidad de conexión (en Megabits<br>por segundo - Mbps) le gustaría contratar?</h2>
  <small></small>
  <div class="mt-5">
    <div class="grid">
	
	<div class="gap-6 text-3xl" >
		
		<div class="p-2">
		<Radio class="w-[20px] h-[20px]" name="Quevelocidaddeconexion" value="Menos de 10 Mbps (Uso básico)" bind:group={Quevelocidaddeconexion}>
			<span class="text-2xl">Menos de 10 Mbps (Uso básico)</span>
		</Radio>
		</div>
		<div class="p-2">
		<Radio class="w-[20px] h-[20px]" name="Quevelocidaddeconexion" value="10 - 50 Mbps (Uso moderado)" bind:group={Quevelocidaddeconexion}>
			<span class="text-2xl">10 - 50 Mbps (Uso moderado)</span>
		</Radio>
		</div>
		<div class="p-2">
		<Radio class="w-[20px] h-[20px]" name="Quevelocidaddeconexion" value="51 - 100 Mbps (Streaming HD, teletrabajo)" bind:group={Quevelocidaddeconexion}>
			<span class="text-2xl">51 - 100 Mbps (Streaming HD, teletrabajo)</span>
		</Radio>
		</div>
		<div class="p-2">
		<Radio class="w-[20px] h-[20px]" name="Quevelocidaddeconexion" value="Más de 100 Mbps (Uso intensivo, múltiples dispositivos)" bind:group={Quevelocidaddeconexion}>
			<span class="text-2xl">Más de 100 Mbps (Uso intensivo, múltiples dispositivos)</span>
		</Radio>
		</div>
		<div class="p-2">
		<Radio class="w-[20px] h-[20px]" name="Quevelocidaddeconexion" value="No sé / No me importa la velocidad, sino la estabilidad." bind:group={Quevelocidaddeconexion}>
			<span class="text-2xl">No sé / No me importa la velocidad, sino la estabilidad.</span>
		</Radio>
		</div>
		
	</div>

	{#if Quevelocidaddeconexion.length > 0 }
	<div class="flex items-end justify-end mt-2">
      <GradientButton onclick={()=>{
		seccion = 10;
	  }} outline color="cyanToBlue">Siguiente</GradientButton>
	</div>
	{/if}

    </div>
  </div>
</Section>
</div>
{/if}


{#if seccion == 10}
<div class="flex items-center justify-center justify-self-center min-h-screen ">
<Section class="m-4 w-full">
  <h2 class="mb-4 text-3xl font-bold text-gray-900 dark:text-white">¿Estaría dispuesto/a a cambiarse a un nuevo proveedor<br>que ofrezca Fibra Óptica y atención personalizada en Charallave?</h2>
  <small></small>
  <div class="mt-5">
    <div class="grid">
	
	<div class="gap-6 text-3xl" >
		
		<div class="p-2">
		<Radio class="w-[20px] h-[20px]" name="Estariadispuestoacambiarseaunnuevoproveedor" value="Sí, definitivamente" bind:group={Estariadispuestoacambiarseaunnuevoproveedor}>
			<span class="text-2xl">Sí, definitivamente</span>
		</Radio>
		</div>
		<div class="p-2">
		<Radio class="w-[20px] h-[20px]" name="Estariadispuestoacambiarseaunnuevoproveedor" value="Sí, si el precio es competitivo" bind:group={Estariadispuestoacambiarseaunnuevoproveedor}>
			<span class="text-2xl">Sí, si el precio es competitivo</span>
		</Radio>
		</div>
		<div class="p-2">
		<Radio class="w-[20px] h-[20px]" name="Estariadispuestoacambiarseaunnuevoproveedor" value="Quizás, necesito más información" bind:group={Estariadispuestoacambiarseaunnuevoproveedor}>
			<span class="text-2xl">Quizás, necesito más información</span>
		</Radio>
		</div>
		<div class="p-2">
		<Radio class="w-[20px] h-[20px]" name="Estariadispuestoacambiarseaunnuevoproveedor" value="No, estoy satisfecho con mi proveedor actual" bind:group={Estariadispuestoacambiarseaunnuevoproveedor}>
			<span class="text-2xl">No, estoy satisfecho con mi proveedor actual</span>
		</Radio>
		</div>
		
	</div>

	{#if Estariadispuestoacambiarseaunnuevoproveedor.length > 0 }
	<div class="flex items-end justify-end mt-2">
      <GradientButton onclick={()=>{
		seccion = 11;
	  }} outline color="cyanToBlue">Siguiente</GradientButton>
	</div>
	{/if}

    </div>
  </div>
</Section>
</div>
{/if}


{#if seccion == 11}
<div class="flex items-center justify-center justify-self-center min-h-screen ">
<Section class="m-4 w-full">
  <h2 class="mb-4 text-3xl font-bold text-gray-900 dark:text-white">Si un nuevo proveedor abriera un centro de atención al cliente<br>en el C.C. Ciudad Tamanaco, ¿qué tan útil le resultaría?</h2>
  <small></small>
  <div class="mt-5">
    <div class="grid">
	
	<div class="gap-6 text-3xl" >
		
		<div class="p-2">
		<Radio class="w-[20px] h-[20px]" name="Siunnuevoproveedorabrierauncentro" value="Muy útil, es una excelente ubicación." bind:group={Siunnuevoproveedorabrierauncentro}>
			<span class="text-2xl">Muy útil, es una excelente ubicación.</span>
		</Radio>
		</div>
		<div class="p-2">
		<Radio class="w-[20px] h-[20px]" name="Siunnuevoproveedorabrierauncentro" value="Algo útil, me da confianza." bind:group={Siunnuevoproveedorabrierauncentro}>
			<span class="text-2xl">Algo útil, me da confianza.</span>
		</Radio>
		</div>
		<div class="p-2">
		<Radio class="w-[20px] h-[20px]" name="Siunnuevoproveedorabrierauncentro" value="Poco útil, prefiero la atención remota." bind:group={Siunnuevoproveedorabrierauncentro}>
			<span class="text-2xl">Poco útil, prefiero la atención remota.</span>
		</Radio>
		</div>
		<div class="p-2">
		<Radio class="w-[20px] h-[20px]" name="Siunnuevoproveedorabrierauncentro" value="Indiferente." bind:group={Siunnuevoproveedorabrierauncentro}>
			<span class="text-2xl">Indiferente.</span>
		</Radio>
		</div>
		
	</div>

	{#if Siunnuevoproveedorabrierauncentro.length > 0 }
	<div class="flex items-end justify-end mt-2">
      <GradientButton onclick={()=>{
		seccion = 12;
	  }} outline color="cyanToBlue">Siguiente</GradientButton>
	</div>
	{/if}

    </div>
  </div>
</Section>
</div>
{/if}


{#if seccion == 12}
<div class="flex items-center justify-center justify-self-center min-h-screen ">
<Section class="m-4 w-full">
  <h2 class="mb-4 text-3xl font-bold text-gray-900 dark:text-white">¿Qué monto (aproximado) está dispuesto a pagar mensualmente por un servicio<br>de internet de alta calidad y estable (e.j., más de 50 Mbps)?</h2>
  <small></small>
  <div class="mt-5">
    <div class="grid">
	
	<div class="gap-6 text-3xl" >
		
		<div class="p-2">
		<Radio class="w-[20px] h-[20px]" name="estadispuestoapagarmensualmente" value="Menos de $20" bind:group={estadispuestoapagarmensualmente}>
			<span class="text-2xl">Menos de $20</span>
		</Radio>
		</div>
		<div class="p-2">
		<Radio class="w-[20px] h-[20px]" name="estadispuestoapagarmensualmente" value="$20 - $35" bind:group={estadispuestoapagarmensualmente}>
			<span class="text-2xl">$20 - $35</span>
		</Radio>
		</div>
		<div class="p-2">
		<Radio class="w-[20px] h-[20px]" name="estadispuestoapagarmensualmente" value="$36 - $50" bind:group={estadispuestoapagarmensualmente}>
			<span class="text-2xl">$36 - $50</span>
		</Radio>
		</div>
		<div class="p-2">
		<Radio class="w-[20px] h-[20px]" name="estadispuestoapagarmensualmente" value="Más de $50" bind:group={estadispuestoapagarmensualmente}>
			<span class="text-2xl">Más de $50</span>
		</Radio>
		</div>
		
	</div>

	{#if estadispuestoapagarmensualmente.length > 0 }
	<div class="flex items-end justify-end mt-2">
      <GradientButton onclick={()=>{
		EnviarEncuesta();
	  }} color="lime">Completar Encuesta 
	  {#if cargando}
	  <Spinner size="8" />
	  {/if} 
	</GradientButton>
	</div>
	{/if}

    </div>
  </div>
</Section>
</div>
{/if}


{#if seccion == 13}
<div class="flex items-center justify-center justify-self-center min-h-screen ">
<Section class="m-4 w-full">
  <h2 class="mb-4 text-3xl font-bold text-gray-900 dark:text-white text-center">¡¡🎉🎉 Felicidades Has Completado La Encuesta!!</h2>
  <small class="flex justify-center text-2xl">Muchas gracias por participar 👌</small>
  <div class="mt-5">
    <div class="grid">
	
    </div>
  </div>
</Section>
</div>
{/if}