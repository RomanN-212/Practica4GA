function cargarProductos() {
    fetch('backend/productos/select.php', {
        method: 'GET',
        headers: { 'X-Requested-With': 'XMLHttpRequest' }
    })
    .then(response => response.json())
    .then(data => actualizarTablaProductos(data))
    .catch(error => console.error('Error:', error));
}

function actualizarTablaProductos(productos) {
    const tbody = document.querySelector('#tablaProductos tbody');
    if (!tbody) return;
    
    if (productos.length === 0) {
        tbody.innerHTML = '}<td colspan="3" class="text-center py-4">No hay productos registrados<\/td><\/tr>';
        return;
    }
    
    tbody.innerHTML = '';
    productos.forEach(producto => {
        const row = document.createElement('tr');
        row.onclick = () => mostrarDetallesProducto(
            producto.claveProducto,
            producto.nombreProducto,
            producto.precioProducto,
            producto.descripcion || ''
        );
        row.style.cursor = 'pointer';
        row.innerHTML = `
            <td>${escapeHtml(producto.nombreProducto)}<\/td>
            <td>$${parseFloat(producto.precioProducto).toFixed(2)}<\/td>
            <td>${escapeHtml(producto.descripcion?.substring(0, 50) || '')}${producto.descripcion?.length > 50 ? '...' : ''}<\/td>
        `;
        tbody.appendChild(row);
    });
}

function escapeHtml(text) {
    if (!text) return '';
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}



function cerrarModal(modalId) {
    const modalElement = document.getElementById(modalId);
    if (modalElement) {
        const modal = bootstrap.Modal.getInstance(modalElement);
        if (modal) modal.hide();
    }
}

function cerrarModalEditar() {
    const modalElement = document.getElementById('modalEditarProducto');
    if (modalElement) {
        const modal = bootstrap.Modal.getInstance(modalElement);
        if (modal) modal.hide();
    }
}



function insertarProductoAjax(formData) {
    const btn = document.getElementById('btnGuardar');
    const textoOriginal = btn.innerHTML;
    
    fetch('backend/productos/insert.php', {
        method: 'POST',
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: new URLSearchParams(formData)
    })
    .then(response => response.json())
    .then(data => {
        if (data.exito) {
            cerrarModal('modalRegistrarProducto');
            cargarProductos();
        }
        btn.disabled = false;
        btn.innerHTML = textoOriginal;
    })
    .catch(error => {
        btn.disabled = false;
        btn.innerHTML = textoOriginal;
    });
}

function actualizarProductoAjax(formData, btn, textoOriginal) {
    fetch('backend/productos/update.php', {
        method: 'POST',
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: new URLSearchParams(formData)
    })
    .then(response => response.json())
    .then(data => {
        if (data.exito) {
            cerrarModalEditar();
            cargarProductos();
        }
        btn.disabled = false;
        btn.innerHTML = textoOriginal;
    })
    .catch(error => {
        btn.disabled = false;
        btn.innerHTML = textoOriginal;
    });
}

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
            cerrarModal('modalConfirmarEliminar');
            cargarProductos();
        }
        btn.disabled = false;
        btn.innerHTML = textoOriginal;
    })
    .catch(error => {
        btn.disabled = false;
        btn.innerHTML = textoOriginal;
    });
}


