<link rel="stylesheet" href="<?php echo PATH_CSS; ?>style.css">

<div class="dw" id="dashWrap">

  <!-- HEADER -->
  <div class="dw-header">
    <div class="dw-greeting">Hola, <span><?= htmlspecialchars($_SESSION["USER_" . APP_SESSION_NAME] ?? 'Usuario') ?></span> 👋</div>
    <div class="dw-right">
      <div class="dw-date"><?= date('d M Y') ?></div>
      <button class="theme-toggle" onclick="toggleTheme()">
        <i class="bi bi-moon-fill" id="themeIcon"></i>
        <span id="themeLabel">Oscuro</span>
      </button>
    </div>
  </div>

  <!-- STAT CARDS -->
  <div class="stat-grid">
    <div class="stat-card green">
      <div class="stat-icon"><i class="bi bi-arrow-down-circle-fill"></i></div>
      <div class="stat-label">Ingresos del mes</div>
      <div class="stat-value" id="show_monthly_income"></div>
    </div>
    <div class="stat-card red">
      <div class="stat-icon"><i class="bi bi-arrow-up-circle-fill"></i></div>
      <div class="stat-label">Gastos del mes</div>
      <div class="stat-value" id="show_monthly_expenses"></div>
    </div>
    <div class="stat-card blue">
      <div class="stat-icon"><i class="bi bi-wallet2"></i></div>
      <div class="stat-label">Balance Total</div>
      <div class="stat-value" id="show_monthly_balance"></div>
    </div>
    <div class="stat-card amber">
      <div class="stat-icon"><i class="bi bi-cash-stack"></i></div>
      <div class="stat-label">Préstamos activos</div>
      <div class="stat-value" id="show_total_loan"></div>
    </div>
  </div>

  <!-- MÓDULOS -->
  <div class="section-title">Módulos del sistema</div>
  <div class="module-grid">
    <div class="module-card mod-green" onclick="openModal('mTransacciones')">
      <div class="module-icon"><i class="bi bi-arrow-left-right"></i></div>
      <div class="module-info">
        <div class="module-name">Transacciones</div>
        <div class="module-desc">Registrar ingresos y gastos</div>
      </div>
      <i class="bi bi-chevron-right module-arrow"></i>
    </div>
    <div class="module-card mod-blue" onclick="openModal('mCuentas')">
      <div class="module-icon"><i class="bi bi-bank"></i></div>
      <div class="module-info">
        <div class="module-name">Cuentas</div>
        <div class="module-desc">Gestionar tus cuentas</div>
      </div>
      <i class="bi bi-chevron-right module-arrow"></i>
    </div>
    <div class="module-card mod-amber" onclick="openModal('mPrestamos')">
      <div class="module-icon"><i class="bi bi-cash-stack"></i></div>
      <div class="module-info">
        <div class="module-name">Préstamos</div>
        <div class="module-desc">Dados y recibidos</div>
      </div>
      <i class="bi bi-chevron-right module-arrow"></i>
    </div>
    <div class="module-card mod-purple" onclick="openModal('mCategorias')">
      <div class="module-icon"><i class="bi bi-tags"></i></div>
      <div class="module-info">
        <div class="module-name">Categorías</div>
        <div class="module-desc">Organizar tus movimientos</div>
      </div>
      <i class="bi bi-chevron-right module-arrow"></i>
    </div>
    <div class="module-card mod-teal" onclick="openModal('mReportes')">
      <div class="module-icon"><i class="bi bi-bar-chart-line"></i></div>
      <div class="module-info">
        <div class="module-name">Reportes</div>
        <div class="module-desc">Balances y resúmenes</div>
      </div>
      <i class="bi bi-chevron-right module-arrow"></i>
    </div>
    <div class="module-card mod-red" onclick="openModal('mLogout')">
      <div class="module-icon"><i class="bi bi-box-arrow-right"></i></div>
      <div class="module-info">
        <div class="module-name">Cerrar sesión</div>
        <div class="module-desc">Salir del sistema</div>
      </div>
      <i class="bi bi-chevron-right module-arrow"></i>
    </div>
  </div>

</div><!-- /.dw -->

<div class="dw-overlay" id="mTransacciones" onclick="overlayClick(event,'mTransacciones')">
  <div class="dw-modal">
    <div class="m-head">
      <div class="m-head-left">
        <div class="m-head-icon" style="background:rgba(22,163,74,0.1);color:var(--accent)"><i class="bi bi-arrow-left-right"></i></div>
        <div class="m-title">Transacciones</div>
      </div>
      <button class="m-close" onclick="closeModal('mTransacciones')"><i class="bi bi-x-lg"></i></button>
    </div>
    <div class="m-body">
      <a href="<?= APP_URL ?>?controller=Transaccion&action=index" class="m-option">
        <div class="m-opt-icon" style="background:rgba(22,163,74,0.1);color:var(--accent)"><i class="bi bi-list-ul"></i></div>
        <div>
          <div class="m-opt-title">Ver transacciones</div>
          <div class="m-opt-desc">Listado completo de ingresos y gastos</div>
        </div>
      </a>
      <a href="<?= APP_URL ?>?controller=Transaccion&action=create" class="m-option" id="Button_register_transaction">
        <div class="m-opt-icon" style="background:rgba(22,163,74,0.1);color:var(--accent)"><i class="bi bi-plus-circle"></i></div>
        <div>
          <div class="m-opt-title">Registrar transacción</div>
          <div class="m-opt-desc">Nuevo ingreso, gasto o transferencia</div>
        </div>
      </a>
    </div>
    <div class="m-foot">
      <button class="dw-btn btn-ghost" onclick="closeModal('mTransacciones')">Cerrar</button>
      <a href="<?= APP_URL ?>?controller=Transaccion&action=index" class="dw-btn btn-green">Ir al módulo</a>
    </div>
  </div>
</div>

