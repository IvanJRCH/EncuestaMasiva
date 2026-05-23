<script>
  import { Section, Register } from "flowbite-svelte-blocks";
  import { Button, Checkbox, Label, Input } from "flowbite-svelte";
  import { onMount } from 'svelte';
  import { Notyf } from 'notyf';
  let notyf = new Notyf();
  let { csrf } = $props();
  
  onMount(()=>{
    let form = document.getElementById("entrar");
    form.addEventListener("submit",async (e) => {
        e.preventDefault();

        let formdata = new FormData(form);

        let r = await fetch(form.action,{
            method: form.method,
            body: formdata
        });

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
        window.location.href='/Metricas';
    });
  });

</script>

<div class="bg-[url('/fondo1.jpg')] bg-no-repeat bg-cover flex flex-col min-h-screen items-center justify-center">

<Section name="login">
  <Register href="#">
    <div class="space-y-4 p-6 sm:p-8 md:space-y-6">
      <form id="entrar" class="flex flex-col space-y-6" method="post" action="/login">
        <input type="hidden" name="_token" value={csrf} />
        <h3 class="p-0 text-xl font-medium text-gray-900 dark:text-white text-center">Entrar</h3>
        <Label class="space-y-2">
          <span>Correo</span>
          <Input type="email" name="correo" placeholder="nombre@gmail.com" required />
        </Label>
        <Label class="space-y-2">
          <span>Contraseña</span>
          <Input type="password" name="password" placeholder="•••••" required />
        </Label>
        <Button type="submit" class="w-full1">Entrar</Button>
        <!--
        <p class="text-sm font-light text-gray-500 dark:text-gray-400">
          ¿No tienes cuenta? <a href="/" class="text-primary-600 dark:text-primary-500 font-medium hover:underline">Registrarce</a>
        </p>
        -->
      </form>
    </div>
  </Register>
</Section>

</div>