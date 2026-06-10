<div class="modal fade modal-registro" id="modalRegistrarProducto" tabindex="-1" aria-labelledby="modalRegistrarProductoLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalRegistrarProductoLabel">
                    Registrar Nuevo Producto
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            
            <form id="formRegistrarProducto">
                <div class="modal-body">
                    <input type="hidden" name="accion" value="insertar">

                    <div class="mb-3">
                        <label for="clave" class="form-label">Clave del Producto <span class="text-danger">*</span></label>
                        <input type="text" 
                               class="form-control" 
                               id="clave" 
                               name="clave" 
                               placeholder="Ej: PROD001"
                               required>
                    </div>

                    <div class="mb-3">
                        <label for="nombre" class="form-label">Nombre del Producto <span class="text-danger">*</span></label>
                        <input type="text" 
                               class="form-control" 
                               id="nombre" 
                               name="nombre" 
                               required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="precio" class="form-label">Precio <span class="text-danger">*</span></label>
                        <input type="number" 
                               class="form-control" 
                               id="precio" 
                               name="precio" 
                               step="0.01" 
                               min="0" 
                               required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="descripcion" class="form-label">Descripción</label>
                        <textarea class="form-control" 
                                  id="descripcion" 
                                  name="descripcion" 
                                  rows="3"
                                  placeholder="Descripción del producto (opcional)"></textarea>
                    </div>
                </div>
                
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        Cancelar
                    </button>
                    <button type="submit" class="btn btn-primary" id="btnGuardar">
                        <i class="fas fa-save"></i> Guardar Producto
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function abrirModalRegistrar() {
    document.getElementById('formRegistrarProducto').reset();
    
    const btn = document.getElementById('btnGuardar');
    if (btn) {
        btn.disabled = false;
        btn.innerHTML = '<i class="fas fa-save"></i> Guardar Producto';
    }
    
    var modal = new bootstrap.Modal(document.getElementById('modalRegistrarProducto'));
    modal.show();
}

document.getElementById('formRegistrarProducto')?.addEventListener('submit', function(e) {
    e.preventDefault();
    
    const btn = document.getElementById('btnGuardar');
    
    btn.disabled = true;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Guardando...';
    
    const clave = document.getElementById('clave').value.trim();
    const nombre = document.getElementById('nombre').value.trim();
    const precio = document.getElementById('precio').value;
    
    if (!clave) {
        mostrarMensaje('La clave del producto es obligatoria', 'danger');
        btn.disabled = false;
        btn.innerHTML = '<i class="fas fa-save"></i> Guardar Producto';
        return;
    }
    
    if (!nombre) {
        mostrarMensaje('El nombre del producto es obligatorio', 'danger');
        btn.disabled = false;
        btn.innerHTML = '<i class="fas fa-save"></i> Guardar Producto';
        return;
    }
    
    if (!precio || precio <= 0) {
        mostrarMensaje('El precio debe ser mayor a 0', 'danger');
        btn.disabled = false;
        btn.innerHTML = '<i class="fas fa-save"></i> Guardar Producto';
        return;
    }
    
    const formData = {
        clave: clave,
        nombre: nombre,
        precio: precio,
        descripcion: document.getElementById('descripcion').value,
        accion: 'insertar'
    };
    
    
    if (typeof insertarProductoAjax === 'function') {
        insertarProductoAjax(formData);
    } else {
        console.error('ERROR: insertarProductoAjax no está definida');
        mostrarMensaje('Error: Función AJAX no disponible', 'danger');
        btn.disabled = false;
        btn.innerHTML = '<i class="fas fa-save"></i> Guardar Producto';
    }
});
</script>