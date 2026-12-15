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
- La conexión a MySQL usa `localhost`, la base `nutrifood_db`, el usuario `root` y contraseña vacía. Estos valores están en `modelo/db.php`.
- Las credenciales y la URL de callback de GitHub se configuran en `.env`, que no se sube a Git. Temporalmente se cargan con `parse_ini_file()` para probar sin `autoload.php`; por ese motivo, el login con GitHub está pausado.
- El acceso con GitHub usa HybridAuth. Las cuentas creadas mediante GitHub tienen `password_hash` nulo y se identifican con `social_provider` y `social_id`; deben iniciar sesión con GitHub.
- Desde esta carpeta, ejecuta `composer install` para instalar HybridAuth y phpdotenv según las versiones de `composer.lock`.
- Copia `.env.example` como `.env`, completa el Client ID y Client Secret de tu OAuth App. Ajusta también `GITHUB_CALLBACK_URL` a la URL de este proyecto en XAMPP y registra esa misma URL en GitHub.
- En el formulario de autorización de GitHub se solicita el permiso `user:email` para obtener el correo necesario para crear la cuenta. La aplicación solo usa el acceso para iniciar sesión.
