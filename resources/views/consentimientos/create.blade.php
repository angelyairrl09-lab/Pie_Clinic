@extends('layouts.app')

@section('title', 'Generar consentimiento')

@section('content')

<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">

    <div>
        <h3 class="fw-bold mb-1">Consentimiento informado</h3>

        <p class="text-secondary mb-0">
            Generación de consentimiento previo a la apertura del expediente clínico.
        </p>
    </div>

    <a href="{{ route('pacientes.show', $paciente) }}"
       class="btn btn-outline-secondary">

        <i class="bi bi-arrow-left me-2"></i>
        Regresar al paciente

    </a>

</div>

@if($errors->any())

    <div class="alert alert-danger">
        <strong>Verifica la información:</strong>

        <ul class="mb-0 mt-2">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>

@endif

<div class="card pc-card mb-4">

    <div class="card-body">

        <h5 class="fw-semibold mb-4">
            <i class="bi bi-person me-2"></i>
            Datos del paciente
        </h5>

        <div class="row g-3">

            <div class="col-md-4">
                <small class="text-secondary">Número de paciente</small>
                <div class="fw-semibold">
                    {{ $paciente->numero_paciente }}
                </div>
            </div>

            <div class="col-md-4">
                <small class="text-secondary">Nombre completo</small>
                <div class="fw-semibold">
                    {{ $paciente->nombre_completo }}
                </div>
            </div>

            <div class="col-md-4">
                <small class="text-secondary">Fecha de nacimiento</small>
                <div>
                    {{ $paciente->fecha_nacimiento?->format('d/m/Y') ?? 'No registrada' }}
                </div>
            </div>

            <div class="col-md-4">
                <small class="text-secondary">Edad</small>
                <div>{{ $paciente->edad }} años</div>
            </div>

            <div class="col-md-4">
                <small class="text-secondary">Teléfono</small>
                <div>{{ $paciente->telefono ?? 'No registrado' }}</div>
            </div>

            <div class="col-md-4">
                <small class="text-secondary">Correo</small>
                <div>{{ $paciente->correo ?? 'No registrado' }}</div>
            </div>

            <div class="col-12">
                <small class="text-secondary">Domicilio</small>
                <div>{{ $paciente->domicilio ?: 'No registrado' }}</div>
            </div>

        </div>

    </div>

</div>

<div class="card pc-card">

    <div class="card-body">

        <h5 class="fw-semibold mb-2">
            Información del consentimiento
        </h5>

        <p class="text-secondary mb-4">
            Completa la información correspondiente al procedimiento podológico
            que se realizará al paciente.
        </p>

        <form method="POST"
              action="{{ route('pacientes.consentimientos.store', $paciente) }}">

            @csrf

            <div class="mb-4">

                <label class="form-label fw-semibold">
                    Procedimiento
                    <span class="text-danger">*</span>
                </label>

                <textarea name="procedimiento"
                          rows="4"
                          class="form-control"
                          required>{{ old('procedimiento') }}</textarea>

            </div>

            <div class="mb-4">

                <label class="form-label fw-semibold">
                    Beneficios
                    <span class="text-danger">*</span>
                </label>

                <textarea name="beneficios"
                          rows="4"
                          class="form-control"
                          required>{{ old('beneficios') }}</textarea>

            </div>

            <div class="mb-4">

                <label class="form-label fw-semibold">
                    Riesgos y posibles complicaciones
                    <span class="text-danger">*</span>
                </label>

                <textarea name="riesgos"
                          rows="4"
                          class="form-control"
                          required>{{ old('riesgos') }}</textarea>

            </div>

            <div class="mb-4">

                <label class="form-label fw-semibold">
                    Cuidados posteriores
                    <span class="text-danger">*</span>
                </label>

                <textarea name="cuidados_posteriores"
                          rows="4"
                          class="form-control"
                          required>{{ old('cuidados_posteriores') }}</textarea>

            </div>

            <div class="form-check mb-4">

                <input type="checkbox"
                       name="autoriza_fotografias"
                       value="1"
                       class="form-check-input"
                       id="autoriza_fotografias"
                       @checked(old('autoriza_fotografias'))>

                <label class="form-check-label"
                       for="autoriza_fotografias">

                    El paciente autoriza la toma y utilización de fotografías
                    con fines de seguimiento clínico.

                </label>

            </div>

            <div class="alert alert-info">

                <i class="bi bi-info-circle me-2"></i>

                Este consentimiento se generará antes de la apertura
                del expediente clínico del paciente.

            </div>

            <div class="d-flex justify-content-end gap-2">

                <a href="{{ route('pacientes.show', $paciente) }}"
                   class="btn btn-outline-secondary">

                    Cancelar

                </a>

                <button type="submit" class="btn btn-pc">

                    <i class="bi bi-file-earmark-pdf me-2"></i>
                    Generar consentimiento PDF

                </button>

            </div>

        </form>

    </div>

</div>

@endsection