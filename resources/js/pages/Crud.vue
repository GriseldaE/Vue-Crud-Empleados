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
    },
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
    if (
        confirm(
            `¿Seguro que deseas eliminar a ${empleado.nombre} ${empleado.primer_apellido}?`,
        )
    ) {
        router.delete(`/empleados/${empleado.idempleado}`);
    }
};
</script>

<template>
    <div
        class="flex min-h-screen w-full items-center justify-center bg-black p-2"
    >
        <div class="max-w-8xl container">
            <div class="overflow-hidden rounded-xl bg-white shadow-md">
                <!-- Encabezado y botón -->
                <div class="border-b border-gray-200 p-6">
                    <div
                        class="flex flex-col md:flex-row md:items-center md:justify-between"
                    >
                        <div>
                            <h2 class="text-xl font-bold text-gray-800">
                                Registro de Empleados
                            </h2>
                        </div>
                        <div class="mt-4 md:mt-0">
                            <button
                                @click="abrirModal"
                                type="button"
                                class="cursor-pointer rounded-lg bg-indigo-600 px-4 py-2 font-medium text-white transition duration-150 ease-in-out hover:bg-indigo-700"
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
                                <th
                                    scope="col"
                                    class="px-6 py-3 text-left text-xs font-medium tracking-wider text-gray-500 uppercase"
                                >
                                    Nombre
                                </th>
                                <th
                                    scope="col"
                                    class="px-6 py-3 text-left text-xs font-medium tracking-wider text-gray-500 uppercase"
                                >
                                    Primer apellido
                                </th>
                                <th
                                    scope="col"
                                    class="px-6 py-3 text-left text-xs font-medium tracking-wider text-gray-500 uppercase"
                                >
                                    Segundo apellido
                                </th>
                                <th
                                    scope="col"
                                    class="px-6 py-3 text-left text-xs font-medium tracking-wider text-gray-500 uppercase"
                                >
                                    Email
                                </th>
                                <th
                                    scope="col"
                                    class="px-6 py-3 text-left text-xs font-medium tracking-wider text-gray-500 uppercase"
                                >
                                    Cargo
                                </th>
                                <th
                                    scope="col"
                                    class="px-6 py-3 text-left text-xs font-medium tracking-wider text-gray-500 uppercase"
                                >
                                    Salario
                                </th>
                                <th
                                    scope="col"
                                    class="px-6 py-3 text-left text-xs font-medium tracking-wider text-gray-500 uppercase"
                                >
                                    Fecha de contratación
                                </th>
                                <th
                                    scope="col"
                                    class="px-6 py-3 text-center text-xs font-medium tracking-wider text-gray-500 uppercase"
                                >
                                    Acciones
                                </th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 bg-white">
                            <tr
                                v-for="empleado in empleados"
                                :key="empleado.idempleado"
                                class="transition-colors duration-150 hover:bg-gray-50"
                            >
                                <td
                                    class="px-6 py-4 text-sm font-medium whitespace-nowrap text-gray-900"
                                >
                                    {{ empleado.nombre }}
                                </td>
                                <td
                                    class="px-6 py-4 text-sm whitespace-nowrap text-gray-900"
                                >
                                    {{ empleado.primer_apellido }}
                                </td>
                                <td
                                    class="px-6 py-4 text-sm whitespace-nowrap text-gray-900"
                                >
                                    {{ empleado.segundo_apellido }}
                                </td>
                                <td
                                    class="px-6 py-4 text-sm whitespace-nowrap text-gray-900"
                                >
                                    {{ empleado.email }}
                                </td>
                                <td
                                    class="px-6 py-4 text-sm whitespace-nowrap text-gray-900 capitalize"
                                >
                                    {{ empleado.cargo?.nombre_cargo }}
                                </td>
                                <td
                                    class="px-6 py-4 text-sm whitespace-nowrap text-gray-900"
                                >
                                    ${{ empleado.nivel?.salario }}
                                </td>
                                <td
                                    class="px-6 py-4 text-sm whitespace-nowrap text-gray-900"
                                >
                                    {{ empleado.fecha_contratacion }}
                                </td>
                                <td
                                    class="px-6 py-4 text-right text-sm font-medium whitespace-nowrap"
                                >
                                    <a
                                        v-if="empleado.foto"
                                        :href="`/storage/${empleado.foto}`"
                                        target="_blank"
                                        class="mr-3 text-gray-600 hover:text-gray-900"
                                    >
                                        Ver foto
                                    </a>
                                    <button
                                        @click="abrirModalEditar(empleado)"
                                        class="mr-3 rounded-full bg-blue-500 px-4 py-2 font-bold text-white hover:bg-blue-700"
                                    >
                                        Editar
                                    </button>
                                    <button
                                        @click="eliminarEmpleado(empleado)"
                                        class="rounded-full bg-red-500 px-4 py-2 font-bold text-white hover:bg-red-700"
                                    >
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
            class="fixed inset-0 z-50 flex items-center justify-center overflow-y-auto bg-black/70 p-4"
        >
            <div
                class="my-8 w-full max-w-lg overflow-hidden rounded-xl bg-white shadow-xl"
            >
                <!-- Encabezado -->
                <div
                    class="flex items-center justify-between border-b border-gray-200 px-6 py-4"
                >
                    <h3
                        class="text-sm font-bold tracking-wide text-gray-800 uppercase"
                    >
                        Agregar Empleado
                    </h3>
                    <button
                        @click="cerrarModal"
                        type="button"
                        class="cursor-pointer text-2xl leading-none text-gray-400 hover:text-gray-600"
                    >
                        &times;
                    </button>
                </div>

                <form
                    @submit.prevent="guardarEmpleado"
                    class="w-full max-w-lg p-6"
                >
                    <!-- Fila 1: Nombre y Primer Apellido -->
                    <div class="-mx-3 mb-6 flex flex-wrap">
                        <div class="mb-6 w-full px-3 md:mb-0 md:w-1/2">
                            <label
                                class="mb-2 block text-xs font-bold tracking-wide text-gray-700 uppercase"
                                for="nombre"
                            >
                                Nombre *
                            </label>
                            <input
                                v-model="form.nombre"
                                id="nombre"
                                type="text"
                                placeholder="Carlos"
                                required
                                :class="[
                                    'mb-2 block w-full appearance-none rounded border bg-gray-200 px-4 py-3 leading-tight text-gray-700 focus:bg-white focus:outline-none',
                                    form.errors.nombre
                                        ? 'border-red-500'
                                        : 'border-gray-200 focus:border-gray-500',
                                ]"
                            />
                            <p
                                v-if="form.errors.nombre"
                                class="text-xs text-red-500 italic"
                            >
                                {{ form.errors.nombre }}
                            </p>
                        </div>

                        <div class="w-full px-3 md:w-1/2">
                            <label
                                class="mb-2 block text-xs font-bold tracking-wide text-gray-700 uppercase"
                                for="primer_apellido"
                            >
                                Primer Apellido *
                            </label>
                            <input
                                v-model="form.primer_apellido"
                                id="primer_apellido"
                                type="text"
                                placeholder="Mendoza"
                                required
                                :class="[
                                    'mb-2 block w-full appearance-none rounded border bg-gray-200 px-4 py-3 leading-tight text-gray-700 focus:bg-white focus:outline-none',
                                    form.errors.primer_apellido
                                        ? 'border-red-500'
                                        : 'border-gray-200 focus:border-gray-500',
                                ]"
                            />
                            <p
                                v-if="form.errors.primer_apellido"
                                class="text-xs text-red-500 italic"
                            >
                                {{ form.errors.primer_apellido }}
                            </p>
                        </div>
                    </div>
                    <!-- Fila 2: Segundo Apellido y Email -->
                    <div class="-mx-3 mb-6 flex flex-wrap">
                        <div class="mb-6 w-full px-3 md:mb-0 md:w-1/2">
                            <label
                                class="mb-2 block text-xs font-bold tracking-wide text-gray-700 uppercase"
                                for="segundo_apellido"
                            >
                                Segundo Apellido*
                            </label>
                            <input
                                v-model="form.segundo_apellido"
                                id="segundo_apellido"
                                type="text"
                                placeholder="Ruiz"
                                :class="[
                                    'mb-2 block w-full appearance-none rounded border bg-gray-200 px-4 py-3 leading-tight text-gray-700 focus:bg-white focus:outline-none',
                                    form.errors.segundo_apellido
                                        ? 'border-red-500'
                                        : 'border-gray-200 focus:border-gray-500',
                                ]"
                            />
                            <p
                                v-if="form.errors.segundo_apellido"
                                class="text-xs text-red-500 italic"
                            >
                                {{ form.errors.segundo_apellido }}
                            </p>
                        </div>

                        <div class="w-full px-3 md:w-1/2">
                            <label
                                class="mb-2 block text-xs font-bold tracking-wide text-gray-700 uppercase"
                                for="email"
                            >
                                Email *
                            </label>
                            <input
                                v-model="form.email"
                                id="email"
                                type="email"
                                placeholder="correo@empresa.com"
                                required
                                :class="[
                                    'mb-2 block w-full appearance-none rounded border bg-gray-200 px-4 py-3 leading-tight text-gray-700 focus:bg-white focus:outline-none',
                                    form.errors.email
                                        ? 'border-red-500'
                                        : 'border-gray-200 focus:border-gray-500',
                                ]"
                            />
                            <p
                                v-if="form.errors.email"
                                class="text-xs text-red-500 italic"
                            >
                                {{ form.errors.email }}
                            </p>
                        </div>
                    </div>

                    <!-- Fila 3: Cargo, Nivel y Fecha -->
                    <div class="-mx-3 mb-6 flex flex-wrap">
                        <div class="mb-6 w-full px-3 md:mb-0 md:w-1/3">
                            <label
                                class="mb-2 block text-xs font-bold tracking-wide text-gray-700 uppercase"
                                for="idcargo"
                            >
                                Cargo *
                            </label>
                            <div class="relative">
                                <select
                                    v-model="form.idcargo"
                                    id="idcargo"
                                    required
                                    class="block w-full appearance-none rounded border border-gray-200 bg-gray-200 px-4 py-3 pr-8 leading-tight text-gray-700 capitalize focus:border-gray-500 focus:bg-white focus:outline-none"
                                >
                                    <option value="" disabled>Elige...</option>
                                    <option
                                        v-for="cargo in cargos"
                                        :key="cargo.idcargo"
                                        :value="cargo.idcargo"
                                    >
                                        {{ cargo.nombre_cargo }}
                                    </option>
                                </select>
                                <div
                                    class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-2 text-gray-700"
                                >
                                    <svg
                                        class="h-4 w-4 fill-current"
                                        xmlns="http://w3.org"
                                        viewBox="0 0 20 20"
                                    >
                                        <path
                                            d="M9.293 12.95l.707.707L15.657 8l-1.414-1.414L10 10.828 5.757 6.586 4.343 8z"
                                        />
                                    </svg>
                                </div>
                            </div>
                            <p
                                v-if="form.errors.idcargo"
                                class="mt-1 text-xs text-red-500 italic"
                            >
                                {{ form.errors.idcargo }}
                            </p>
                        </div>

                        <div class="mb-6 w-full px-3 md:mb-0 md:w-1/3">
                            <label
                                class="mb-2 block text-xs font-bold tracking-wide text-gray-700 uppercase"
                                for="idnivel"
                            >
                                Nivel *
                            </label>
                            <div class="relative">
                                <select
                                    v-model="form.idnivel"
                                    id="idnivel"
                                    :disabled="!form.idcargo"
                                    required
                                    class="block w-full appearance-none rounded border border-gray-200 bg-gray-200 px-4 py-3 pr-8 leading-tight text-gray-700 focus:border-gray-500 focus:bg-white focus:outline-none disabled:opacity-60"
                                >
                                    <option value="" disabled>
                                        {{
                                            form.idcargo
                                                ? 'Elige...'
                                                : 'Cargo primero'
                                        }}
                                    </option>
                                    <option
                                        v-for="nivel in nivelesFiltrados"
                                        :key="nivel.idnivel"
                                        :value="nivel.idnivel"
                                    >
                                        Niv. {{ nivel.nivel }} (${{
                                            nivel.salario
                                        }})
                                    </option>
                                </select>
                                <div
                                    class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-2 text-gray-700"
                                >
                                    <svg
                                        class="h-4 w-4 fill-current"
                                        xmlns="http://w3.org"
                                        viewBox="0 0 20 20"
                                    >
                                        <path
                                            d="M9.293 12.95l.707.707L15.657 8l-1.414-1.414L10 10.828 5.757 6.586 4.343 8z"
                                        />
                                    </svg>
                                </div>
                            </div>
                            <p
                                v-if="form.errors.idnivel"
                                class="mt-1 text-xs text-red-500 italic"
                            >
                                {{ form.errors.idnivel }}
                            </p>
                        </div>

                        <div class="mb-6 w-full px-3 md:mb-0 md:w-1/3">
                            <label
                                class="mb-2 block text-xs font-bold tracking-wide text-gray-700 uppercase"
                                for="fecha_contratacion"
                            >
                                Contratación *
                            </label>
                            <input
                                v-model="form.fecha_contratacion"
                                id="fecha_contratacion"
                                type="date"
                                required
                                class="block w-full appearance-none rounded border border-gray-200 bg-gray-200 px-3 py-3 leading-tight text-gray-700 focus:border-gray-500 focus:bg-white focus:outline-none"
                            />
                            <p
                                v-if="form.errors.fecha_contratacion"
                                class="mt-1 text-xs text-red-500 italic"
                            >
                                {{ form.errors.fecha_contratacion }}
                            </p>
                        </div>
                    </div>
                    <!-- Fila 4: Foto (Máx 2 MB) -->
                    <div class="-mx-3 mb-6 flex flex-wrap">
                        <div class="w-full px-3">
                            <label
                                class="mb-2 block text-xs font-bold tracking-wide text-gray-700 uppercase"
                                for="foto"
                            >
                                Foto del Empleado
                            </label>
                            <input
                                @change="seleccionarFoto"
                                id="foto"
                                type="file"
                                accept="image/*"
                                class="mb-2 block w-full appearance-none rounded border border-gray-200 bg-gray-200 px-4 py-2.5 leading-tight text-gray-700 focus:border-gray-500 focus:bg-white focus:outline-none"
                            />
                            <p class="text-xs text-gray-600 italic">
                                Formatos JPG, PNG o WEBP. Tamaño máximo
                                permitido: 2 MB.
                            </p>
                            <p
                                v-if="errorFoto"
                                class="mt-1 text-xs text-red-500 italic"
                            >
                                {{ errorFoto }}
                            </p>
                            <p
                                v-if="form.errors.foto"
                                class="mt-1 text-xs text-red-500 italic"
                            >
                                {{ form.errors.foto }}
                            </p>
                        </div>
                    </div>

                    <!-- Botones -->
                    <div
                        class="flex justify-end gap-3 border-t border-gray-200 pt-4"
                    >
                        <button
                            @click="cerrarModal"
                            type="button"
                            class="cursor-pointer rounded bg-gray-200 px-5 py-2.5 text-xs font-bold tracking-wide text-gray-700 uppercase hover:bg-gray-300"
                        >
                            Cancelar
                        </button>
                        <button
                            type="submit"
                            :disabled="form.processing"
                            class="cursor-pointer rounded bg-indigo-600 px-5 py-2.5 text-xs font-bold tracking-wide text-white uppercase hover:bg-indigo-700 disabled:opacity-50"
                        >
                            {{
                                form.processing
                                    ? 'Guardando...'
                                    : 'Guardar Empleado'
                            }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</template>
