$(document).ready(function () {
    let productos = [];
    let items = {
        id: 0
    }
    mostrarContador();
    $('.navbar-nav .nav-link[category="all"]').addClass('active');
    
    $('.nav-link').click(function () {
        let productos = $(this).attr('category');
        
        $('.nav-link').removeClass('active');
        $(this).addClass('active');
        
        $('.productos').css('transform', 'scale(0)');
        
        function ocultar() {
            $('.productos').hide();
        }
        setTimeout(ocultar, 400);
        
        function mostrar() {
            $('.productos[category="' + productos + '"]').show();
            $('.productos[category="' + productos + '"]').css('transform', 'scale(1)');
        }
        setTimeout(mostrar, 400);
    });
    
    $('.nav-link[category="all"]').click(function () {
        function mostrarTodo() {
            $('.productos').show();
            $('.productos').css('transform', 'scale(1)');
        }
        setTimeout(mostrarTodo, 400);
    });
    
    // IMPORTANTE: Esta es la parte clave para agregar productos
    $(document).on('click', '.agregar', function (e) {
        e.preventDefault();
        const idProducto = $(this).data('id');
        
        console.log("Botón agregar clickeado para producto ID:", idProducto);
        
        // Verificar que el ID del producto existe
        if (!idProducto) {
            console.error("Error: No se encontró ID del producto");
            alert("Error: No se pudo identificar el producto");
            return;
        }
        
        // Intento de agregar al carrito
        $.ajax({
            url: 'ajax.php',  // Cambiado de 'controllers/ajax.php' a 'ajax.php'
            type: 'POST',
            data: { action: 'agregar', id: idProducto },
            dataType: 'json',
            success: function (response) {
                console.log("Respuesta del servidor:", response);
                if (response.success) {
                    alert(response.message);
                    actualizarContador();
                } else {
                    alert("Error: " + response.message);
                }
            },
            error: function (xhr, status, error) {
                console.error("Error AJAX:", xhr.responseText);
                alert("Error al agregar el producto al carrito");
            }
        });
    });
    
    // Actualizar el contador del carrito
    function actualizarContador() {
        $.ajax({
            url: 'ajax.php',  // Cambiado de 'controllers/ajax.php' a 'ajax.php'
            type: 'POST',
            data: { action: 'contar' },
            dataType: 'json',
            success: function (response) {
                console.log("Contador actualizado:", response);
                $('#carrito').text(response.total);
            },
            error: function(xhr, status, error) {
                console.error("Error al actualizar contador:", xhr.responseText);
            }
        });
    }
    
    // Mostrar contador al cargar la página
    function mostrarContador() {
        actualizarContador();
    }
    
    $('#btnCarrito').click(function(e){
        e.preventDefault(); // Prevenir el comportamiento predeterminado
        window.location.href = 'carrito.php'; // Ruta actualizada
    });
    
    $('#btnVaciar').click(function(){
        $.ajax({
            url: 'ajax.php',  // Cambiado de 'controllers/ajax.php' a 'ajax.php'
            type: 'POST',
            data: { action: 'vaciar' },
            dataType: 'json',
            success: function(response) {
                console.log("Vaciar carrito:", response);
                if (response.success) {
                    $('#tblCarrito').html('');
                    $('#total_pagar').text('0.00');
                    actualizarContador();
                    alert("Carrito vaciado correctamente");
                }
            },
            error: function(xhr, status, error) {
                console.error("Error al vaciar carrito:", xhr.responseText);
            }
        });
    });
    
    //categoria
    $('#abrirCategoria').click(function(){
        $('#categorias').modal('show');
    });
    
    //productos
    $('#abrirProducto').click(function () {
        $('#productos').modal('show');
    });
    
    $('.eliminar').click(function(e){
        e.preventDefault();
        if (confirm('¿Está seguro de eliminar?')) {
            this.submit();
        }
    });
});

// Función para mostrar el contador al cargar la página
function mostrarContador() {
    $.ajax({
        url: 'ajax.php',  // Cambiado de 'controllers/ajax.php' a 'ajax.php'
        type: 'POST',
        data: { action: 'contar' },
        dataType: 'json',
        success: function (response) {
            $('#carrito').text(response.total || 0);
        },
        error: function(xhr, status, error) {
            console.error("Error al cargar contador:", xhr.responseText);
            $('#carrito').text('0');
        }
    });
}