<!-- CUENTAS -->
<div class="dw-overlay" id="mCuentas" onclick="overlayClick(event,'mCuentas')">
  <div class="dw-modal">
    <div class="m-head">
      <div class="m-head-left">
        <div class="m-head-icon" style="background:rgba(37,99,235,0.1);color:var(--info)"><i class="bi bi-bank"></i></div>
        <div class="m-title">Cuentas</div>
      </div>
      <button class="m-close" onclick="closeModal('mCuentas')"><i class="bi bi-x-lg"></i></button>
    </div>
    <div class="m-body">
      <a href="<?= APP_URL ?>?controller=Cuenta&action=index" class="m-option" id="Button_view_account">
        <div class="m-opt-icon" style="background:rgba(37,99,235,0.1);color:var(--info)"><i class="bi bi-list-ul"></i></div>
        <div>
          <div class="m-opt-title">Ver cuentas</div>
          <div class="m-opt-desc">Listado de tus cuentas activas</div>
        </div>
      </a>
      <a href="<?= APP_URL ?>?controller=Cuenta&action=create" class="m-option" id="Button_Create_account">
        <div class="m-opt-icon" style="background:rgba(37,99,235,0.1);color:var(--info)"><i class="bi bi-plus-circle"></i></div>
        <div>
          <div class="m-opt-title">Crear cuenta</div>
          <div class="m-opt-desc">Agregar cuenta de efectivo, banco o digital</div>
        </div>
      </a>
    </div>
    <div class="m-foot">
      <button class="dw-btn btn-ghost" onclick="closeModal('mCuentas')">Cerrar</button>
      <a href="<?= APP_URL ?>?controller=Cuenta&action=index" class="dw-btn btn-blue">Ir al módulo</a>
    </div>
  </div>
</div>

<!-- PRÉSTAMOS -->
<div class="dw-overlay" id="mPrestamos" onclick="overlayClick(event,'mPrestamos')">
  <div class="dw-modal">
    <div class="m-head">
      <div class="m-head-left">
        <div class="m-head-icon" style="background:rgba(217,119,6,0.1);color:var(--amber)"><i class="bi bi-cash-stack"></i></div>
        <div class="m-title">Préstamos</div>
      </div>
      <button class="m-close" onclick="closeModal('mPrestamos')"><i class="bi bi-x-lg"></i></button>
    </div>
    <div class="m-body">
      <a href="<?= APP_URL ?>?controller=Prestamo&action=index" class="m-option">
        <div class="m-opt-icon" style="background:rgba(217,119,6,0.1);color:var(--amber)"><i class="bi bi-list-ul"></i></div>
        <div>
          <div class="m-opt-title">Ver préstamos</div>
          <div class="m-opt-desc">Listado de préstamos dados y recibidos</div>
        </div>
      </a>
      <a href="<?= APP_URL ?>?controller=Prestamo&action=create" class="m-option">
        <div class="m-opt-icon" style="background:rgba(217,119,6,0.1);color:var(--amber)"><i class="bi bi-plus-circle"></i></div>
        <div>
          <div class="m-opt-title">Registrar préstamo</div>
          <div class="m-opt-desc">Nuevo préstamo dado o recibido</div>
        </div>
      </a>
      <a href="<?= APP_URL ?>?controller=Prestamo&action=pagos" class="m-option">
        <div class="m-opt-icon" style="background:rgba(217,119,6,0.1);color:var(--amber)"><i class="bi bi-calendar-check"></i></div>
        <div>
          <div class="m-opt-title">Pagos y cuotas</div>
          <div class="m-opt-desc">Ver cuotas pendientes y registrar pagos</div>
        </div>
      </a>
    </div>
    <div class="m-foot">
      <button class="dw-btn btn-ghost" onclick="closeModal('mPrestamos')">Cerrar</button>
      <a href="<?= APP_URL ?>?controller=Prestamo&action=index" class="dw-btn btn-amber">Ir al módulo</a>
    </div>
  </div>
</div>

<!-- CATEGORÍAS -->
<div class="dw-overlay" id="mCategorias" onclick="overlayClick(event,'mCategorias')">
  <div class="dw-modal">
    <div class="m-head">
      <div class="m-head-left">
        <div class="m-head-icon" style="background:rgba(124,58,237,0.1);color:var(--purple)"><i class="bi bi-tags"></i></div>
        <div class="m-title">Categorías</div>
      </div>
      <button class="m-close" onclick="closeModal('mCategorias')"><i class="bi bi-x-lg"></i></button>
    </div>
    <div class="m-body">
      <a href="<?= APP_URL ?>?controller=Categoria&action=index" class="m-option">
        <div class="m-opt-icon" style="background:rgba(124,58,237,0.1);color:var(--purple)"><i class="bi bi-list-ul"></i></div>
        <div>
          <div class="m-opt-title">Ver categorías</div>
          <div class="m-opt-desc">Listado de categorías de ingresos y gastos</div>
        </div>
      </a>
      <a href="<?= APP_URL ?>?controller=Categoria&action=create" class="m-option">
        <div class="m-opt-icon" style="background:rgba(124,58,237,0.1);color:var(--purple)"><i class="bi bi-plus-circle"></i></div>
        <div>
          <div class="m-opt-title">Crear categoría</div>
          <div class="m-opt-desc">Nueva etiqueta para clasificar movimientos</div>
        </div>
      </a>
    </div>
    <div class="m-foot">
      <button class="dw-btn btn-ghost" onclick="closeModal('mCategorias')">Cerrar</button>
      <a href="<?= APP_URL ?>?controller=Categoria&action=index" class="dw-btn btn-purple">Ir al módulo</a>
    </div>
  </div>
</div>

