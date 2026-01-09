// SCRIPTS

// Objeto "contacto", para validacion del formulario
const contacto = {
    nombreapellido: '',
    email: '',
    telefono: '',
    mensaje: '',        //mismos id de html
    opcion: '',        
    cantidad: '',        
    fecha: '',
    hora: ''
}

// "Hasta que el documento se cargue, ejecutar las siguientes funciones..."
document.addEventListener('DOMContentLoaded', function(){
    menuCelular();
    darkMode();

    // Para que solo se carguen ciertas funciones dependiendo de la pagina en donde se encuentre
    url = window.location.pathname.split('/'); //quita el diagonal
    if(url[1] === 'contacto'){
        validacion();
    }
    if(url[1] === 'anuncio-propiedad'){
        crearGaleria();
    }
    if(url[2] === 'historial'){
        mostrarDescripcion();
    }
    if(url.length === 2 && url[1] === 'admin'){ //solo para el index de admin
        mostrarDescripcion();
    }
});

// Funcion que despliega el menú de hamburguesa en celulares
function menuCelular(){
    // Variable que es igual al main  HTML
    const main = document.querySelector('main');

    // Variable que es igual al DIV html que contiene el icono del menu hamburguesa
    const menuCelulares = document.querySelector(".menu-celulares");
    // Evento de mostrar, se le agrega un evento de click
    menuCelulares.addEventListener('click', function(){
        // Variable que es igual al NAV html de la pagina de inicio parte superior que contiene los enlaces 
        const navegacion = document.querySelector(".navegacion-ini");
        // Si el NAV contiene la clase "mostrar"...
        if(navegacion.classList.contains('mostrar')){
            // ...quitala
            navegacion.classList.remove('mostrar'); 
        }else{
            // ...si no, ponsela
            navegacion.classList.add('mostrar');
        }
        
        // Metodo que hace lo mismo que el if-else pero en una sola linea
        // navegacion.classList.toggle('mostrar');

        // Para que se quite presionando en el main y en el h2
        main.addEventListener('click', function(){
            navegacion.classList.remove('mostrar');
        });
    });
}

// Funcion que habilita el dark mode
function darkMode(){
    // POR DEFECTO

    // Variable que es igual al valor por defecto del tema del SO del usuario (dark, light)
    const defaulTheme = window.matchMedia('(prefers-color-scheme: dark)');
    // matches es la propiedad del objeto que devuelve el valor que me interesa (true/false)
    // console.log(defaulTheme.matches);
    
    // Si el usuario tiene por defecto el modo dark...
    if(defaulTheme.matches){
        // ... agrega la clase dark-mode desde el principio
        document.body.classList.add('dark-mode');
    }else{
        document.body.classList.remove('dark-mode');
    }

    // Evento de detectar el cambio por defecto
    defaulTheme.addEventListener('change', function(){
        if(defaulTheme.matches){
            // ... agrega la clase dark-mode
            document.body.classList.add('dark-mode');
        }else{
            document.body.classList.remove('dark-mode');
        }
    });

    // POR BOTON

    // Variable que es igual al IMG html que es el icono del dark mode
    const botonDM = document.querySelector(".dark-mode-boton");
    // Evento de dark mode, se le agrega un evento de click
    botonDM.addEventListener('click', function(){
        // Poner y quitar la clase dark-mode en cada click del BODY
        document.body.classList.toggle('dark-mode');
    });
}

