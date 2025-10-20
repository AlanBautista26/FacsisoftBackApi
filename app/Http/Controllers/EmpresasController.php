<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class EmpresasController extends Controller
{
    /**
     * Lista empresas usando el procedimiento almacenado SP_ADMIN_LISTAR_EMPRESAS.
     */
    public function index(Request $request)
    {
        // Ejecuta el SP. Asume conexión por defecto a MySQL.
        $rows = DB::select('CALL SP_ADMIN_LISTAR_EMPRESAS()');

        // Seguridad: evita exponer credenciales de BD hacia el cliente.
        $sanitized = array_map(function ($row) {
            if (isset($row->db_contrasena)) {
                $row->db_contrasena = null;
            }
            return $row;
        }, $rows);

        return response()->json([
            'data' => $sanitized,
        ]);
    }
}
