@extends('layouts.app')

@section('title', 'Consentimientos')

@section('content')

<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">

    <div>
        <h3 class="fw-bold mb-1">Consentimientos informados</h3>

        <p class="text-secondary mb-0">
            Historial de consentimientos generados para los pacientes.
        </p>
    </div>

    <a href="{{ route('pacientes.index') }}" class="btn btn-pc">

        <i class="bi bi-person-plus me-2"></i>
        Seleccionar paciente

    </a>

</div>

@if(session('success'))

    <div class="alert alert-success alert-dismissible fade show">

        {{ session('success') }}

        <button type="button"
                class="btn-close"
                data-bs-dismiss="alert">
        </button>

    </div>

@endif

<div class="card pc-card">

    <div class="card-body">

        <h5 class="fw-semibold mb-4">
            Historial de consentimientos
        </h5>

        <div class="table-responsive">

            <table class="table table-hover align-middle">

                <thead>
                    <tr>
                        <th>Folio</th>
                        <th>Fecha</th>
                        <th>Paciente</th>
                        <th>Número</th>
                        <th>Registrado por</th>
                        <th class="text-center">PDF</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($consentimientos as $consentimiento)

                        <tr>

                            <td class="fw-semibold">
                                {{ $consentimiento->id_consentimiento }}
                            </td>

                            <td>
                                {{ $consentimiento->fecha_emision?->format('d/m/Y') }}
                            </td>

                            <td>
                                {{ $consentimiento->paciente?->nombre_completo ?? 'Paciente no disponible' }}
                            </td>

                            <td>
                                {{ $consentimiento->paciente?->numero_paciente ?? '—' }}
                            </td>

                            <td>
                                {{ $consentimiento->usuarioRegistro?->name ?? 'No disponible' }}
                            </td>

                            <td class="text-center">

                                <a href="{{ route('reportes.consentimientos.pdf', $consentimiento) }}"
                                   target="_blank"
                                   class="btn btn-sm btn-outline-secondary"
                                   title="Ver consentimiento PDF">

                                    <i class="bi bi-file-earmark-pdf"></i>

                                </a>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="6" class="text-center py-5">

                                <i class="bi bi-file-earmark-text fs-1 text-secondary"></i>

                                <p class="text-secondary mt-3 mb-0">
                                    Todavía no hay consentimientos registrados.
                                </p>

                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        {{ $consentimientos->links() }}

    </div>

</div>

@endsection 