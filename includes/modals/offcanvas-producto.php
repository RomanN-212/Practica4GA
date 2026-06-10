<div class="offcanvas offcanvas-end offcanvas-detalles" tabindex="-1" id="offcanvasProducto">
    <div class="offcanvas-header">
        <h5 class="offcanvas-title">
            <i class="fas fa-box"></i> Detalles del Producto
        </h5>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
    </div>
    <div class="offcanvas-body">
        <div id="contenidoProducto">
            <div class="text-center text-muted py-5">
                <i class="fas fa-arrow-left fa-2x mb-3"></i>
                <p>Selecciona un producto de la tabla para ver sus detalles</p>
            </div>
        </div>
    </div>
</div>

<div class="modal fade modal-eliminar" id="modalConfirmarEliminar" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title">
                    <i class="fas fa-exclamation-triangle"></i> Confirmar Eliminación
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p class="mb-0">¿Estás seguro de que deseas eliminar el producto <strong id="productoEliminar"></strong>?</p>
                <p class="text-muted small mt-2">Esta acción no se puede deshacer.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-danger" id="btnConfirmarEliminar">
                    <i class="fas fa-trash"></i> Sí, Eliminar
                </button>
            </div>
        </div>
    </div>
</div>

<script>
let productoActualEliminar = null;

function mostrarDetallesProducto(clave, nombre, precio, descripcion, fecha) {
    const contenido = document.getElementById('contenidoProducto');
    
    productoActualEliminar = clave;
    
    const fechaObj = new Date(fecha);
    const fechaFormateada = fechaObj.toLocaleString('es-MX', {
        year: 'numeric',
        month: 'long',
        day: 'numeric',
        hour: '2-digit',
        minute: '2-digit'
    });
    
    contenido.innerHTML = `
        <div class="text-center mb-4">
            <div class="bg-primary text-white rounded-circle d-inline-flex p-3 mb-3">
                <i class="fas fa-box fa-3x"></i>
            </div>
            <h3 class="mb-1">${escapeHtml(nombre)}</h3>
            <p class="text-muted">${clave}</p>
        </div>
        
        <div class="card mb-3">
            <div class="card-header bg-primary text-white">
                <i class="fas fa-info-circle"></i> Información General
            </div>
            <div class="card-body">
                <table class="table table-sm table-borderless">
                    <tr>
                        <th width="40%">Precio:</th>
                        <td><span class="badge bg-success fs-6">$${parseFloat(precio).toFixed(2)}</span></td>
                    </tr>
                    <tr>
                        <th>Fecha de registro:</th>
                        <td><i class="far fa-calendar-alt me-1"></i> ${fechaFormateada}</td>
                    </tr>
                </table>
            </div>
        </div>
        
        <div class="card mb-3">
            <div class="card-header bg-primary text-white">
                <i class="fas fa-align-left"></i> Descripción
            </div>
            <div class="card-body">
                <p class="mb-0">${descripcion || '<em class="text-muted">Sin descripción</em>'}</p>
            </div>
        </div>
        
        <div class="d-grid gap-2">
            <button class="btn btn-outline-primary" onclick="abrirEditarProducto('${clave}', '${escapeHtml(nombre)}', '${precio}', '${escapeHtml(descripcion)}')">
                <i class="fas fa-edit"></i> Editar Producto
            </button>
            <button class="btn btn-outline-danger" onclick="mostrarConfirmacionEliminar('${clave}', '${escapeHtml(nombre)}')">
                <i class="fas fa-trash"></i> Eliminar Producto
            </button>
        </div>
    `;
    
    const offcanvas = new bootstrap.Offcanvas(document.getElementById('offcanvasProducto'));
    offcanvas.show();
}

function abrirEditarProducto(clave, nombre, precio, descripcion) {
    document.getElementById('edit_clave').value = clave;
    document.getElementById('edit_nombre').value = nombre;
    document.getElementById('edit_precio').value = precio;
    document.getElementById('edit_descripcion').value = descripcion;
    
    bootstrap.Offcanvas.getInstance(document.getElementById('offcanvasProducto')).hide();
    abrirModalEditar();
}

function mostrarConfirmacionEliminar(clave, nombre) {
    productoActualEliminar = clave;
    document.getElementById('productoEliminar').textContent = `${nombre} (${clave})`;
    
    const offcanvasElement = document.getElementById('offcanvasProducto');
    const offcanvasInstance = bootstrap.Offcanvas.getInstance(offcanvasElement);
    if (offcanvasInstance) {
        offcanvasInstance.hide();
    }
    
    const modal = new bootstrap.Modal(document.getElementById('modalConfirmarEliminar'));
    modal.show();
}

document.getElementById('btnConfirmarEliminar')?.addEventListener('click', function() {
    if (productoActualEliminar) {
        const btn = this;
        const textoOriginal = btn.innerHTML;
        btn.disabled = true;
        btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Eliminando...';
        
        eliminarProductoAjax(productoActualEliminar, btn, textoOriginal);
    }
});

function eliminarProductoAjax(clave, btn, textoOriginal) {
    
    fetch('backend/productos/delete.php', {
        method: 'POST',
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: 'clave=' + encodeURIComponent(clave)
    })
    .then(response => response.json())
    .then(data => {
        
        if (data.exito) {
            mostrarMensaje(data.mensaje, 'success');
            cerrarModal('modalConfirmarEliminar');
            cargarProductos(); 
        } else {
            mostrarMensaje(data.mensaje, 'danger');
        }
        
        if (btn) {
            btn.disabled = false;
            btn.innerHTML = textoOriginal;
        }
    })
    .catch(error => {
        console.error('Error en fetch:', error);
        mostrarMensaje('Error al eliminar producto: ' + error.message, 'danger');
        
        if (btn) {
            btn.disabled = false;
            btn.innerHTML = textoOriginal;
        }
    });
}
</script>