<!-- REPORTES -->
<div class="dw-overlay" id="mReportes" onclick="overlayClick(event,'mReportes')">
  <div class="dw-modal">
    <div class="m-head">
      <div class="m-head-left">
        <div class="m-head-icon" style="background:rgba(13,148,136,0.1);color:var(--teal)"><i class="bi bi-bar-chart-line"></i></div>
        <div class="m-title">Reportes</div>
      </div>
      <button class="m-close" onclick="closeModal('mReportes')"><i class="bi bi-x-lg"></i></button>
    </div>
    <div class="m-body">
      <a href="<?= APP_URL ?>?controller=Reporte&action=mensual" class="m-option">
        <div class="m-opt-icon" style="background:rgba(13,148,136,0.1);color:var(--teal)"><i class="bi bi-calendar-month"></i></div>
        <div>
          <div class="m-opt-title">Reporte mensual</div>
          <div class="m-opt-desc">Ingresos y gastos del mes actual</div>
        </div>
      </a>
      <a href="<?= APP_URL ?>?controller=Reporte&action=balance" class="m-option">
        <div class="m-opt-icon" style="background:rgba(13,148,136,0.1);color:var(--teal)"><i class="bi bi-graph-up-arrow"></i></div>
        <div>
          <div class="m-opt-title">Balance general</div>
          <div class="m-opt-desc">Resumen total por cuenta y categoría</div>
        </div>
      </a>
      <a href="<?= APP_URL ?>?controller=Reporte&action=prestamos" class="m-option">
        <div class="m-opt-icon" style="background:rgba(13,148,136,0.1);color:var(--teal)"><i class="bi bi-cash-coin"></i></div>
        <div>
          <div class="m-opt-title">Reporte de préstamos</div>
          <div class="m-opt-desc">Estado de préstamos activos y vencidos</div>
        </div>
      </a>
    </div>
    <div class="m-foot">
      <button class="dw-btn btn-ghost" onclick="closeModal('mReportes')">Cerrar</button>
      <a href="<?= APP_URL ?>?controller=Reporte&action=index" class="dw-btn btn-teal">Ir al módulo</a>
    </div>
  </div>
</div>

<!-- CERRAR SESIÓN -->
<div class="dw-overlay" id="mLogout" onclick="overlayClick(event,'mLogout')">
  <div class="dw-modal">
    <div class="m-head">
      <div class="m-head-left">
        <div class="m-head-icon" style="background:rgba(220,38,38,0.1);color:var(--danger)"><i class="bi bi-box-arrow-right"></i></div>
        <div class="m-title">Cerrar sesión</div>
      </div>
      <button class="m-close" onclick="closeModal('mLogout')"><i class="bi bi-x-lg"></i></button>
    </div>
    <div class="m-body logout-body">
      <div class="emoji">👋</div>
      <p>¿Estás seguro que deseas salir del sistema?<br>Tu sesión se cerrará completamente.</p>
    </div>
    <div class="m-foot">
      <button class="dw-btn btn-ghost" onclick="closeModal('mLogout')">Cancelar</button>
      <a href="<?= APP_URL ?>?controller=User&action=logout" class="dw-btn btn-danger">Sí, cerrar sesión</a>
    </div>
  </div>
</div>


<!-- ============================================================
     MODALES NIVEL 2 — nuevos
     ============================================================ -->

<!-- ── TRANSACCIONES: Ver ── -->
<div class="dw-overlay-2" id="m2TransVer" onclick="overlayClick2(event,'m2TransVer')">
  <div class="dw-modal-2">
    <div class="m2-head">
      <div class="m2-head-left">
        <div class="m2-head-icon" style="background:rgba(22,163,74,0.1);color:var(--accent)"><i class="bi bi-list-ul"></i></div>
        <div class="m2-title">Ver transacciones</div>
      </div>
      <button class="m2-back" onclick="backModal('m2TransVer','mTransacciones')"><i class="bi bi-arrow-left"></i> Volver</button>
    </div>
    <div class="m2-body" name="container-filtros">
      <div class="m2-section-tag">Filtros</div>
      <div class="m2-form-row-2">
        <div class="m2-form-row"><label class="m2-label">Desde</label><input class="m2-input" type="date" name="fecha_desde"></div>
        <div class="m2-form-row"><label class="m2-label">Hasta</label><input class="m2-input" type="date" name="fecha_hasta"></div>
      </div>
      <div class="m2-form-row-2">
        <div class="m2-form-row">
          <label class="m2-label">Cuenta</label>
          <select class="m2-select" name="cuenta">
            <option value="">selcione una opción</option>
          </select>
        </div>
        <div class="m2-form-row">
          <label class="m2-label">Tipo</label>
          <select class="m2-select" name="tipo">
            <option value="">selcione una opción</option>
            <?php foreach ($arrayTipoMovimiento as $TipoMovimiento)
              echo '<option value = "' . $TipoMovimiento["id"] . '">' . $TipoMovimiento["tipo_movimiento"] . '</option>'; ?>
          </select>
        </div>
      </div>
      <div class="m2-form-row">
        <label class="m2-label">Categoría</label>
        <select class="m2-select" name="categoria">
          <option value="">selcione una opción</option>
          <?php foreach ($arrayCategorias as $Categorias)
            echo '<option value = "' . $Categorias["id"] . '">' . $Categorias["nombre"] . '</option>'; ?>
        </select>
      </div>
      <div class="m2-divider"></div>
      <div class="m2-section-tag">Últimas transacciones</div>
      <div class="m2-result-box">

      </div>
    </div>
    <div class="m2-foot">
      <button class="dw-btn btn-ghost" onclick="backModal('m2TransVer','mTransacciones')">Volver</button>
      <a href="" class="dw-btn btn-green" id="Button-consultar-transaciones">Ver todas</a>
    </div>
  </div>
</div>

<!-- eliminar Transaction -->

