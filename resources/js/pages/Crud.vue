<script setup lang="ts">
import { router, useForm } from '@inertiajs/vue3';
import { computed, ref, watch } from 'vue';

interface Empleado {
    idempleado: number;
    nombre: string;
    primer_apellido: string;
    segundo_apellido: string | null;
    email: string;
    idcargo: number;
    idnivel: number;
    fecha_contratacion: string;
    foto: string | null;
    cargo?: { nombre_cargo: string };
    nivel?: { nivel: string; salario: number };
}

const props = defineProps<{
    empleados: Empleado[];
    cargos: Array<{
        idcargo: number;
        nombre_cargo: string;
    }>;
    niveles: Array<{
        idnivel: number;
        idcargo: number;
        nivel: string;
        salario: number;
    }>;
}>();

const mostrarModal = ref(false);
const editandoId = ref<number | null>(null);
const errorFoto = ref('');

const form = useForm({
    nombre: '',
    primer_apellido: '',
    segundo_apellido: '',
    email: '',
    idcargo: '' as number | '',
    idnivel: '' as number | '',
    fecha_contratacion: '',
    foto: null as File | null,
});

// Filtra solo los 2 niveles correspondientes al cargo seleccionado
const nivelesFiltrados = computed(() => {
    if (!form.idcargo) return [];
    return props.niveles.filter((n) => n.idcargo === Number(form.idcargo));
});

// Reinicia el nivel solo si el usuario cambia manualmente de cargo
watch(
    () => form.idcargo,
    (nuevoCargo, cargoAnterior) => {
        if (cargoAnterior !== '' && nuevoCargo !== cargoAnterior) {
            form.idnivel = '';
        }
    }
);

// Abre el modal vacío para Agregar
const abrirModal = () => {
    editandoId.value = null;
    form.reset();
    form.clearErrors();
    errorFoto.value = '';
    mostrarModal.value = true;
};

// Abre el modal precargado con los datos del empleado para Editar
const abrirModalEditar = (empleado: Empleado) => {
    editandoId.value = empleado.idempleado;
    form.clearErrors();
    errorFoto.value = '';

    form.nombre = empleado.nombre;
    form.primer_apellido = empleado.primer_apellido;
    form.segundo_apellido = empleado.segundo_apellido ?? '';
    form.email = empleado.email;
    form.idcargo = empleado.idcargo;
    form.idnivel = empleado.idnivel;
    form.fecha_contratacion = empleado.fecha_contratacion;
    form.foto = null;

    mostrarModal.value = true;
};

const cerrarModal = () => {
    mostrarModal.value = false;
    editandoId.value = null;
    form.reset();
    errorFoto.value = '';
};

const seleccionarFoto = (event: Event) => {
    const input = event.target as HTMLInputElement;
    const archivo = input.files?.[0];
    errorFoto.value = '';

    if (!archivo) {
        form.foto = null;
        return;
    }

    if (archivo.size > 2 * 1024 * 1024) {
        errorFoto.value = 'La foto no debe pesar más de 2 MB.';
        input.value = '';
        form.foto = null;
        return;
    }

    form.foto = archivo;
};

// Guarda nuevo empleado o actualiza el existente según editandoId
const guardarEmpleado = () => {
    if (editandoId.value) {
        form.post(`/empleados/${editandoId.value}`, {
            forceFormData: true,
            onSuccess: () => cerrarModal(),
        });
    } else {
        form.post('/empleados', {
            forceFormData: true,
            onSuccess: () => cerrarModal(),
        });
    }
};

// Elimina el empleado usando SoftDelete
const eliminarEmpleado = (empleado: Empleado) => {
    if (confirm(`¿Seguro que deseas eliminar a ${empleado.nombre} ${empleado.primer_apellido}?`)) {
        router.delete(`/empleados/${empleado.idempleado}`);
    }
};
</script>


