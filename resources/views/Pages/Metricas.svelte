<script>
    import { onMount, onDestroy } from 'svelte';
    import { Notyf } from 'notyf';
    let notyf = new Notyf();
    let { csrf, auth, children } = $props();
    import { Sidebar, SidebarGroup, Badge, Img, Input, Fileupload, Label, Helper, SidebarItem, Spinner, SidebarButton, Avatar, Dropdown, DropdownItem, DropdownGroup, DropdownHeader, uiHelpers, Navbar, NavBrand, NavHamburger, NavUl, NavLi, Button, Modal } from "flowbite-svelte";
    import Dashboard from './Dashboard.svelte';
    import DataTable from 'datatables.net-dt';
    import * as echarts from 'echarts';

    let cargando = $state(false);
    let datos = $state([]);

    let paraqueusaelinternetOtros = $state([]);
    let actualproveedordeserviciodeinternetOtros = $state([]);

    async function obtenerGrafica () {

        cargando = true;
        let req = await fetch("/Grafica");
        cargando = false;

        if( req.status == 200 ) {
            let resp = await req.json();

            if( resp.res == true ) {
                
                paraqueusaelinternetOtros = resp.msg.paraqueusaelinternetOtros;
                console.log( resp.msg.paraqueusaelinternetOtros );
                actualproveedordeserviciodeinternetOtros = resp.msg.actualproveedordeserviciodeinternetOtros;
                console.log( resp.msg.actualproveedordeserviciodeinternetOtros );

                datos = [
                    {
                        label: 'Es usted residente de Charallave: Si',
                        data: [resp.msg.EsustedresidentedeCharallaveSi]
                    },
                    {
                        label: 'Es usted residente de Charallave: No',
                        data: [resp.msg.EsustedresidentedeCharallaveNo]
                    },
                    {
                        label: 'Que tan amenudo visita Charallave: Diariamente',
                        data: [resp.msg.QuetanamenudovisitaCharallaveDiariamente]
                    },
                    {
                        label: 'Que tan amenudo visita Charallave: Semanalmente',
                        data: [resp.msg.QuetanamenudovisitaCharallaveSemanalmente]
                    },
                    {
                        label: 'Que tan amenudo visita Charallave: Mensualmente',
                        data: [resp.msg.QuetanamenudovisitaCharallaveMensualmente]
                    },
                    {
                        label: 'Cual es su rango de edad: Menos de 18',
                        data: [resp.msg.CualessurangodeedadMenosde18]
                    },
                    {
                        label: 'Cual es su rango de edad: 18 a 25',
                        data: [resp.msg.Cualessurangodeedad18_25]
                    },
                    {
                        label: 'Cual es su rango de edad: 26 a 35',
                        data: [resp.msg.Cualessurangodeedad26_35]
                    },
                    {
                        label: 'Cual es su rango de edad: 36 a 45',
                        data: [resp.msg.Cualessurangodeedad36_45]
                    },
                    {
                        label: 'Cual es su rango de edad: 46 a 60',
                        data: [resp.msg.Cualessurangodeedad46_60]
                    },
                    {
                        label: 'Cual es su rango de edad: Mas de 60',
                        data: [resp.msg.CualessurangodeedadMasde60]
                    },
                    {
                        label: 'Para que usa el internet: Trabajo / Teletrabajo',
                        data: [resp.msg.paraqueusaelinternetTrabajo]
                    },
                    {
                        label: 'Para que usa el internet: Estudios / Educación en línea',
                        data: [resp.msg.paraqueusaelinternetEstudios]
                    },
                    {
                        label: 'Para que usa el internet: Entretenimiento (Streaming, Redes Sociales, Videojuegos)',
                        data: [resp.msg.paraqueusaelinternetEntretenimiento]
                    },
                    {
                        label: 'Para que usa el internet: Tareas básicas (Correo, Banca, Búsqueda de información)',
                        data: [resp.msg.paraqueusaelinternetTareas]
                    },
                    {
                        label: 'Tiene contratado un servicio de internet en su hogar o negocio: Si',
                        data: [resp.msg.tienecontratadounserviciodeinternetensuhogaronegocioSi]
                    },
                    {
                        label: 'Tiene contratado un servicio de internet en su hogar o negocio: No',
                        data: [resp.msg.tienecontratadounserviciodeinternetensuhogaronegocioNo]
                    },
                    {
                        label: 'Actual proveedor de servicio de internet: CANTV',
                        data: [resp.msg.actualproveedordeserviciodeinternetCANTV]
                    },
                    {
                        label: 'Actual proveedor de servicio de internet: Movistar',
                        data: [resp.msg.actualproveedordeserviciodeinternetMovistar]
                    },
                    {
                        label: 'Actual proveedor de servicio de internet: Inter',
                        data: [resp.msg.actualproveedordeserviciodeinternetInter]
                    },
                    {
                        label: 'Actual proveedor de servicio de internet: NetUno',
                        data: [resp.msg.actualproveedordeserviciodeinternetNetUno]
                    },
                    {
                        label: 'Actual proveedor de servicio de internet: Otro proveedor local',
                        data: [resp.msg.actualproveedordeserviciodeinternetOtroproveedorlocal]
                    },
                    {
                        label: 'Actual proveedor de servicio de internet: No estoy seguro',
                        data: [resp.msg.actualproveedordeserviciodeinternetNoestoyseguro]
                    },
                    {
                        label: 'Que tipo de conexion tiene contratada: Fibra Óptica (FTTH)',
                        data: [resp.msg.QuetipodeconexiontienecontratadaFibra]
                    },
                    {
                        label: 'Que tipo de conexion tiene contratada: Cable coaxial (HFC)',
                        data: [resp.msg.QuetipodeconexiontienecontratadaCable]
                    },
                    {
                        label: 'Que tipo de conexion tiene contratada: ADSL/Línea telefónica',
                        data: [resp.msg.QuetipodeconexiontienecontratadaADSL]
                    },
                    {
                        label: 'Que tipo de conexion tiene contratada: Inalámbrico / Radio Enlace',
                        data: [resp.msg.QuetipodeconexiontienecontratadaInalambrico]
                    },
                    {
                        label: 'Que tipo de conexion tiene contratada: Datos Móviles (4G/5G)',
                        data: [resp.msg.QuetipodeconexiontienecontratadaDatos]
                    },
                    {
                        label: 'Que tan satisfecho esta con su servicio actual: 1 (Muy insatisfecho)',
                        data: [resp.msg.quetansatisfechoesta1]
                    },
                    {
                        label: 'Que tan satisfecho esta con su servicio actual: 2 (Insatisfecho)',
                        data: [resp.msg.quetansatisfechoesta2]
                    },
                    {
                        label: 'Que tan satisfecho esta con su servicio actual: 3 (Neutral)',
                        data: [resp.msg.quetansatisfechoesta3]
                    },
                    {
                        label: 'Que tan satisfecho esta con su servicio actual: 4 (Satisfecho)',
                        data: [resp.msg.quetansatisfechoesta4]
                    },
                    {
                        label: 'Que tan satisfecho esta con su servicio actual: 5 (Muy satisfecho)',
                        data: [resp.msg.quetansatisfechoesta5]
                    },
                    {
                        label: 'Cual aspecto es el MAS importante para usted: Velocidad',
                        data: [resp.msg.CualdelossiguientesaspectoseselMASimportanteVelocidad]
                    },
                    {
                        label: 'Cual aspecto es el MAS importante para usted: Estabilidad',
                        data: [resp.msg.CualdelossiguientesaspectoseselMASimportanteEstabilidad]
                    },
                    {
                        label: 'Cual aspecto es el MAS importante para usted: Precio',
                        data: [resp.msg.CualdelossiguientesaspectoseselMASimportantePrecio]
                    },
                    {
                        label: 'Cual aspecto es el MAS importante para usted: Calidad del soporte técnico',
                        data: [resp.msg.CualdelossiguientesaspectoseselMASimportanteCalidad]
                    },
                    {
                        label: 'Cual aspecto es el MAS importante para usted: Tecnología (e.g., Fibra Óptica)',
                        data: [resp.msg.CualdelossiguientesaspectoseselMASimportanteTecnologia]
                    },
                    {
                        label: 'Que velocidad de conexion le gustaría contratar: Menos de 10Mbps',
                        data: [resp.msg.QuevelocidaddeconexionMenosde10Mbps]
                    },
                    {
                        label: 'Que velocidad de conexion le gustaría contratar: 10 a 50Mbps',
                        data: [resp.msg.Quevelocidaddeconexion10_50Mbps]
                    },
                    {
                        label: 'Que velocidad de conexion le gustaría contratar: 51 a 100Mbps',
                        data: [resp.msg.Quevelocidaddeconexion51_100Mbps]
                    },
                    {
                        label: 'Que velocidad de conexion le gustaría contratar: Mas de 100Mbps',
                        data: [resp.msg.QuevelocidaddeconexionMasde100Mbps]
                    },
                    {
                        label: 'Estaria dispuesto a cambiarse a un nuevo proveedor: si, definitivamente',
                        data: [resp.msg.Estariadispuestoacambiarseaunnuevoproveedordefinitivamente]
                    },
                    {
                        label: 'Estaria dispuesto a cambiarse a un nuevo proveedor: si el precio es competitivo',
                        data: [resp.msg.Estariadispuestoacambiarseaunnuevoproveedorsielprecio]
                    },
                    {
                        label: 'Estaria dispuesto a cambiarse a un nuevo proveedor: Quizas',
                        data: [resp.msg.EstariadispuestoacambiarseaunnuevoproveedorQuizas]
                    },
                    {
                        label: 'Si un nuevo proveedor abriera un centro seria: Muy util',
                        data: [resp.msg.SiunnuevoproveedorabrierauncentroMuyutil]
                    },
                    {
                        label: 'Si un nuevo proveedor abriera un centro seria: Algo util',
                        data: [resp.msg.SiunnuevoproveedorabrierauncentroAlgoutil]
                    },
                    {
                        label: 'Si un nuevo proveedor abriera un centro seria: Poco util',
                        data: [resp.msg.SiunnuevoproveedorabrierauncentroPocoutil]
                    },
                    {
                        label: 'Si un nuevo proveedor abriera un centro seria: Indiferente',
                        data: [resp.msg.SiunnuevoproveedorabrierauncentroIndiferente]
                    },
                    {
                        label: 'Esta dispuesto a pagar mensualmente: Menos de 20',
                        data: [resp.msg.estadispuestoapagarmensualmenteMenosde20]
                    },
                    {
                        label: 'Esta dispuesto a pagar mensualmente: 20 a 35',
                        data: [resp.msg.estadispuestoapagarmensualmente20_35]
                    },
                    {
                        label: 'Esta dispuesto a pagar mensualmente: 36 a 50',
                        data: [resp.msg.estadispuestoapagarmensualmente36_50]
                    },
                    {
                        label: 'Esta dispuesto a pagar mensualmente: Mas de 50',
                        data: [resp.msg.estadispuestoapagarmensualmenteMasde50]
                    }
                ];


            // Transformar a formato ECharts
            const transformedData = datos.map(item => ({
                name: item.label,
                value: item.data[0]
            }));

            // Separar labels y valores para ECharts
            const labels = transformedData.map(item => item.name);
            const values = transformedData.map(item => item.value);
            // Inicializar gráfica
            const chart = echarts.init(document.getElementById('estadisticas'));

            chart.setOption({
                title: {
                    text: 'Metricas de todas las encuestas',
                    left: 'center',
                    textStyle: {
                        fontSize: 16,
                        fontWeight: 'bold'
                    }
                },
                tooltip: {
                    trigger: 'axis',
                    axisPointer: {
                        type: 'shadow'
                    },
                    formatter: function (params) {
                        const data = params[0];
                        return `
                            <strong>${data.name}</strong><br/>
                            Cantidad: <b>${data.value}</b> respuestas
                        `;
                    }
                },
                grid: {
                    left: '3%',
                    right: '4%',
                    bottom: '15%',
                    top: '15%',
                    containLabel: true
                },
                xAxis: {
                    type: 'category',
                    data: labels,
                    axisLabel: {
                        rotate: 45,
                        fontSize: 10,
                        interval: 0, // Mostrar todas las etiquetas
                        formatter: function (value) {
                            // Acortar labels largos para mejor visualización
                            if (value.length > 30) {
                                return value.substring(0, 30) + '...';
                            }
                            return value;
                        }
                    },
                    axisTick: {
                        alignWithLabel: true
                    }
                },
                yAxis: {
                    type: 'value',
                    name: 'Cantidad de Respuestas',
                    nameLocation: 'end',
                    nameTextStyle: {
                        padding: [0, 0, 0, 10]
                    }
                },
                series: [{
                    name: 'Respuestas',
                    type: 'bar',
                    data: values,
                    itemStyle: {
                        color: function(params) {
                            // Esquema de colores alternantes para mejor legibilidad
                            const colors = [
                                '#5470c6', '#91cc75', '#fac858', '#ee6666', 
                                '#73c0de', '#3ba272', '#fc8452', '#9a60b4'
                            ];
                            return colors[params.dataIndex % colors.length];
                        },
                        borderRadius: [2, 2, 0, 0]
                    },
                    emphasis: {
                        itemStyle: {
                            shadowBlur: 10,
                            shadowOffsetX: 0,
                            shadowColor: 'rgba(0, 0, 0, 0.5)'
                        }
                    },
                    label: {
                        show: true,
                        position: 'top',
                        fontSize: 10,
                        formatter: '{c}' // Mostrar el valor encima de cada barra
                    }
                }],
                dataZoom: [
                    {
                        type: 'inside',
                        xAxisIndex: 0,
                        start: 0,
                        end: 50, // Mostrar ~50% inicialmente
                        zoomLock: false
                    },
                    {
                        type: 'slider',
                        xAxisIndex: 0,
                        start: 0,
                        end: 50,
                        height: 20,
                        bottom: 0,
                        brushStyle: {
                            color: 'rgba(84, 112, 198, 0.2)'
                        }
                    }
                ]
            });

            // Redimensionar al cambiar tamaño de ventana
            window.addEventListener('resize', function() {
                chart.resize();
            });

            datos.sort((a, b) => {
                const valorA = a.data[0] || 0;
                const valorB = b.data[0] || 0;
                return valorB - valorA;
            });

            }else{
                notyf.error("Ocurrio un error al obtener las estadisticas.");
            }
        }else{
            notyf.error("Ocurrio un error al obtener las estadisticas.");
        }
    }

    onMount( () => {

        obtenerGrafica();

    } );

