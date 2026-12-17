# Lista de la compra

**Pruébala en vivo: https://llista-compra.wasmer.app/**

Aplicación web para crear listas de la compra, añadir productos con su cantidad, marcarlos como comprados y compartir las listas con otras personas. Hecha con Laravel y MySQL.

## Cómo usar la app

### 1. Entrar

- Abre https://llista-compra.wasmer.app/
- Pulsa **Crear cuenta** y rellena nombre, email y contraseña (mínimo 8 caracteres), o entra con el botón de **Google**.
- Si ya tienes cuenta, pulsa **Iniciar sesión**.
- Si te registras con email y luego entras con Google usando el mismo email, accedes a la misma cuenta y a las mismas listas.

### 2. Panel principal

Al entrar ves tu panel con dos bloques:

- **Mis listas**: las listas que has creado tú.
- **Compartidas conmigo**: las listas que otros usuarios te han compartido, con el nombre de su dueño.

Cada lista muestra cuántos productos tiene y cuántos están ya completados.

### 3. Crear una lista

1. Escribe el nombre en el panel y pulsa **Crear lista**, o usa el botón verde **Nueva lista** del menú (está en todas las páginas).
2. El nombre puede tener como máximo 40 caracteres.
3. Se abre la lista nueva, lista para añadir productos.

En el menú **Listas** puedes buscar por nombre, filtrar entre todas, propias o compartidas, y ordenar por más recientes, más antiguas o por nombre.

### 4. Añadir productos

Dentro de una lista:

1. En el bloque **Añadir un producto** elige un producto del desplegable (están agrupados por categoría).
2. Indica la **cantidad**.
3. Pulsa **Añadir**.

También puedes ir al menú **Productos**: allí ves el catálogo completo, puedes filtrar por categoría o buscar por nombre, y añadir un producto a cualquiera de tus listas. Si el producto ya estaba en la lista, la cantidad se suma.

### 5. Marcar, quitar y filtrar productos

- **Marcar como comprado**: pulsa el círculo que hay junto al producto para pasarlo a completado, y otra vez para devolverlo a pendiente. Los pendientes salen primero.
- **Quitar unidades**: puedes restar una cantidad; cuando no queda ninguna, el producto desaparece de la lista.
- **Filtrar**: dentro de la lista puedes ver todos, solo pendientes o solo completados.

### 6. Compartir una lista

Solo el dueño de la lista puede compartirla.

1. Abre la lista y pulsa **Compartir**.
2. Escribe el **email** de otra persona (debe tener cuenta en la app).
3. Elige el permiso:
   - **Ver**: solo puede mirar la lista.
   - **Editar**: puede añadir, quitar y marcar productos.
4. Confirma. La lista aparece en el panel de esa persona, en **Compartidas conmigo**.

Para cambiar un permiso o retirar el acceso, abre la lista y entra en la gestión de usuarios compartidos (**Compartir con alguien** / lista de compartidos). Solo el dueño puede renombrar o eliminar la lista.

### 7. Perfil y cerrar sesión

Desde el menú con tu nombre (arriba a la derecha) puedes editar tu perfil y **cerrar sesión**.

## Instalación en local

Requisitos: PHP, Composer y MySQL.

```bash
composer install
cp .env.example .env
php artisan key:generate
# configura la base de datos en .env
php artisan migrate --seed
php artisan serve
```

`--seed` crea las categorías y los productos de ejemplo.

## Tecnologías

Laravel, Blade, Bootstrap, MySQL, Laravel Socialite (login con Google). Desplegada en Wasmer.
