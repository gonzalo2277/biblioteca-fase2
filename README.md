Pasos para descargar 

git clone https://github.com/gonzalo2277/biblioteca-fase2.git

composer install

cp .env.example .env

php artisan key:generate

php artisan migrate

y añadir permisos 

Creamos el proyecto de biblioteca en laraveles

<img width="598" height="224" alt="image" src="https://github.com/user-attachments/assets/8b0f9be0-6bdb-4679-9ff6-369d676bfd72" />

Creo la base de datos de biblioteca y el usuario biblioteca_user con todos los permisos

<img width="593" height="534" alt="image" src="https://github.com/user-attachments/assets/740b41c9-47b0-4a71-b0c3-7d0453735cf7" />

También tenemos que modificar el archivo .env con los datos de la base de datos. Esta captura es del .env.axample para que no se vean las contraseñas reales 

<img width="195" height="138" alt="image" src="https://github.com/user-attachments/assets/fe5cbcce-940e-4c18-b2b1-60f00bfc2f8a" />

Este comando es para instalar laravel/ui y generar la autenticación

<img width="672" height="310" alt="image" src="https://github.com/user-attachments/assets/8c047de5-86c4-46b7-9a8e-4bc0aa27ecd4" />
