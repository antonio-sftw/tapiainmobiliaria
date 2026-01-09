<?php
    // ESTE ES EL ARCHIVO PRINCIPAL (MVC) 
    // AQUI SE REGISTRAN LAS URL's Y SE LES DICE QUE METODOS DE QUE CONTROLADOR VAN A MANDAR LLAMAR

    // Llama al archivo "app.php"
    require_once '../includes/app.php';
    // La BD esta cargada en este archivo y lista para usarse

    // Importar el router y controllers
    use MVC\Router; // router
    use Controllers\PaginasController; // controlador
    use Controllers\IndexAdminController; // controlador
    use Controllers\PropiedadController; // controlador
    use Controllers\BlogController; // controlador
    use Controllers\TestimoniosController; // controlador
    use Controllers\VendedorController; // controlador
    use Controllers\UsuariosController; // controlador
    use Controllers\HistorialController; // controlador
    use Controllers\LoginController; // controlador

// ////////////////////////////////////////////////////////////////////////////////////////////////////////////

    // Se crea una instancia de la clase
    $router = new Router();
    // vardump($router);

    // Accede al metodo "get" de la instancia router
    // Sus parametros son la url actual o que se este visitando y la funcion asociada a esa url
    // funcion: arreglo que contiene en que clase se encuentra el metodo y el nombre del metodo, cuando se visite tal url, va a ir a tal controller y va a buscar tal metodo
    // vardump(PropiedadController::class);
    $router->get('/', [PaginasController::class, 'index']);
    $router->get('/anuncio-propiedad', [PaginasController::class, 'anuncio']);
    $router->get('/anuncios', [PaginasController::class, 'anuncios']);
    $router->get('/aviso-legal', [PaginasController::class, 'avisolegal']);
    $router->get('/blog', [PaginasController::class, 'blog']);
    $router->get('/contacto', [PaginasController::class, 'contacto']);
    $router->get('/entrada-de-blog', [PaginasController::class, 'entrada']);
    $router->get('/nosotros', [PaginasController::class, 'nosotros']);
    $router->get('/privacidad', [PaginasController::class, 'privacidad']);

    $router->get('/admin', [IndexAdminController::class, 'index']);
    $router->get('/admin/', [IndexAdminController::class, 'index']);
    $router->get('/admin/propiedades', [IndexAdminController::class, 'propiedades']);
    $router->get('/admin/entradas-de-blog', [IndexAdminController::class, 'entradas']);
    $router->get('/admin/testimonios', [IndexAdminController::class, 'testimonios']);
    $router->get('/admin/vendedores', [IndexAdminController::class, 'vendedores']);
    $router->get('/admin/usuarios', [IndexAdminController::class, 'usuarios']);
    $router->get('/admin/historial', [IndexAdminController::class, 'historial']);

    $router->get('/admin/propiedades/crear', [PropiedadController::class, 'crear']);
    $router->get('/admin/propiedades/actualizar', [PropiedadController::class, 'actualizar']);

    $router->get('/admin/blog/crear', [BlogController::class, 'crear']);
    $router->get('/admin/blog/actualizar', [BlogController::class, 'actualizar']);

    $router->get('/admin/testimonios/crear', [TestimoniosController::class, 'crear']);
    $router->get('/admin/testimonios/actualizar', [TestimoniosController::class, 'actualizar']);

    $router->get('/admin/vendedores/crear', [VendedorController::class, 'crear']);
    $router->get('/admin/vendedores/actualizar', [VendedorController::class, 'actualizar']);

    $router->get('/admin/usuarios/crear', [UsuariosController::class, 'crear']);
    $router->get('/admin/usuarios/actualizar', [UsuariosController::class, 'actualizar']);
    $router->get('/admin/usuarios/quitar-privilegio', [UsuariosController::class, 'quitar']);
    $router->get('/admin/usuarios/verificacion-actualizar', [UsuariosController::class, 'verificacionActualizar']);
    $router->get('/admin/usuarios/eliminar', [UsuariosController::class, 'eliminar']);

    $router->get('/login', [LoginController::class, 'login']);
    $router->get('/restablecer', [LoginController::class, 'restablecer']);
    $router->get('/logout', [LoginController::class, 'logout']);

    // Accede al metodo "post" de la instancia router
    // Sus parametros son la url actual o que se este visitando y la funcion asociada a esa url
    // funcion: arreglo que contiene en que clase se encuentra el metodo y el nombre del metodo, cuando se visite tal url, va a ir a tal controller y va a buscar tal metodo
    // vardump(PropiedadController::class);
    $router->post('/contacto', [PaginasController::class, 'contacto']);

    $router->post('/admin/historial', [IndexAdminController::class, 'historial']);

    $router->post('/admin/propiedades/crear', [PropiedadController::class, 'crear']);
    $router->post('/admin/propiedades/actualizar', [PropiedadController::class, 'actualizar']);
    $router->post('/admin/propiedades/eliminar', [PropiedadController::class, 'eliminar']);

    $router->post('/admin/blog/crear', [BlogController::class, 'crear']);
    $router->post('/admin/blog/actualizar', [BlogController::class, 'actualizar']);
    $router->post('/admin/blog/eliminar', [BlogController::class, 'eliminar']);

    $router->post('/admin/testimonios/crear', [TestimoniosController::class, 'crear']);
    $router->post('/admin/testimonios/actualizar', [TestimoniosController::class, 'actualizar']);
    $router->post('/admin/testimonios/eliminar', [TestimoniosController::class, 'eliminar']);

    $router->post('/admin/vendedores/crear', [VendedorController::class, 'crear']);
    $router->post('/admin/vendedores/actualizar', [VendedorController::class, 'actualizar']);
    $router->post('/admin/vendedores/eliminar', [VendedorController::class, 'eliminar']);

    $router->post('/admin/usuarios/crear', [UsuariosController::class, 'crear']);
    $router->post('/admin/usuarios/actualizar', [UsuariosController::class, 'actualizar']);
    $router->post('/admin/usuarios/verificacion-actualizar', [UsuariosController::class, 'verificacionActualizar']);
    $router->post('/admin/usuarios/eliminar', [UsuariosController::class, 'eliminar']);

    $router->post('/admin/historial/eliminar', [HistorialController::class, 'eliminar']);

    $router->post('/login', [LoginController::class, 'login']);
    $router->post('/restablecer', [LoginController::class, 'restablecer']);

// ////////////////////////////////////////////////////////////////////////////////////////////////////////////

    // Accede al metodo compobarRutas de la instancia router, comprueba que una ruta exista y si soporta GET o POST
    $router->comprobarRutas();