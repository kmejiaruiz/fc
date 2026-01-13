<?php

namespace App\Jobs;

use App\Enums\UserRoleEnum;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class SyncRolePermissionJob implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new job instance.
     */
    public function __construct()
    {
        //
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $permissions = [
            [
                'group' => 'PRESTAMOS',
                'permissions' => [
                    'VER PRESTAMOS',
                    'CREAR PRESTAMO',
                    'AUTORIZAR PRESTAMO',
                    'ELIMINAR PRESTAMO',
                    'VER COBRADORES DE PRESTAMO',
                    'AGREGAR COBRADOR A PRESTAMO',
                    'ELIMINAR COBRADOR DE PRESTAMO',
                    'VER PAGOS DE PRESTAMO',
                    'VER INFORMACION TECNICA DE PRESTAMO',
                    'ELIMINAR PRESTAMO APROBADO',
                ],
            ],
            [
                'group' => 'USUARIOS',
                'permissions' => [
                    'VER USUARIOS',
                    'EDITAR USUARIO',
                    'RESTABLECER CONTRASENA',
                ],
            ],
            [
                'group' => 'CLIENTES',
                'permissions' => [
                    'VER CLIENTES',
                    'CREAR CLIENTE',
                    'EDITAR CLIENTE',
                    'CAMBIAR ESTADO DE CLIENTE',
                    'VER PRESTAMOS DE CLIENTE',
                    'ELIMINAR CLIENTE',
                ],
            ],
            [
                'group' => 'ROLES',
                'permissions' => [
                    'VER ROLES',
                    'ACTUALIZAR PERMISOS',
                    'EDITAR PERMISOS DE ROLES',
                ],
            ],
            [
                'group' => 'ABONOS',
                'permissions' => [
                    'VER ABONOS',
                    'REAGENDAR ABONO',
                    'PAGAR ABONO',
                    'EDITAR MONTO DE ABONO',
                    'COMPLETAR TODOS LOS ABONOS',
                    'ELIMINAR ABONO',
                ],
            ],
            [
                'group' => 'MEDIA',
                'permissions' => [
                    'VER ARCHIVOS DE PRESTAMOS',
                    'VER ARCHIVOS DE CLIENTES',
                    'AGREGAR ARCHIVOS A PRESTAMOS',
                    'ELIMINAR ARCHIVOS DE PRESTAMOS',
                    'AGREGAR ARCHIVOS A CLIENTES',
                    'ELIMINAR ARCHIVOS DE CLIENTES',
                    'DESCARGAR ARCHIVOS',
                ],
            ],
            [
                'group' => 'ACTIVIDAD',
                'permissions' => [
                    'VER ACTIVIDAD',
                    'DETALLES DE ACTIVIDAD',
                ],
            ],
            [
                'group' => 'LOGS',
                'permissions' => [
                    'VER LOGS',
                ],
            ],
            [
                'group' => 'ARQUEOS',
                'permissions' => [
                    'VER ARQUEOS',
                    'CREAR ARQUEO',
                    'DESCARGAR ARQUEO',
                    'ELIMINAR ARQUEO',
                ],
            ],
        ];

        foreach ($permissions as $permissionGroup) {
            foreach ($permissionGroup['permissions'] as $permissionName) {
                Permission::firstOrCreate([
                    'name' => $permissionName,
                    'group' => $permissionGroup['group'],
                    'guard_name' => 'web',
                ]);
            }
        }

        Permission::whereNotIn('name', array_merge(...array_column($permissions, 'permissions')))
            ->where('guard_name', 'web')
            ->delete();

        Role::whereNotIn('name', array_map(fn ($role) => $role->value, UserRoleEnum::cases()))
            ->where('guard_name', 'web')
            ->delete();

        foreach (UserRoleEnum::cases() as $role) {
            Role::firstOrCreate([
                'name' => $role,
                'guard_name' => 'web',
            ]);
        }

        $root = Role::findByName(UserRoleEnum::ROOT->value);

        $root->syncPermissions(
            Permission::all()
        );
    }
}
