<script>
  import { onMount } from 'svelte';
  import { Notyf } from 'notyf';
  let notyf = new Notyf();
  let { csrf, auth, children } = $props();
  import { Sidebar, SidebarGroup, SidebarItem, Spinner, SidebarButton, Avatar, Dropdown, DropdownItem, DropdownGroup, DropdownHeader, uiHelpers, Navbar, NavBrand, NavHamburger, NavUl, NavLi, Button } from "flowbite-svelte";
  let activeUrl = $state("/");
  import { ChartOutline, GridSolid, MailBoxSolid, UserSolid } from "flowbite-svelte-icons";
  const spanClass = "flex-1 ms-3 whitespace-nowrap";

  const sidebarEx1 = [
    {
      label: "Metricas",
      href: "/Metricas",
      icon: ChartOutline,
      subContent: ""
    }
  ];
  const demoSidebarUi = uiHelpers();
  let isDemoOpen = $state(false);
  const closeDemoSidebar = demoSidebarUi.close;
  $effect(() => {
    isDemoOpen = demoSidebarUi.isOpen;
    activeUrl = "/";
  });

  let cargando = $state(false);

  onMount(()=>{
   

  });

    async function salir() {
        let formdata = new FormData();
        formdata.append('_token',csrf);

        cargando = true;
        let r = await fetch('/logout',{
            method: 'post',
            body:formdata
        });
        cargando = false;

        let d = await r.json();

        if( r.status !== 200 ) {
            notyf.error( {
                message: d.msg,
                dismissible: true,
                duration: 5000
            } );
            return;
        }

        notyf.success( {
            message: d.msg,
            dismissible: true,
            duration: 5000
        } );

        window.location.href='/login';
    }

</script>

<header>
<Navbar class="fixed z-9999 bg-white shadow">
    <NavBrand href="/">
      <img src="logo1.png" class="mr-3 h-6 sm:h-9" alt="Flowbite Logo" />
      <span class="self-center text-xl font-semibold whitespace-nowrap dark:text-white">Encuesta Masiva</span>
    </NavBrand>
    <div class="flex items-center lg:order-2">
        <Avatar id="user-drop" src="usuario.png" class="cursor-pointer mr-[20px] hidden md:block" />
        <Dropdown triggeredBy="#user-drop">
        <DropdownHeader>
            <span class="block text-sm">{auth.name}</span>
            <span class="block truncate text-sm font-medium">{auth.email}</span>
        </DropdownHeader>
        <DropdownGroup>
            <DropdownItem><button class="cursor-pointer" onclick={()=>{
                salir();
            }}>Cerrar Sesion</button></DropdownItem>
        </DropdownGroup>
        </Dropdown>
      <SidebarButton onclick={demoSidebarUi.toggle} class="mb-2" />
    </div>
</Navbar>
</header>

<div class="relative">
  <Sidebar {activeUrl} backdrop={false} isOpen={isDemoOpen} closeSidebar={closeDemoSidebar} params={{ x: -50, duration: 50 }} class="z-99 h-full" position="fixed" classes={{ nonactive: "p-2", active: "p-2" }}>
    <div class="h-[80px]"></div>
    <SidebarGroup>
      {#each sidebarEx1 as { label, href, icon: Icon, subContent }}
        <SidebarItem {label} {href} {spanClass}>
          {#snippet icon()}
            <Icon class="h-5 w-5 text-gray-500 transition duration-75 group-hover:text-gray-900 dark:text-gray-400 dark:group-hover:text-white"></Icon>
          {/snippet}
          {#snippet subtext()}
            <span class="ms-3 inline-flex items-center justify-center rounded-full bg-gray-200 px-2 text-sm font-medium text-gray-800 dark:bg-gray-700 dark:text-gray-300">
              {subContent}
            </span>
          {/snippet}
        </SidebarItem>
      {/each}
    </SidebarGroup>
  </Sidebar>
  <div class="min-h-screen overflow-auto px-4 md:ml-64">
    <div class="h-[80px]"></div>
    <div class="rounded-lg border-2 border-dashed border-gray-200 p-4 dark:border-gray-700 w-full">
      {@render children?.()}
    </div>
  </div>
</div>

{#if cargando}
    <div class="z-[9999] flex fixed top-[0px] left-[0px] w-full min-h-screen items-center content-center justify-center">
        <div class="fixed top-[0px] left-[0px] bg-black w-full min-h-screen opacity-50"></div>
        <Spinner size="12" class="opacity-100 m-auto" />
    </div>
{/if} 

