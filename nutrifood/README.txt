NUTRIFOOD - PROTOTIPO PHP

Organización del proyecto:
- modelo/: conexión PDO y consultas relacionadas con alimentos y categorías.
- controlador/: procesa las peticiones de alimentos, registro, inicio y cierre de sesión.
- modelo/usuarios.php: consultas para buscar y registrar usuarios.
- controlador/sesion.php: inicia y cierra sesiones de usuario.
- vista/: HTML de la página principal, ficha, inicio de sesión y registro.
- Los archivos PHP de la raíz (`index.php`, `alimento.php`, `login.php`, `registro.php`, `nuevo_alimento.php`, `editar_alimento.php` y `eliminar_alimento.php`) cargan su controlador.
- style.css, login.css e images/: estilos e imágenes.

NOTAS:
- La página principal y las fichas usan las tablas `categorias` y `alimentos` de `nutrifood_db`.
- El registro y el inicio de sesión usan la tabla `usuarios`. Las contraseñas se guardan mediante `password_hash()` y se comprueban con `password_verify()`.
- La sesión guarda el ID y el nickname del usuario en el servidor. La cookie del navegador contiene el ID de sesión, no la contraseña; se configura como HttpOnly y SameSite=Lax, y dura 40 minutos desde que se inicia la sesión.
- La cantidad elegida para mostrar alimentos por página se guarda en una cookie durante 30 días. Solo admite 5, 10, 15 o 20 y no contiene datos personales.
- Los usuarios conectados pueden añadir alimentos. En la ficha solo pueden modificar o borrar los alimentos cuyo `usuario_id` coincide con su sesión; el catálogo sigue siendo público.
- Las imágenes nuevas se guardan en `images/Alimentos/` y la base de datos conserva solo el nombre del archivo. Se aceptan JPEG, PNG y WebP de hasta 5 MB.
- Para modificar un alimento se reutiliza el formulario de añadir, que aparece con los datos actuales. Si no se selecciona una imagen nueva, se conserva la imagen existente.
- Al iniciar sesión, el catálogo público continúa mostrando todos los alimentos. Las gestiones de modificación y borrado comprueban que el `usuario_id` corresponda al usuario conectado.
- El registro solicita nickname, correo y contraseña dos veces. La contraseña debe tener al menos 8 caracteres, una mayúscula, una minúscula y un número.
- La conexión usa `localhost`, base de datos `nutrifood_db`, usuario `root` y contraseña vacía. Estos valores se configuran en `modelo/db.php`.