<div class="dw-overlay-2" id="m2TransEliminar" onclick="overlayClick2(event,'m2TransEliminar')">
  <div class="dw-modal-2">
    <div class="m2-head">
      <div class="m2-head-left">
        <div class="m2-head-icon" style="background:rgba(220,53,69,0.1);color:#dc3545;">
          <i class="bi bi-trash"></i>
        </div>
        <div class="m2-title">Eliminar transacción</div>
      </div>
      <button class="m2-back" onclick="backModal('m2TransEliminar','m2TransVer')">
        <i class="bi bi-arrow-left"></i> Volver
      </button>
    </div>

    <div class="m2-body">
      <div class="m2-section-tag text-danger">Confirmación de seguridad</div>
      <p class="text-white opacity-75 mt-3 mb-4" style="font-size: 0.95rem;">
        ¿Estás seguro de que deseas eliminar la transacción
        <strong id="eliminar_id_text" class="text-white"></strong>?
        Esta acción la ocultará de tus registros.
      </p>

      <div class="m2-form-row-2">
        <div class="m2-form-row">
          <label class="m2-label">Tipo</label>
          <input class="m2-input" type="text" id="eliminar_tipo_text" disabled>
        </div>
        <div class="m2-form-row">
          <label class="m2-label">Monto</label>
          <input class="m2-input fw-bold text-danger" type="text" id="eliminar_monto_text" disabled>
        </div>
      </div>

      <div class="m2-form-row-2">
        <div class="m2-form-row">
          <label class="m2-label">Cuenta</label>
          <input class="m2-input" type="text" id="eliminar_cuenta_text" disabled>
        </div>
        <div class="m2-form-row">
          <label class="m2-label">Categoría</label>
          <input class="m2-input" type="text" id="eliminar_categoria_text" disabled>
        </div>
      </div>

      <div class="m2-form-row-2">
        <div class="m2-form-row">
          <label class="m2-label">Fecha</label>
          <input class="m2-input" type="text" id="eliminar_fecha_text" disabled>
        </div>
        <div class="m2-form-row">
          <label class="m2-label">Destino</label>
          <input class="m2-input" type="text" id="eliminar_destino_text" disabled>
        </div>
      </div>

      <div class="m2-form-row">
        <label class="m2-label">Notas</label>
        <input class="m2-input" type="text" id="eliminar_notas_text" disabled>
      </div>

      <input type="hidden" id="eliminar_id_oculto">
    </div>

    <div class="m2-foot">
      <button class="dw-btn btn-ghost" onclick="backModal('m2TransEliminar','m2TransVer')">Cancelar</button>
      <button class="dw-btn" style="background-color:#dc3545;color:white;border:none;" id="btn_confirmar_eliminar">
        <i class="bi bi-trash me-1"></i> Sí, eliminar
      </button>
    </div>
  </div>
</div>

<!-- editar Transaction -->

<div class="dw-overlay-2" id="m2TransEliminar" onclick="overlayClick2(event,'m2TransEliminar')">
  <div class="dw-modal-2">
    <div class="m2-head">
      <div class="m2-head-left">
        <div class="m2-head-icon" style="background:rgba(220,53,69,0.1);color:#dc3545;">
          <i class="bi bi-trash"></i>
        </div>
        <div class="m2-title">Eliminar transacción</div>
      </div>
      <button class="m2-back" onclick="backModal('m2TransEliminar','m2TransVer')">
        <i class="bi bi-arrow-left"></i> Volver
      </button>
    </div>

    <div class="m2-body">
      <div class="m2-section-tag text-danger">Confirmación de seguridad</div>
      <p class="text-white opacity-75 mt-3 mb-4" style="font-size: 0.95rem;">
        ¿Estás seguro de que deseas eliminar la transacción <strong id="eliminar_id_text" class="text-white"></strong>? Esta acción la ocultará de tus registros.
      </p>

      <div class="m2-form-row-2">
        <div class="m2-form-row">
          <label class="m2-label">Tipo</label>
          <input class="m2-input" type="text" id="eliminar_tipo_text" disabled>
        </div>
        <div class="m2-form-row">
          <label class="m2-label">Monto</label>
          <input class="m2-input fw-bold text-danger" type="text" id="eliminar_monto_text" disabled>
        </div>
      </div>

      <div class="m2-form-row-2">
        <div class="m2-form-row">
          <label class="m2-label">Cuenta</label>
          <input class="m2-input" type="text" id="eliminar_cuenta_text" disabled>
        </div>
        <div class="m2-form-row">
          <label class="m2-label">Categoría</label>
          <input class="m2-input" type="text" id="eliminar_categoria_text" disabled>
        </div>
      </div>

      <div class="m2-form-row-2">
        <div class="m2-form-row">
          <label class="m2-label">Fecha</label>
          <input class="m2-input" type="text" id="eliminar_fecha_text" disabled>
        </div>
        <div class="m2-form-row">
          <label class="m2-label">Destino</label>
          <input class="m2-input" type="text" id="eliminar_destino_text" disabled>
        </div>
      </div>

      <div class="m2-form-row">
        <label class="m2-label">Notas</label>
        <input class="m2-input" type="text" id="eliminar_notas_text" disabled>
      </div>

      <input type="hidden" id="eliminar_id_oculto">
    </div>

    <div class="m2-foot">
      <button class="dw-btn btn-ghost" onclick="backModal('m2TransEliminar','m2TransVer')">Cancelar</button>
      <button class="dw-btn" style="background-color: #dc3545; color: white; border: none;" id="btn_confirmar_eliminar">
        <i class="bi bi-trash me-1"></i> Sí, eliminar
      </button>
    </div>
  </div>
</div>

<!-- ── TRANSACCIONES: Registrar ── -->
<div class="dw-overlay-2" id="m2TransReg" onclick="overlayClick2(event,'m2TransReg')">
  <div class="dw-modal-2">
    <div class="m2-head">
      <div class="m2-head-left">
        <div class="m2-head-icon" style="background:rgba(22,163,74,0.1);color:var(--accent)"><i class="bi bi-plus-circle"></i></div>
        <div class="m2-title">Registrar transacción</div>
      </div>
      <button class="m2-back" onclick="backModal('m2TransReg','mTransacciones')"><i class="bi bi-arrow-left"></i> Volver</button>
    </div>
    <div class="m2-body">
      <div class="m2-form-row-2">
        <div class="m2-form-row">
          <label class="m2-label">Tipo *</label>
          <select class="m2-select" name="tipo" id="select_Create_Type_Transaction">
            <option value="">selcione una opción</option>
            <?php foreach ($arrayTipoMovimiento as $TipoMovimiento)
              echo '<option value = "' . $TipoMovimiento["id"] . '">' . $TipoMovimiento["tipo_movimiento"] . '</option>'; ?>
          </select>
        </div>
        <div class="m2-form-row">
          <label class="m2-label">Monto *</label>
          <input class="m2-input" type="number" name="monto" placeholder="0" min="0" id="input_Monto_aacount_transaction">
        </div>
      </div>
      <div class="m2-form-row-2">
        <div class="m2-form-row">
          <label class="m2-label">Cuenta *</label>
          <select class="m2-select" name="cuenta_id" id="select_Create_aacount_transaction">

          </select>
        </div>
        <div class="m2-form-row">
          <label class="m2-label">Categoría</label>
          <select class="m2-select" name="categoria_id" id="select_Create_Category_transaction">
            <option value="">selcione una opción</option>
            <?php foreach ($arrayCategorias as $Categorias)
              echo '<option value = "' . $Categorias["id"] . '">' . $Categorias["nombre"] . '</option>'; ?>
          </select>
        </div>
      </div>
      <div class="m2-form-row">
        <label class="m2-label">Destino</label>
        <input class="m2-input" type="text" name="monto" placeholder="Cuenta destino " id="input_destination_aacount_transaction">
      </div>
      <div class="m2-form-row">
        <label class="m2-label">Fecha *</label>
        <input class="m2-input" type="date" name="fecha" id="Date_aacount_transaction">
      </div>
      <div class="m2-form-row"><label class="m2-label">Notas</label>
        <textarea class="m2-textarea" name="notas" placeholder="Observaciones (opcional)" id="input_Notes_aacount_transaction"></textarea>
      </div>
    </div>
    <div class="m2-foot">
      <button class="dw-btn btn-ghost" onclick="backModal('m2TransReg','mTransacciones')">Volver</button>
      <a class="dw-btn btn-green" id="btn_register_transaction">Registrar transacione</a>
    </div>
  </div>