// Funcion que va a generar el codigo HTML de las imagenes de la galeria en cada pagina de anuncio individual
function crearGaleria(){
    // Variable que es igual al h2 que contiene el nombre del titulo de la propiedad
    const titulo = document.querySelector('#titulo');

    // Se crea la variable "galeria" que es igual a la clase del UNORDERED LIST en HTML donde se quieren agregar
    const galeria = document.querySelector('.galeria__imagenes');

    // Desde 0, hasta  11... Porque son 12 imagenes y se llaman 0, 1, 2... .jpg
    for(let i = 0; i <= 11; i++){
        // Generar nuevo codigo (imagenes) HTML con JS
        const imagen = document.createElement('IMG');
        imagen.src = "galeriaProp/"+titulo.textContent+"/thumb/"+i+".jpg"; // La ruta y el nombre del archivo
        imagen.alt = "imagen-galeria";
        imagen.loading = "lazy";
        imagen.dataset.imagenId = i; // Le agrega un id unico a cada imagen en string

        // console.log(imagen);

        // Agregarlas al documento HTML
        // Crea un LIST ITEM donde va a estar contenida la imagen recien creada
        const li = document.createElement('LI');
        li.appendChild(imagen);
        // Agrega el LIST ITEM al UNORDERED LIST (.galeria_imagenes) que es la variable "galeria" que se...
        galeria.appendChild(li);                                                   //creó fuera del FOR

        // A la imagen se le agrega una propiedad de evento "on click" que es igual a la funcion...
        imagen.onclick = mostrarImagen;                    //mostarImagen de abajo

        // addEventListener y onclick funcionan igual, la primera es para escribir la funcion en seguida
        // la segunda para cuando ya la tienes escrita y solo la mandas llamar
    }
}

// Funcion para mostrar la imagen agrandada de la original al hacer click
function mostrarImagen(evento){
    // console.log(evento);

    //solo para corroborar que se esta mandandando a llamar la funcion
    // console.log("click en imagen " + evento.target.dataset.imagenId); 

    // Se convierte el id unico de cada imagen de string a numero
    const id = parseInt(evento.target.dataset.imagenId);

    // Generar nuevo codigo (imagenes grandes y un div) HTML con JS
    const imagenGrande = document.createElement('IMG');
    imagenGrande.src = "galeriaProp/" + titulo.textContent + "/grande/"+ id +".jpg"; // La ruta y el nombre del archivo

    const velo = document.createElement('DIV');
    velo.classList.add('velo');
    // Agregar imagen grande al velo
    velo.appendChild(imagenGrande);

    // Boton para cerrar la imagen
    const cerrarImagen = document.createElement('P');
    cerrarImagen.classList.add('cerrar-imagen');
    cerrarImagen.textContent = "x";
    // Agregar boton al velo
    velo.appendChild(cerrarImagen);

    // Evento de cerrar
    cerrarImagen.addEventListener('click', function(){
        velo.remove();
        body.classList.remove('no-scroll');
    });
    velo.addEventListener('click', function(){
        velo.remove();
        body.classList.remove('no-scroll');
    });

    // Agregar al documento HTML
    // Se selecciona el body porque la imagen grande va a tomar toda la pantalla y el DIV "desechable" se
    // va generar hasta el final del codigo HTML
    const body = document.querySelector('body');
    body.appendChild(velo);
    body.classList.add('no-scroll') // Para que no se pueda hacer scroll al tener una imagen grande abierta
}

// Funcion para enviar un mensaje de confirmacion antes de eliminar algo en ADMIN
function confirmacion(){
    // Para que si es el boton para borrar historial o restablecer contraseña ponga un mensaje diferente
    url = window.location.pathname.split('/'); //quita el diagonal
    // console.log(url);
    if(url[2] === 'historial'){
        if(confirm("¿Estás seguro que deseas eliminar el historial?\nEsta operación no se puede deshacer y se creará un registro evidenciando la acción.")){
            return true;
        }
    }
    if(url[1] === 'restablecer'){
        if(confirm("¿Estás seguro que deseas realizar esta acción?\nEsta operación no se puede deshacer, se restablecerá tu contraseña y se enviará una nueva a tu email.")){
            return true;
        }
    }
    if(confirm("¿Estás seguro que deseas eliminar este elemento?\nEsta operación no se puede deshacer.")){
        return true;
    }
    return false;
}