</script>

<Dashboard {csrf} {auth} >

    <div id="estadisticas-container" style="width: 100%; min-height: 600px;">
        <div id="estadisticas" style="width: 100%; height: 600px;"></div>
    </div>

    <div class="p-2 mt-4">
        <b>Para que usa el internet:</b> Defina Otros
    </div>
    <div class="p-2 border shadow">
        {#each paraqueusaelinternetOtros as item }
            {#if item.length > 0}
            <Badge class="text-2xl">{item}</Badge>
            {/if}
        {/each}
    </div>

    <div class="p-2 mt-4">
        <b>Actual proveedor de servicio de internet:</b> Defina Otros
    </div>
    <div class="p-2 border shadow mb-8">
        {#each actualproveedordeserviciodeinternetOtros as item}
            {#if item.length > 0}
            <Badge class="text-2xl">{item}</Badge>
            {/if}
        {/each}
    </div>

    <div class="my-4">
        {#each datos as item}
            <p class="mt-4 p-2 bg-white m-2 shadow"><b>{item.label}:</b> {item.data[0]} Respuestas</p>
        {/each}
    </div>

</Dashboard>

{#if cargando}
    <div class="z-[9999] flex fixed top-[0px] left-[0px] w-full min-h-screen items-center content-center justify-center">
        <div class="fixed top-[0px] left-[0px] bg-black w-full min-h-screen opacity-50"></div>
        <Spinner size="12" class="opacity-100 m-auto" />
    </div>
{/if} 