</div>

<!-- ── CUENTAS: Ver ── -->
<div class="dw-overlay-2" id="m2CuentasVer" onclick="overlayClick2(event,'m2CuentasVer')">
  <div class="dw-modal-2">
    <div class="m2-head">
      <div class="m2-head-left">
        <div class="m2-head-icon" style="background:rgba(37,99,235,0.1);color:var(--info)"><i class="bi bi-list-ul"></i></div>
        <div class="m2-title">Ver cuentas</div>
      </div>

    </div>
    <div class="m2-body">
      <div class="m2-section-tag">Filtros</div>
      <div class="m2-form-row-2">
        <div class="m2-form-row">
          <label class="m2-label">Tipo de cuenta</label>
          <select class="m2-select" name="tipo_cuenta">
            <option value="">Selecione una opcion</option>
          </select>
        </div>
        <div class="m2-form-row">
          <label class="m2-label">Estado</label>
          <select class="m2-select" name="estado">
            <option value="">Selecione una opcion</option>
            <?php foreach ($arrayEstado as $Status)
              echo '<option value = "' . $Status["id"] . '">' . $Status["tipo_estado"] . '</option>'; ?>
          </select>
        </div>
      </div>
      <div class="m2-divider"></div>
      <div class="m2-section-tag">Cuentas activas</div>
      <div class="m2-result-box" id="Container_acounts">

      </div>
    </div>
    <div class="m2-foot">
      <button class="dw-btn btn-ghost" onclick="backModal('m2CuentasVer','mCuentas')">Volver</button>
      <a class="dw-btn btn-blue" id="btn_view_acounts">Ver todas</a>
    </div>
  </div>
</div>

<!-- ── CUENTAS: Crear ── -->
<div class="dw-overlay-2" id="m2CuentasCrear" onclick="overlayClick2(event,'m2CuentasCrear')">
  <div class="dw-modal-2">
    <div class="m2-head">
      <div class="m2-head-left">
        <div class="m2-head-icon" style="background:rgba(37,99,235,0.1);color:var(--info)"><i class="bi bi-plus-circle"></i></div>
        <div class="m2-title">Crear cuenta</div>
      </div>
      <button class="m2-back" onclick="backModal('m2CuentasCrear','mCuentas')"><i class="bi bi-arrow-left"></i> Volver</button>
    </div>
    <div class="m2-body">
      <div class="m2-form-row">
        <label class="m2-label">Nombre de la cuenta *</label>
        <input class="m2-input" type="text" name="nombre" placeholder="Ej: Bancolombia principal" id="input_create_aacount">
      </div>
      <div class="m2-form-row-2">
        <div class="m2-form-row">
          <label class="m2-label">Tipo *</label>
          <select class="m2-select" name="tipo" id="select_create_aacount">
            <option value="">Selecione una opcion</option>
            <?php foreach ($arrayTipoCuenta as $TypeAccount)
              echo '<option value = "' . $TypeAccount["id"] . '">' . $TypeAccount["Tipo_cuenta"] . '</option>'; ?>
          </select>
        </div>
      </div>
      <div class="m2-form-row"><label class="m2-label">Descripción</label>
        <textarea class="m2-textarea" name="descripcion" placeholder="Opcional" id="description_create_aacount"></textarea>
      </div>
    </div>
    <div class="m2-foot">
      <button class="dw-btn btn-ghost" onclick="backModal('m2CuentasCrear','mCuentas')">Volver</button>
      <a class="dw-btn btn-blue" id="btn_create_aacount">Crear cuenta</a>
    </div>
  </div>
</div>

<!-- ── PRÉSTAMOS: Ver ── -->
<div class="dw-overlay-2" id="m2PrestamosVer" onclick="overlayClick2(event,'m2PrestamosVer')">
  <div class="dw-modal-2">
    <div class="m2-head">
      <div class="m2-head-left">
        <div class="m2-head-icon" style="background:rgba(217,119,6,0.1);color:var(--amber)"><i class="bi bi-list-ul"></i></div>
        <div class="m2-title">Ver préstamos</div>
      </div>
      <button class="m2-back" onclick="backModal('m2PrestamosVer','mPrestamos')"><i class="bi bi-arrow-left"></i> Volver</button>
    </div>
    <div class="m2-body">
      <div class="m2-section-tag">Filtros</div>
      <div class="m2-form-row-2">
        <div class="m2-form-row"><label class="m2-label">Desde</label><input class="m2-input" type="date" name="fecha_desde"></div>
        <div class="m2-form-row"><label class="m2-label">Hasta</label><input class="m2-input" type="date" name="fecha_hasta"></div>
      </div>
      <div class="m2-form-row-2">
        <div class="m2-form-row">
          <label class="m2-label">Tipo</label>
          <select class="m2-select" name="tipo">
            <option value="">selcione una opción</option>
            <?php foreach ($arrayTipoMovimiento as $TipoMovimiento)
              echo '<option value = "' . $TipoMovimiento["id"] . '">' . $TipoMovimiento["tipo_movimiento"] . '</option>'; ?>
          </select>
        </div>
        <div class="m2-form-row">
          <label class="m2-label">Estado</label>
          <select class="m2-select" name="estado">
            <option value="">Selecione una opcion</option>
            <?php foreach ($arrayEstado as $Status)
              echo '<option value = "' . $Status["id"] . '">' . $Status["tipo_estado"] . '</option>'; ?>
          </select>
        </div>
      </div>
      <div class="m2-divider"></div>
      <div class="m2-section-tag">Préstamos</div>
      <div class="m2-result-box">
        <div class="m2-result-row"><span class="m2-result-label">Juan P. — Dado <span class="m2-badge badge-green">Activo</span></span><span class="m2-result-val">$500,000</span></div>
        <div class="m2-result-row"><span class="m2-result-label">Banco — Recibido <span class="m2-badge badge-amber">Pendiente</span></span><span class="m2-result-val">$5,000,000</span></div>
        <div class="m2-result-row"><span class="m2-result-label">María L. — Dado <span class="m2-badge badge-red">Vencido</span></span><span class="m2-result-val gas">$200,000</span></div>
      </div>
    </div>
    <div class="m2-foot">
      <button class="dw-btn btn-ghost" onclick="backModal('m2PrestamosVer','mPrestamos')">Volver</button>
      <a href="<?= APP_URL ?>?controller=Prestamo&action=index" class="dw-btn btn-amber">Ver todos</a>
    </div>
  </div>
