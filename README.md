GRIDControl

INSTRUCCIONES

1. Crear base de datos "educar".
2. Importar el .sql llamado educar en la bd creada.
3. Copiamos la carpeta "corte3" en C:\xampp\htdocs
4. Iniciamos el servicio XAMPP.
5. Abrimos en cualquier navegador: http://localhost/corte3/public/
6. Ya encuentras todo el contenido del sitio.

TENER EN CUENTA: 
1. En caso de usar LIKE en Filtro. Se debe usar % para su aplicación, ej. Buscar correos con Outlook: %outlook%

FUNCIONAMIENTO:

Las preferencias de búsqueda se guardan al darle "guardar preferencias" esta se guarda en formato JSON, permitiendo al usuario probar diferentes filtros sin perder su preferencia ya guardada. En caso de que el usuario se arrepienta de los filtros realizados, puede cerrar sesión y, al iniciar nuevamente, encontrará su preferencia almacenada o, si prefiere los nuevos filtros, puede guardar preferencias y sobrescribir los guardados anteriormente.

Preferencias por usuario
![login](assets/login.png)

GRID
![GRID](assets/grid.png)

Filtros
![Filtros](asstes/grid_col.png)