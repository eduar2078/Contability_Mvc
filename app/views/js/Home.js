document.addEventListener("DOMContentLoaded", () => {

    /* ============================================================
       MODALES — se definen PRIMERO para que todo el código
       de abajo pueda llamarlos sin problema
       ============================================================ */

    window.openModal = function (id) {
        const el = document.getElementById(id);
        if (el) { el.classList.add('open'); document.body.style.overflow = 'hidden'; }
    };

    window.closeModal = function (id) {
        const el = document.getElementById(id);
        if (el) { el.classList.remove('open'); document.body.style.overflow = ''; }
    };

    window.overlayClick = function (e, id) {
        if (e.target.id === id) closeModal(id);
    };

    window.openModal2 = function (id) {
        const el = document.getElementById(id);
        if (el) { el.classList.add('open'); document.body.style.overflow = 'hidden'; }
    };

    window.closeModal2 = function (id) {
        const el = document.getElementById(id);
        if (el) { el.classList.remove('open'); document.body.style.overflow = ''; }
    };

    window.overlayClick2 = function (e, id) {
        if (e.target.id === id) closeModal2(id);
    };

    window.backModal = function (id2, id1) {
        closeModal2(id2);
        openModal(id1);
    };

    /* Escape cierra ambos niveles */
    document.addEventListener('keydown', e => {
        if (e.key === 'Escape') {
            document.querySelectorAll('.dw-overlay.open, .dw-overlay-2.open').forEach(m => {
                m.classList.remove('open');
                document.body.style.overflow = '';
            });
        }
    });

    /* ============================================================
       TEMA
       ============================================================ */

    window.applyTheme = function (t) {
        [document.documentElement,
        document.getElementById('dashWrap'),
        ...document.querySelectorAll('.dw-overlay'),
        ...document.querySelectorAll('.dw-overlay-2')
        ].forEach(el => { if (el) el.setAttribute('data-theme', t); });

        const icon = document.getElementById('themeIcon');
        const label = document.getElementById('themeLabel');
        if (icon) icon.className = t === 'dark' ? 'bi bi-sun-fill' : 'bi bi-moon-fill';
        if (label) label.textContent = t === 'dark' ? 'Claro' : 'Oscuro';
        localStorage.setItem('dw-theme', t);
    };

    window.toggleTheme = function () {
        const current = document.documentElement.getAttribute('data-theme');
        applyTheme(current === 'dark' ? 'light' : 'dark');
    };

    applyTheme(localStorage.getItem('dw-theme') || 'light');

    /* ============================================================
       INTERCEPTAR CLICS EN MODALES NIVEL 1 para abrir nivel 2
       ============================================================ */

    function interceptar(selector, idModal1, idModal2) {
        const el = document.querySelector(selector);
        if (el) {
            el.addEventListener('click', function (e) {
                e.preventDefault();
                closeModal(idModal1);
                openModal2(idModal2);
            });
        }
    }

    interceptar('#mTransacciones a[href*="action=index"]', 'mTransacciones', 'm2TransVer');
    interceptar('#mTransacciones a[href*="action=create"]', 'mTransacciones', 'm2TransReg');
    interceptar('#mCuentas a[href*="action=index"]', 'mCuentas', 'm2CuentasVer');
    interceptar('#mCuentas a[href*="action=create"]', 'mCuentas', 'm2CuentasCrear');
    interceptar('#mPrestamos a[href*="action=index"]', 'mPrestamos', 'm2PrestamosVer');
    interceptar('#mPrestamos a[href*="action=create"]', 'mPrestamos', 'm2PrestamosReg');
    interceptar('#mPrestamos a[href*="action=pagos"]', 'mPrestamos', 'm2PagosCuotas');
    interceptar('#mCategorias a[href*="action=index"]', 'mCategorias', 'm2CategoriasVer');
    interceptar('#mCategorias a[href*="action=create"]', 'mCategorias', 'm2CategoriasCrear');
    interceptar('#mReportes a[href*="action=mensual"]', 'mReportes', 'm2RepMensual');
    interceptar('#mReportes a[href*="action=balance"]', 'mReportes', 'm2RepBalance');
    interceptar('#mReportes a[href*="action=prestamos"]', 'mReportes', 'm2RepPrestamos');

    /* ============================================================
       CARDS DEL DASHBOARD
       ============================================================ */

    let fechaInicio = null;
    let fechaFin = null;

    function mesActual() {
        const hoy = new Date();
        const Anterior = new Date();
        Anterior.setDate(hoy.getDate() - 30);
        fechaInicio = Anterior.toISOString().slice(0, 19).replace('T', ' ');
        fechaFin = hoy.toISOString().slice(0, 19).replace('T', ' ');
        return [fechaInicio, fechaFin];
    }

    function getAndSetIngresoscard() {
        const [Anterior, Hoy] = mesActual();
        $.ajax({
            url: APP_URL + "Ajax/getmontomes",
            method: "POST", dataType: "json",
            data: { anterior: Anterior, hoy: Hoy }
        }).done(function (response) {
            response.forEach(item => printCard("show_monthly_income", item.total));
        }).fail(function () { console.error("Error AJAX: getmontomes"); });
    }
    getAndSetIngresoscard();

    function getAndSetEgresoscard() {
        const [Anterior, Hoy] = mesActual();
        $.ajax({
            url: APP_URL + "Ajax/getmontomesegresos",
            method: "POST", dataType: "json",
            data: { anterior: Anterior, hoy: Hoy }
        }).done(function (response) {
            response.forEach(item => printCard("show_monthly_expenses", item.total));
        }).fail(function () { console.error("Error AJAX: getmontomesegresos"); });
    }
    getAndSetEgresoscard();

    function BalanceTotalCard() {
        $.ajax({
            url: APP_URL + "Ajax/getbalancetotal",
            method: "POST", dataType: "json"
        }).done(function (response) {
            response.forEach(item => printCard("show_monthly_balance", item.total));
        }).fail(function () { console.error("Error AJAX: getbalancetotal"); });
    }
    BalanceTotalCard();

    function getAndSetPrestamos() {
        $.ajax({
            url: APP_URL + "Ajax/getPrestamos",
            method: "POST", dataType: "json"
        }).done(function (response) {
            response.forEach(item => printCard("show_total_loan", item.total));
        }).fail(function () { console.error("Error AJAX: getPrestamos"); });
    }
    getAndSetPrestamos();

    /* ============================================================
       VER TRANSACCIONES
       ============================================================ */

    function getVerTransaction() {

        // Llenar select de cuentas en el filtro
        $.ajax({
            url: APP_URL + "Ajax/getCounts",
            method: "POST", dataType: "json"
        }).done(function (response) {
            const $s = $('select[name=cuenta]');
            response.forEach(item => $s.append(`<option value="${item.id}">${item.nombre}</option>`));
        });

        const botonConsultar = document.querySelector('#Button-consultar-transaciones');
        if (!botonConsultar) return;

        botonConsultar.addEventListener('click', function (event) {
            event.preventDefault();

            const fecha_desde = document.querySelector('input[name="fecha_desde"]').value;
            const fecha_hasta = document.querySelector('input[name="fecha_hasta"]').value;
            const filtroCuenta = document.querySelector('select[name="cuenta"]').value;
            const filtroTipoCuenta = document.querySelector('select[name="tipo"]').value;
            const filtroCategoria = document.querySelector('select[name="categoria"]').value;

            $.ajax({
                url: APP_URL + "Ajax/getVerTransacciones",
                method: "POST", dataType: "json",
                data: {
                    filtroCuenta,
                    filtroTipoCuenta,
                    filtroCategoria,
                    fecha_desde: fecha_desde ? fecha_desde + " 00:00:00" : "",
                    fecha_hasta: fecha_hasta ? fecha_hasta + " 23:59:59" : "",
                }
            }).done(function (response) {

                window.transaccionesCargadas = response;

                const container = document.querySelector('#m2TransVer .m2-result-box');
                container.innerHTML = "";
                container.className = "m2-result-box d-block border-0 overflow-auto";
                container.style.height = "50vh";
                container.style.minHeight = "300px";
                container.style.backgroundColor = "#1a1d21";
                container.style.webkitOverflowScrolling = "touch";

                if (!document.getElementById('scrollbar-style')) {
                    const style = document.createElement('style');
                    style.id = 'scrollbar-style';
                    style.innerHTML = `
                        .m2-result-box::-webkit-scrollbar { width: 5px; }
                        .m2-result-box::-webkit-scrollbar-track { background: transparent; }
                        .m2-result-box::-webkit-scrollbar-thumb { background: rgba(255,255,255,0.1); border-radius: 10px; }
                    `;
                    document.head.appendChild(style);
                }

                if (!response || response.length === 0) {
                    container.innerHTML = `
                        <div class="d-flex flex-column align-items-center justify-content-center h-100 text-muted p-4 text-center">
                            <i class="fas fa-search-dollar mb-3 opacity-50" style="font-size:2.5rem;"></i>
                            <p>No se encontraron transacciones con estos filtros.</p>
                        </div>`;
                    return;
                }

                let htmlContent = "";

                response.forEach(item => {
                    const isIngreso = item.tipo_movimiento === 'INGRESOS';
                    const badgeColor = isIngreso ? 'bg-success-subtle text-success' : 'bg-danger-subtle text-danger';
                    const montoColor = isIngreso ? 'text-success' : 'text-danger';
                    const symbol = isIngreso ? '+' : '-';
                    const labelText = isIngreso ? 'Ingreso' : 'Gasto';

                    const montoFormateado = new Intl.NumberFormat('es-CO', {
                        style: 'currency', currency: 'COP', minimumFractionDigits: 0
                    }).format(item.monto);

                    // IMPORTANTE: usamos data-accion en lugar de data-bs-target
                    // para evitar que Bootstrap intente abrir el modal por su cuenta
                    htmlContent += `
                        <div class="m2-result-row d-flex justify-content-between align-items-center p-3 border-bottom border-secondary border-opacity-10" style="min-height:85px;">
                            <div class="d-flex flex-column" style="flex:1;padding-right:10px;">
                                <span class="text-white opacity-75 fw-medium" style="font-size:0.95rem;">
                                    Transacción #${item.id}
                                </span>
                                <span class="badge ${badgeColor} rounded-pill mt-1" style="width:fit-content;font-size:0.7rem;padding:0.4em 0.8em;">
                                    ${labelText}
                                </span>
                            </div>
                            <div class="text-end" style="flex:0 0 auto;">
                                <span class="fw-bold ${montoColor} d-block mb-2" style="font-size:1.1rem;white-space:nowrap;">
                                    ${symbol} ${montoFormateado}
                                </span>
                                <div class="d-flex justify-content-end gap-2">
                                    <button type="button"
                                        data-accion="editar"
                                        data-id="${item.id}"
                                        class="btn border-0 text-info px-2 py-1"
                                        style="background:rgba(13,202,240,0.1);font-size:0.75rem;border-radius:4px;">
                                        Editar
                                    </button>
                                    <button type="button"
                                        data-accion="eliminar"
                                        data-id="${item.id}"
                                        class="btn border-0 text-danger px-2 py-1"
                                        style="background:rgba(220,53,69,0.1);font-size:0.75rem;border-radius:4px;">
                                        Eliminar
                                    </button>
                                </div>
                            </div>
                        </div>`;
                });

                // 1. Primero asignar el HTML al DOM
                container.innerHTML = htmlContent;
                container.scrollTop = 0;

                // 2. Registrar el listener UNA sola vez con dataset.bound
                if (!container.dataset.bound) {
                    container.dataset.bound = '1';
                    container.addEventListener('click', function (e) {
                        const btn = e.target.closest('[data-accion]');
                        if (!btn) return;

                        const id = btn.getAttribute('data-id');
                        const accion = btn.getAttribute('data-accion');

                        if (accion === 'editar') editTransaction(id);
                        if (accion === 'eliminar') deleteTransaction(id);
                    });
                }

            }).fail(function (jqXHR) {
                console.error("Error getVerTransacciones:", jqXHR.responseText);
            });
        });

        // Limpiar contenedor al volver o cerrar (también resetea el flag del listener)
        const vaciar = () => {
            const c = document.querySelector('#m2TransVer .m2-result-box');
            if (c) { c.innerHTML = ""; delete c.dataset.bound; }
        };

        const btnVolverArriba = document.querySelector('#m2TransVer .m2-back');
        const btnVolverAbajo = document.querySelector('#m2TransVer .btn-ghost');
        const overlayFondo = document.querySelector('#m2TransVer');

        if (btnVolverArriba) btnVolverArriba.addEventListener('click', vaciar);
        if (btnVolverAbajo) btnVolverAbajo.addEventListener('click', vaciar);
        if (overlayFondo) {
            overlayFondo.addEventListener('click', e => {
                if (e.target.id === 'm2TransVer') vaciar();
            });
        }
    }

    getVerTransaction();

    /* ============================================================
       EDITAR TRANSACCIÓN
       ============================================================ */

    function editTransaction(idTransaccion) {
        console.log("Editando transacción ID:", idTransaccion);
        const id = Number(idTransaccion);

        console.log(id)

        // ✅ FIX BUG 2: data debe ser un objeto, no un valor primitivo
        $.ajax({
            url: APP_URL + "Ajax/getEditTransaction",
            method: "POST",
            dataType: "json",
            data: { idTransaccion: id }
        }).done(function (response) {
            console.log("Respuesta editar:", response);

            if (!response) return;

            const item = Array.isArray(response) ? response[0] : response;

            document.getElementById('edit_transaction_id').value = item.id;
            document.getElementById('select_Edit_Type_Transaction').value = item.tipo_id ?? item.tipo ?? '';
            document.getElementById('input_Edit_Monto_transaction').value = item.monto;
            document.getElementById('select_Edit_Category_transaction').value = item.categoria_id ?? '';
            document.getElementById('input_Edit_Destination_transaction').value = item.tercero ?? item.destino ?? '';
            document.getElementById('Date_Edit_transaction').value = (item.fecha ?? item.creado_en ?? '').slice(0, 10);
            document.getElementById('input_Edit_Notes_transaction').value = item.descripcion ?? item.notas ?? '';

            // Cargar cuentas y luego abrir el modal cuando estén listas
            const selectCuenta = document.getElementById('select_Edit_Account_transaction');
            $.ajax({
                url: APP_URL + "Ajax/getCounts",
                method: "POST", dataType: "json"
            }).done(function (cuentas) {
                selectCuenta.innerHTML = '<option value="">Seleccione una cuenta</option>';
                cuentas.forEach(c => {
                    selectCuenta.innerHTML += `<option value="${c.id}">${c.nombre}</option>`;
                });
                selectCuenta.value = item.cuenta_id ?? '';
                openModal2('m2TransEditar');
            });

        }).fail(function (jqXHR, textStatus, errorThrown) {
            console.error("Error AJAX: getEditTransaction");
            console.warn("Estado:", textStatus, "| Error:", errorThrown);
            console.log("Respuesta:", jqXHR.responseText);
        });
    }

    // Guardar cambios de edición
    const btnUpdateTransaction = document.getElementById('btn_update_transaction');
    if (btnUpdateTransaction) {
        btnUpdateTransaction.addEventListener('click', function () {

            const Payload = {
                tipo: document.getElementById('select_Edit_Type_Transaction').value,
                monto: document.getElementById('input_Edit_Monto_transaction').value,
                cuenta_id: document.getElementById('select_Edit_Account_transaction').value,
                categoria_id: document.getElementById('select_Edit_Category_transaction').value,
                destino: document.getElementById('input_Edit_Destination_transaction').value,
                fecha: document.getElementById('Date_Edit_transaction').value,
                notas: document.getElementById('input_Edit_Notes_transaction').value,
            };

            $.ajax({
                url: APP_URL + "Ajax/updateTransaction",
                method: "POST", dataType: "json",
                data: Payload
            }).done(function (response) {
                if (response && response.status === 'success') {
                    closeModal2('m2TransEditar');
                    setTimeout(function () {
                        Swal.mixin({
                            toast: true, position: 'top-end',
                            showConfirmButton: false, timer: 2000, timerProgressBar: true,
                            didOpen: t => {
                                t.closest('.swal2-container').style.zIndex = '9999999';
                            }
                        }).fire({ icon: 'success', title: response.message });
                    }, 300);
                } else {
                    Swal.mixin({
                        toast: true, position: 'top-end',
                        showConfirmButton: false, timer: 3000, timerProgressBar: true,
                        didOpen: t => {
                            t.closest('.swal2-container').style.zIndex = '9999999';
                        }
                    }).fire({ icon: 'error', title: response?.message || 'No se pudo actualizar' });
                }
            }).fail(function (jqXHR) {
                console.error("Error AJAX: updateTransaction", jqXHR.responseText);
            });
        });

    }

    /* ============================================================
       ELIMINAR TRANSACCIÓN
       ============================================================ */

    function deleteTransaction(idTransaccion) {
        const id = Number(idTransaccion);

        $.ajax({
            url: APP_URL + "Ajax/getEditTransaction",
            method: "POST",
            dataType: "json",
            data: { idTransaccion: id }
        }).done(function (response) {
            if (!response) return;

            const item = Array.isArray(response) ? response[0] : response;

            document.getElementById('eliminar_id_text').textContent = '#' + id;
            document.getElementById('eliminar_id_oculto').value = id;
            document.getElementById('eliminar_tipo_text').value = item.tipo === '1' ? 'Ingreso' : item.tipo === '2' ? 'Egreso' : item.tipo ?? '';
            document.getElementById('eliminar_monto_text').value = item.monto
                ? new Intl.NumberFormat('es-CO', {
                    style: 'currency', currency: 'COP', minimumFractionDigits: 0
                }).format(item.monto)
                : '';
            document.getElementById('eliminar_fecha_text').value = (item.fecha ?? item.creado_en ?? '').slice(0, 10);
            document.getElementById('eliminar_destino_text').value = item.tercero ?? item.destino ?? '';
            document.getElementById('eliminar_notas_text').value = item.descripcion ?? item.notas ?? '';
            document.getElementById('eliminar_categoria_text').value = item.categoria_id ?? '';

            $.ajax({
                url: APP_URL + "Ajax/getCounts",
                method: "POST",
                dataType: "json"
            }).done(function (cuentas) {
                const cuenta = cuentas.find(c => String(c.id) === String(item.cuenta_id));
                document.getElementById('eliminar_cuenta_text').value = cuenta ? cuenta.nombre : '';

                closeModal2('m2TransVer');
                openModal2('m2TransEliminar');
            });

        }).fail(function (jqXHR, textStatus, errorThrown) {
            console.error("Error AJAX: getEditTransaction (delete)", textStatus, errorThrown);
        });
    }

    const btnConfirmarEliminar = document.getElementById('btn_confirmar_eliminar');
    if (btnConfirmarEliminar) {
        btnConfirmarEliminar.addEventListener('click', function () {
            const id = document.getElementById('eliminar_id_oculto').value;
            if (!id) return;

            btnConfirmarEliminar.disabled = true;

            $.ajax({
                url: APP_URL + "Ajax/deleteTransaction",
                method: "POST",
                dataType: "json",
                data: { id: id }
            }).done(function (response) {
                console.log(response)
                if (response && response.status === 'success') {

                    const fila = document.querySelector(
                        `[data-accion="eliminar"][data-id="${id}"]`
                    )?.closest('.m2-result-row');
                    if (fila) fila.remove();

                    window.transaccionesCargadas = (window.transaccionesCargadas || []).filter(
                        t => String(t.id) !== String(id)
                    );

                    closeModal2('m2TransEliminar');

                    setTimeout(function () {
                        Swal.mixin({
                            toast: true, position: 'top-end',
                            showConfirmButton: false, timer: 2000, timerProgressBar: true,
                            didOpen: t => {
                                t.closest('.swal2-container').style.zIndex = '9999999';
                            }
                        }).fire({ icon: 'success', title: response.message || 'Transacción eliminada' });
                    }, 300);

                } else {
                    Swal.fire({
                        icon: 'error', title: 'Error',
                        text: response?.message || 'No se pudo eliminar'
                    });
                }
            }).fail(function (jqXHR, textStatus, errorThrown) {
                console.error("Error AJAX: deleteTransaction");
                console.warn("Estado:", textStatus, "| Error:", errorThrown);
                console.log("Respuesta:", jqXHR.responseText);
                Swal.fire({ icon: 'error', title: 'Error de conexión', text: 'Intenta de nuevo' });
            }).always(function () {
                btnConfirmarEliminar.disabled = false;
            });
        });

    }
    /* ============================================================
       REGISTRAR TRANSACCIÓN
       ============================================================ */

    function setTransaction() {
        const Button_register_transaction = document.getElementById("Button_register_transaction");
        const btn_register_transaction = document.getElementById("btn_register_transaction");

        if (Button_register_transaction) {
            Button_register_transaction.addEventListener('click', () => {
                $.ajax({
                    url: APP_URL + "Ajax/getCounts",
                    method: "POST", dataType: "json"
                }).done(function (response) {
                    const sel = document.getElementById("select_Create_aacount_transaction");
                    sel.innerHTML = '<option value="">Seleccione una cuenta</option>';
                    response.forEach(item => {
                        sel.innerHTML += `<option value="${item.id}">${item.nombre}</option>`;
                    });
                });
            });
        }

        if (btn_register_transaction) {
            btn_register_transaction.addEventListener('click', () => {
                $.ajax({
                    url: APP_URL + "Ajax/setTransaction",
                    method: "POST", dataType: "json",
                    data: {
                        select_Create_aacount_transaction: document.getElementById("select_Create_aacount_transaction").value,
                        input_destination_aacount_transaction: document.getElementById("input_destination_aacount_transaction").value,
                        select_Create_Category_transaction: document.getElementById("select_Create_Category_transaction").value,
                        select_Create_Type_Transaction: document.getElementById("select_Create_Type_Transaction").value,
                        input_Monto_aacount_transaction: document.getElementById("input_Monto_aacount_transaction").value,
                        input_Notes_aacount_transaction: document.getElementById("input_Notes_aacount_transaction").value,
                        Date_aacount_transaction: document.getElementById("Date_aacount_transaction").value,
                    }
                }).done(function (response) {
                    if (response && response.status === 'success') {
                        Swal.mixin({
                            toast: true, position: 'top-end',
                            showConfirmButton: false, timer: 2000, timerProgressBar: true,
                            didOpen: t => { t.style.zIndex = '999999'; }
                        }).fire({ icon: 'success', title: response.message });

                        ["select_Create_aacount_transaction", "input_destination_aacount_transaction",
                            "select_Create_Category_transaction", "select_Create_Type_Transaction",
                            "input_Monto_aacount_transaction", "input_Notes_aacount_transaction",
                            "Date_aacount_transaction"].forEach(id => {
                                document.getElementById(id).value = "";
                            });
                    } else {
                        Swal.fire({
                            icon: 'error', title: 'No se pudo registrar',
                            text: response.message || 'Error desconocido en el servidor'
                        });
                    }
                }).fail(function (jqXHR, textStatus, errorThrown) {
                    console.error("Error AJAX: setTransaction");
                    console.warn("Estado:", textStatus, "| Error:", errorThrown);
                    console.log("Respuesta:", jqXHR.responseText);
                });
            });
        }
    }

    setTransaction();

    /* ============================================================
       VER CUENTAS
       ============================================================ */

    function GetAcounts() {
        const btn_view_counts = document.getElementById("Button_view_account");
        const btn_consult_acounts = document.getElementById("btn_view_acounts");
        const container = document.getElementById("Container_acounts");

        const selectTipo = document.querySelector('select[name="tipo_cuenta"]');
        const selectEstado = document.querySelector('select[name="estado"]');

        const limpiarResultados = () => { if (container) container.innerHTML = ""; };
        if (selectTipo) selectTipo.addEventListener('change', limpiarResultados);
        if (selectEstado) selectEstado.addEventListener('change', limpiarResultados);

        if (btn_view_counts) {
            btn_view_counts.addEventListener('click', () => {
                $.ajax({
                    url: APP_URL + "Ajax/getAllcountUser",
                    method: "POST",
                    dataType: "json"
                }).done(function (response) {
                    const $s = $('select[name="tipo_cuenta"]');
                    $s.empty().append('<option value="">Seleccione tipo...</option>');
                    response.forEach(item => $s.append(`<option value="${item.id}">${item.nombre}</option>`));
                }).fail(function (jqXHR) { console.error("Error tipos de cuenta:", jqXHR.responseText); });
            });
        }

        if (btn_consult_acounts) {
            btn_consult_acounts.addEventListener('click', () => {
                const valTipo = document.querySelector('select[name="tipo_cuenta"]').value;
                const valStatus = document.querySelector('select[name="estado"]').value;

                console.log(valStatus)

                if (!valTipo || !valStatus) { alert("Por favor selecciona ambos filtros."); return; }

                $.ajax({
                    url: APP_URL + "Ajax/getCountsUser",
                    method: "POST", dataType: "json",
                    data: {
                        tipo_cuenta: valTipo,
                        estado: valStatus
                    }
                }).done(function (response) {
                    console.log(response)
                    container.innerHTML = "";
                    if (response && response.length > 0) {
                        let html = '<ul class="list-group mt-3">';
                        response.forEach(item => {
                            const estado = item.tipo_estado.toUpperCase();
                            const clase = estado === "ACTIVO" ? "bg-success" :
                                estado === "INACTIVO" ? "bg-warning text-dark" :
                                    estado === "ELIMINADO" ? "bg-danger" :
                                        estado === "RECHAZADO" ? "bg-danger" :
                                            estado === "RETRASADO" ? "bg-warning text-dark" :
                                                estado === "PENDIENTE" ? "bg-secondary" : "bg-secondary";

                            html += `
        <li class="list-group-item d-flex justify-content-between align-items-center">
            <strong>${item.nombre}</strong>
            <span class="badge ${clase} rounded-pill">${item.tipo_estado}</span>
        </li>`;
                        });
                        container.innerHTML = html + '</ul>';
                    } else {
                        container.innerHTML = '<div class="alert alert-info mt-3">No se encontraron cuentas.</div>';
                    }
                }).fail(function (jqXHR) { console.error("Error consulta cuentas:", jqXHR.responseText); });
            });
        }
    }

    GetAcounts();

    /* ============================================================
       CREAR CUENTA
       ============================================================ */

    function setCreateCount() {
        const btn_create_aacount = document.getElementById("btn_create_aacount");
        if (!btn_create_aacount) return;

        btn_create_aacount.addEventListener('click', () => {
            $.ajax({
                url: APP_URL + "Ajax/setCreateaacount",
                method: "POST", dataType: "json",
                data: {
                    input_create_aacount: document.getElementById("input_create_aacount").value,
                    select_create_aacount: document.getElementById("select_create_aacount").value,
                    description_create_aacount: document.getElementById("description_create_aacount").value,
                }
            }).done(function (response) {
                if (response && response.status === 'success') {
                    Swal.fire({
                        icon: 'success', title: '¡Hecho!', text: response.message,
                        timer: 2000, showConfirmButton: false,
                        target: document.getElementById('m2CuentasCrear')
                    });
                    document.getElementById("input_create_aacount").value = "";
                    document.getElementById("select_create_aacount").value = "";
                    document.getElementById("description_create_aacount").value = "";
                    setTimeout(() => backModal('m2CuentasCrear', 'mCuentas'), 2000);
                } else {
                    Swal.fire({
                        icon: 'error', title: 'Ups...',
                        text: response.message || 'Error inesperado',
                        target: document.getElementById('m2CuentasCrear')
                    });
                }
            }).fail(function (jqXHR, textStatus, errorThrown) {
                console.warn("Estado:", textStatus, "| Error:", errorThrown);
                console.log("Respuesta:", jqXHR.responseText);
            });
        });
    }

    setCreateCount();


    /* ============================================================
   ver prestamo 
   ============================================================ */

    function getloans() {

    }

    /* ============================================================
       UTILIDADES
       ============================================================ */

    function printCard(targetId, amount) {
        const element = document.getElementById(targetId);
        if (element) {
            element.textContent = Number(amount || 0).toLocaleString('es-CO', {
                minimumFractionDigits: 0, maximumFractionDigits: 0
            });
        } else {
            console.error(`No se encontró el elemento con ID: ${targetId}`);
        }
    }

});