<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Consentimiento informado</title>

    <style>
        @page {
            size: A4;
            margin: 22px 32px;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 8px;
            color: #2d1820;
            line-height: 1.3;
            margin: 0;
        }

        .header {
            border-bottom: 3px solid #790020;
            padding-bottom: 6px;
            margin-bottom: 8px;
        }

        .logo {
            width: 65px;
        }

        .titulo {
            color: #790020;
            font-size: 15px;
            font-weight: bold;
        }

        .subtitulo {
            color: #d86d78;
            font-size: 9px;
        }

        .consentimiento-titulo {
            color: #790020;
            font-size: 21px;
            font-weight: bold;
            margin-top: 4px;
            margin-bottom: 4px;
        }

        .seccion {
            background: #fff0f2;
            color: #790020;
            padding: 4px 6px;
            font-size: 9px;
            font-weight: bold;
            margin-top: 7px;
            margin-bottom: 4px;
        }

        .etiqueta {
            font-weight: bold;
            color: #510014;
        }

        .texto {
            text-align: justify;
            margin: 4px 0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        td {
            padding: 3px 5px;
            vertical-align: top;
        }

        .datos td {
            border-bottom: 1px solid #f6b5be;
        }

        .firmas {
            margin-top: 28px;
        }

        .firma {
            text-align: center;
            border-top: 1px solid #510014;
            padding-top: 5px;
        }

        .footer {
            margin-top: 12px;
            border-top: 1px solid #f6b5be;
            padding-top: 5px;
            text-align: center;
            color: #790020;
            font-size: 7px;
        }
    </style>
</head>

<body>

    @php
        $paciente = $consentimiento->datos_paciente ?? [];
    @endphp

    <div class="header">
        <table>
            <tr>
                <td width="18%">
                    @if($logoBase64)
                        <img src="{{ $logoBase64 }}" class="logo">
                    @endif
                </td>

                <td width="82%">
                    <div class="titulo">PIE CLINIC</div>

                    <div class="subtitulo">
                        Consultorio Podológico
                    </div>

                    <div class="consentimiento-titulo">
                        CONSENTIMIENTO INFORMADO
                    </div>

                    <strong>Folio:</strong>
                    {{ str_pad($consentimiento->id_consentimiento, 6, '0', STR_PAD_LEFT) }}

                    &nbsp;&nbsp;

                    <strong>Fecha:</strong>
                    {{ $consentimiento->fecha_emision->format('d/m/Y') }}
                </td>
            </tr>
        </table>
    </div>

    <div class="seccion">
        1. DATOS DE IDENTIFICACIÓN DEL PACIENTE
    </div>

    <table class="datos">
        <tr>
            <td width="65%">
                <span class="etiqueta">Nombre:</span>
                {{ $paciente['nombre_completo'] ?? '' }}
            </td>

            <td width="35%">
                <span class="etiqueta">Número:</span>
                {{ $paciente['numero_paciente'] ?? 'No registrado' }}
            </td>
        </tr>

        <tr>
            <td>
                <span class="etiqueta">Fecha de nacimiento:</span>
                {{ $paciente['fecha_nacimiento'] ?? 'No registrada' }}
            </td>

            <td>
                <span class="etiqueta">Edad:</span>
                {{ $paciente['edad'] ?? 'No registrada' }}
            </td>
        </tr>

        <tr>
            <td>
                <span class="etiqueta">Teléfono:</span>
                {{ $paciente['telefono'] ?? 'No registrado' }}
            </td>

            <td>
                <span class="etiqueta">Sexo:</span>
                {{ $paciente['sexo'] ?? 'No registrado' }}
            </td>
        </tr>

        <tr>
            <td colspan="2">
                <span class="etiqueta">Domicilio:</span>
                {{ $paciente['domicilio'] ?? 'No registrado' }}
            </td>
        </tr>

        <tr>
            <td colspan="2">
                <span class="etiqueta">Correo:</span>
                {{ $paciente['correo'] ?? 'No registrado' }}
            </td>
        </tr>
    </table>

    <div class="seccion">
        3. DESCRIPCIÓN DEL PROCEDIMIENTO
    </div>

    <div class="texto">
        {{ $consentimiento->procedimiento }}
    </div>

    <div class="seccion">
        4. DECLARACIÓN DE CONSENTIMIENTO
    </div>

    <p class="texto">
        Declaro que he recibido información clara y suficiente sobre el procedimiento podológico descrito
        en este documento, sus beneficios esperados, riesgos, posibles complicaciones y cuidados posteriores.
    </p>

    <p class="texto">
        Manifiesto que he tenido oportunidad de realizar preguntas y que estas han sido atendidas.
        Entiendo que puedo solicitar aclaraciones antes de iniciar el procedimiento y comunicar cualquier cambio
        relevante en mi estado de salud.
    </p>

    <p class="texto">
        Mi decisión de aceptar el procedimiento es voluntaria. Puedo expresar mis dudas y solicitar
        información adicional antes de otorgar mi consentimiento.
    </p>

    <div class="seccion">
        5. AUTORIZACIÓN PARA FOTOGRAFÍAS CLÍNICAS
    </div>

    <p class="texto">
        La autorización para fotografías clínicas es independiente del consentimiento para recibir el tratamiento.
    </p>

    <p class="texto">
        <strong>Decisión registrada:</strong>
        {{ $consentimiento->autoriza_fotografias
            ? 'SÍ AUTORIZA la toma de fotografías clínicas.'
            : 'NO AUTORIZA la toma de fotografías clínicas.' }}
    </p>

    <p class="texto">
        La toma de fotografías no condiciona la prestación del servicio.
        Cualquier uso distinto de la documentación clínica requerirá la autorización específica correspondiente.
    </p>

    <div class="seccion">
        FIRMAS DE CONFORMIDAD
    </div>

    <p class="texto">
        Después de recibir la información correspondiente y resolver mis dudas,
        manifiesto mi conformidad respecto al procedimiento descrito en este documento.
    </p>

    <table class="firmas">
        <tr>
            <td width="50%">
                <div class="firma">
                    <br><br>
                    Nombre y firma del paciente
                </div>
            </td>

            <td width="50%">
                <div class="firma">
                    <br><br>
                    Nombre y firma del podólogo
                </div>
            </td>
        </tr>
    </table>

    <div class="footer">
        PIE CLINIC — Consultorio Podológico
        <br>
        Folio de consentimiento:
        {{ $consentimiento->id_consentimiento }}
    </div>

</body>
</html>