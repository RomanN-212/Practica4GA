<div class="modal fade modal-edicion" id="modalEditarProducto" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-edit"></i> Editar Producto
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            
            <form id="formEditarProducto">
                <div class="modal-body">
                    <input type="hidden" name="accion" value="actualizar">
                    <input type="hidden" id="edit_clave" name="clave">
                    
                    <div class="mb-3">
                        <label for="edit_nombre" class="form-label">Nombre del Producto</label>
                        <input type="text" class="form-control" id="edit_nombre" name="nombre" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="edit_precio" class="form-label">Precio</label>
                        <input type="number" class="form-control" id="edit_precio" name="precio" step="0.01" min="0" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="edit_descripcion" class="form-label">Descripción</label>
                        <textarea class="form-control" id="edit_descripcion" name="descripcion" rows="3"></textarea>
                    </div>
                </div>
                
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary" id="btnGuardarEdicion">
                        <i class="fas fa-save"></i> Guardar Cambios
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function abrirModalEditar() {
    
    const btn = document.getElementById('btnGuardarEdicion');
    if (btn) {
        btn.disabled = false;
        btn.innerHTML = '<i class="fas fa-save"></i> Guardar Cambios';
    }
    
    var modal = new bootstrap.Modal(document.getElementById('modalEditarProducto'));
    modal.show();
}

document.getElementById('formEditarProducto')?.addEventListener('submit', function(e) {
    e.preventDefault();
    
    
    const btn = document.getElementById('btnGuardarEdicion');
    const textoOriginal = btn.innerHTML;
    
    btn.disabled = true;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Actualizando...';
    
    const clave = document.getElementById('edit_clave').value;
    const nombre = document.getElementById('edit_nombre').value.trim();
    const precio = document.getElementById('edit_precio').value;
    
    
    if (!nombre) {
        mostrarMensaje('El nombre del producto es obligatorio', 'danger');
        btn.disabled = false;
        btn.innerHTML = textoOriginal;
        return;
    }
    
    if (!precio || precio <= 0) {
        mostrarMensaje('El precio debe ser mayor a 0', 'danger');
        btn.disabled = false;
        btn.innerHTML = textoOriginal;
        return;
    }
    
    const formData = {
        clave: clave,
        nombre: nombre,
        precio: precio,
        descripcion: document.getElementById('edit_descripcion').value,
        accion: 'actualizar'
    };
    
    
    actualizarProductoAjax(formData, btn, textoOriginal);
});

function actualizarProductoAjax(formData, btn, textoOriginal) {
    
    fetch('backend/productos/update.php', {
        method: 'POST',
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: new URLSearchParams(formData)
    })
    .then(response => {

        return response.text(); 
    })
    .then(text => {
        
        try {
            const data = JSON.parse(text);
            
            if (data.exito) {
                mostrarMensaje(data.mensaje, 'success');
                cerrarModalEditar();
                cargarProductos();
            } else {
                mostrarMensaje(data.mensaje, 'danger');
                if (btn) {
                    btn.disabled = false;
                    btn.innerHTML = textoOriginal;
                }
            }
        } catch (e) {
            mostrarMensaje('Error en la respuesta del servidor', 'danger');
            if (btn) {
                btn.disabled = false;
                btn.innerHTML = textoOriginal;
            }
        }
    })
    .catch(error => {
        console.error('Error en fetch:', error);
        mostrarMensaje('Error al actualizar producto: ' + error.message, 'danger');
        if (btn) {
            btn.disabled = false;
            btn.innerHTML = textoOriginal;
        }
    });
}

function cerrarModalEditar() {
    const modalElement = document.getElementById('modalEditarProducto');
    if (modalElement) {
        const modal = bootstrap.Modal.getInstance(modalElement);
        if (modal) {
            modal.hide();
        }
    }
}
</script>