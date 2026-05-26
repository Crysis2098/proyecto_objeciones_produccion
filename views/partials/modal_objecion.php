<div class="modal_objecion_fondo" id="modalObjecionFondo">
    <div class="modal_objecion">
        <div class="modal_objecion_header">
            <h3>Texto completo</h3>
            <button type="button" class="btn_cerrar_modal" onclick="cerrarModalObjecion()">×</button>
        </div>
        <div class="modal_objecion_body" id="modalObjecionTexto"></div>
    </div>
</div>

<script>
function abrirModalObjecion(elemento) {
    const texto = elemento.getAttribute('data-texto') || '';
    document.getElementById('modalObjecionTexto').textContent = texto;
    document.getElementById('modalObjecionFondo').classList.add('activo');
}

function cerrarModalObjecion() {
    const fondo = document.getElementById('modalObjecionFondo');
    const texto = document.getElementById('modalObjecionTexto');

    if (fondo) {
        fondo.classList.remove('activo');
    }

    if (texto) {
        texto.textContent = '';
    }
}

const modalObjecionFondo = document.getElementById('modalObjecionFondo');
if (modalObjecionFondo) {
    modalObjecionFondo.addEventListener('click', function(e) {
        if (e.target === this) {
            cerrarModalObjecion();
        }
    });
}

document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        cerrarModalObjecion();
    }
});
</script>