<template>
  <div class="w-full bg-black flex items-center justify-center min-h-screen p-2">
    <div class="container max-w-8xl">
      <div class="bg-white rounded-xl shadow-md overflow-hidden">
        <!-- Encabezado y botón -->
        <div class="p-6 border-b border-gray-200">
          <div class="flex flex-col md:flex-row md:items-center md:justify-between">
            <div>
              <h2 class="text-xl font-bold text-gray-800">Registro de Empleados</h2>
            </div>
            <div class="mt-4 md:mt-0">
              <button
                @click="abrirModal"
                type="button"
                class="bg-indigo-600 hover:bg-indigo-700 text-white font-medium py-2 px-4 rounded-lg transition duration-150 ease-in-out cursor-pointer"
              >
                Agregar Empleado
              </button>
            </div>
          </div>
        </div>
        
        <!-- Tabla -->
        <div class="overflow-x-auto">
          <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
              <tr>
                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nombre</th>
                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Primer apellido</th>
                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Segundo apellido</th>
                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Cargo</th>
                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Salario</th>
                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Fecha de contratación</th>
                <th scope="col" class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Acciones</th>
              </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
              <tr 
                v-for="empleado in empleados" 
                :key="empleado.idempleado" 
                class="hover:bg-gray-50 transition-colors duration-150"
              >
                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ empleado.nombre }}</td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ empleado.primer_apellido }}</td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ empleado.segundo_apellido }}</td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ empleado.email }}</td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 capitalize">{{ empleado.cargo?.nombre_cargo }}</td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">${{ empleado.nivel?.salario }}</td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ empleado.fecha_contratacion }}</td>
                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                  <a 
                    v-if="empleado.foto" 
                    :href="`/storage/${empleado.foto}`" 
                    target="_blank" 
                    class="text-gray-600 hover:text-gray-900 mr-3"
                  >
                    Ver foto
                  </a>
                  <button @click="abrirModalEditar(empleado)" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-full mr-3">
                    Editar
                  </button>
                  <button @click="eliminarEmpleado(empleado)" class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded-full">
                    Eliminar
                  </button>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>
       <!-- Formulario Modal Emergente -->
    <div
      v-if="mostrarModal"
      class="fixed inset-0 z-50 flex items-center justify-center bg-black/70 p-4 overflow-y-auto"
    >
      <div class="bg-white rounded-xl shadow-xl w-full max-w-lg overflow-hidden my-8">
        <!-- Encabezado -->
        <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center">
          <h3 class="uppercase tracking-wide text-gray-800 text-sm font-bold">Agregar Empleado</h3>
          <button
            @click="cerrarModal"
            type="button"
            class="text-gray-400 hover:text-gray-600 text-2xl leading-none cursor-pointer"
          >
            &times;
          </button>
        </div>

        <form @submit.prevent="guardarEmpleado" class="w-full max-w-lg p-6">
          <!-- Fila 1: Nombre y Primer Apellido -->
          <div class="flex flex-wrap -mx-3 mb-6">
            <div class="w-full md:w-1/2 px-3 mb-6 md:mb-0">
              <label class="block uppercase tracking-wide text-gray-700 text-xs font-bold mb-2" for="nombre">
                Nombre *
              </label>
              <input
                v-model="form.nombre"
                id="nombre"
                type="text"
                placeholder="Carlos"
                required
                :class="[
                  'appearance-none block w-full bg-gray-200 text-gray-700 border rounded py-3 px-4 mb-2 leading-tight focus:outline-none focus:bg-white',
                  form.errors.nombre ? 'border-red-500' : 'border-gray-200 focus:border-gray-500'
                ]"
              />
              <p v-if="form.errors.nombre" class="text-red-500 text-xs italic">{{ form.errors.nombre }}</p>
            </div>

            <div class="w-full md:w-1/2 px-3">
              <label class="block uppercase tracking-wide text-gray-700 text-xs font-bold mb-2" for="primer_apellido">
                Primer Apellido *
              </label>
              <input
                v-model="form.primer_apellido"
                id="primer_apellido"
                type="text"
                placeholder="Mendoza"
                required
                :class="[
                  'appearance-none block w-full bg-gray-200 text-gray-700 border rounded py-3 px-4 mb-2 leading-tight focus:outline-none focus:bg-white',
                  form.errors.primer_apellido ? 'border-red-500' : 'border-gray-200 focus:border-gray-500'
                ]"
              />
              <p v-if="form.errors.primer_apellido" class="text-red-500 text-xs italic">{{ form.errors.primer_apellido }}</p>
            </div>
          </div>
          <!-- Fila 2: Segundo Apellido y Email -->
          <div class="flex flex-wrap -mx-3 mb-6">
            <div class="w-full md:w-1/2 px-3 mb-6 md:mb-0">
              <label class="block uppercase tracking-wide text-gray-700 text-xs font-bold mb-2" for="segundo_apellido">
                Segundo Apellido*
              </label>
              <input
                v-model="form.segundo_apellido"
                id="segundo_apellido"
                type="text"
                placeholder="Ruiz"
                :class="[
                  'appearance-none block w-full bg-gray-200 text-gray-700 border rounded py-3 px-4 mb-2 leading-tight focus:outline-none focus:bg-white',
                  form.errors.segundo_apellido ? 'border-red-500' : 'border-gray-200 focus:border-gray-500'
                ]"
              />
              <p v-if="form.errors.segundo_apellido" class="text-red-500 text-xs italic">{{ form.errors.segundo_apellido }}</p>
            </div>

            <div class="w-full md:w-1/2 px-3">
              <label class="block uppercase tracking-wide text-gray-700 text-xs font-bold mb-2" for="email">
                Email *
              </label>
              <input
                v-model="form.email"
                id="email"
                type="email"
                placeholder="correo@empresa.com"
                required
                :class="[
                  'appearance-none block w-full bg-gray-200 text-gray-700 border rounded py-3 px-4 mb-2 leading-tight focus:outline-none focus:bg-white',
                  form.errors.email ? 'border-red-500' : 'border-gray-200 focus:border-gray-500'
                ]"
              />
              <p v-if="form.errors.email" class="text-red-500 text-xs italic">{{ form.errors.email }}</p>
            </div>
          </div>

          <!-- Fila 3: Cargo, Nivel y Fecha -->
          <div class="flex flex-wrap -mx-3 mb-6">
            <div class="w-full md:w-1/3 px-3 mb-6 md:mb-0">
              <label class="block uppercase tracking-wide text-gray-700 text-xs font-bold mb-2" for="idcargo">
                Cargo *
              </label>
              <div class="relative">
                <select
                  v-model="form.idcargo"
                  id="idcargo"
                  required
                  class="block appearance-none w-full bg-gray-200 border border-gray-200 text-gray-700 py-3 px-4 pr-8 rounded leading-tight focus:outline-none focus:bg-white focus:border-gray-500 capitalize"
                >
                  <option value="" disabled>Elige...</option>
                  <option v-for="cargo in cargos" :key="cargo.idcargo" :value="cargo.idcargo">
                    {{ cargo.nombre_cargo }}
                  </option>
                </select>
                <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-2 text-gray-700">
                  <svg class="fill-current h-4 w-4" xmlns="http://w3.org" viewBox="0 0 20 20">
                    <path d="M9.293 12.95l.707.707L15.657 8l-1.414-1.414L10 10.828 5.757 6.586 4.343 8z" />
                  </svg>
                </div>
              </div>
              <p v-if="form.errors.idcargo" class="text-red-500 text-xs italic mt-1">{{ form.errors.idcargo }}</p>
            </div>

            <div class="w-full md:w-1/3 px-3 mb-6 md:mb-0">
              <label class="block uppercase tracking-wide text-gray-700 text-xs font-bold mb-2" for="idnivel">
                Nivel *
              </label>
              <div class="relative">
                <select
                  v-model="form.idnivel"
                  id="idnivel"
                  :disabled="!form.idcargo"
                  required
                  class="block appearance-none w-full bg-gray-200 border border-gray-200 text-gray-700 py-3 px-4 pr-8 rounded leading-tight focus:outline-none focus:bg-white focus:border-gray-500 disabled:opacity-60"
                >
                  <option value="" disabled>{{ form.idcargo ? 'Elige...' : 'Cargo primero' }}</option>
                  <option v-for="nivel in nivelesFiltrados" :key="nivel.idnivel" :value="nivel.idnivel">
                    Niv. {{ nivel.nivel }} (${{ nivel.salario }})
                  </option>
                </select>
                <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-2 text-gray-700">
                  <svg class="fill-current h-4 w-4" xmlns="http://w3.org" viewBox="0 0 20 20">
                    <path d="M9.293 12.95l.707.707L15.657 8l-1.414-1.414L10 10.828 5.757 6.586 4.343 8z" />
                  </svg>
                </div>
              </div>
              <p v-if="form.errors.idnivel" class="text-red-500 text-xs italic mt-1">{{ form.errors.idnivel }}</p>
            </div>

            <div class="w-full md:w-1/3 px-3 mb-6 md:mb-0">
              <label class="block uppercase tracking-wide text-gray-700 text-xs font-bold mb-2" for="fecha_contratacion">
                Contratación *
              </label>
              <input
                v-model="form.fecha_contratacion"
                id="fecha_contratacion"
                type="date"
                required
                class="appearance-none block w-full bg-gray-200 text-gray-700 border border-gray-200 rounded py-3 px-3 leading-tight focus:outline-none focus:bg-white focus:border-gray-500"
              />
              <p v-if="form.errors.fecha_contratacion" class="text-red-500 text-xs italic mt-1">{{ form.errors.fecha_contratacion }}</p>
            </div>
          </div>
          <!-- Fila 4: Foto (Máx 2 MB) -->
          <div class="flex flex-wrap -mx-3 mb-6">
            <div class="w-full px-3">
              <label class="block uppercase tracking-wide text-gray-700 text-xs font-bold mb-2" for="foto">
                Foto del Empleado
              </label>
              <input
                @change="seleccionarFoto"
                id="foto"
                type="file"
                accept="image/*"
                class="appearance-none block w-full bg-gray-200 text-gray-700 border border-gray-200 rounded py-2.5 px-4 mb-2 leading-tight focus:outline-none focus:bg-white focus:border-gray-500"
              />
              <p class="text-gray-600 text-xs italic">Formatos JPG, PNG o WEBP. Tamaño máximo permitido: 2 MB.</p>
              <p v-if="errorFoto" class="text-red-500 text-xs italic mt-1">{{ errorFoto }}</p>
              <p v-if="form.errors.foto" class="text-red-500 text-xs italic mt-1">{{ form.errors.foto }}</p>
            </div>
          </div>

          <!-- Botones -->
          <div class="flex justify-end gap-3 pt-4 border-t border-gray-200">
            <button
              @click="cerrarModal"
              type="button"
              class="bg-gray-200 hover:bg-gray-300 text-gray-700 font-bold py-2.5 px-5 rounded uppercase text-xs tracking-wide cursor-pointer"
            >
              Cancelar
            </button>
            <button
              type="submit"
              :disabled="form.processing"
              class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2.5 px-5 rounded uppercase text-xs tracking-wide disabled:opacity-50 cursor-pointer"
            >
              {{ form.processing ? 'Guardando...' : 'Guardar Empleado' }}
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>
</template>
