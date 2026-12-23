<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Formulario de requerimientos | IntraCore</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        .requirements-primary-grid {
            display: grid;
            grid-template-columns: 2fr 2fr 1fr 2fr 3fr;
            gap: 8px;
        }
        .requirements-secondary-grid {
            display: grid;
            grid-template-columns: 2fr 3fr 3fr 2fr 2fr;
            gap: 8px;
        }
        .requirement-item-row {
            display: grid;
            grid-template-columns: minmax(180px, 1fr) minmax(220px, 1.4fr) 140px 44px;
            gap: 8px;
        }
        #requirement-items {
            display: grid;
            gap: 12px;
        }
        .requirement-item-row input,
        .requirement-item-row button {
            margin: 0;
        }
        .requirements-add-button {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            height: 42px;
            border: 2px solid #2563eb;
            border-radius: 8px;
            background: #2563eb;
            color: #fff;
            padding: 0 18px;
            font-size: 14px;
            font-weight: 700;
            box-shadow: 0 2px 5px rgba(37,99,235,.25);
        }
        .requirements-add-button:hover { background: #1d4ed8; }
        .requirements-add-icon {
            display: grid;
            width: 22px;
            height: 22px;
            place-items: center;
            border-radius: 999px;
            background: #fff;
            color: #2563eb;
            font-size: 20px;
            line-height: 1;
        }
        @media (max-width: 900px) {
            .requirements-primary-grid,
            .requirements-secondary-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        }
        @media (max-width: 640px) {
            .requirements-primary-grid,
            .requirements-secondary-grid { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body class="min-h-screen bg-[#F3F6F6] font-sans text-[#27343A]">
@include('partials.sidebar')

<main class="min-h-screen lg:pl-[260px]">
    <header class="flex h-[78px] items-center gap-3 border-b border-slate-200 bg-white px-4 sm:px-7">
        <button type="button" data-intracore-menu class="grid h-10 w-10 place-items-center text-2xl lg:hidden" aria-label="Abrir navegación">☰</button>
        <div class="min-w-0">
            <h1 class="text-xl font-bold">Formulario de requerimientos</h1>
            <p class="truncate text-xs text-slate-500">Registro de requerimientos de mantenimiento.</p>
        </div>
        <div class="ml-auto hidden rounded-lg bg-white p-1 sm:block"><img class="h-10 w-auto" src="{{ asset('intraplas-logo.png') }}" alt="Intraplas"></div>
    </header>

    <div class="p-4 sm:p-7 lg:p-8">
        @if(session('status'))
            <div class="mb-3 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-2.5 text-sm text-emerald-700">{{ session('status') }}</div>
        @endif
        @if($errors->any())
            <div class="mb-3 rounded-lg border border-red-200 bg-red-50 px-4 py-2.5 text-sm text-red-700">
                @foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('mantenimiento.subida_requerimientos.store') }}" class="w-full rounded-xl border border-slate-200 bg-white p-4 shadow-sm">
            @csrf
            <h2 class="mb-3 text-lg font-extrabold">FORMULARIO DE REQUERIMIENTOS</h2>

            <div class="requirements-primary-grid">
                <label class="text-xs font-bold xl:col-span-2">N° Requerimiento
                    <input name="numero_requerimiento" value="{{ old('numero_requerimiento') }}" required class="mt-1 h-9 w-full rounded-md border border-slate-300 px-2.5 text-sm font-normal" placeholder="N° Requerimiento">
                </label>
                <label class="text-xs font-bold xl:col-span-2">Fecha
                    <input type="date" name="fecha" value="{{ old('fecha', now()->format('Y-m-d')) }}" required class="mt-1 h-9 w-full rounded-md border border-slate-300 px-2.5 text-sm font-normal">
                </label>
                <label class="text-xs font-bold xl:col-span-1">Hora
                    <input type="time" name="hora" value="{{ old('hora', now()->format('H:i')) }}" required class="mt-1 h-9 w-full rounded-md border border-slate-300 px-2 text-sm font-normal">
                </label>
                <label class="text-xs font-bold xl:col-span-2">Centro de Costo
                    <select name="centro_costo" required class="mt-1 h-9 w-full rounded-md border border-slate-300 px-2 text-sm font-normal">
                        <option value="">Centro de costo</option>
                        @foreach(['PROPIOS PRODUCCION', 'PROPIOS MANTENIMIENTO', 'PROPIOS CONTROL CALIDAD', 'PROPIOS INVESTIGACION Y DESAROLLO', 'MEZCLAS Y PELETIZADO', 'EXTRUSION CANTO', 'EXTRUSION ARQUITECTURA', 'EXTRUSION FERRITICOS', 'EXTRUSION FLEXIBLE', 'SOLDADO BUERLETES', 'IMPRESION CANTO', 'IMPRESION ARQUITECTURA', 'RECUBRIMIENTOS', 'SISTEMAS', 'CORTE', 'NUEVOS PRODUCTOS'] as $option)
                            <option value="{{ $option }}" @selected(old('centro_costo') === $option)>{{ $option }}</option>
                        @endforeach
                    </select>
                </label>
                <label class="text-xs font-bold xl:col-span-3">Solicitante
                    <input name="solicitante" value="{{ old('solicitante') }}" required class="mt-1 h-9 w-full rounded-md border border-slate-300 px-2.5 text-sm font-normal" placeholder="SOLICITANTE">
                </label>
            </div>

            <div class="requirements-secondary-grid mt-2">
                <label class="text-xs font-bold xl:col-span-2">Prioridad
                    <select name="prioridad" required class="mt-1 h-9 w-full rounded-md border border-slate-300 px-2 text-sm font-normal">
                        <option value="">Seleccione prioridad</option>
                        @foreach(['Alta 🔴', 'Media 🟡', 'Baja 🟢'] as $option)
                            <option value="{{ $option }}" @selected(old('prioridad') === $option)>{{ $option }}</option>
                        @endforeach
                    </select>
                </label>
                <label class="text-xs font-bold xl:col-span-3">Línea de Producción
                    <select id="linea_produccion" name="linea_produccion" required class="mt-1 h-9 w-full rounded-md border border-slate-300 px-2 text-sm font-normal">
                        <option value="">Seleccione la línea</option>
                        @foreach(['Arquitectura', 'Canto', 'Peletizado', 'Flexible', 'Pintura', 'Blower', 'Ferriticos', 'Molino', 'Torno Paralelo', 'Fresadoras', 'Corte', 'Chillers', 'Extrusion', 'Subestaciones', 'Bombas', 'Soldado', 'Aserrado', 'Maquinas Varias', 'Basculas y Balanzas', 'Repuestos Generales', 'Reparaciones Locativas', 'Investigacion y Desarrollo'] as $option)
                            <option value="{{ $option }}" @selected(old('linea_produccion') === $option)>{{ $option }}</option>
                        @endforeach
                    </select>
                </label>
                <label class="text-xs font-bold xl:col-span-3">Máquina Producción
                    <select id="maquina_produccion" name="maquina_produccion" required class="mt-1 h-9 w-full rounded-md border border-slate-300 px-2 text-sm font-normal">
                        <option value="">Seleccione la máquina</option>
                    </select>
                </label>
                <label class="text-xs font-bold xl:col-span-2">Tipo Requerimiento
                    <select name="tipo_requerimiento" required class="mt-1 h-9 w-full rounded-md border border-slate-300 px-2 text-sm font-normal">
                        <option value="">Seleccione el tipo</option>
                        @foreach(['Compra/Nuevo', 'Servicio de Reparacion'] as $option)
                            <option value="{{ $option }}" @selected(old('tipo_requerimiento') === $option)>{{ $option }}</option>
                        @endforeach
                    </select>
                </label>
                <label class="text-xs font-bold xl:col-span-2">Observaciones
                    <input name="observaciones" value="{{ old('observaciones') }}" class="mt-1 h-9 w-full rounded-md border border-slate-300 px-2.5 text-sm font-normal" placeholder="Observaciones">
                </label>
            </div>

            <div class="mt-3 flex flex-wrap items-center justify-between gap-3 border-t border-slate-300 pt-3">
                <h3 class="text-base font-bold">Ítems del requerimiento</h3>
                <div class="flex items-center gap-2">
                    <button type="button" id="add-item" class="requirements-add-button mt-2">
                        <span class="requirements-add-icon">+</span>
                        Agregar ítem
                    </button>                    
                </div>
            </div>

            <div class="mt-2 overflow-x-auto rounded-lg border border-slate-200">
                <div class="min-w-[760px]">
                    <div class="requirement-item-row bg-slate-50 px-3 py-2 text-xs font-bold uppercase text-slate-500">
                        <span>Producto</span>
                        <span>Características</span>
                        <span>Cantidad</span>
                        <span></span>
                    </div>
                    <div id="requirement-items" class="space-y-2 p-3">
                        @foreach(old('items', [['producto' => '', 'caracteristicas' => '', 'cantidad' => 1]]) as $itemIndex => $item)
                            <div class="requirement-item requirement-item-row">
                                <input name="items[{{ $itemIndex }}][producto]" value="{{ $item['producto'] ?? '' }}" required class="h-10 rounded-md border border-slate-300 px-3 text-sm" placeholder="Producto">
                                <input name="items[{{ $itemIndex }}][caracteristicas]" value="{{ $item['caracteristicas'] ?? '' }}" class="h-10 rounded-md border border-slate-300 px-3 text-sm" placeholder="Características">
                                <input name="items[{{ $itemIndex }}][cantidad]" value="{{ $item['cantidad'] ?? 1 }}" type="number" min="1" required class="h-10 rounded-md border border-slate-300 px-3 text-sm" placeholder="Cantidad">
                                <button type="button" data-remove-item class="grid h-10 place-items-center rounded-md border border-red-300 bg-white text-lg font-bold text-red-700 hover:bg-red-50" aria-label="Eliminar ítem">×</button>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="mt-4 flex justify-end">
                <button type="button" id="open-send-confirmation"
                    style="display:inline-flex; align-items:center; justify-content:center; height:42px; border:2px solid #047857; border-radius:8px; background:#059669; color:#ffffff; padding:0 18px; font-size:14px; font-weight:700;">
                    Enviar Requerimiento.
                </button>
            </div>
        </form>
    </div>
</main>

<div id="send-confirmation"
    style="position: fixed; inset: 0; z-index: 99999; display: none; align-items: center; justify-content: center; background: rgba(15,23,42,.55); padding: 1rem;"
    role="dialog" aria-modal="true" aria-labelledby="send-confirmation-title">
    <div style="width: 100%; max-width: 28rem; border-radius: 0.75rem; background: #ffffff; padding: 1.25rem; box-shadow: 0 25px 50px -12px rgba(0,0,0,.35);">
        <h2 id="send-confirmation-title" class="text-lg font-bold">Confirmar envío</h2>
        <p class="mt-2 text-sm text-slate-600">¿Ingresó el total de ítems que incluye el requerimiento?</p>
        <div class="mt-5 flex justify-end gap-3">
            <button type="button" id="cancel-send"
                style="display:inline-flex; align-items:center; justify-content:center; min-height:40px; border:1px solid #cbd5e1; border-radius:6px; background:#ffffff; color:#334155; padding:8px 16px; font-size:14px; font-weight:700;">
                No, revisar
            </button>
            <button type="button" id="confirm-send"
                style="display:inline-flex; align-items:center; justify-content:center; min-height:40px; border:1px solid #047857; border-radius:6px; background:#059669; color:#ffffff; padding:8px 16px; font-size:14px; font-weight:700;">
                Sí, enviar
            </button>
        </div>
    </div>
</div>

<script>
    (() => {
        const form = document.querySelector('form[action="{{ route('mantenimiento.subida_requerimientos.store') }}"]');
        const openConfirmation = document.getElementById('open-send-confirmation');
        const openConfirmationTop = document.getElementById('open-send-confirmation-top');
        const confirmation = document.getElementById('send-confirmation');
        const cancelSend = document.getElementById('cancel-send');
        const confirmSend = document.getElementById('confirm-send');

        const closeConfirmation = () => {
            confirmation.style.display = 'none';
            document.body.style.overflow = '';
        };

        const openConfirmationDialog = () => {
            if (!form.reportValidity()) return;
            confirmation.style.display = 'flex';
            document.body.style.overflow = 'hidden';
        };

        openConfirmation?.addEventListener('click', openConfirmationDialog);
        openConfirmationTop?.addEventListener('click', openConfirmationDialog);

        cancelSend?.addEventListener('click', closeConfirmation);
        confirmSend?.addEventListener('click', () => form.requestSubmit());

        confirmation?.addEventListener('click', event => {
            if (event.target === confirmation) closeConfirmation();
        });

        document.addEventListener('keydown', event => {
            if (event.key === 'Escape' && confirmation.style.display === 'flex') closeConfirmation();
        });

        const maquinasPorLinea = {
            "Arquitectura": ["Arquitectura 1", "Arquitectura 2", "Arquitectura 3", "Arquitectura 4", "Arquitectura 5", "Arquitectura 6", "Esquineros"],
            "Canto": ["Canto 1", "Canto 2", "Canto 3"],
            "Peletizado": ["Peletizadora 1", "Peletizadora 2"],
            "Flexible": ["Flexible 1", "Flexible 2"],
            "Pintura": ["Pintura 1", "Pintura 2", "Pintura 3", "Todas"],
            "Blower": ["Blower 1", "Blower 2", "Blower 3"],
            "Ferriticos": ["Ferríticos 1", "Ferríticos 2"],
            "Molino": ["Molino Cumberland (flexibles)", "Molino Bogda (bodega recuperados)", "Molino Nuevo (ferriticos)", "Molino 81(ferriticos)", "Molino zerma 1 (flexibles)", "Molino zerma 2 (flexibles)"],
            "Torno Paralelo": ["Torno Paralelo 1 Pequeño", "Torno Paralelo 1 Grande"],
            "Fresadoras": ["Fresadora 1", "Fresadora 2"],
            "Corte": ["Máquina corte con hilo", "Máquina Corte de cuñas", "Corte 1", "Corte 2", "Corte 3"],
            "Chillers": ["Chiller Mecalor", "Chiller York"],
            "Extrusion": ["Extrusora de calidad 1", "Extrusora de calidad 2"],
            "Subestaciones": ["Subestación eléctrica 1", "Subestación eléctrica 2"],
            "Bombas": ["Bomba de chiller", "Bomba de canto", "Bomba de flexible", "Bomba de mezclas"],
            "Soldado": ["Soldadora 1", "Soldadora 2", "Soldadora 3", "Soldadora 4"],
            "Aserrado": ["Sierra 1", "Sierra 2", "Sierra 3", "Sierra 4", "Sierra 5"],
            "Maquinas Varias": ["Fundas", "Bambury", "Segueta industrial", "Torno CNC", "Cortadora de hoja", "Mufla", "Mezclas y enfriador", "Pulverizador", "Compresor Kaeser", "Taladro Muestras", "Montacargas", "Extrusora de Pruebas Calidad", "Linea de Pintura de Muestras"],
            "Basculas y Balanzas": ["Todas"],
            "Repuestos Generales": ["Repuestos Generales"],
            "Reparaciones Locativas": ["Limpieza Cubierta", "Reparacion Goteras", "Cambio Tejas", "Pintura Planta", "Pintura Taller", "Imprevistos", "Reparacion Piscinas", "Cambio de Agua"],
            "Investigacion y Desarrollo": ["Maquina de Recubrimiento (Maria Fernanda)"]
        };

        const linea = document.getElementById('linea_produccion');
        const maquina = document.getElementById('maquina_produccion');
        linea?.addEventListener('change', () => {
            maquina.innerHTML = '<option value="">Seleccione la máquina</option>';
            (maquinasPorLinea[linea.value] || []).forEach(nombre => {
                const option = document.createElement('option');
                option.value = nombre;
                option.textContent = nombre;
                maquina.appendChild(option);
            });
        });

        const container = document.getElementById('requirement-items');
        const addButton = document.getElementById('add-item');
        let index = container.querySelectorAll('.requirement-item').length;

        addButton?.addEventListener('click', () => {
            const item = document.createElement('div');
            item.className = 'requirement-item requirement-item-row';
            item.innerHTML = `
                <input name="items[${index}][producto]" required class="h-10 rounded-md border border-slate-300 px-3 text-sm" placeholder="Producto">
                <input name="items[${index}][caracteristicas]" class="h-10 rounded-md border border-slate-300 px-3 text-sm" placeholder="Características">
                <input name="items[${index}][cantidad]" type="number" min="1" required class="h-10 rounded-md border border-slate-300 px-3 text-sm" placeholder="Cantidad">
                <button type="button" data-remove-item class="grid h-10 place-items-center rounded-md border border-red-300 bg-white text-lg font-bold text-red-700 hover:bg-red-50" aria-label="Eliminar ítem">×</button>
            `;
            container.appendChild(item);
            index++;
            item.querySelector('input')?.focus();
        });

        container?.addEventListener('click', event => {
            const remove = event.target.closest('[data-remove-item]');
            if (!remove) return;
            if (container.querySelectorAll('.requirement-item').length > 1) {
                remove.closest('.requirement-item')?.remove();
                container.querySelectorAll('.requirement-item').forEach((row, rowIndex) => {
                    row.querySelectorAll('input').forEach(input => {
                        const field = input.name.match(/\[([^\]]+)\]$/)?.[1];
                        if (field) input.name = `items[${rowIndex}][${field}]`;
                    });
                });
                index = container.querySelectorAll('.requirement-item').length;
            }
        });
    })();
</script>
</body>
</html>
