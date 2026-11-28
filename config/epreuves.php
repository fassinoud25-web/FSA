<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Stockage des épreuves
    |--------------------------------------------------------------------------
    |
    | Les PDF sont conservés sur un disque Laravel non public. Le nom du
    | répertoire et la taille maximale sont configurables par environnement.
    |
    */

    'disk' => env('EPREUVES_DISK', 'local'),

    'directory' => env('EPREUVES_DIRECTORY', 'epreuves'),

    'max_file_size_kb' => (int) env('EPREUVES_MAX_FILE_SIZE_KB', 20480),

];