</div>

<!-- ── PRÉSTAMOS: Registrar ── -->
<div class="dw-overlay-2" id="m2PrestamosReg" onclick="overlayClick2(event,'m2PrestamosReg')">
  <div class="dw-modal-2">
    <div class="m2-head">
      <div class="m2-head-left">
        <div class="m2-head-icon" style="background:rgba(217,119,6,0.1);color:var(--amber)"><i class="bi bi-plus-circle"></i></div>
        <div class="m2-title">Registrar préstamo</div>
      </div>
      <button class="m2-back" onclick="backModal('m2PrestamosReg','mPrestamos')"><i class="bi bi-arrow-left"></i> Volver</button>
    </div>
    <div class="m2-body">
      <div class="m2-form-row-2">
        <div class="m2-form-row">
          <label class="m2-label">Tipo *</label>
          <select class="m2-select" name="tipo">
            <option>Dado</option>
            <option>Recibido</option>
          </select>
        </div>
        <div class="m2-form-row"><label class="m2-label">Monto *</label><input class="m2-input" type="number" name="monto" placeholder="0" min="0"></div>
      </div>
      <div class="m2-form-row"><label class="m2-label">Persona / Entidad *</label><input class="m2-input" type="text" name="persona" placeholder="Nombre del prestamista o deudor"></div>
      <div class="m2-form-row-2">
        <div class="m2-form-row"><label class="m2-label">Fecha inicio *</label><input class="m2-input" type="date" name="fecha_inicio"></div>
        <div class="m2-form-row"><label class="m2-label">Fecha vence</label><input class="m2-input" type="date" name="fecha_vence"></div>
      </div>
      <div class="m2-form-row-2">
        <div class="m2-form-row"><label class="m2-label">Interés %</label><input class="m2-input" type="number" name="interes" placeholder="0" min="0" step="0.1"></div>
        <div class="m2-form-row">
          <label class="m2-label">Cuenta *</label>
          <select class="m2-select" name="cuenta_id">
            <option>Efectivo</option>
            <option>Bancolombia</option>
            <option>Nequi</option>
          </select>
        </div>
      </div>
      <div class="m2-form-row"><label class="m2-label">Notas</label><textarea class="m2-textarea" name="notas" placeholder="Opcional"></textarea></div>
    </div>
    <div class="m2-foot">
      <button class="dw-btn btn-ghost" onclick="backModal('m2PrestamosReg','mPrestamos')">Volver</button>
      <a href="<?= APP_URL ?>?controller=Prestamo&action=create" class="dw-btn btn-amber">Ir al formulario</a>
    </div>
  </div>
</div>

<!-- ── PRÉSTAMOS: Pagos y cuotas ── -->
<div class="dw-overlay-2" id="m2PagosCuotas" onclick="overlayClick2(event,'m2PagosCuotas')">
  <div class="dw-modal-2">
    <div class="m2-head">
      <div class="m2-head-left">
        <div class="m2-head-icon" style="background:rgba(217,119,6,0.1);color:var(--amber)"><i class="bi bi-calendar-check"></i></div>
        <div class="m2-title">Pagos y cuotas</div>
      </div>
      <button class="m2-back" onclick="backModal('m2PagosCuotas','mPrestamos')"><i class="bi bi-arrow-left"></i> Volver</button>
    </div>
    <div class="m2-body">
      <div class="m2-section-tag">Filtros</div>
      <div class="m2-form-row-2">
        <div class="m2-form-row">
          <label class="m2-label">Préstamo</label>
          <select class="m2-select" name="prestamo_id">
            <option value="">Todos</option>
            <option>Juan P.</option>
            <option>Banco</option>
          </select>
        </div>
        <div class="m2-form-row">
          <label class="m2-label">Estado cuota</label>
          <select class="m2-select" name="estado_cuota">
            <option value="">Todas</option>
            <option>Pendiente</option>
            <option>Pagada</option>
            <option>Vencida</option>
          </select>
        </div>
      </div>
      <div class="m2-divider"></div>
      <div class="m2-section-tag">Cuotas</div>
      <div class="m2-result-box">
        <div class="m2-result-row"><span class="m2-result-label">Cuota 1 — ene 2025 <span class="m2-badge badge-green">Pagada</span></span><span class="m2-result-val">$250,000</span></div>
        <div class="m2-result-row"><span class="m2-result-label">Cuota 2 — feb 2025 <span class="m2-badge badge-amber">Pendiente</span></span><span class="m2-result-val">$250,000</span></div>
        <div class="m2-result-row"><span class="m2-result-label">Cuota 3 — mar 2025 <span class="m2-badge badge-red">Vencida</span></span><span class="m2-result-val gas">$250,000</span></div>
      </div>
    </div>
    <div class="m2-foot">
      <button class="dw-btn btn-ghost" onclick="backModal('m2PagosCuotas','mPrestamos')">Volver</button>
      <a href="<?= APP_URL ?>?controller=Prestamo&action=pagos" class="dw-btn btn-amber">Ver todas las cuotas</a>
    </div>
  </div>
