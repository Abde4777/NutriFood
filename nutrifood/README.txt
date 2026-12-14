NUTRIFOOD - PROTOTIPO PHP

Archivos principales:
- index.php: página principal y filtros de alimentos.
- alimento.php: detalle de cada alimento.
- db.php: conexión PDO con la base de datos MySQL.
- login.php y registro.php: maquetas estáticas sin autenticación ni envío de datos.
- login.css: estilos de las maquetas de acceso y registro.
- style.css: estilos de la página principal y detalles.

NOTAS:
- La página principal y las fichas usan las tablas `categorias` y `alimentos` de `nutrifood_db`.
- El inicio de sesión y el registro son únicamente visuales; no guardan ni verifican datos.
- La conexión usa `localhost`, base de datos `nutrifood_db`, usuario `root` y contraseña vacía. Estos valores se configuran en `db.php`.
