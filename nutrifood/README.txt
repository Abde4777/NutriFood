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

CONFIGURACIÓN PARA INSTALAR EL PROYECTO:
- Copia config/.env.example como config/.env y revisa BASE_PATH para que coincida con la ruta del proyecto en tu Apache.
- Las claves RECAPTCHA_SITE_KEY y RECAPTCHA_SECRET_KEY se guardan en config/.env. La clave secreta no se debe subir a Git.
- Las credenciales de MySQL se mantienen en modelo/db.php.
- .htaccess desactiva el listado de carpetas, bloquea el acceso web a config/, modelo/ y controlador/, protege archivos sensibles y limita el hotlinking de imágenes.
- Las páginas de error 403 y 404 y sus enlaces usan la ruta local actual. Si se instala el proyecto en otra carpeta, hay que actualizar esas rutas en .htaccess y en errores/403.php y errores/404.php.
- Las reglas para bloquear una IP y redirigir www están como ejemplos comentados; se activan al definir el caso real.

RECAPTCHA:
- El login muestra Google reCAPTCHA v2 tras tres intentos fallidos.
- Copia config/.env.example como config/.env y completa RECAPTCHA_SITE_KEY y RECAPTCHA_SECRET_KEY con claves v2 que permitan el dominio usado (por ejemplo, localhost).
- La clave pública aparece en el formulario. La clave secreta solo se utiliza en el servidor para validar la respuesta con Google.
- El contador de intentos fallidos se guarda en la sesión y se reinicia al iniciar sesión correctamente.

ADMINISTRACIÓN DE USUARIOS:
- Añade el campo `admin` con: ALTER TABLE usuarios ADD COLUMN admin TINYINT(1) NOT NULL DEFAULT 0;
- Registra una cuenta normal y promuévela desde phpMyAdmin con UPDATE usuarios SET admin = 1 WHERE id = ID_DE_TU_USUARIO;
- Los administradores pueden listar usuarios, asignar el rol admin a cuentas normales y eliminar usuarios normales. No pueden eliminar su propia cuenta ni otras cuentas admin desde la interfaz.
- Las contraseñas no aparecen en el listado: la base de datos solo conserva sus hashes.
- Al borrar un usuario, `ON DELETE SET NULL` conserva sus alimentos públicos y los deja sin propietario. Un usuario con sesión puede reclamarlos como autor desde su ficha.

RECORDAR SESIÓN:
- El formulario de login tiene «Recordarme» para mantener el acceso hasta 30 días.
- La cookie contiene un token aleatorio. usuarios.remember_me_token guarda solo su hash SHA-256 y remember_me_expiry su fecha de caducidad.
- Al volver, el proyecto comprueba el token y recupera la sesión. Al cerrar sesión, elimina el token y la cookie.
- La contraseña nunca se guarda en la cookie.
- La tabla usuarios debe incluir remember_me_token y remember_me_expiry, añadidos con el ALTER TABLE facilitado.

INICIO DE SESIÓN CON GITHUB (HYBRIDAUTH):
- Instala las dependencias desde la carpeta nutrifood con `composer install --prefer-source` (requiere Git si Composer no dispone de ZIP).
- En GitHub Developer Settings, registra una OAuth App. La URL de callback debe ser exactamente `http://localhost/practiques/Backend/NutriFood2/nutrifood/github.php` para esta instalación local. Si cambia la carpeta o el dominio, actualiza el callback en GitHub y BASE_PATH en config/.env.
- Copia GITHUB_CLIENT_ID y GITHUB_CLIENT_SECRET de la OAuth App a config/.env. No subas el .env real a Git; config/.env.example solo contiene los nombres de las variables.
- GitHub debe autorizar el permiso `user:email` para que podamos consultar un correo principal verificado.
- La tabla usuarios debe tener social_id y social_provider permitiendo NULL. password_hash también debe permitir NULL para cuentas creadas directamente con GitHub.
- Si el social_id ya existe, se inicia esa cuenta. Si no, se busca el correo verificado: si pertenece a una cuenta normal, se vincula esa misma cuenta; si no existe, se crea una cuenta social.
- Las cuentas vinculadas o creadas con GitHub deben iniciar sesión usando GitHub, según el flujo explicado en la práctica.