</div>

<!-- ── CATEGORÍAS: Ver ── -->
<div class="dw-overlay-2" id="m2CategoriasVer" onclick="overlayClick2(event,'m2CategoriasVer')">
  <div class="dw-modal-2">
    <div class="m2-head">
      <div class="m2-head-left">
        <div class="m2-head-icon" style="background:rgba(124,58,237,0.1);color:var(--purple)"><i class="bi bi-list-ul"></i></div>
        <div class="m2-title">Ver categorías</div>
      </div>
      <button class="m2-back" onclick="backModal('m2CategoriasVer','mCategorias')"><i class="bi bi-arrow-left"></i> Volver</button>
    </div>
    <div class="m2-body">
      <div class="m2-section-tag">Filtros</div>
      <div class="m2-form-row-2">
        <div class="m2-form-row">
          <label class="m2-label">Tipo</label>
          <select class="m2-select" name="tipo">
            <option value="">Todas</option>
            <option>Ingreso</option>
            <option>Gasto</option>
          </select>
        </div>
        <div class="m2-form-row">
          <label class="m2-label">Estado</label>
          <select class="m2-select" name="estado">
            <option value="">Todas</option>
            <option>Activa</option>
            <option>Inactiva</option>
          </select>
        </div>
      </div>
      <div class="m2-divider"></div>
      <div class="m2-section-tag">Categorías</div>
      <div class="m2-result-box">
        <div class="m2-result-row"><span class="m2-result-label">Alimentación <span class="m2-badge badge-red">Gasto</span></span><span class="m2-result-val"><span class="m2-badge badge-green">Activa</span></span></div>
        <div class="m2-result-row"><span class="m2-result-label">Salario <span class="m2-badge badge-green">Ingreso</span></span><span class="m2-result-val"><span class="m2-badge badge-green">Activa</span></span></div>
        <div class="m2-result-row"><span class="m2-result-label">Transporte <span class="m2-badge badge-red">Gasto</span></span><span class="m2-result-val"><span class="m2-badge badge-green">Activa</span></span></div>
        <div class="m2-result-row"><span class="m2-result-label">Vivienda <span class="m2-badge badge-red">Gasto</span></span><span class="m2-result-val"><span class="m2-badge badge-green">Activa</span></span></div>
      </div>
    </div>
    <div class="m2-foot">
      <button class="dw-btn btn-ghost" onclick="backModal('m2CategoriasVer','mCategorias')">Volver</button>
      <a href="<?= APP_URL ?>?controller=Categoria&action=index" class="dw-btn btn-purple">Ver todas</a>
    </div>
  </div>
</div>

<!-- ── CATEGORÍAS: Crear ── -->
<div class="dw-overlay-2" id="m2CategoriasCrear" onclick="overlayClick2(event,'m2CategoriasCrear')">
  <div class="dw-modal-2">
    <div class="m2-head">
      <div class="m2-head-left">
        <div class="m2-head-icon" style="background:rgba(124,58,237,0.1);color:var(--purple)"><i class="bi bi-plus-circle"></i></div>
        <div class="m2-title">Crear categoría</div>
      </div>
      <button class="m2-back" onclick="backModal('m2CategoriasCrear','mCategorias')"><i class="bi bi-arrow-left"></i> Volver</button>
    </div>
    <div class="m2-body">
      <div class="m2-form-row"><label class="m2-label">Nombre *</label><input class="m2-input" type="text" name="nombre" placeholder="Ej: Alimentación"></div>
      <div class="m2-form-row-2">
        <div class="m2-form-row">
          <label class="m2-label">Tipo *</label>
          <select class="m2-select" name="tipo">
            <option>Gasto</option>
            <option>Ingreso</option>
          </select>
        </div>
        <div class="m2-form-row">
          <label class="m2-label">Color</label>
          <select class="m2-select" name="color">
            <option>Verde</option>
            <option>Azul</option>
            <option>Rojo</option>
            <option>Morado</option>
            <option>Naranja</option>
          </select>
        </div>
      </div>
      <div class="m2-form-row">
        <label class="m2-label">Ícono</label>
        <select class="m2-select" name="icono">
          <option>🍔 Comida</option>
          <option>🏠 Vivienda</option>
          <option>🚗 Transporte</option>
          <option>💊 Salud</option>
          <option>🎓 Educación</option>
          <option>💰 Salario</option>
          <option>🎉 Ocio</option>
        </select>
      </div>
      <div class="m2-form-row"><label class="m2-label">Descripción</label><textarea class="m2-textarea" name="descripcion" placeholder="Opcional"></textarea></div>
    </div>
    <div class="m2-foot">
      <button class="dw-btn btn-ghost" onclick="backModal('m2CategoriasCrear','mCategorias')">Volver</button>
      <a href="<?= APP_URL ?>?controller=Categoria&action=create" class="dw-btn btn-purple">Ir al formulario</a>
    </div>
  </div>
</div>

