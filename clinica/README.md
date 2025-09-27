Sistema de Gestión para Clínica "Fortaleza"
Sistema web en Laravel para captación de clientes, gestión de doctores, citas y servicios. Mejorado con funciones CRUD completas y tema visual de clínica.


Requisitos



PHP >= 8.1
Composer
Laravel >= 10
Base de datos (MySQL recomendada)



Instalación



Clonar repo: git clone \[]
composer update para instalar la carpeta vendor 


Copiar .env.example a .env


php artisan key:generate


Configurar DB en .env



DB\_CONNECTION=mysql

DB\_HOST=localhost

DB\_PORT=3306

DB\_DATABASE=laravel

DB\_USERNAME=root

DB\_PASSWORD=


php artisan migrate


php artisan serve


Acceder a http://127.0.0.1:8000