// Funcion para mostrar la descripcion de cada accion guardada en el historial en ADMIN
function mostrarDescripcion(){
    // Variable que es igual al contador al final del foreach en HTML
    const contador = document.querySelector('#contador');
    // Iterar para sacar cada parrafo y boton listado en el historial
    for(let i = 1; i < contador.innerText; i++){
        const descripcion  = document.querySelector("#des" + i);
        const boton = document.querySelector("#bot" + i);

        // A cada boton se le agrega el evento de click
        boton.addEventListener('click', function(){
            // Despliega la alerta con la descripcion de cada accion
            alert(descripcion.innerText);
        });
    }
}

// VALIDACION FORMULARIO CONTACTO

// Funcion que carga todas las de abajo
function validacion(){
    nombreapellidoContacto();
    emailContacto();
    mensajeContacto();
    opcionContacto();
    cantidadContacto();
    envioFormulario();
}

// Funcion que almacena el nombre introducido en el objeto "contacto"
function nombreapellidoContacto(){
    // Se crea la variable "nombreapellidoInput" que es igual al input del formulario
    const nombreapellidoInput = document.querySelector('#nombreapellido'); //usando su id de HTML

    // VALIDACION EN TIEMPO REAL POR BOX
    const uno = document.querySelector('.uno');
    const errnombreapellido = document.createElement('P');

    // Expresion regular para solo admitir letras y espacios en blanco
    nameRegex = /^[[A-Za-záéíóúÁÉÍÓÚñÑ\s]+$/;

    nombreapellidoInput.addEventListener('input', funcionLeerTexto); // se le agrega el evento de input

    function funcionLeerTexto(evento){
        // console.log(evento.target.value);

        // trim es una funcion que elimina espacios en blanco y caracteres al inicio o final de un string
        const nombreapellidoTexto = evento.target.value.trim(); //lo que se escriba se va guardando en la variable
        // console.log(nombreapellidoTexto);

        errnombreapellido.classList.add('individual');

        if(nameRegex.test(nombreapellidoTexto) && nombreapellidoTexto.length >= 8){
            errnombreapellido.remove();
            nombreapellidoInput.classList.remove('rojo');
            nombreapellidoInput.classList.add('verde');
            // el contenido de la variable se guarda en el objeto contacto, en la propiedad email
            contacto.nombreapellido = nombreapellidoTexto;
        }
        if(nombreapellidoTexto.length < 8){
            errnombreapellido.textContent = "Campo incompleto, faltan " + (8 - nombreapellidoTexto.length) + " caracteres";
            uno.appendChild(errnombreapellido);
            nombreapellidoInput.classList.remove('verde');
            nombreapellidoInput.classList.add('rojo');
            // el contenido de la variable se borra del objeto contacto, en la propiedad nombre
            contacto.nombreapellido = '';
        }
        if(!nameRegex.test(nombreapellidoTexto)){
            errnombreapellido.textContent = "No se admiten números ni caracteres especiales";
            uno.appendChild(errnombreapellido);
            nombreapellidoInput.classList.remove('verde');
            nombreapellidoInput.classList.add('rojo');
            // el contenido de la variable se borra del objeto contacto, en la propiedad email
            contacto.nombreapellido = '';
        }
        if(nombreapellidoTexto === ''){
            errnombreapellido.remove();
            nombreapellidoInput.classList.remove('rojo');
            nombreapellidoInput.classList.remove('verde');
            // el contenido de la variable se borra del objeto contacto, en la propiedad email
            contacto.nombreapellido = '';
        }
        // console.log(contacto);
    };
}

// Funcion que almacena el email introducido en el objeto "contacto"
function emailContacto(){
    // Se crea la variable "email" que es igual al input del formulario
    const emailInput = document.querySelector('#email'); //usando su id de HTML

    // VALIDACION EN TIEMPO REAL POR BOX
    const dos = document.querySelector('.dos');
    const erremail = document.createElement('P');

    // Expresion regular para correos
    emailRegex = /^[-\w.%+]{1,64}@(?:[A-Z0-9-]{1,63}\.){1,125}[A-Z]{3,63}$/i;

    emailInput.addEventListener('input', funcionLeerTexto); // se le agrega el evento de input

    function funcionLeerTexto(evento){
        // console.log(evento.target.value);

        // trim es una funcion que elimina espacios en blanco y caracteres al inicio o final de un string
        const emailTexto = evento.target.value.trim(); //lo que se escriba se va guardando en la variable
        // console.log(emailTexto);

        erremail.classList.add('individual');

        if(emailRegex.test(emailTexto)){
            erremail.remove();
            emailInput.classList.remove('rojo');
            emailInput.classList.add('verde');
            // el contenido de la variable se guarda en el objeto contacto, en la propiedad email
            contacto.email = emailTexto;
        }
        if(!emailRegex.test(emailTexto)){
            erremail.textContent = "Ingresa un email válido";
            dos.appendChild(erremail);
            emailInput.classList.remove('verde');
            emailInput.classList.add('rojo');
            // el contenido de la variable se borra del objeto contacto, en la propiedad email
            contacto.email = '';
        }
        if(emailTexto === ''){
            erremail.remove();
            emailInput.classList.remove('rojo');
            emailInput.classList.remove('verde');
            // el contenido de la variable se borra del objeto contacto, en la propiedad email
            contacto.email = '';
        }
        // console.log(contacto);
    };
}

// Funcion que almacena el telefono introducido en el objeto "contacto"
function telefonoContacto(){
    // Se crea la variable "telefono" que es igual al input del formulario
    const telefonoInput = document.querySelector('#telefono'); //usando su id de HTML

    // VALIDACION EN TIEMPO REAL POR BOX
    const tres = document.querySelector('.tres');
    const errtelefono = document.createElement('P');

    // Expresion regular para telefonos 10 digitos
    phoneRegex = /^[\+]?[(]?[0-9]{3}[)]?[-\s\.]?[0-9]{3}[-\s\.]?[0-9]{4,6}$/im;

    telefonoInput.addEventListener('input', funcionLeerTexto); // se le agrega el evento de input

    function funcionLeerTexto(evento){
        // console.log(evento.target.value);

        const telefonoTexto = evento.target.value.trim(); //lo que se escriba se va guardando en la variable
        // console.log(telefonoTexto);

        errtelefono.classList.add('individual');

        if(phoneRegex.test(telefonoTexto)){
            errtelefono.remove();
            telefonoInput.classList.remove('rojo');
            telefonoInput.classList.add('verde');
            // el contenido de la variable se guarda en el objeto contacto, en la propiedad telefono
            contacto.telefono = telefonoTexto;
        }
        if(!phoneRegex.test(telefonoTexto)){
            errtelefono.textContent = "Ingresa un número de celular válido";
            tres.appendChild(errtelefono);
            telefonoInput.classList.remove('verde');
            telefonoInput.classList.add('rojo');
            // el contenido de la variable se borra del objeto contacto, en la propiedad telefono
            contacto.telefono = '';
        }
        if(telefonoTexto === ''){
            errtelefono.remove();
            telefonoInput.classList.remove('rojo');
            telefonoInput.classList.remove('verde');
            // el contenido de la variable se borra del objeto contacto, en la propiedad telefono
            contacto.telefono = '';
        }
        // console.log(contacto);
    };
}

// Funcion que almacena el mensaje introducido en el objeto "contacto"
function mensajeContacto(){
    // Se crea la variable "mensajeInput" que es igual al input del formulario
    const mensajeInput = document.querySelector('#mensaje'); //usando su id de HTML

    // VALIDACION EN TIEMPO REAL POR BOX
    const cuatro = document.querySelector('.cuatro');
    const errmensaje = document.createElement('P');

    mensajeInput.addEventListener('input', funcionLeerTexto); // se le agrega el evento de input

    function funcionLeerTexto(evento){
        // console.log(evento.target.value);

        // trim es una funcion que elimina espacios en blanco y caracteres al inicio o final de un string
        const mensajeTexto = evento.target.value.trim(); //lo que se escriba se va guardando en la variable
        // console.log(mensajeTexto);

        errmensaje.classList.add('individual');

        if(mensajeTexto.length < 15){
            errmensaje.textContent = "Campo incompleto, faltan " + (15 - mensajeTexto.length) + " caracteres";
            cuatro.appendChild(errmensaje);
            mensajeInput.classList.remove('verde');
            mensajeInput.classList.add('rojo');
            // el contenido de la variable se borra del objeto contacto, en la propiedad mensaje
            contacto.mensaje = '';
        }
        if(mensajeTexto === ''){
            errmensaje.remove();
            mensajeInput.classList.remove('rojo');
            mensajeInput.classList.remove('verde');
            // el contenido de la variable se borra del objeto contacto, en la propiedad mensaje
            contacto.mensaje = '';
        }
        if(mensajeTexto.length >= 15){
            errmensaje.remove();
            mensajeInput.classList.remove('rojo');
            mensajeInput.classList.add('verde');
            // el contenido de la variable se guarda en el objeto contacto, en la propiedad mensaje
            contacto.mensaje = mensajeTexto;
        }
        // console.log(contacto);
    };
}

// Funcion que almacena la opcion introducido en el objeto "contacto"
function opcionContacto(){
    // Se crea la variable "opcionInput" que es igual al input del formulario
    const opcionInput = document.querySelector('#opcion'); //usando su id de HTML

    opcionInput.addEventListener('input', funcionLeerTexto); // se le agrega el evento de input

    function funcionLeerTexto(evento){
        // console.log(evento.target.value);

        // trim es una funcion que elimina espacios en blanco y caracteres al inicio o final de un string
        const opcionTexto = evento.target.value.trim(); //lo que se escriba se va guardando en la variable
        // console.log(opcionTexto);

        if(opcionTexto !== ''){
            opcionInput.classList.add('verde');
            // el contenido de la variable se guarda en el objeto contacto, en la propiedad opcion
            contacto.opcion = opcionTexto;
        }
        // console.log(contacto);
    };
}

// Funcion que almacena la cantidad introducido en el objeto "contacto"
function cantidadContacto(){
    // Se crea la variable "cantidad" que es igual al input del formulario
    const cantidadInput = document.querySelector('#cantidad'); //usando su id de HTML

    // por defecto
    contacto.cantidad = 'Sin cantidad';

    cantidadInput.addEventListener('input', funcionLeerTexto); // se le agrega el evento de input

    function funcionLeerTexto(evento){
        // console.log(evento.target.value);

        const cantidadTexto = evento.target.value; //lo que se escriba se va guardando en la variable
        // console.log(cantidadTexto);

        if(cantidadTexto !== ''){
            cantidadInput.classList.add('verde');
            // el contenido de la variable se guarda en el objeto contacto, en la propiedad cantidad
            contacto.cantidad = cantidadTexto;
        }else{
            cantidadInput.classList.remove('verde');
            contacto.cantidad = 'Sin cantidad';
        }
        // console.log(contacto);
    };
}

// Funcion que almacena la fecha introducida en el objeto "contacto"
function fechaContacto(){
    // Se crea la variable "fecha" que es igual al input del formulario
    const fechaInput = document.querySelector('#fecha');

    // VALIDACION EN TIEMPO REAL POR BOX
    const seis = document.querySelector('.seis');
    const errfecha = document.createElement('P');

    fechaInput.addEventListener('input', funcionLeerFecha); // se le agrega el evento de input

    function funcionLeerFecha(evento){
        // Obtiene el numero de dia (0=domingo, 1=lunes, ...)
        const dia = new Date(evento.target.value).getUTCDay();
        // console.log(dia);

        errfecha.classList.add('individual');

        // Si selecciona un sabado o domingo...
        if([0].includes(dia) || [6].includes(dia)){
            evento.preventDefault(); // previene que no seleccione la fecha

            errfecha.textContent = "Lo sentimos, días de atención únicamente de Lunes a Viernes";
            seis.appendChild(errfecha);
            fechaInput.classList.remove('verde');
            fechaInput.classList.add('rojo');
            // el contenido de la variable se borra del objeto contacto, en la propiedad fecha
            contacto.fecha = '';
        }
        // Si no se selecciona
        if(fechaInput.value === ''){
            errfecha.remove();
            fechaInput.classList.remove('rojo');
            fechaInput.classList.remove('verde');
            // el contenido de la variable se borra del objeto contacto, en la propiedad fecha
            contacto.fecha = '';
        }
        // Si es de lunes a viernes...
        if([1].includes(dia) || [2].includes(dia) || [3].includes(dia) || [4].includes(dia) || [5].includes(dia)){
            errfecha.remove();
            fechaInput.classList.remove('rojo');
            fechaInput.classList.add('verde');
            // el contenido de la variable se guarda en el objeto contacto, en la propiedad fecha
            contacto.fecha = fechaInput.value;
        }
        // console.log(contacto);
    }
}

// Funcion que deshabilita fechas anteriores al dia actual
function deshabilitarFechaAnterior(){
    // Se crea la variable "fecha" que es igual al input del formulario
    const inputFecha = document.querySelector('#fecha');

    // Guarda el dia de hoy en tiempo real
    const fechaHoy = new Date();
    // Obtener el formato deseado DD-MM-AAAA
    const year = fechaHoy.getFullYear();
    const mes = fechaHoy.getMonth()+1; // porque enero es el mes 0
    const dia = fechaHoy.getDate()+1; // no se aceptan citas el mismo dia
    
    let deshabilitarFecha;
    if(mes < 10 && dia < 10){
        deshabilitarFecha = `${year}-0${mes}-0${dia}`;
    }else if(mes < 10){
        deshabilitarFecha = `${year}-0${mes}-${dia}`;
    }else if(dia < 10){
        deshabilitarFecha = `${year}-${mes}-0${dia}`;
    }else{
        deshabilitarFecha = `${year}-${mes}-${dia}`;
    }
    // console.log(deshabilitarFecha);

    // Se le manda el parametro min al html para que deshabilite todos los dias anteriores 
    inputFecha.min = deshabilitarFecha;
}

// Funcion que almacena la hora introducida en el objeto "contacto"
function horaContacto(){
    // Se crea la variable "hora" que es igual al input del formulario
    const horaInput = document.querySelector('#hora');

    // VALIDACION EN TIEMPO REAL POR BOX
    const siete = document.querySelector('.siete');
    const errhora = document.createElement('P');

    horaInput.addEventListener('input', funcionLeerHora); //se le agrega el evento de input

    function funcionLeerHora(evento){
        // Obtiene la hora
        const horaLarga = evento.target.value;
        // console.log(horaLarga);

        // Divide la hora de los minutos para poder validar solo la hora, es un arreglo de 2 posiciones
        const hora = horaLarga.split(':')

        errhora.classList.add('individual');

        // Si la hora es antes de las 09:00 o despues de las 16:00...
        if(hora[0] < 9 || hora[0] > 16){
            evento.preventDefault(); // previene que se seleccione la hora

            errhora.textContent = "Horario de atención: 9:00 - 16:00 hrs";
            siete.appendChild(errhora);
            horaInput.classList.remove('verde');
            horaInput.classList.add('rojo');
            // el contenido de la variable se borra del objeto contacto, en la propiedad hora
            contacto.hora = '';
        }
        // Si no se selecciona
        if(horaInput.value === ''){
            errhora.remove();
            horaInput.classList.remove('rojo');
            horaInput.classList.remove('verde');
            // el contenido de la variable se borra del objeto contacto, en la propiedad fecha
            contacto.hora = '';
        }
        // Hora valida...
        if(hora[0] >= 9 && hora[0] <= 16){
            errhora.remove();
            horaInput.classList.remove('rojo');
            horaInput.classList.add('verde');
            // el contenido de la variable se guarda en el objeto contacto, en la propiedad fecha
            contacto.hora = horaInput.value;
        }
        // console.log(contacto);
    }
}

function envioFormulario(){
    // Variable que es igual al formulario HTML
    const formulario = document.querySelector('.formulario');

    // El Evento de Submit
    formulario.addEventListener('submit', function(evento){
        evento.preventDefault(); // Especialmente util en validar formularios
        
        // VALIDAR EL FORMULARIO
        
        const {nombreapellido, email, telefono, mensaje, opcion, cantidad, fecha, hora} = contacto; //DESTRUCTURING del objeto datos

        if(nombreapellido === '' || email === '' || telefono === '' || mensaje === '' || opcion === '' || fecha === '' || hora === ''){ // Si estan vacios o incompletos...
            // Se llama la funcion y se le pasan sus parametros
            mostrarAlerta("Existen campos vacios o incompletos, favor de llenarlos.", error = true); 
            return; // corta la ejecucion del codigo de abajo si se cumple alguna condicion
        }

        // ENVIAR EL FORMULARIO
        
        mostrarAlerta("¡Gracias por contactarnos!");
    });

    // VALIDAR FORMULARIO 
    const alerta = document.createElement('P'); //creando codigo HTML (parrafo)

    function mostrarAlerta(mensaje, error = false){ //inicializando el parametro error
        alerta.textContent = mensaje;
        if(error === true){
            alerta.classList.remove('valido'); //quita la clase
            alerta.classList.add('error'); //agrega la clase del nuevo parrafo para darle estilo en CSS
        }else{
            alerta.classList.remove('error');
            alerta.classList.add('valido');
        }
        formulario.appendChild(alerta); //agrega el parrafo al HTML
        setTimeout( () => { // funcion para que el parrafo desaparezca despues de 3 segundos
            alerta.remove();
            // Si no hay errores
            if(!error){
                // console.log(contacto);
                formulario.submit(); // envia el formulario
            }
        }, 3000);
    }
}

// Variable que es igual a  todos los inputs cuyo name sea "contacto"
const metodoContacto = document.querySelectorAll('input[name="contacto"]');
// console.log(metodoContacto);
// Iterar el nodelist resultante para sacar cada input radio individual
metodoContacto.forEach(function(input){
    // A cada uno le agrega el evento de click, el cual ejecuta la funcion de abajo
    input.addEventListener('click', mostrarMetodoContacto);
});
// Funcion para mostrar condicionalmente algunos inputs dependiendo de la opcion seleccionada en el radiobutton de contacto
function mostrarMetodoContacto(evento){
    // console.log(evento.target.value);

    // Variable que es igual al DIV con ese id en contacto HTML 
    const metodotelDiv = document.querySelector('#metodotel');

    // Si se le dio click al radiobutton de telefono
    if(evento.target.value === 'Telefono'){
        // Agrega el siguiente codigo HTML
        // (template strings ``)
        metodotelDiv.innerHTML = `
            <p>Por favor, complete los siguientes datos adicionales:</p>

            <div class="campo-especifico">
                <label class="campo-especifico__label" for="telefono">Teléfono: <span class="asterisco">*</span></label>
                <input type="tel" placeholder="10 dígitos." id="telefono" name="telefono" required>
            </div>

            <div class="tres"></div>

            <p>Por favor indique la fecha y hora de disponibilidad:</p>

            <div class="campo-especifico">
                <label class="campo-especifico__label" for="fecha">Fecha: <span class="asterisco">*</span></label>
                <input type="date" id="fecha" name="fecha" required>
            </div>

            <div class="seis"></div>

            <div class="campo-especifico">
                <label class="campo-especifico__label" for="hora">Hora (09:00 - 16:00): <span class="asterisco">*</span></label>
                <input type="time" id="hora" name="hora" required>
            </div>

            <div class="siete"></div>
        `;

        // Cargar funciones de validacion de esos imputs
        telefonoContacto();
        fechaContacto();
        deshabilitarFechaAnterior()
        horaContacto();
    }else{
        metodotelDiv.innerHTML = "";
        contacto.telefono = 'Contacto por email';
        contacto.fecha = 'Contacto por email';
        contacto.hora = 'Contacto por email';
    }
}