<!-- ── REPORTES: Mensual ── -->
<div class="dw-overlay-2" id="m2RepMensual" onclick="overlayClick2(event,'m2RepMensual')">
  <div class="dw-modal-2">
    <div class="m2-head">
      <div class="m2-head-left">
        <div class="m2-head-icon" style="background:rgba(13,148,136,0.1);color:var(--teal)"><i class="bi bi-calendar-month"></i></div>
        <div class="m2-title">Reporte mensual</div>
      </div>
      <button class="m2-back" onclick="backModal('m2RepMensual','mReportes')"><i class="bi bi-arrow-left"></i> Volver</button>
    </div>
    <div class="m2-body">
      <div class="m2-section-tag">Filtros</div>
      <div class="m2-form-row-2">
        <div class="m2-form-row">
          <label class="m2-label">Mes</label>
          <select class="m2-select" name="mes">
            <option>Enero</option>
            <option>Febrero</option>
            <option>Marzo</option>
            <option>Abril</option>
            <option selected>Mayo</option>
            <option>Junio</option>
            <option>Julio</option>
            <option>Agosto</option>
            <option>Septiembre</option>
            <option>Octubre</option>
            <option>Noviembre</option>
            <option>Diciembre</option>
          </select>
        </div>
        <div class="m2-form-row">
          <label class="m2-label">Año</label>
          <select class="m2-select" name="anio">
            <option>2024</option>
            <option selected>2025</option>
          </select>
        </div>
      </div>
      <div class="m2-form-row">
        <label class="m2-label">Cuenta</label>
        <select class="m2-select" name="cuenta_id">
          <option value="">Todas</option>
          <option>Efectivo</option>
          <option>Bancolombia</option>
          <option>Nequi</option>
        </select>
      </div>
      <div class="m2-divider"></div>
      <div class="m2-section-tag">Resumen del mes</div>
      <div class="m2-result-box">
        <div class="m2-result-row"><span class="m2-result-label">Total ingresos</span><span class="m2-result-val ing">$3,700,000</span></div>
        <div class="m2-result-row"><span class="m2-result-label">Total gastos</span><span class="m2-result-val gas">$1,080,000</span></div>
        <div class="m2-result-row"><span class="m2-result-label" style="font-weight:600">Balance</span><span class="m2-result-val ing" style="font-weight:700">$2,620,000</span></div>
      </div>
    </div>
    <div class="m2-foot">
      <button class="dw-btn btn-ghost" onclick="backModal('m2RepMensual','mReportes')">Volver</button>
      <a href="<?= APP_URL ?>?controller=Reporte&action=mensual" class="dw-btn btn-teal">Ver reporte completo</a>
    </div>
  </div>
</div>

<!-- ── REPORTES: Balance general ── -->
<div class="dw-overlay-2" id="m2RepBalance" onclick="overlayClick2(event,'m2RepBalance')">
  <div class="dw-modal-2">
    <div class="m2-head">
      <div class="m2-head-left">
        <div class="m2-head-icon" style="background:rgba(13,148,136,0.1);color:var(--teal)"><i class="bi bi-graph-up-arrow"></i></div>
        <div class="m2-title">Balance general</div>
      </div>
      <button class="m2-back" onclick="backModal('m2RepBalance','mReportes')"><i class="bi bi-arrow-left"></i> Volver</button>
    </div>
    <div class="m2-body">
      <div class="m2-section-tag">Filtros</div>
      <div class="m2-form-row-2">
        <div class="m2-form-row"><label class="m2-label">Desde</label><input class="m2-input" type="date" name="fecha_desde"></div>
        <div class="m2-form-row"><label class="m2-label">Hasta</label><input class="m2-input" type="date" name="fecha_hasta"></div>
      </div>
      <div class="m2-form-row-2">
        <div class="m2-form-row">
          <label class="m2-label">Cuenta</label>
          <select class="m2-select" name="cuenta_id">
            <option value="">Todas</option>
            <option>Efectivo</option>
            <option>Bancolombia</option>
          </select>
        </div>
        <div class="m2-form-row">
          <label class="m2-label">Agrupar por</label>
          <select class="m2-select" name="agrupar">
            <option>Categoría</option>
            <option>Cuenta</option>
            <option>Mes</option>
          </select>
        </div>
      </div>
      <div class="m2-divider"></div>
      <div class="m2-section-tag">Resumen</div>
      <div class="m2-result-box">
        <div class="m2-result-row"><span class="m2-result-label">Alimentación</span><span class="m2-result-val gas">-$540,000</span></div>
        <div class="m2-result-row"><span class="m2-result-label">Vivienda</span><span class="m2-result-val gas">-$900,000</span></div>
        <div class="m2-result-row"><span class="m2-result-label">Salario</span><span class="m2-result-val ing">+$6,400,000</span></div>
      </div>
    </div>
    <div class="m2-foot">
      <button class="dw-btn btn-ghost" onclick="backModal('m2RepBalance','mReportes')">Volver</button>
      <a href="<?= APP_URL ?>?controller=Reporte&action=balance" class="dw-btn btn-teal">Ver balance completo</a>
    </div>
  </div>
</div>

<!-- ── REPORTES: Préstamos ── -->
<div class="dw-overlay-2" id="m2RepPrestamos" onclick="overlayClick2(event,'m2RepPrestamos')">
  <div class="dw-modal-2">
    <div class="m2-head">
      <div class="m2-head-left">
        <div class="m2-head-icon" style="background:rgba(13,148,136,0.1);color:var(--teal)"><i class="bi bi-cash-coin"></i></div>
        <div class="m2-title">Reporte de préstamos</div>
      </div>
      <button class="m2-back" onclick="backModal('m2RepPrestamos','mReportes')"><i class="bi bi-arrow-left"></i> Volver</button>
    </div>
    <div class="m2-body">
      <div class="m2-section-tag">Filtros</div>
      <div class="m2-form-row-2">
        <div class="m2-form-row">
          <label class="m2-label">Tipo</label>
          <select class="m2-select" name="tipo">
            <option value="">Todos</option>
            <option>Dados</option>
            <option>Recibidos</option>
          </select>
        </div>
        <div class="m2-form-row">
          <label class="m2-label">Estado</label>
          <select class="m2-select" name="estado">
            <option value="">Todos</option>
            <option>Activo</option>
            <option>Vencido</option>
            <option>Pagado</option>
          </select>
        </div>
      </div>
      <div class="m2-divider"></div>
      <div class="m2-section-tag">Resumen</div>
      <div class="m2-result-box">
        <div class="m2-result-row"><span class="m2-result-label">Por cobrar</span><span class="m2-result-val ing">$700,000</span></div>
        <div class="m2-result-row"><span class="m2-result-label">Por pagar</span><span class="m2-result-val gas">$5,000,000</span></div>
        <div class="m2-result-row"><span class="m2-result-label">Vencidos</span><span class="m2-result-val" style="color:var(--amber)">$200,000</span></div>
      </div>
    </div>
    <div class="m2-foot">
      <button class="dw-btn btn-ghost" onclick="backModal('m2RepPrestamos','mReportes')">Volver</button>
      <a href="<?= APP_URL ?>?controller=Reporte&action=prestamos" class="dw-btn btn-teal">Ver reporte completo</a>
    </div>
  </div>
</div>

<!-- ============================================================
     SCRIPTS
     ============================================================ -->
<script src="<?php echo PATH_JS; ?>Home.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>