<?php

namespace App\Http\Controllers;

use App\Models\Paciente;
use App\Models\Consentimiento;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\DB;

class ConsentimientoController extends Controller
{
    /**
     * Historial de consentimientos.
     */
    public function index()
    {
        $consentimientos = Consentimiento::with([
            'paciente',
            'usuarioRegistro'
        ])
            ->latest('fecha_emision')
            ->paginate(15);

        return view('consentimientos.index', compact(
            'consentimientos'
        ));
    }

    /**
     * Formulario para generar consentimiento desde el paciente.
     */
    public function create(Paciente $paciente)
    {
        return view('consentimientos.create', compact(
            'paciente'
        ));
    }

    /**
     * Guardar consentimiento del paciente.
     */
    public function store(Request $request, Paciente $paciente)
    {
        $datos = $request->validate([
            'procedimiento' => 'required|string|max:10000',
            'beneficios' => 'required|string|max:10000',
            'riesgos' => 'required|string|max:10000',
            'cuidados_posteriores' => 'required|string|max:10000',
            'autoriza_fotografias' => 'nullable|boolean',
        ], [
            'procedimiento.required' => 'Debes indicar el procedimiento.',
            'beneficios.required' => 'Debes indicar los beneficios.',
            'riesgos.required' => 'Debes indicar los riesgos.',
            'cuidados_posteriores.required' => 'Debes indicar los cuidados posteriores.',
        ]);

        $consentimiento = DB::transaction(function () use (
            $datos,
            $paciente,
            $request
        ) {
            $datosPaciente = [
                'id_paciente' => $paciente->id_paciente,
                'numero_paciente' => $paciente->numero_paciente,
                'nombre' => $paciente->nombre,
                'apellido_paterno' => $paciente->apellido_paterno,
                'apellido_materno' => $paciente->apellido_materno,
                'nombre_completo' => $paciente->nombre_completo,
                'fecha_nacimiento' => $paciente->fecha_nacimiento?->format('Y-m-d'),
                'edad' => $paciente->edad,
                'sexo' => $paciente->sexo,
                'telefono' => $paciente->telefono,
                'correo' => $paciente->correo,
                'domicilio' => $paciente->domicilio,
                'ocupacion' => $paciente->ocupacion,
                'contacto_emergencia' => $paciente->contacto_emergencia,
                'telefono_emergencia' => $paciente->telefono_emergencia,
                'parentesco_emergencia' => $paciente->parentesco_emergencia,
            ];

            return Consentimiento::create([
                'id_expediente' => null,
                'id_paciente' => $paciente->id_paciente,
                'fecha_emision' => now()->toDateString(),
                'datos_paciente' => $datosPaciente,

                // El expediente todavía no existe.
                'antecedentes' => [],

                'procedimiento' => $datos['procedimiento'],
                'beneficios' => $datos['beneficios'],
                'riesgos' => $datos['riesgos'],
                'cuidados_posteriores' => $datos['cuidados_posteriores'],

                'autoriza_fotografias' => $request->boolean(
                    'autoriza_fotografias'
                ),

                'creado_por' => $request->user()->id,
            ]);
        });

        return redirect()
            ->route('reportes.consentimientos.pdf', $consentimiento)
            ->with('success', 'Consentimiento generado correctamente.');
    }

    /**
     * Generar PDF del consentimiento.
     */
    public function pdf(Consentimiento $consentimiento)
{
    $consentimiento->load([
        'paciente',
        'usuarioRegistro'
    ]);

    $logoBase64 = null;

    $rutaLogo = public_path('imagen/logo.png');

    if (file_exists($rutaLogo)) {
        $tipoImagen = pathinfo($rutaLogo, PATHINFO_EXTENSION);

        $imagen = file_get_contents($rutaLogo);

        $logoBase64 = 'data:image/' . $tipoImagen . ';base64,' .
            base64_encode($imagen);
    }

    $pdf = Pdf::loadView(
        'consentimientos.pdf',
        compact('consentimiento', 'logoBase64')
    )->setPaper('A4', 'portrait');

    return $pdf->stream(
        'consentimiento-' .
        $consentimiento->id_consentimiento .
        '.pdf'
    );
}
}