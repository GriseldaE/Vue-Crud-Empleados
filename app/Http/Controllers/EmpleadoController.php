<?php

namespace App\Http\Controllers;

use App\Models\Cargo;
use App\Models\Empleado;
use App\Models\Nivel;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;

class EmpleadoController extends Controller
{
    public function index(): Response
    {
        $empleados = Empleado::with(['cargo', 'nivel'])
            ->orderBy('idempleado', 'asc')
            ->get();

        return Inertia::render('Crud', [
            'empleados' => $empleados,
            'cargos' => Cargo::all(),
            'niveles' => Nivel::all(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nombre' => ['required', 'string', 'max:100'],
            'primer_apellido' => ['required', 'string', 'max:100'],
            'segundo_apellido' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:100', 'unique:empleados,email'],
            'idcargo' => ['required', 'integer', 'exists:cargos,idcargo'],
            'idnivel' => [
                'required',
                'integer',
                Rule::exists('niveles', 'idnivel')->where(function ($query) use ($request) {
                    return $query->where('idcargo', $request->idcargo);
                }),
            ],
            'fecha_contratacion' => ['required', 'date'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        if ($request->hasFile('foto')) {
            $validated['foto'] = $request->file('foto')->store('empleados', 'public');
        }

        Empleado::create($validated);

        return redirect()->back();
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $empleado = Empleado::findOrFail($id);

        $validated = $request->validate([
            'nombre' => ['required', 'string', 'max:100'],
            'primer_apellido' => ['required', 'string', 'max:100'],
            'segundo_apellido' => ['nullable', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:100', Rule::unique('empleados', 'email')->ignore($empleado->idempleado, 'idempleado')],
            'idcargo' => ['required', 'integer', 'exists:cargos,idcargo'],
            'idnivel' => [
                'required',
                'integer',
                Rule::exists('niveles', 'idnivel')->where(fn ($q) => $q->where('idcargo', $request->idcargo)),
            ],
            'fecha_contratacion' => ['required', 'date'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        if ($request->hasFile('foto')) {
            if ($empleado->foto) {
                Storage::disk('public')->delete($empleado->foto);
            }
            $validated['foto'] = $request->file('foto')->store('empleados', 'public');
        } else {
            unset($validated['foto']);
        }

        $empleado->update($validated);

        return redirect()->back();
    }

    public function destroy(int $id): RedirectResponse
    {
        $empleado = Empleado::findOrFail($id);

        $empleado->delete();

        return redirect()->back();
    }
}
