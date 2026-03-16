<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class VaciarBaseCommand extends Command
{
    protected $signature = 'db:vaciar';
    protected $description = 'Elimina todos los registros de las tablas sin borrar la estructura';

    public function handle()
    {
        $this->info('Vaciando tablas...');

        DB::statement('SET FOREIGN_KEY_CHECKS=0;');

        $tablas = ['movimientos', 'productos']; // ← agrega aquí las tablas que quieras limpiar

        foreach ($tablas as $tabla) {
            DB::table($tabla)->truncate();
            $this->line("✅ Tabla {$tabla} vaciada");
        }

        DB::statement('SET FOREIGN_KEY_CHECKS=1;');
        $this->info('¡Listo! Toda la información fue eliminada pero las tablas siguen intactas.');
    }
}
