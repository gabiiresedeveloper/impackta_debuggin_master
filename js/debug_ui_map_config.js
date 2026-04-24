/**
 * DEBUG UI MAP - Auto-mapping configuration
 * Maps element IDs/selectors to their database table, field, action, endpoint, source, and notes.
 * The debug_ui_map.js script will auto-apply these as data-* attributes at runtime.
 *
 * Format:
 *   selector: { table, field, action, endpoint, source, notes }
 *
 * Selectors can be:
 *   - "#elementId" — matches by ID
 *   - ".className" — matches by class
 *   - "name=fieldName" — matches by name attribute
 *   - "*pattern*" — matches IDs containing 'pattern'
 */
var DBG_UI_MAP_CONFIG = {

    // =====================================================================
    // INDEX.PHP — Login
    // =====================================================================
    '#usuario': { table: 'clientesusuarios', field: 'codigo', action: 'READ', endpoint: 'comprobacion_login.php', source: 'index.php', notes: 'Email o codigo de usuario para login' },
    '#password': { table: 'clientesusuarios', field: 'password', action: 'VALIDATE', endpoint: 'comprobacion_login.php', source: 'index.php', notes: 'Contrasena para login' },
    '#recordar_email': { table: 'clientesusuarios', field: 'codigo', action: 'READ', endpoint: 'enviar_recordar_password.php', source: 'index.php', notes: 'Email para recuperar contrasena' },

    // =====================================================================
    // PERFILNEW.PHP — Perfil de usuario (ya tiene data-* en HTML)
    // =====================================================================
    // (Estos ya se añadieron directamente en el HTML)

    // =====================================================================
    // ENVIOS.PHP — Nuevo envío (formulario completo)
    // =====================================================================
    // --- Cabecera formulario ---
    '#nuevo_envio_formulario_pais_destino': { table: 'albaranes', field: 'paisDestino', action: 'INSERT', endpoint: 'nuevo_envio_formulario_utilizado.php', source: 'envios.php', notes: 'Pais destino del envio' },
    '#nuevo_envio_formulario_servicio': { table: 'albaranes', field: 'servicio', action: 'INSERT', endpoint: 'nuevo_envio_formulario_utilizado.php', source: 'envios.php', notes: 'Servicio de transporte seleccionado' },
    '#nuevo_envio_formulario_fecha': { table: 'albaranes', field: 'fecha', action: 'INSERT', endpoint: 'nuevo_envio_formulario_utilizado.php', source: 'envios.php', notes: 'Fecha de recogida del envio' },
    '#nuevo_envio_formulario_referencia': { table: 'albaranes', field: 'referencia', action: 'INSERT', endpoint: 'nuevo_envio_formulario_utilizado.php', source: 'envios.php', notes: 'Referencia del envio' },
    '#nuevo_envio_formulario_departamento_nombre': { table: 'albaranes', field: 'departamento', action: 'INSERT', endpoint: 'nuevo_envio_formulario_utilizado.php', source: 'envios.php', notes: 'Departamento del remitente' },
    '#nuevo_envio_formulario_centro_de_coste': { table: 'albaranes', field: 'centrodecoste', action: 'INSERT', endpoint: 'nuevo_envio_formulario_utilizado.php', source: 'envios.php', notes: 'Centro de coste' },
    // --- Remitente ---
    '#nuevo_envio_formulario_remitente': { table: 'albaranes', field: 'remitente', action: 'INSERT', endpoint: 'nuevo_envio_formulario_utilizado.php', source: 'envios.php', notes: 'Nombre remitente' },
    '#nuevo_envio_formulario_cp_remitente': { table: 'albaranes', field: 'cpRemitente', action: 'INSERT', endpoint: 'nuevo_envio_formulario_utilizado.php', source: 'envios.php', notes: 'CP remitente' },
    '#nuevo_envio_formulario_poblacion_remitente': { table: 'albaranes', field: 'poblacionRemitente', action: 'INSERT', endpoint: 'nuevo_envio_formulario_utilizado.php', source: 'envios.php', notes: 'Poblacion remitente' },
    '#nuevo_envio_formulario_direccion_remitente': { table: 'albaranes', field: 'direccionRemitente', action: 'INSERT', endpoint: 'nuevo_envio_formulario_utilizado.php', source: 'envios.php', notes: 'Direccion remitente' },
    '#nuevo_envio_formulario_pais_remitente': { table: 'albaranes', field: 'paisOrigen', action: 'INSERT', endpoint: 'nuevo_envio_formulario_utilizado.php', source: 'envios.php', notes: 'Pais remitente' },
    '#nuevo_envio_formulario_telefono_remitente': { table: 'albaranes', field: 'telefonoRemitente', action: 'INSERT', endpoint: 'nuevo_envio_formulario_utilizado.php', source: 'envios.php', notes: 'Telefono remitente' },
    '#nuevo_envio_formulario_email_remitente': { table: 'albaranes', field: 'emailRemitente', action: 'INSERT', endpoint: 'nuevo_envio_formulario_utilizado.php', source: 'envios.php', notes: 'Email remitente' },
    // --- Destinatario ---
    '#nuevo_envio_formulario_buscar_destinatario': { table: 'albaranes', field: 'destinatario', action: 'INSERT', endpoint: 'nuevo_envio_formulario_utilizado.php', source: 'envios.php', notes: 'Buscar/nombre destinatario' },
    '#nuevo_envio_formulario_cp_destino': { table: 'albaranes', field: 'cpDestino', action: 'INSERT', endpoint: 'nuevo_envio_formulario_utilizado.php', source: 'envios.php', notes: 'CP destino' },
    '#nuevo_envio_formulario_poblacion_destino': { table: 'albaranes', field: 'poblacionDestino', action: 'INSERT', endpoint: 'nuevo_envio_formulario_utilizado.php', source: 'envios.php', notes: 'Poblacion destino' },
    '#nuevo_envio_formulario_direccion_destino': { table: 'albaranes', field: 'direccionDestino', action: 'INSERT', endpoint: 'nuevo_envio_formulario_utilizado.php', source: 'envios.php', notes: 'Direccion destino' },
    '#nuevo_envio_formulario_telefono_destino': { table: 'albaranes', field: 'telefonoDestino', action: 'INSERT', endpoint: 'nuevo_envio_formulario_utilizado.php', source: 'envios.php', notes: 'Telefono destino' },
    '#nuevo_envio_formulario_movil_destino': { table: 'albaranes', field: 'movilDestino', action: 'INSERT', endpoint: 'nuevo_envio_formulario_utilizado.php', source: 'envios.php', notes: 'Movil destino' },
    '#nuevo_envio_formulario_email_destino': { table: 'albaranes', field: 'emailDestino', action: 'INSERT', endpoint: 'nuevo_envio_formulario_utilizado.php', source: 'envios.php', notes: 'Email destino' },
    '#nuevo_envio_formulario_observaciones_destino': { table: 'albaranes', field: 'observaciones', action: 'INSERT', endpoint: 'nuevo_envio_formulario_utilizado.php', source: 'envios.php', notes: 'Observaciones del envio' },
    '#nuevo_envio_formulario_codigo_destinatario': { table: 'direcciones', field: 'codigo', action: 'INSERT', endpoint: 'nuevo_envio_formulario_utilizado.php', source: 'envios.php', notes: 'Codigo para guardar contacto' },
    '#nuevo_envio_formulario_guardar': { table: 'direcciones', field: '-', action: 'INSERT', endpoint: 'nuevo_envio_formulario_utilizado.php', source: 'envios.php', notes: 'Checkbox: guardar destinatario en contactos' },
    // --- Bultos/Peso ---
    '#nuevo_envio_formulario_bultos': { table: 'albaranes', field: 'bultos', action: 'INSERT', endpoint: 'nuevo_envio_formulario_utilizado.php', source: 'envios.php', notes: 'Numero de bultos' },
    '#nuevo_envio_formulario_peso_total': { table: 'albaranes', field: 'peso', action: 'INSERT', endpoint: 'nuevo_envio_formulario_utilizado.php', source: 'envios.php', notes: 'Peso total en kg' },
    '#nuevo_envio_formulario_reembolso': { table: 'albaranes', field: 'reembolso', action: 'INSERT', endpoint: 'nuevo_envio_formulario_utilizado.php', source: 'envios.php', notes: 'Reembolso en EUR' },
    '#nuevo_envio_formulario_anticipo': { table: 'albaranes', field: 'anticipo', action: 'INSERT', endpoint: 'nuevo_envio_formulario_utilizado.php', source: 'envios.php', notes: 'Anticipo en EUR' },
    '#nuevo_envio_formulario_valor': { table: 'albaranes', field: 'valor', action: 'INSERT', endpoint: 'nuevo_envio_formulario_utilizado.php', source: 'envios.php', notes: 'Valor declarado del envio' },
    '#nuevo_envio_formulario_descripcion': { table: 'albaranes', field: 'descripcion', action: 'INSERT', endpoint: 'nuevo_envio_formulario_utilizado.php', source: 'envios.php', notes: 'Descripcion del contenido' },
    '#nuevo_envio_formulario_VAT': { table: 'albaranes', field: 'VAT', action: 'INSERT', endpoint: 'nuevo_envio_formulario_utilizado.php', source: 'envios.php', notes: 'VAT aduanas' },
    '#nuevo_envio_formulario_precio_factura': { table: 'albaranes', field: 'precioFactura', action: 'INSERT', endpoint: 'nuevo_envio_formulario_utilizado.php', source: 'envios.php', notes: 'Precio factura aduanas' },

    // --- Nuevo envío rápido (wizard) ---
    '#nuevo_envio_pais_destino': { table: 'albaranes', field: 'paisDestino', action: 'INSERT', endpoint: 'gestiones_controller.php', source: 'envios.php', notes: 'Pais destino (wizard rapido)' },
    '#nuevo_envio_servicio': { table: 'albaranes', field: 'servicio', action: 'INSERT', endpoint: 'gestiones_controller.php', source: 'envios.php', notes: 'Servicio transporte (wizard)' },
    '#nuevo_envio_fecha': { table: 'albaranes', field: 'fecha', action: 'INSERT', endpoint: 'gestiones_controller.php', source: 'envios.php', notes: 'Fecha recogida (wizard)' },
    '#nuevo_envio_departamento_nombre': { table: 'albaranes', field: 'departamento', action: 'INSERT', endpoint: 'gestiones_controller.php', source: 'envios.php', notes: 'Departamento (wizard)' },
    '#nuevo_envio_referencia': { table: 'albaranes', field: 'referencia', action: 'INSERT', endpoint: 'gestiones_controller.php', source: 'envios.php', notes: 'Referencia (wizard)' },
    '#nuevo_envio_centro_de_coste': { table: 'albaranes', field: 'centrodecoste', action: 'INSERT', endpoint: 'gestiones_controller.php', source: 'envios.php', notes: 'Centro de coste (wizard)' },
    '#nuevo_envio_buscar_destinatario': { table: 'albaranes', field: 'destinatario', action: 'INSERT', endpoint: 'gestiones_controller.php', source: 'envios.php', notes: 'Buscar destinatario (wizard)' },
    '#nuevo_envio_cp': { table: 'albaranes', field: 'cpDestino', action: 'INSERT', endpoint: 'gestiones_controller.php', source: 'envios.php', notes: 'CP destino (wizard)' },
    '#nuevo_envio_poblacion': { table: 'albaranes', field: 'poblacionDestino', action: 'INSERT', endpoint: 'gestiones_controller.php', source: 'envios.php', notes: 'Poblacion destino (wizard)' },
    '#nuevo_envio_direccion': { table: 'albaranes', field: 'direccionDestino', action: 'INSERT', endpoint: 'gestiones_controller.php', source: 'envios.php', notes: 'Direccion destino (wizard)' },
    '#nuevo_envio_telefono': { table: 'albaranes', field: 'telefonoDestino', action: 'INSERT', endpoint: 'gestiones_controller.php', source: 'envios.php', notes: 'Telefono destino (wizard)' },
    '#nuevo_envio_movil': { table: 'albaranes', field: 'movilDestino', action: 'INSERT', endpoint: 'gestiones_controller.php', source: 'envios.php', notes: 'Movil destino (wizard)' },
    '#nuevo_envio_email': { table: 'albaranes', field: 'emailDestino', action: 'INSERT', endpoint: 'gestiones_controller.php', source: 'envios.php', notes: 'Email destino (wizard)' },
    '#nuevo_envio_observaciones': { table: 'albaranes', field: 'observaciones', action: 'INSERT', endpoint: 'gestiones_controller.php', source: 'envios.php', notes: 'Observaciones (wizard)' },
    '#nuevo_envio_bultos': { table: 'albaranes', field: 'bultos', action: 'INSERT', endpoint: 'gestiones_controller.php', source: 'envios.php', notes: 'Bultos (wizard)' },
    '#nuevo_envio_peso_total': { table: 'albaranes', field: 'peso', action: 'INSERT', endpoint: 'gestiones_controller.php', source: 'envios.php', notes: 'Peso total (wizard)' },
    '#nuevo_envio_reembolso': { table: 'albaranes', field: 'reembolso', action: 'INSERT', endpoint: 'gestiones_controller.php', source: 'envios.php', notes: 'Reembolso (wizard)' },
    '#nuevo_envio_anticipo': { table: 'albaranes', field: 'anticipo', action: 'INSERT', endpoint: 'gestiones_controller.php', source: 'envios.php', notes: 'Anticipo (wizard)' },
    '#nuevo_envio_valor': { table: 'albaranes', field: 'valor', action: 'INSERT', endpoint: 'gestiones_controller.php', source: 'envios.php', notes: 'Valor declarado (wizard)' },
    '#nuevo_envio_retorno': { table: 'albaranes', field: 'retorno', action: 'INSERT', endpoint: 'gestiones_controller.php', source: 'envios.php', notes: 'Retorno si/no' },
    '#nuevo_envio_sabado': { table: 'albaranes', field: 'sabado', action: 'INSERT', endpoint: 'gestiones_controller.php', source: 'envios.php', notes: 'Entrega sabado si/no' },
    '#nuevo_envio_portes_debidos': { table: 'albaranes', field: 'portesDebidos', action: 'INSERT', endpoint: 'gestiones_controller.php', source: 'envios.php', notes: 'Portes debidos si/no' },
    '#nuevo_envio_aviso_sms': { table: 'albaranes', field: 'avisoSMS', action: 'INSERT', endpoint: 'gestiones_controller.php', source: 'envios.php', notes: 'Aviso SMS destino' },
    '#nuevo_envio_aviso_email_destino': { table: 'albaranes', field: 'avisoEmailDestino', action: 'INSERT', endpoint: 'gestiones_controller.php', source: 'envios.php', notes: 'Aviso email destino' },
    '#nuevo_envio_aviso_email_origen': { table: 'albaranes', field: 'avisoEmailOrigen', action: 'INSERT', endpoint: 'gestiones_controller.php', source: 'envios.php', notes: 'Aviso email origen' },
    '#nuevo_envio_albaran_cliente': { table: 'albaranes', field: 'albaranCliente', action: 'INSERT', endpoint: 'gestiones_controller.php', source: 'envios.php', notes: 'Albaran del cliente' },
    '#nuevo_envio_gestion_origen': { table: 'albaranes', field: 'gestionOrigen', action: 'INSERT', endpoint: 'gestiones_controller.php', source: 'envios.php', notes: 'Gestion en origen' },
    '#nuevo_envio_gestion_destino': { table: 'albaranes', field: 'gestionDestino', action: 'INSERT', endpoint: 'gestiones_controller.php', source: 'envios.php', notes: 'Gestion en destino' },
    '#nuevo_envio_descripcion': { table: 'albaranes', field: 'descripcion', action: 'INSERT', endpoint: 'gestiones_controller.php', source: 'envios.php', notes: 'Descripcion contenido (wizard)' },
    '#nuevo_envio_trampilla': { table: 'albaranes', field: 'trampilla', action: 'INSERT', endpoint: 'gestiones_controller.php', source: 'envios.php', notes: 'Trampilla si/no (paleteria)' },
    '#nuevo_envio_citaprevia': { table: 'albaranes', field: 'citaPrevia', action: 'INSERT', endpoint: 'gestiones_controller.php', source: 'envios.php', notes: 'Cita previa si/no (paleteria)' },
    '#nuevo_envio_despaletizar': { table: 'albaranes', field: 'despaletizar', action: 'INSERT', endpoint: 'gestiones_controller.php', source: 'envios.php', notes: 'Despaletizar si/no' },

    // --- Filtros consulta envios ---
    '#albaranes_fecha_desde': { table: 'albaranes', field: 'fecha', action: 'FILTER', endpoint: 'cargar_albaranes.php', source: 'envios.php', notes: 'Filtro: fecha desde' },
    '#albaranes_fecha_hasta': { table: 'albaranes', field: 'fecha', action: 'FILTER', endpoint: 'cargar_albaranes.php', source: 'envios.php', notes: 'Filtro: fecha hasta' },
    '#albaranes_numero_desde': { table: 'albaranes', field: 'idAlbaran', action: 'FILTER', endpoint: 'cargar_albaranes.php', source: 'envios.php', notes: 'Filtro: numero albaran desde' },
    '#albaranes_numero_hasta': { table: 'albaranes', field: 'idAlbaran', action: 'FILTER', endpoint: 'cargar_albaranes.php', source: 'envios.php', notes: 'Filtro: numero albaran hasta' },
    '#albaranes_portes_pagados': { table: 'albaranes', field: 'portesDebidos', action: 'FILTER', endpoint: 'cargar_albaranes.php', source: 'envios.php', notes: 'Filtro: portes pagados' },
    '#albaranes_portes_debidos': { table: 'albaranes', field: 'portesDebidos', action: 'FILTER', endpoint: 'cargar_albaranes.php', source: 'envios.php', notes: 'Filtro: portes debidos' },
    '#albaranes_retorno': { table: 'albaranes', field: 'retorno', action: 'FILTER', endpoint: 'cargar_albaranes.php', source: 'envios.php', notes: 'Filtro: retorno' },
    '#albaranes_sabado': { table: 'albaranes', field: 'sabado', action: 'FILTER', endpoint: 'cargar_albaranes.php', source: 'envios.php', notes: 'Filtro: entrega sabado' },
    '#albaranes_albaran_cliente': { table: 'albaranes', field: 'albaranCliente', action: 'FILTER', endpoint: 'cargar_albaranes.php', source: 'envios.php', notes: 'Filtro: albaran cliente' },
    '#albaranes_sms_destino': { table: 'albaranes', field: 'avisoSMS', action: 'FILTER', endpoint: 'cargar_albaranes.php', source: 'envios.php', notes: 'Filtro: aviso SMS' },
    '#albaranes_email_destino': { table: 'albaranes', field: 'avisoEmailDestino', action: 'FILTER', endpoint: 'cargar_albaranes.php', source: 'envios.php', notes: 'Filtro: aviso email destino' },
    '#albaranes_email_origen': { table: 'albaranes', field: 'avisoEmailOrigen', action: 'FILTER', endpoint: 'cargar_albaranes.php', source: 'envios.php', notes: 'Filtro: aviso email origen' },
    '#albaranes_reembolso': { table: 'albaranes', field: 'reembolso', action: 'FILTER', endpoint: 'cargar_albaranes.php', source: 'envios.php', notes: 'Filtro: reembolso' },
    '#albaranes_servicio': { table: 'albaranes', field: 'servicio', action: 'FILTER', endpoint: 'cargar_albaranes.php', source: 'envios.php', notes: 'Filtro: servicio' },
    '#albaranes_peso_desde': { table: 'albaranes', field: 'peso', action: 'FILTER', endpoint: 'cargar_albaranes.php', source: 'envios.php', notes: 'Filtro: peso desde' },
    '#albaranes_peso_hasta': { table: 'albaranes', field: 'peso', action: 'FILTER', endpoint: 'cargar_albaranes.php', source: 'envios.php', notes: 'Filtro: peso hasta' },
    '#albaranes_bultos_desde': { table: 'albaranes', field: 'bultos', action: 'FILTER', endpoint: 'cargar_albaranes.php', source: 'envios.php', notes: 'Filtro: bultos desde' },
    '#albaranes_bultos_hasta': { table: 'albaranes', field: 'bultos', action: 'FILTER', endpoint: 'cargar_albaranes.php', source: 'envios.php', notes: 'Filtro: bultos hasta' },
    '#rangePicker': { table: 'albaranes', field: 'fecha', action: 'FILTER', endpoint: 'cargar_albaranes.php', source: 'envios.php', notes: 'Filtro: rango de fechas' },
    '#nombreFiltroTags': { table: 'etiquetas', field: 'nombre', action: 'FILTER', endpoint: 'cargar_albaranes.php', source: 'envios.php', notes: 'Filtro: buscar por tags' },

    // =====================================================================
    // RECOGIDAS.PHP — Recogidas
    // =====================================================================
    '#nueva_recogida_servicio': { table: 'recogidas', field: 'servicio', action: 'INSERT', endpoint: 'nueva_recogida_programada.php', source: 'recogidas.php', notes: 'Servicio recogida' },
    '#nueva_recogida_fecha': { table: 'recogidas', field: 'fecha', action: 'INSERT', endpoint: 'nueva_recogida_programada.php', source: 'recogidas.php', notes: 'Fecha recogida' },
    '#nueva_recogida_departamento_nombre': { table: 'recogidas', field: 'departamento', action: 'INSERT', endpoint: 'nueva_recogida_programada.php', source: 'recogidas.php', notes: 'Departamento recogida' },
    '#nueva_recogida_referencia': { table: 'recogidas', field: 'referencia', action: 'INSERT', endpoint: 'nueva_recogida_programada.php', source: 'recogidas.php', notes: 'Referencia recogida' },
    '#nueva_recogida_remitente': { table: 'recogidas', field: 'remitente', action: 'INSERT', endpoint: 'nueva_recogida_programada.php', source: 'recogidas.php', notes: 'Remitente recogida' },
    '#nueva_recogida_cp': { table: 'recogidas', field: 'cp', action: 'INSERT', endpoint: 'nueva_recogida_programada.php', source: 'recogidas.php', notes: 'CP recogida' },
    '#nueva_recogida_poblacion': { table: 'recogidas', field: 'poblacion', action: 'INSERT', endpoint: 'nueva_recogida_programada.php', source: 'recogidas.php', notes: 'Poblacion recogida' },
    '#nueva_recogida_direccion': { table: 'recogidas', field: 'direccion', action: 'INSERT', endpoint: 'nueva_recogida_programada.php', source: 'recogidas.php', notes: 'Direccion recogida' },
    '#nueva_recogida_telefono': { table: 'recogidas', field: 'telefono', action: 'INSERT', endpoint: 'nueva_recogida_programada.php', source: 'recogidas.php', notes: 'Telefono recogida' },
    '#nueva_recogida_email': { table: 'recogidas', field: 'email', action: 'INSERT', endpoint: 'nueva_recogida_programada.php', source: 'recogidas.php', notes: 'Email recogida' },
    '#nueva_recogida_observaciones': { table: 'recogidas', field: 'observaciones', action: 'INSERT', endpoint: 'nueva_recogida_programada.php', source: 'recogidas.php', notes: 'Observaciones recogida' },
    '#nueva_recogida_bultos': { table: 'recogidas', field: 'bultos', action: 'INSERT', endpoint: 'nueva_recogida_programada.php', source: 'recogidas.php', notes: 'Bultos recogida' },
    '#nueva_recogida_peso': { table: 'recogidas', field: 'peso', action: 'INSERT', endpoint: 'nueva_recogida_programada.php', source: 'recogidas.php', notes: 'Peso recogida' },
    '#recogidas_fecha_desde': { table: 'recogidas', field: 'fecha', action: 'FILTER', endpoint: 'cargar_recogidas.php', source: 'recogidas.php', notes: 'Filtro: fecha desde' },
    '#recogidas_fecha_hasta': { table: 'recogidas', field: 'fecha', action: 'FILTER', endpoint: 'cargar_recogidas.php', source: 'recogidas.php', notes: 'Filtro: fecha hasta' },

    // =====================================================================
    // CONTACTOS.PHP — Direcciones/Contactos
    // =====================================================================
    '#nueva_direccion_nombre': { table: 'direcciones', field: 'nombre', action: 'INSERT', endpoint: 'nueva_direccion.php', source: 'contactos.php', notes: 'Nombre del contacto' },
    '#nueva_direccion_codigo': { table: 'direcciones', field: 'codigo', action: 'INSERT', endpoint: 'nueva_direccion.php', source: 'contactos.php', notes: 'Codigo del contacto' },
    '#nueva_direccion_cp': { table: 'direcciones', field: 'cp', action: 'INSERT', endpoint: 'nueva_direccion.php', source: 'contactos.php', notes: 'CP del contacto' },
    '#nueva_direccion_poblacion': { table: 'direcciones', field: 'poblacion', action: 'INSERT', endpoint: 'nueva_direccion.php', source: 'contactos.php', notes: 'Poblacion del contacto' },
    '#nueva_direccion_direccion': { table: 'direcciones', field: 'direccion', action: 'INSERT', endpoint: 'nueva_direccion.php', source: 'contactos.php', notes: 'Direccion del contacto' },
    '#nueva_direccion_telefono': { table: 'direcciones', field: 'telefono', action: 'INSERT', endpoint: 'nueva_direccion.php', source: 'contactos.php', notes: 'Telefono del contacto' },
    '#nueva_direccion_movil': { table: 'direcciones', field: 'movil', action: 'INSERT', endpoint: 'nueva_direccion.php', source: 'contactos.php', notes: 'Movil del contacto' },
    '#nueva_direccion_email': { table: 'direcciones', field: 'email', action: 'INSERT', endpoint: 'nueva_direccion.php', source: 'contactos.php', notes: 'Email del contacto' },
    '#nueva_direccion_observaciones': { table: 'direcciones', field: 'observaciones', action: 'INSERT', endpoint: 'nueva_direccion.php', source: 'contactos.php', notes: 'Observaciones del contacto' },
    '#buscar_direccion': { table: 'direcciones', field: '-', action: 'FILTER', endpoint: 'cargar_direcciones.php', source: 'contactos.php', notes: 'Buscar contacto/direccion' },

    // =====================================================================
    // DIRECTOS.PHP — Envíos directos
    // =====================================================================
    '#nuevo_directo_servicio': { table: 'directos', field: 'servicio', action: 'INSERT', endpoint: 'nuevo_directo.php', source: 'directos.php', notes: 'Servicio directo' },
    '#nuevo_directo_fecha': { table: 'directos', field: 'fecha', action: 'INSERT', endpoint: 'nuevo_directo.php', source: 'directos.php', notes: 'Fecha directo' },
    '#nuevo_directo_remitente': { table: 'directos', field: 'remitente', action: 'INSERT', endpoint: 'nuevo_directo.php', source: 'directos.php', notes: 'Remitente directo' },
    '#nuevo_directo_cp_origen': { table: 'directos', field: 'cpOrigen', action: 'INSERT', endpoint: 'nuevo_directo.php', source: 'directos.php', notes: 'CP origen directo' },
    '#nuevo_directo_poblacion_origen': { table: 'directos', field: 'poblacionOrigen', action: 'INSERT', endpoint: 'nuevo_directo.php', source: 'directos.php', notes: 'Poblacion origen directo' },
    '#nuevo_directo_direccion_origen': { table: 'directos', field: 'direccionOrigen', action: 'INSERT', endpoint: 'nuevo_directo.php', source: 'directos.php', notes: 'Direccion origen directo' },
    '#nuevo_directo_destinatario': { table: 'directos', field: 'destinatario', action: 'INSERT', endpoint: 'nuevo_directo.php', source: 'directos.php', notes: 'Destinatario directo' },
    '#nuevo_directo_cp_destino': { table: 'directos', field: 'cpDestino', action: 'INSERT', endpoint: 'nuevo_directo.php', source: 'directos.php', notes: 'CP destino directo' },
    '#nuevo_directo_poblacion_destino': { table: 'directos', field: 'poblacionDestino', action: 'INSERT', endpoint: 'nuevo_directo.php', source: 'directos.php', notes: 'Poblacion destino directo' },
    '#nuevo_directo_direccion_destino': { table: 'directos', field: 'direccionDestino', action: 'INSERT', endpoint: 'nuevo_directo.php', source: 'directos.php', notes: 'Direccion destino directo' },
    '#nuevo_directo_telefono': { table: 'directos', field: 'telefono', action: 'INSERT', endpoint: 'nuevo_directo.php', source: 'directos.php', notes: 'Telefono directo' },
    '#nuevo_directo_bultos': { table: 'directos', field: 'bultos', action: 'INSERT', endpoint: 'nuevo_directo.php', source: 'directos.php', notes: 'Bultos directo' },
    '#nuevo_directo_peso': { table: 'directos', field: 'peso', action: 'INSERT', endpoint: 'nuevo_directo.php', source: 'directos.php', notes: 'Peso directo' },
    '#nuevo_directo_observaciones': { table: 'directos', field: 'observaciones', action: 'INSERT', endpoint: 'nuevo_directo.php', source: 'directos.php', notes: 'Observaciones directo' },

    // =====================================================================
    // LLEGADAS.PHP — Llegadas
    // =====================================================================
    '#llegadas_fecha_desde': { table: 'albaranes', field: 'fechaLlegada', action: 'FILTER', endpoint: 'cargar_llegadas.php', source: 'llegadas.php', notes: 'Filtro: fecha llegada desde' },
    '#llegadas_fecha_hasta': { table: 'albaranes', field: 'fechaLlegada', action: 'FILTER', endpoint: 'cargar_llegadas.php', source: 'llegadas.php', notes: 'Filtro: fecha llegada hasta' },

    // =====================================================================
    // DEVOLUCIONES.PHP — Devoluciones
    // =====================================================================
    '#devoluciones_fecha_desde': { table: 'albaranes', field: 'fecha', action: 'FILTER', endpoint: 'cargar_devoluciones.php', source: 'devoluciones.php', notes: 'Filtro: fecha devolucion desde' },
    '#devoluciones_fecha_hasta': { table: 'albaranes', field: 'fecha', action: 'FILTER', endpoint: 'cargar_devoluciones.php', source: 'devoluciones.php', notes: 'Filtro: fecha devolucion hasta' },

    // =====================================================================
    // FOLLOWUP.PHP — Follow-up
    // =====================================================================
    '#nuevo_followup_nombre': { table: 'followup', field: 'nombre', action: 'INSERT', endpoint: 'nuevo_followup.php', source: 'followup.php', notes: 'Nombre follow-up' },
    '#nuevo_followup_email': { table: 'followup', field: 'email', action: 'INSERT', endpoint: 'nuevo_followup.php', source: 'followup.php', notes: 'Email follow-up' },
    '#nuevo_followup_asunto': { table: 'followup', field: 'asunto', action: 'INSERT', endpoint: 'nuevo_followup.php', source: 'followup.php', notes: 'Asunto follow-up' },
    '#nuevo_followup_mensaje': { table: 'followup', field: 'mensaje', action: 'INSERT', endpoint: 'nuevo_followup.php', source: 'followup.php', notes: 'Mensaje follow-up' },
    '#editar_followup_nombre': { table: 'followup', field: 'nombre', action: 'UPDATE', endpoint: 'editar_followup.php', source: 'followup.php', notes: 'Editar nombre follow-up' },
    '#editar_followup_email': { table: 'followup', field: 'email', action: 'UPDATE', endpoint: 'editar_followup.php', source: 'followup.php', notes: 'Editar email follow-up' },
    '#editar_followup_asunto': { table: 'followup', field: 'asunto', action: 'UPDATE', endpoint: 'editar_followup.php', source: 'followup.php', notes: 'Editar asunto follow-up' },
    '#editar_followup_mensaje': { table: 'followup', field: 'mensaje', action: 'UPDATE', endpoint: 'editar_followup.php', source: 'followup.php', notes: 'Editar mensaje follow-up' },

    // =====================================================================
    // PEDIDOS.PHP / PEDIDOS_LOGISTICA.PHP — Pedidos
    // =====================================================================
    '#nuevo_pedido_producto': { table: 'pedidos', field: 'producto', action: 'INSERT', endpoint: 'nuevo_pedido.php', source: 'pedidos.php', notes: 'Producto del pedido' },
    '#nuevo_pedido_cantidad': { table: 'pedidos', field: 'cantidad', action: 'INSERT', endpoint: 'nuevo_pedido.php', source: 'pedidos.php', notes: 'Cantidad del pedido' },
    '#nuevo_pedido_observaciones': { table: 'pedidos', field: 'observaciones', action: 'INSERT', endpoint: 'nuevo_pedido.php', source: 'pedidos.php', notes: 'Observaciones del pedido' },
    '#buscar_pedido': { table: 'pedidos', field: '-', action: 'FILTER', endpoint: 'cargar_pedidos_logistica.php', source: 'pedidos_logistica.php', notes: 'Buscar pedido' },

    // =====================================================================
    // CONTROL_STOCK.PHP — Stock
    // =====================================================================
    '#buscar_producto': { table: 'productos', field: '-', action: 'FILTER', endpoint: 'cargar_stock_administrador.php', source: 'control_stock.php', notes: 'Buscar producto en stock' },
    '#nuevo_producto_nombre': { table: 'productos', field: 'nombre', action: 'INSERT', endpoint: 'nuevo_producto.php', source: 'control_stock.php', notes: 'Nombre nuevo producto' },
    '#nuevo_producto_sku': { table: 'productos', field: 'sku', action: 'INSERT', endpoint: 'nuevo_producto.php', source: 'control_stock.php', notes: 'SKU nuevo producto' },
    '#nuevo_producto_ean': { table: 'productos', field: 'ean', action: 'INSERT', endpoint: 'nuevo_producto.php', source: 'control_stock.php', notes: 'EAN nuevo producto' },
    '#nuevo_producto_peso': { table: 'productos', field: 'peso', action: 'INSERT', endpoint: 'nuevo_producto.php', source: 'control_stock.php', notes: 'Peso nuevo producto' },

    // =====================================================================
    // ENTRADAS.PHP — Entradas de stock
    // =====================================================================
    '#nueva_entrada_proveedor': { table: 'entradas', field: 'proveedor', action: 'INSERT', endpoint: 'nueva_entrada.php', source: 'entradas.php', notes: 'Proveedor entrada' },
    '#nueva_entrada_referencia': { table: 'entradas', field: 'referencia', action: 'INSERT', endpoint: 'nueva_entrada.php', source: 'entradas.php', notes: 'Referencia entrada' },
    '#nueva_entrada_observaciones': { table: 'entradas', field: 'observaciones', action: 'INSERT', endpoint: 'nueva_entrada.php', source: 'entradas.php', notes: 'Observaciones entrada' },

    // =====================================================================
    // SALIDAS.PHP — Salidas de stock
    // =====================================================================
    '#nueva_salida_destinatario': { table: 'salidas', field: 'destinatario', action: 'INSERT', endpoint: 'nueva_salida.php', source: 'salidas.php', notes: 'Destinatario salida' },
    '#nueva_salida_referencia': { table: 'salidas', field: 'referencia', action: 'INSERT', endpoint: 'nueva_salida.php', source: 'salidas.php', notes: 'Referencia salida' },
    '#nueva_salida_observaciones': { table: 'salidas', field: 'observaciones', action: 'INSERT', endpoint: 'nueva_salida.php', source: 'salidas.php', notes: 'Observaciones salida' },

    // =====================================================================
    // FACTURACION.PHP — Facturacion
    // =====================================================================
    '#facturacion_fecha_desde': { table: 'facturas', field: 'fecha', action: 'FILTER', endpoint: 'cargar_facturas.php', source: 'facturacion.php', notes: 'Filtro: fecha factura desde' },
    '#facturacion_fecha_hasta': { table: 'facturas', field: 'fecha', action: 'FILTER', endpoint: 'cargar_facturas.php', source: 'facturacion.php', notes: 'Filtro: fecha factura hasta' },

    // =====================================================================
    // TARIFAS.PHP
    // =====================================================================
    '#buscar_tarifa': { table: 'tarifas', field: '-', action: 'FILTER', endpoint: 'cargar_tarifas.php', source: 'tarifas.php', notes: 'Buscar tarifa' },

    // =====================================================================
    // MENSAJES.PHP — Mensajes/Siniestros
    // =====================================================================
    '#nuevo_mensaje_asunto': { table: 'mensajes', field: 'asunto', action: 'INSERT', endpoint: 'nuevo_mensaje.php', source: 'mensajes.php', notes: 'Asunto del mensaje' },
    '#nuevo_mensaje_mensaje': { table: 'mensajes', field: 'mensaje', action: 'INSERT', endpoint: 'nuevo_mensaje.php', source: 'mensajes.php', notes: 'Cuerpo del mensaje' },
    '#nuevo_mensaje_albaran': { table: 'mensajes', field: 'albaran', action: 'INSERT', endpoint: 'nuevo_mensaje.php', source: 'mensajes.php', notes: 'Albaran asociado al mensaje' },

    // =====================================================================
    // ECOMMERCE.PHP / CONFIG_ECOMMERCE.PHP
    // =====================================================================
    '#ecommerce_api_key': { table: 'clientesecommerce', field: 'apiKey', action: 'UPDATE', endpoint: 'config_ecommerce.php', source: 'ecommerce.php', notes: 'API key ecommerce' },
    '#ecommerce_tienda': { table: 'clientesecommerce', field: 'tienda', action: 'UPDATE', endpoint: 'config_ecommerce.php', source: 'ecommerce.php', notes: 'URL tienda ecommerce' },

    // =====================================================================
    // ADMINISTRACION.PHP
    // =====================================================================
    '#buscar_administracion': { table: 'facturas', field: '-', action: 'FILTER', endpoint: 'cargar_administracion.php', source: 'administracion.php', notes: 'Buscar en administracion' },

    // =====================================================================
    // GRUPOS_PERMISOSNEW.PHP
    // =====================================================================
    '#nuevo_grupo_nombre': { table: 'clientesusuariosgrupos', field: 'nombre', action: 'INSERT', endpoint: 'nuevo_grupo.php', source: 'grupos_permisosNew.php', notes: 'Nombre del grupo de permisos' },
    '#buscar_grupo': { table: 'clientesusuariosgrupos', field: '-', action: 'FILTER', endpoint: 'cargar_grupos.php', source: 'grupos_permisosNew.php', notes: 'Buscar grupo' },

    // =====================================================================
    // CARGAR_PERMISOS_POR_GRUPO.PHP
    // =====================================================================
    '#permisos_grupo_envios': { table: 'clientesusuariosgrupos', field: 'permisoConsultarAlbaran,permisoNuevoAlbaran', action: 'UPDATE', endpoint: 'editar_grupo.php', source: 'cargar_permisos_por_grupo.php', notes: 'Permiso grupo: Envios' },
    '#permisos_grupo_recogidas': { table: 'clientesusuariosgrupos', field: 'permisoRecogidas', action: 'UPDATE', endpoint: 'editar_grupo.php', source: 'cargar_permisos_por_grupo.php', notes: 'Permiso grupo: Recogidas' },
    '#permisos_grupo_llegadas': { table: 'clientesusuariosgrupos', field: 'permisoLlegadas', action: 'UPDATE', endpoint: 'editar_grupo.php', source: 'cargar_permisos_por_grupo.php', notes: 'Permiso grupo: Llegadas' },
    '#permisos_grupo_devoluciones': { table: 'clientesusuariosgrupos', field: 'permisoDevoluciones', action: 'UPDATE', endpoint: 'editar_grupo.php', source: 'cargar_permisos_por_grupo.php', notes: 'Permiso grupo: Devoluciones' },
    '#permisos_grupo_incidencias': { table: 'clientesusuariosgrupos', field: 'permisoIncidencias', action: 'UPDATE', endpoint: 'editar_grupo.php', source: 'cargar_permisos_por_grupo.php', notes: 'Permiso grupo: Incidencias' },
    '#permisos_grupo_followup': { table: 'clientesusuariosgrupos', field: 'permisoFollowup', action: 'UPDATE', endpoint: 'editar_grupo.php', source: 'cargar_permisos_por_grupo.php', notes: 'Permiso grupo: Follow-up' },
    '#permisos_grupo_administracion': { table: 'clientesusuariosgrupos', field: 'permisoAdministracion', action: 'UPDATE', endpoint: 'editar_grupo.php', source: 'cargar_permisos_por_grupo.php', notes: 'Permiso grupo: Administracion' },
    '#permisos_grupo_configuracion': { table: 'clientesusuariosgrupos', field: 'permisoConfiguracion', action: 'UPDATE', endpoint: 'editar_grupo.php', source: 'cargar_permisos_por_grupo.php', notes: 'Permiso grupo: Configuracion' },
    '#permisos_grupo_contactos': { table: 'clientesusuariosgrupos', field: 'permisoContactos', action: 'UPDATE', endpoint: 'editar_grupo.php', source: 'cargar_permisos_por_grupo.php', notes: 'Permiso grupo: Contactos' },
    '#permisos_grupo_facturacion': { table: 'clientesusuariosgrupos', field: 'permisoFacturacion', action: 'UPDATE', endpoint: 'editar_grupo.php', source: 'cargar_permisos_por_grupo.php', notes: 'Permiso grupo: Facturacion' },
    '#permisos_grupo_tarifas': { table: 'clientesusuariosgrupos', field: 'permisoTarifas', action: 'UPDATE', endpoint: 'editar_grupo.php', source: 'cargar_permisos_por_grupo.php', notes: 'Permiso grupo: Tarifas' },
    '#permisos_grupo_stock': { table: 'clientesusuariosgrupos', field: 'permisoStock', action: 'UPDATE', endpoint: 'editar_grupo.php', source: 'cargar_permisos_por_grupo.php', notes: 'Permiso grupo: Stock' },
    '#permisos_grupo_pedidos': { table: 'clientesusuariosgrupos', field: 'permisoPedidos', action: 'UPDATE', endpoint: 'editar_grupo.php', source: 'cargar_permisos_por_grupo.php', notes: 'Permiso grupo: Pedidos logistica' },
    '#permisos_grupo_presupuesto': { table: 'clientesusuariosgrupos', field: 'permisoPresupuesto', action: 'UPDATE', endpoint: 'editar_grupo.php', source: 'cargar_permisos_por_grupo.php', notes: 'Permiso grupo: Presupuesto' },

    // =====================================================================
    // CARGAR_NOTIFICACIONES.PHP
    // =====================================================================
    '#notificacion_gestiones': { table: 'clientesusuarios', field: 'notificacionGestiones', action: 'UPDATE', endpoint: 'editar_notificaciones.php', source: 'cargar_notificaciones.php', notes: 'Notificacion: gestiones' },
    '#notificacion_siniestros': { table: 'clientesusuarios', field: 'notificacionSiniestros', action: 'UPDATE', endpoint: 'editar_notificaciones.php', source: 'cargar_notificaciones.php', notes: 'Notificacion: siniestros' },
    '#notificacion_recogidas': { table: 'clientesusuarios', field: 'notificacionRecogidas', action: 'UPDATE', endpoint: 'editar_notificaciones.php', source: 'cargar_notificaciones.php', notes: 'Notificacion: recogidas' },
    '#notificacion_email': { table: 'clientesusuarios', field: 'notificacionEmail', action: 'UPDATE', endpoint: 'editar_notificaciones.php', source: 'cargar_notificaciones.php', notes: 'Email para notificaciones' },

    // =====================================================================
    // CARGAR_ALBARAN_EDITAR.PHP — Editar albarán
    // =====================================================================
    '#editar_albaran_remitente': { table: 'albaranes', field: 'remitente', action: 'UPDATE', endpoint: 'editar_albaran.php', source: 'cargar_albaran_editar.php', notes: 'Editar remitente albaran' },
    '#editar_albaran_cp_remitente': { table: 'albaranes', field: 'cpRemitente', action: 'UPDATE', endpoint: 'editar_albaran.php', source: 'cargar_albaran_editar.php', notes: 'Editar CP remitente' },
    '#editar_albaran_poblacion_remitente': { table: 'albaranes', field: 'poblacionRemitente', action: 'UPDATE', endpoint: 'editar_albaran.php', source: 'cargar_albaran_editar.php', notes: 'Editar poblacion remitente' },
    '#editar_albaran_direccion_remitente': { table: 'albaranes', field: 'direccionRemitente', action: 'UPDATE', endpoint: 'editar_albaran.php', source: 'cargar_albaran_editar.php', notes: 'Editar direccion remitente' },
    '#editar_albaran_destinatario': { table: 'albaranes', field: 'destinatario', action: 'UPDATE', endpoint: 'editar_albaran.php', source: 'cargar_albaran_editar.php', notes: 'Editar destinatario albaran' },
    '#editar_albaran_cp_destino': { table: 'albaranes', field: 'cpDestino', action: 'UPDATE', endpoint: 'editar_albaran.php', source: 'cargar_albaran_editar.php', notes: 'Editar CP destino' },
    '#editar_albaran_poblacion_destino': { table: 'albaranes', field: 'poblacionDestino', action: 'UPDATE', endpoint: 'editar_albaran.php', source: 'cargar_albaran_editar.php', notes: 'Editar poblacion destino' },
    '#editar_albaran_direccion_destino': { table: 'albaranes', field: 'direccionDestino', action: 'UPDATE', endpoint: 'editar_albaran.php', source: 'cargar_albaran_editar.php', notes: 'Editar direccion destino' },
    '#editar_albaran_telefono_destino': { table: 'albaranes', field: 'telefonoDestino', action: 'UPDATE', endpoint: 'editar_albaran.php', source: 'cargar_albaran_editar.php', notes: 'Editar telefono destino' },
    '#editar_albaran_email_destino': { table: 'albaranes', field: 'emailDestino', action: 'UPDATE', endpoint: 'editar_albaran.php', source: 'cargar_albaran_editar.php', notes: 'Editar email destino' },
    '#editar_albaran_observaciones': { table: 'albaranes', field: 'observaciones', action: 'UPDATE', endpoint: 'editar_albaran.php', source: 'cargar_albaran_editar.php', notes: 'Editar observaciones albaran' },
    '#editar_albaran_referencia': { table: 'albaranes', field: 'referencia', action: 'UPDATE', endpoint: 'editar_albaran.php', source: 'cargar_albaran_editar.php', notes: 'Editar referencia albaran' },

    // =====================================================================
    // CARGAR_RECOGIDA_EDITAR.PHP — Editar recogida
    // =====================================================================
    '#editar_recogida_remitente': { table: 'recogidas', field: 'remitente', action: 'UPDATE', endpoint: 'editar_recogida.php', source: 'cargar_recogida_editar.php', notes: 'Editar remitente recogida' },
    '#editar_recogida_cp': { table: 'recogidas', field: 'cp', action: 'UPDATE', endpoint: 'editar_recogida.php', source: 'cargar_recogida_editar.php', notes: 'Editar CP recogida' },
    '#editar_recogida_poblacion': { table: 'recogidas', field: 'poblacion', action: 'UPDATE', endpoint: 'editar_recogida.php', source: 'cargar_recogida_editar.php', notes: 'Editar poblacion recogida' },
    '#editar_recogida_direccion': { table: 'recogidas', field: 'direccion', action: 'UPDATE', endpoint: 'editar_recogida.php', source: 'cargar_recogida_editar.php', notes: 'Editar direccion recogida' },
    '#editar_recogida_telefono': { table: 'recogidas', field: 'telefono', action: 'UPDATE', endpoint: 'editar_recogida.php', source: 'cargar_recogida_editar.php', notes: 'Editar telefono recogida' },

    // =====================================================================
    // FOLLOWUPSMS — Follow-up SMS
    // =====================================================================
    '#nuevo_followupsms_nombre': { table: 'followupsms', field: 'nombre', action: 'INSERT', endpoint: 'nuevo_followupsms.php', source: 'followupsms.php', notes: 'Nombre follow-up SMS' },
    '#nuevo_followupsms_telefono': { table: 'followupsms', field: 'telefono', action: 'INSERT', endpoint: 'nuevo_followupsms.php', source: 'followupsms.php', notes: 'Telefono follow-up SMS' },
    '#nuevo_followupsms_mensaje': { table: 'followupsms', field: 'mensaje', action: 'INSERT', endpoint: 'nuevo_followupsms.php', source: 'followupsms.php', notes: 'Mensaje follow-up SMS' },
    '#editar_followupsms_nombre': { table: 'followupsms', field: 'nombre', action: 'UPDATE', endpoint: 'editar_followupsms.php', source: 'followupsms.php', notes: 'Editar nombre follow-up SMS' },
    '#editar_followupsms_telefono': { table: 'followupsms', field: 'telefono', action: 'UPDATE', endpoint: 'editar_followupsms.php', source: 'followupsms.php', notes: 'Editar telefono follow-up SMS' },
    '#editar_followupsms_mensaje': { table: 'followupsms', field: 'mensaje', action: 'UPDATE', endpoint: 'editar_followupsms.php', source: 'followupsms.php', notes: 'Editar mensaje follow-up SMS' },

    // =====================================================================
    // TIENDA_NUEVA.PHP / TIENDA_EDITAR.PHP — Tiendas ecommerce
    // =====================================================================
    '#nueva_tienda_nombre': { table: 'clientesecommerce', field: 'nombre', action: 'INSERT', endpoint: 'nueva_tienda.php', source: 'tienda_nueva.php', notes: 'Nombre nueva tienda' },
    '#nueva_tienda_url': { table: 'clientesecommerce', field: 'url', action: 'INSERT', endpoint: 'nueva_tienda.php', source: 'tienda_nueva.php', notes: 'URL nueva tienda' },
    '#nueva_tienda_api_key': { table: 'clientesecommerce', field: 'apiKey', action: 'INSERT', endpoint: 'nueva_tienda.php', source: 'tienda_nueva.php', notes: 'API key nueva tienda' },
    '#nueva_tienda_plataforma': { table: 'clientesecommerce', field: 'plataforma', action: 'INSERT', endpoint: 'nueva_tienda.php', source: 'tienda_nueva.php', notes: 'Plataforma nueva tienda' },
    '#editar_tienda_nombre': { table: 'clientesecommerce', field: 'nombre', action: 'UPDATE', endpoint: 'editar_tienda.php', source: 'tienda_editar.php', notes: 'Editar nombre tienda' },
    '#editar_tienda_url': { table: 'clientesecommerce', field: 'url', action: 'UPDATE', endpoint: 'editar_tienda.php', source: 'tienda_editar.php', notes: 'Editar URL tienda' },
    '#editar_tienda_api_key': { table: 'clientesecommerce', field: 'apiKey', action: 'UPDATE', endpoint: 'editar_tienda.php', source: 'tienda_editar.php', notes: 'Editar API key tienda' },

    // =====================================================================
    // CARGAR_EDITAR_PRODUCTO.PHP — Editar producto stock
    // =====================================================================
    '#editar_producto_nombre': { table: 'productos', field: 'nombre', action: 'UPDATE', endpoint: 'editar_producto.php', source: 'cargar_editar_producto.php', notes: 'Editar nombre producto' },
    '#editar_producto_sku': { table: 'productos', field: 'sku', action: 'UPDATE', endpoint: 'editar_producto.php', source: 'cargar_editar_producto.php', notes: 'Editar SKU producto' },
    '#editar_producto_ean': { table: 'productos', field: 'ean', action: 'UPDATE', endpoint: 'editar_producto.php', source: 'cargar_editar_producto.php', notes: 'Editar EAN producto' },
    '#editar_producto_peso': { table: 'productos', field: 'peso', action: 'UPDATE', endpoint: 'editar_producto.php', source: 'cargar_editar_producto.php', notes: 'Editar peso producto' },
    '#editar_producto_minimo': { table: 'productos', field: 'stockMinimo', action: 'UPDATE', endpoint: 'editar_producto.php', source: 'cargar_editar_producto.php', notes: 'Editar stock minimo producto' },

    // =====================================================================
    // PRESUPUESTO / CALCULAR_PRESUPUESTOV2.PHP
    // =====================================================================
    '#presupuesto_cp_origen': { table: '-', field: 'cpOrigen', action: 'CALCULATE', endpoint: 'calcular_presupuestoV2.php', source: 'presupuesto.php', notes: 'CP origen presupuesto' },
    '#presupuesto_cp_destino': { table: '-', field: 'cpDestino', action: 'CALCULATE', endpoint: 'calcular_presupuestoV2.php', source: 'presupuesto.php', notes: 'CP destino presupuesto' },
    '#presupuesto_peso': { table: '-', field: 'peso', action: 'CALCULATE', endpoint: 'calcular_presupuestoV2.php', source: 'presupuesto.php', notes: 'Peso presupuesto' },
    '#presupuesto_bultos': { table: '-', field: 'bultos', action: 'CALCULATE', endpoint: 'calcular_presupuestoV2.php', source: 'presupuesto.php', notes: 'Bultos presupuesto' },

    // =====================================================================
    // CARGAR_LIMITACIONES_PEDIDOS.PHP
    // =====================================================================
    '#limitacion_pedido_producto': { table: 'limitaciones_pedidos', field: 'producto', action: 'INSERT', endpoint: 'nueva_limitacion_pedido.php', source: 'cargar_limitaciones_pedidos.php', notes: 'Producto limitacion pedido' },
    '#limitacion_pedido_cantidad': { table: 'limitaciones_pedidos', field: 'cantidadMaxima', action: 'INSERT', endpoint: 'nueva_limitacion_pedido.php', source: 'cargar_limitaciones_pedidos.php', notes: 'Cantidad maxima limitacion' },
    '#limitacion_pedido_periodo': { table: 'limitaciones_pedidos', field: 'periodo', action: 'INSERT', endpoint: 'nueva_limitacion_pedido.php', source: 'cargar_limitaciones_pedidos.php', notes: 'Periodo limitacion pedido' },

    // =====================================================================
    // RECOGIDAS.PHP — Formulario completo
    // =====================================================================
    '#nueva_recogida_formulario_fecha_hora': { table: 'recogidas', field: 'fecha,hora', action: 'INSERT', endpoint: 'nueva_recogida_programada.php', source: 'recogidas.php', notes: 'Fecha/hora recogida formulario' },
    '#nueva_recogida_formulario_referencia': { table: 'recogidas', field: 'referencia', action: 'INSERT', endpoint: 'nueva_recogida_programada.php', source: 'recogidas.php', notes: 'Referencia recogida formulario' },
    '#nueva_recogida_formulario_departamento_nombre': { table: 'recogidas', field: 'departamento', action: 'INSERT', endpoint: 'nueva_recogida_programada.php', source: 'recogidas.php', notes: 'Departamento recogida formulario' },
    '#nueva_recogida_formulario_centro_coste_nombre': { table: 'recogidas', field: 'centrodecoste', action: 'INSERT', endpoint: 'nueva_recogida_programada.php', source: 'recogidas.php', notes: 'Centro de coste recogida formulario' },
    '#nueva_recogida_formulario_pais_origen': { table: 'recogidas', field: 'paisOrigen', action: 'INSERT', endpoint: 'nueva_recogida_programada.php', source: 'recogidas.php', notes: 'Pais origen recogida formulario' },
    '#nueva_recogida_formulario_remitente': { table: 'recogidas', field: 'remitente', action: 'INSERT', endpoint: 'nueva_recogida_programada.php', source: 'recogidas.php', notes: 'Remitente recogida formulario' },
    '#nueva_recogida_formulario_contacto': { table: 'recogidas', field: 'contacto', action: 'INSERT', endpoint: 'nueva_recogida_programada.php', source: 'recogidas.php', notes: 'Persona contacto recogida formulario' },
    '#nueva_recogida_formulario_cp_origen': { table: 'recogidas', field: 'cpOrigen', action: 'INSERT', endpoint: 'nueva_recogida_programada.php', source: 'recogidas.php', notes: 'CP origen recogida formulario' },
    '#nueva_recogida_formulario_poblacion_origen': { table: 'recogidas', field: 'poblacionOrigen', action: 'INSERT', endpoint: 'nueva_recogida_programada.php', source: 'recogidas.php', notes: 'Poblacion origen recogida formulario' },
    '#nueva_recogida_formulario_direccion_origen': { table: 'recogidas', field: 'direccionOrigen', action: 'INSERT', endpoint: 'nueva_recogida_programada.php', source: 'recogidas.php', notes: 'Direccion origen recogida formulario' },
    '#nueva_recogida_formulario_telefono_origen': { table: 'recogidas', field: 'telefonoOrigen', action: 'INSERT', endpoint: 'nueva_recogida_programada.php', source: 'recogidas.php', notes: 'Telefono origen recogida formulario' },
    '#nueva_recogida_formulario_email_origen': { table: 'recogidas', field: 'emailOrigen', action: 'INSERT', endpoint: 'nueva_recogida_programada.php', source: 'recogidas.php', notes: 'Email origen recogida formulario' },
    '#nueva_recogida_formulario_observaciones_recogida': { table: 'recogidas', field: 'observaciones', action: 'INSERT', endpoint: 'nueva_recogida_programada.php', source: 'recogidas.php', notes: 'Observaciones recogida formulario' },
    '#nueva_recogida_formulario_pais_destino': { table: 'recogidas', field: 'paisDestino', action: 'INSERT', endpoint: 'nueva_recogida_programada.php', source: 'recogidas.php', notes: 'Pais destino recogida formulario' },
    '#nueva_recogida_formulario_cp_destino': { table: 'recogidas', field: 'cpDestino', action: 'INSERT', endpoint: 'nueva_recogida_programada.php', source: 'recogidas.php', notes: 'CP destino recogida formulario' },
    '#nueva_recogida_formulario_poblacion_destino': { table: 'recogidas', field: 'poblacionDestino', action: 'INSERT', endpoint: 'nueva_recogida_programada.php', source: 'recogidas.php', notes: 'Poblacion destino recogida formulario' },
    // --- Recogidas wizard ---
    '#nueva_recogida_bultos_palet': { table: 'recogidas', field: 'bultosPalet', action: 'INSERT', endpoint: 'nueva_recogida_programada.php', source: 'recogidas.php', notes: 'Numero palets recogida wizard' },
    '#nueva_recogida_etiquetas_2': { table: 'etiquetas', field: 'nombre', action: 'INSERT', endpoint: 'nueva_recogida_programada.php', source: 'recogidas.php', notes: 'Tags recogida wizard' },
    '#nueva_recogida_observaciones_recogida': { table: 'recogidas', field: 'observaciones', action: 'INSERT', endpoint: 'nueva_recogida_programada.php', source: 'recogidas.php', notes: 'Observaciones recogida wizard' },
    '#nueva_recogida_observaciones_envio': { table: 'recogidas', field: 'observacionesEnvio', action: 'INSERT', endpoint: 'nueva_recogida_programada.php', source: 'recogidas.php', notes: 'Observaciones envio recogida wizard' },
    '#nueva_recogida_reembolso': { table: 'recogidas', field: 'reembolso', action: 'INSERT', endpoint: 'nueva_recogida_programada.php', source: 'recogidas.php', notes: 'Reembolso recogida wizard' },
    '#nueva_recogida_retorno': { table: 'recogidas', field: 'retorno', action: 'INSERT', endpoint: 'nueva_recogida_programada.php', source: 'recogidas.php', notes: 'Retorno recogida wizard' },
    '#nueva_recogida_sabado': { table: 'recogidas', field: 'sabado', action: 'INSERT', endpoint: 'nueva_recogida_programada.php', source: 'recogidas.php', notes: 'Entrega sabado recogida wizard' },
    '#nueva_recogida_aviso_sms': { table: 'recogidas', field: 'avisoSMS', action: 'INSERT', endpoint: 'nueva_recogida_programada.php', source: 'recogidas.php', notes: 'Aviso SMS recogida wizard' },
    '#nueva_recogida_aviso_email_destino': { table: 'recogidas', field: 'avisoEmailDestino', action: 'INSERT', endpoint: 'nueva_recogida_programada.php', source: 'recogidas.php', notes: 'Aviso email destino recogida wizard' },
    '#nueva_recogida_aviso_email_origen': { table: 'recogidas', field: 'avisoEmailOrigen', action: 'INSERT', endpoint: 'nueva_recogida_programada.php', source: 'recogidas.php', notes: 'Aviso email origen recogida wizard' },
    '#nueva_recogida_albaran_cliente': { table: 'recogidas', field: 'albaranCliente', action: 'INSERT', endpoint: 'nueva_recogida_programada.php', source: 'recogidas.php', notes: 'Albaran cliente recogida wizard' },
    '#nueva_recogida_vehiculo': { table: 'recogidas', field: 'vehiculo', action: 'INSERT', endpoint: 'nueva_recogida_programada.php', source: 'recogidas.php', notes: 'Vehiculo recogida wizard' },
    '#nueva_recogida_horario1_desde1': { table: 'recogidas', field: 'horario1Desde', action: 'INSERT', endpoint: 'nueva_recogida_programada.php', source: 'recogidas.php', notes: 'Horario1 desde HH' },
    '#nueva_recogida_horario1_desde2': { table: 'recogidas', field: 'horario1Desde', action: 'INSERT', endpoint: 'nueva_recogida_programada.php', source: 'recogidas.php', notes: 'Horario1 desde mm' },
    '#nueva_recogida_horario1_hasta1': { table: 'recogidas', field: 'horario1Hasta', action: 'INSERT', endpoint: 'nueva_recogida_programada.php', source: 'recogidas.php', notes: 'Horario1 hasta HH' },
    '#nueva_recogida_horario1_hasta2': { table: 'recogidas', field: 'horario1Hasta', action: 'INSERT', endpoint: 'nueva_recogida_programada.php', source: 'recogidas.php', notes: 'Horario1 hasta mm' },
    '#nueva_recogida_horario2_desde1': { table: 'recogidas', field: 'horario2Desde', action: 'INSERT', endpoint: 'nueva_recogida_programada.php', source: 'recogidas.php', notes: 'Horario2 desde HH' },
    '#nueva_recogida_horario2_desde2': { table: 'recogidas', field: 'horario2Desde', action: 'INSERT', endpoint: 'nueva_recogida_programada.php', source: 'recogidas.php', notes: 'Horario2 desde mm' },
    '#nueva_recogida_horario2_hasta1': { table: 'recogidas', field: 'horario2Hasta', action: 'INSERT', endpoint: 'nueva_recogida_programada.php', source: 'recogidas.php', notes: 'Horario2 hasta HH' },
    '#nueva_recogida_horario2_hasta2': { table: 'recogidas', field: 'horario2Hasta', action: 'INSERT', endpoint: 'nueva_recogida_programada.php', source: 'recogidas.php', notes: 'Horario2 hasta mm' },
    '#recogidas_fecha_tipo': { table: 'recogidas', field: 'fecha', action: 'FILTER', endpoint: 'cargar_recogidas.php', source: 'recogidas.php', notes: 'Tipo de fecha filtro recogidas' },

    // =====================================================================
    // CONTACTOS.PHP — Nuevo contacto/direccion
    // =====================================================================
    '#nueva_direccion_pais': { table: 'direcciones', field: 'pais', action: 'INSERT', endpoint: 'nueva_direccion.php', source: 'contactos.php', notes: 'Pais del contacto' },
    '#nueva_direccion_destinatario': { table: 'direcciones', field: 'destinatario', action: 'INSERT', endpoint: 'nueva_direccion.php', source: 'contactos.php', notes: 'Destinatario del contacto' },
    '#nueva_direccion_contacto': { table: 'direcciones', field: 'contacto', action: 'INSERT', endpoint: 'nueva_direccion.php', source: 'contactos.php', notes: 'Persona de contacto' },
    '#nueva_direccion_etiquetas': { table: 'etiquetas', field: 'nombre', action: 'INSERT', endpoint: 'nueva_direccion.php', source: 'contactos.php', notes: 'Tags del contacto' },

    // =====================================================================
    // DIRECTOS.PHP — Envios directos (wizard + formulario)
    // =====================================================================
    '#observacionesOrigen': { table: 'directos', field: 'observacionesOrigen', action: 'INSERT', endpoint: 'nuevo_directo.php', source: 'directos.php', notes: 'Observaciones origen directo' },
    '#observacionesDestino': { table: 'directos', field: 'observacionesDestino', action: 'INSERT', endpoint: 'nuevo_directo.php', source: 'directos.php', notes: 'Observaciones destino directo' },

    // =====================================================================
    // LLEGADAS.PHP — Filtros
    // =====================================================================
    '#llegadas_fecha_tipo': { table: 'albaranes', field: 'fechaLlegada', action: 'FILTER', endpoint: 'cargar_llegadas.php', source: 'llegadas.php', notes: 'Tipo fecha filtro llegadas' },

    // =====================================================================
    // DEVOLUCIONES.PHP — Filtros
    // =====================================================================
    '#fecha_tipo': { table: 'albaranes', field: 'fecha', action: 'FILTER', endpoint: 'cargar_devoluciones.php', source: 'devoluciones.php', notes: 'Tipo fecha filtro devoluciones' },

    // =====================================================================
    // FOLLOWUP.PHP — Busqueda y filtros
    // =====================================================================
    '#followups_buscar': { table: 'followup', field: '-', action: 'FILTER', endpoint: 'cargar_followups.php', source: 'followup.php', notes: 'Buscar follow-ups activos' },
    '#followups_inactivos_buscar': { table: 'followup', field: '-', action: 'FILTER', endpoint: 'cargar_followups_inactivos.php', source: 'followup.php', notes: 'Buscar follow-ups inactivos' },
    '#followupsms_buscar': { table: 'followupsms', field: '-', action: 'FILTER', endpoint: 'cargar_followupsms.php', source: 'followup.php', notes: 'Buscar follow-ups SMS' },
    '#followupsms_inactivos_buscar': { table: 'followupsms', field: '-', action: 'FILTER', endpoint: 'cargar_followupsms_inactivos.php', source: 'followup.php', notes: 'Buscar follow-ups SMS inactivos' },
    '#enviar_followup_email': { table: 'followup', field: 'email', action: 'SEND', endpoint: 'enviar_followup.php', source: 'followup.php', notes: 'Email para enviar follow-up' },

    // =====================================================================
    // MENSAJES.PHP — Chat/Siniestros
    // =====================================================================
    '#texto_nueva_incidencia': { table: 'mensajes', field: 'mensaje', action: 'INSERT', endpoint: 'gestiones_controller.php', source: 'mensajes.php', notes: 'Texto nueva incidencia' },
    '#chat_rango': { table: 'mensajes', field: 'fecha', action: 'FILTER', endpoint: 'cargar_chats.php', source: 'mensajes.php', notes: 'Filtro: rango de fechas chat' },
    '#rango_desde': { table: 'mensajes', field: 'fecha', action: 'FILTER', endpoint: 'cargar_chats.php', source: 'mensajes.php', notes: 'Filtro: fecha desde chat' },
    '#rango_hasta': { table: 'mensajes', field: 'fecha', action: 'FILTER', endpoint: 'cargar_chats.php', source: 'mensajes.php', notes: 'Filtro: fecha hasta chat' },
    '#chat_revisar': { table: 'mensajes', field: 'estado', action: 'FILTER', endpoint: 'cargar_chats.php', source: 'mensajes.php', notes: 'Filtro: pendientes revisar' },
    '#chat_responder': { table: 'mensajes', field: 'estado', action: 'FILTER', endpoint: 'cargar_chats.php', source: 'mensajes.php', notes: 'Filtro: pendientes responder' },
    '#chat_archivadas': { table: 'mensajes', field: 'estado', action: 'FILTER', endpoint: 'cargar_chats.php', source: 'mensajes.php', notes: 'Filtro: archivadas' },
    '#tipoSiniestroFiltro': { table: 'siniestros', field: 'tipo', action: 'FILTER', endpoint: 'cargar_siniestros.php', source: 'mensajes.php', notes: 'Filtro: tipo siniestro' },
    '#siniestro_revisar': { table: 'siniestros', field: 'estado', action: 'FILTER', endpoint: 'cargar_siniestros.php', source: 'mensajes.php', notes: 'Filtro: siniestros revisar' },
    '#siniestro_responder': { table: 'siniestros', field: 'estado', action: 'FILTER', endpoint: 'cargar_siniestros.php', source: 'mensajes.php', notes: 'Filtro: siniestros responder' },
    '#siniestro_archivadas': { table: 'siniestros', field: 'estado', action: 'FILTER', endpoint: 'cargar_siniestros.php', source: 'mensajes.php', notes: 'Filtro: siniestros archivadas' },

    // =====================================================================
    // FACTURACION.PHP — Filtros y recogida horarios
    // =====================================================================
    '#albaranes_curso_fecha_desde': { table: 'albaranes', field: 'fecha', action: 'FILTER', endpoint: 'cargar_albaranes_curso.php', source: 'facturacion.php', notes: 'Filtro: fecha curso desde' },
    '#albaranes_curso_fecha_hasta': { table: 'albaranes', field: 'fecha', action: 'FILTER', endpoint: 'cargar_albaranes_curso.php', source: 'facturacion.php', notes: 'Filtro: fecha curso hasta' },

    // =====================================================================
    // CONTROL_STOCK.PHP / PEDIDOS — Nuevo pedido
    // =====================================================================
    '#nuevo_pedido_buscar_destinatario': { table: 'pedidos', field: 'destinatario', action: 'INSERT', endpoint: 'nuevo_pedido.php', source: 'control_stock.php', notes: 'Buscar destinatario pedido' },
    '#nuevo_pedido_cp_destino': { table: 'pedidos', field: 'cpDestino', action: 'INSERT', endpoint: 'nuevo_pedido.php', source: 'control_stock.php', notes: 'CP destino pedido' },
    '#nuevo_pedido_poblacion_destino': { table: 'pedidos', field: 'poblacionDestino', action: 'INSERT', endpoint: 'nuevo_pedido.php', source: 'control_stock.php', notes: 'Poblacion destino pedido' },
    '#nuevo_pedido_direccion_destino': { table: 'pedidos', field: 'direccionDestino', action: 'INSERT', endpoint: 'nuevo_pedido.php', source: 'control_stock.php', notes: 'Direccion destino pedido' },
    '#nuevo_pedido_telefono_destino': { table: 'pedidos', field: 'telefonoDestino', action: 'INSERT', endpoint: 'nuevo_pedido.php', source: 'control_stock.php', notes: 'Telefono destino pedido' },
    '#nuevo_pedido_movil_destino': { table: 'pedidos', field: 'movilDestino', action: 'INSERT', endpoint: 'nuevo_pedido.php', source: 'control_stock.php', notes: 'Movil destino pedido' },
    '#nuevo_pedido_email_destino': { table: 'pedidos', field: 'emailDestino', action: 'INSERT', endpoint: 'nuevo_pedido.php', source: 'control_stock.php', notes: 'Email destino pedido' },
    '#nuevo_pedido_observaciones': { table: 'pedidos', field: 'observaciones', action: 'INSERT', endpoint: 'nuevo_pedido.php', source: 'control_stock.php', notes: 'Observaciones pedido' },
    '#nuevo_pedido_masivo_observaciones': { table: 'pedidos', field: 'observacionesMasivo', action: 'INSERT', endpoint: 'nuevo_pedido.php', source: 'control_stock.php', notes: 'Observaciones pedido masivo' },
    '#nuevo_pedido_referencia': { table: 'pedidos', field: 'referencia', action: 'INSERT', endpoint: 'nuevo_pedido.php', source: 'control_stock.php', notes: 'Referencia pedido' },
    '#nueva_salida_fecha': { table: 'pedidos', field: 'fechaSalida', action: 'INSERT', endpoint: 'nuevo_pedido.php', source: 'control_stock.php', notes: 'Fecha salida pedido' },
    '#nueva_salida_followup': { table: 'pedidos', field: 'followup', action: 'INSERT', endpoint: 'nuevo_pedido.php', source: 'control_stock.php', notes: 'Follow-up para pedido' },
    '#nuevo_pedido_servicio': { table: 'pedidos', field: 'servicio', action: 'INSERT', endpoint: 'nuevo_pedido.php', source: 'control_stock.php', notes: 'Servicio transporte pedido' },
    '#nuevo_pedido_hora_desde': { table: 'pedidos', field: 'horaDesde', action: 'INSERT', endpoint: 'nuevo_pedido.php', source: 'control_stock.php', notes: 'Hora desde pedido' },
    '#nuevo_pedido_minuto_desde': { table: 'pedidos', field: 'minutoDesde', action: 'INSERT', endpoint: 'nuevo_pedido.php', source: 'control_stock.php', notes: 'Minuto desde pedido' },
    '#nuevo_pedido_hora_hasta': { table: 'pedidos', field: 'horaHasta', action: 'INSERT', endpoint: 'nuevo_pedido.php', source: 'control_stock.php', notes: 'Hora hasta pedido' },
    '#nuevo_pedido_minuto_hasta': { table: 'pedidos', field: 'minutoHasta', action: 'INSERT', endpoint: 'nuevo_pedido.php', source: 'control_stock.php', notes: 'Minuto hasta pedido' },
    '#nuevo_pedido_observaciones_pedido': { table: 'pedidos', field: 'observacionesPedido', action: 'INSERT', endpoint: 'nuevo_pedido.php', source: 'control_stock.php', notes: 'Observaciones internas pedido' },
    '#stock_buscar': { table: 'productos', field: '-', action: 'FILTER', endpoint: 'cargar_stock.php', source: 'control_stock.php', notes: 'Buscar producto en stock' },
    '#etiquetas_filtros_buscar': { table: 'etiquetas', field: 'nombre', action: 'FILTER', endpoint: '-', source: 'control_stock.php', notes: 'Filtrar productos por etiqueta' },
    '#etiquetas_filtros_tabla_buscar': { table: 'etiquetas', field: 'nombre', action: 'FILTER', endpoint: '-', source: 'control_stock.php', notes: 'Filtrar tabla por etiqueta' },
    '#pedidos_fecha_desde': { table: 'pedidos', field: 'fecha', action: 'FILTER', endpoint: 'cargar_pedidos_logistica.php', source: 'pedidos_logistica.php', notes: 'Filtro: fecha pedidos desde' },
    '#pedidos_fecha_hasta': { table: 'pedidos', field: 'fecha', action: 'FILTER', endpoint: 'cargar_pedidos_logistica.php', source: 'pedidos_logistica.php', notes: 'Filtro: fecha pedidos hasta' },

    // =====================================================================
    // ENTRADAS.PHP — Filtros historial
    // =====================================================================
    '#historial_entradas_fecha_desde': { table: 'entradas', field: 'fecha', action: 'FILTER', endpoint: 'cargar_historial_entradas.php', source: 'entradas.php', notes: 'Filtro: fecha entradas desde' },
    '#historial_entradas_fecha_hasta': { table: 'entradas', field: 'fecha', action: 'FILTER', endpoint: 'cargar_historial_entradas.php', source: 'entradas.php', notes: 'Filtro: fecha entradas hasta' },
    '#historial_articulos_fecha_desde': { table: 'entradas', field: 'fecha', action: 'FILTER', endpoint: 'cargar_historial_articulos.php', source: 'entradas.php', notes: 'Filtro: fecha articulos desde' },
    '#historial_articulos_fecha_hasta': { table: 'entradas', field: 'fecha', action: 'FILTER', endpoint: 'cargar_historial_articulos.php', source: 'entradas.php', notes: 'Filtro: fecha articulos hasta' },

    // =====================================================================
    // SALIDAS.PHP — Filtros historial
    // =====================================================================
    '#historial_salidas_fecha_desde': { table: 'salidas', field: 'fecha', action: 'FILTER', endpoint: 'cargar_historial_salidas.php', source: 'salidas.php', notes: 'Filtro: fecha salidas desde' },
    '#historial_salidas_fecha_hasta': { table: 'salidas', field: 'fecha', action: 'FILTER', endpoint: 'cargar_historial_salidas.php', source: 'salidas.php', notes: 'Filtro: fecha salidas hasta' },

    // =====================================================================
    // ECOMMERCE.PHP — Pedidos ecommerce y config
    // =====================================================================
    '#selectTiendasCliente': { table: 'clientesecommerce', field: 'tienda', action: 'FILTER', endpoint: 'cargar_pedidos_ecommerce.php', source: 'ecommerce.php', notes: 'Filtro: tienda ecommerce' },
    '#selectEstadoTienda': { table: 'pedidosecommerce', field: 'estado', action: 'FILTER', endpoint: 'cargar_pedidos_ecommerce.php', source: 'ecommerce.php', notes: 'Filtro: estado pedido ecommerce' },
    '#selectPagoPedido': { table: 'pedidosecommerce', field: 'pago', action: 'FILTER', endpoint: 'cargar_pedidos_ecommerce.php', source: 'ecommerce.php', notes: 'Filtro: tipo pago pedido ecommerce' },
    '#selectSeguimientoPedido': { table: 'pedidosecommerce', field: 'seguimiento', action: 'FILTER', endpoint: 'cargar_pedidos_ecommerce.php', source: 'ecommerce.php', notes: 'Filtro: seguimiento pedido ecommerce' },
    '#pedidos_cp': { table: 'pedidosecommerce', field: 'cp', action: 'FILTER', endpoint: 'cargar_pedidos_ecommerce.php', source: 'ecommerce.php', notes: 'Filtro: CP pedido ecommerce' },
    '#pedidos_pais': { table: 'pedidosecommerce', field: 'pais', action: 'FILTER', endpoint: 'cargar_pedidos_ecommerce.php', source: 'ecommerce.php', notes: 'Filtro: pais pedido ecommerce' },
    '#fecha_desde': { table: 'pedidosecommerce', field: 'fecha', action: 'FILTER', endpoint: 'cargar_pedidos_ecommerce.php', source: 'ecommerce.php', notes: 'Filtro: fecha desde ecommerce' },
    '#fecha_hasta': { table: 'pedidosecommerce', field: 'fecha', action: 'FILTER', endpoint: 'cargar_pedidos_ecommerce.php', source: 'ecommerce.php', notes: 'Filtro: fecha hasta ecommerce' },
    '#hora_desde': { table: 'pedidosecommerce', field: 'hora', action: 'FILTER', endpoint: 'cargar_pedidos_ecommerce.php', source: 'ecommerce.php', notes: 'Filtro: hora desde ecommerce' },
    '#hora_hasta': { table: 'pedidosecommerce', field: 'hora', action: 'FILTER', endpoint: 'cargar_pedidos_ecommerce.php', source: 'ecommerce.php', notes: 'Filtro: hora hasta ecommerce' },
    '#nuevo_envio_observaciones': { table: 'albaranes', field: 'observaciones', action: 'INSERT', endpoint: 'gestiones_controller.php', source: 'ecommerce.php', notes: 'Observaciones envio ecommerce' },
    '#nueva_salida_observaciones': { table: 'salidas', field: 'observaciones', action: 'INSERT', endpoint: 'nueva_salida.php', source: 'ecommerce.php', notes: 'Observaciones salida ecommerce' },
    '#nueva_salida_retorno': { table: 'salidas', field: 'retorno', action: 'INSERT', endpoint: 'nueva_salida.php', source: 'ecommerce.php', notes: 'Retorno salida ecommerce' },
    '#nueva_salida_followup_email': { table: 'salidas', field: 'followupEmail', action: 'INSERT', endpoint: 'nueva_salida.php', source: 'ecommerce.php', notes: 'Follow-up email salida ecommerce' },
    '#nueva_salida_followup_sms': { table: 'salidas', field: 'followupSms', action: 'INSERT', endpoint: 'nueva_salida.php', source: 'ecommerce.php', notes: 'Follow-up SMS salida ecommerce' },
    '#nueva_salida_reembolso': { table: 'salidas', field: 'reembolso', action: 'INSERT', endpoint: 'nueva_salida.php', source: 'ecommerce.php', notes: 'Reembolso salida ecommerce' },
    '#followup_email': { table: 'albaranes', field: 'followupEmail', action: 'INSERT', endpoint: 'gestiones_controller.php', source: 'ecommerce.php', notes: 'Follow-up email envio ecommerce' },
    '#followup_sms': { table: 'albaranes', field: 'followupSms', action: 'INSERT', endpoint: 'gestiones_controller.php', source: 'ecommerce.php', notes: 'Follow-up SMS envio ecommerce' },
    '#guardarBBDD': { table: 'direcciones', field: '-', action: 'INSERT', endpoint: '-', source: 'ecommerce.php', notes: 'Guardar en BBDD' },

    // =====================================================================
    // ADMINISTRACION.PHP — Config, etiquetas, contacto
    // =====================================================================
    '#nueva_etiqueta_nombre': { table: 'etiquetas', field: 'nombre', action: 'INSERT', endpoint: 'nueva_etiqueta.php', source: 'administracion.php', notes: 'Nombre nueva etiqueta' },
    '#contacto_shopify': { table: 'clientescontacto', field: 'shopify', action: 'UPDATE', endpoint: 'editar_contacto.php', source: 'administracion.php', notes: 'Contacto: plataforma Shopify' },
    '#contacto_prestashop': { table: 'clientescontacto', field: 'prestashop', action: 'UPDATE', endpoint: 'editar_contacto.php', source: 'administracion.php', notes: 'Contacto: plataforma Prestashop' },
    '#contacto_woocommerce': { table: 'clientescontacto', field: 'woocommerce', action: 'UPDATE', endpoint: 'editar_contacto.php', source: 'administracion.php', notes: 'Contacto: plataforma WooCommerce' },
    '#contacto_amazon': { table: 'clientescontacto', field: 'amazon', action: 'UPDATE', endpoint: 'editar_contacto.php', source: 'administracion.php', notes: 'Contacto: plataforma Amazon' },
    '#contacto_aliexpress': { table: 'clientescontacto', field: 'aliexpress', action: 'UPDATE', endpoint: 'editar_contacto.php', source: 'administracion.php', notes: 'Contacto: plataforma AliExpress' },
    '#contacto_ebay': { table: 'clientescontacto', field: 'ebay', action: 'UPDATE', endpoint: 'editar_contacto.php', source: 'administracion.php', notes: 'Contacto: plataforma eBay' },
    '#contacto_version': { table: 'clientescontacto', field: 'version', action: 'UPDATE', endpoint: 'editar_contacto.php', source: 'administracion.php', notes: 'Version plataforma contacto' },
    '#contacto_nombre': { table: 'clientescontacto', field: 'nombre', action: 'UPDATE', endpoint: 'editar_contacto.php', source: 'administracion.php', notes: 'Nombre persona contacto' },
    '#contacto_telefono': { table: 'clientescontacto', field: 'telefono', action: 'UPDATE', endpoint: 'editar_contacto.php', source: 'administracion.php', notes: 'Telefono persona contacto' },
    '#contacto_email': { table: 'clientescontacto', field: 'email', action: 'UPDATE', endpoint: 'editar_contacto.php', source: 'administracion.php', notes: 'Email persona contacto' },
    '#contacto_informatico': { table: 'clientescontacto', field: 'informatico', action: 'UPDATE', endpoint: 'editar_contacto.php', source: 'administracion.php', notes: 'Informatico contacto' },
    '#contacto_backup': { table: 'clientescontacto', field: 'backup', action: 'UPDATE', endpoint: 'editar_contacto.php', source: 'administracion.php', notes: 'Backup contacto' },
    '#contacto_restore': { table: 'clientescontacto', field: 'restore', action: 'UPDATE', endpoint: 'editar_contacto.php', source: 'administracion.php', notes: 'Restore contacto' },
    '#perfil_imprimir_etiqueta': { table: 'clientes', field: 'imprimirEtiqueta', action: 'UPDATE', endpoint: 'editar_perfil.php', source: 'administracion.php', notes: 'Auto imprimir etiqueta' },
    '#perfil_email_destino': { table: 'clientes', field: 'emailDestino', action: 'UPDATE', endpoint: 'editar_perfil.php', source: 'administracion.php', notes: 'Auto email destino' },
    '#perfil_sms_destino': { table: 'clientes', field: 'smsDestino', action: 'UPDATE', endpoint: 'editar_perfil.php', source: 'administracion.php', notes: 'Auto SMS destino' },
    '#perfil_email_origen': { table: 'clientes', field: 'emailOrigen', action: 'UPDATE', endpoint: 'editar_perfil.php', source: 'administracion.php', notes: 'Auto email origen' },
    '#etiqueta_filtro_buscar': { table: 'etiquetas', field: 'nombre', action: 'FILTER', endpoint: 'cargar_etiquetas.php', source: 'administracion.php', notes: 'Buscar etiquetas admin' },
    '#etiqueta_filtro_tipo': { table: 'etiquetas', field: 'tipo', action: 'FILTER', endpoint: 'cargar_etiquetas.php', source: 'administracion.php', notes: 'Filtro: tipo etiqueta' },

    // =====================================================================
    // GRUPOS_PERMISOSNEW.PHP — Grupos permisos
    // =====================================================================
    '#buscar_usuario': { table: 'clientesusuariosgrupos', field: '-', action: 'FILTER', endpoint: '-', source: 'grupos_permisosNew.php', notes: 'Buscar grupo de permisos' },
    '#filtros_usuario_todos': { table: 'clientesusuariosgrupos', field: 'tipo', action: 'FILTER', endpoint: '-', source: 'grupos_permisosNew.php', notes: 'Filtro: todos los grupos' },
    '#filtros_usuario_administrador': { table: 'clientesusuariosgrupos', field: 'tipo', action: 'FILTER', endpoint: '-', source: 'grupos_permisosNew.php', notes: 'Filtro: administrador' },
    '#filtros_usuario_estandar': { table: 'clientesusuariosgrupos', field: 'tipo', action: 'FILTER', endpoint: '-', source: 'grupos_permisosNew.php', notes: 'Filtro: estandar' },
    '#filtros_usuario_cliente': { table: 'clientesusuariosgrupos', field: 'tipo', action: 'FILTER', endpoint: '-', source: 'grupos_permisosNew.php', notes: 'Filtro: cliente' },
    '#permisos_consultar_envios': { table: 'clientesusuariosgrupos', field: 'permisoConsultarAlbaran', action: 'UPDATE', endpoint: 'editar_grupo.php', source: 'grupos_permisosNew.php', notes: 'Permiso grupo: consultar envios' },
    '#permisos_nuevo_envio': { table: 'clientesusuariosgrupos', field: 'permisoNuevoAlbaran', action: 'UPDATE', endpoint: 'editar_grupo.php', source: 'grupos_permisosNew.php', notes: 'Permiso grupo: nuevo envio' },
    '#permisos_recogidas': { table: 'clientesusuariosgrupos', field: 'permisoRecogidas', action: 'UPDATE', endpoint: 'editar_grupo.php', source: 'grupos_permisosNew.php', notes: 'Permiso grupo: recogidas' },
    '#permisos_incidencias': { table: 'clientesusuariosgrupos', field: 'permisoIncidencias', action: 'UPDATE', endpoint: 'editar_grupo.php', source: 'grupos_permisosNew.php', notes: 'Permiso grupo: incidencias' },
    '#permisos_pedidos': { table: 'clientesusuariosgrupos', field: 'permisoPedidos', action: 'UPDATE', endpoint: 'editar_grupo.php', source: 'grupos_permisosNew.php', notes: 'Permiso grupo: pedidos' },
    '#permisos_stock': { table: 'clientesusuariosgrupos', field: 'permisoStock', action: 'UPDATE', endpoint: 'editar_grupo.php', source: 'grupos_permisosNew.php', notes: 'Permiso grupo: stock' },
    '#permisos_followup': { table: 'clientesusuariosgrupos', field: 'permisoFollowup', action: 'UPDATE', endpoint: 'editar_grupo.php', source: 'grupos_permisosNew.php', notes: 'Permiso grupo: followup' },
    '#permisos_facturacion': { table: 'clientesusuariosgrupos', field: 'permisoFacturacion', action: 'UPDATE', endpoint: 'editar_grupo.php', source: 'grupos_permisosNew.php', notes: 'Permiso grupo: facturacion' },
    '#permisos_tarifas': { table: 'clientesusuariosgrupos', field: 'permisoTarifas', action: 'UPDATE', endpoint: 'editar_grupo.php', source: 'grupos_permisosNew.php', notes: 'Permiso grupo: tarifas' },
    '#permisos_presupuesto': { table: 'clientesusuariosgrupos', field: 'permisoPresupuesto', action: 'UPDATE', endpoint: 'editar_grupo.php', source: 'grupos_permisosNew.php', notes: 'Permiso grupo: presupuesto' },
    '#permisos_administracion': { table: 'clientesusuariosgrupos', field: 'permisoAdministracion', action: 'UPDATE', endpoint: 'editar_grupo.php', source: 'grupos_permisosNew.php', notes: 'Permiso grupo: administracion' },
    '#permisos_contactos': { table: 'clientesusuariosgrupos', field: 'permisoContactos', action: 'UPDATE', endpoint: 'editar_grupo.php', source: 'grupos_permisosNew.php', notes: 'Permiso grupo: contactos' },
    '#permisos_pedidos_logistica': { table: 'clientesusuariosgrupos', field: 'permisoPedidosLogistica', action: 'UPDATE', endpoint: 'editar_grupo.php', source: 'grupos_permisosNew.php', notes: 'Permiso grupo: pedidos logistica' },
    '#permisos_llegadas': { table: 'clientesusuariosgrupos', field: 'permisoLlegadas', action: 'UPDATE', endpoint: 'editar_grupo.php', source: 'grupos_permisosNew.php', notes: 'Permiso grupo: llegadas' },
    '#contactos_usuario': { table: 'clientesusuariosgrupos', field: 'contactosUsuario', action: 'UPDATE', endpoint: 'editar_grupo.php', source: 'grupos_permisosNew.php', notes: 'Permiso grupo: contactos usuario' },
    '#envios_usuario': { table: 'clientesusuariosgrupos', field: 'enviosUsuario', action: 'UPDATE', endpoint: 'editar_grupo.php', source: 'grupos_permisosNew.php', notes: 'Permiso grupo: envios usuario' },
    '#envios_grupo': { table: 'clientesusuariosgrupos', field: 'enviosGrupo', action: 'UPDATE', endpoint: 'editar_grupo.php', source: 'grupos_permisosNew.php', notes: 'Permiso grupo: envios grupo' },
    '#recogidas_usuario': { table: 'clientesusuariosgrupos', field: 'recogidasUsuario', action: 'UPDATE', endpoint: 'editar_grupo.php', source: 'grupos_permisosNew.php', notes: 'Permiso grupo: recogidas usuario' },
    '#recogidas_grupo': { table: 'clientesusuariosgrupos', field: 'recogidasGrupo', action: 'UPDATE', endpoint: 'editar_grupo.php', source: 'grupos_permisosNew.php', notes: 'Permiso grupo: recogidas grupo' },
    '#pedidos_grupo': { table: 'clientesusuariosgrupos', field: 'pedidosGrupo', action: 'UPDATE', endpoint: 'editar_grupo.php', source: 'grupos_permisosNew.php', notes: 'Permiso grupo: pedidos grupo' },
    '#permiso_tags_minimo': { table: 'clientesusuariosgrupos', field: 'tagsMinimo', action: 'UPDATE', endpoint: 'editar_grupo.php', source: 'grupos_permisosNew.php', notes: 'Permiso grupo: tags minimo' },
    '#permiso_pedidos_semana': { table: 'clientesusuariosgrupos', field: 'pedidosSemana', action: 'UPDATE', endpoint: 'editar_grupo.php', source: 'grupos_permisosNew.php', notes: 'Permiso grupo: pedidos semana' },

    // =====================================================================
    // GRUPOS_PERMISOSNEW.PHP — Editar empresa
    // =====================================================================
    '#editar_usuario_empresa_sector': { table: 'clientes', field: 'sector', action: 'UPDATE', endpoint: 'editar_empresa.php', source: 'grupos_permisosNew.php', notes: 'Sector empresa' },
    '#editar_usuario_empresa_web': { table: 'clientes', field: 'web', action: 'UPDATE', endpoint: 'editar_empresa.php', source: 'grupos_permisosNew.php', notes: 'Web empresa' },
    '#editar_usuario_empresa_telefono': { table: 'clientes', field: 'telefono', action: 'READ', endpoint: '-', source: 'grupos_permisosNew.php', notes: 'Telefono empresa (solo lectura)' },
    '#editar_usuario_empresa_email': { table: 'clientes', field: 'email', action: 'READ', endpoint: '-', source: 'grupos_permisosNew.php', notes: 'Email empresa (solo lectura)' },
    '#editar_usuario_empresa_direccion': { table: 'clientes', field: 'direccion', action: 'READ', endpoint: '-', source: 'grupos_permisosNew.php', notes: 'Direccion empresa (solo lectura)' },
    '#editar_usuario_empresa_poblacion': { table: 'clientes', field: 'poblacion', action: 'READ', endpoint: '-', source: 'grupos_permisosNew.php', notes: 'Poblacion empresa (solo lectura)' },
    '#editar_usuario_empresa_cp': { table: 'clientes', field: 'codigoPostal', action: 'READ', endpoint: '-', source: 'grupos_permisosNew.php', notes: 'CP empresa (solo lectura)' }
};
