<?php

namespace App;

use Zizaco\Entrust\EntrustRole;

use Config;

use App\Modulo;

class Rol extends EntrustRole {

	public static function getRole($role) {
    	switch ($role) :
		    case 'superadmin': return 1;
		    case 'admininstitution': return 2;
            case 'user': return 3;
            case 'mentor': return 7;
		    case 'seller': return 14;
			default: return 'Not role identified';
		endswitch;
    }

    public static function getType($type) {
    	switch ($type) :
		    case 'community': return 1;
		    case 'platform': return 2;
		endswitch;
    }

    /**
    * Checks if the role has a permission by its name.
    *
    * @param string $roleName| string $permissionName - Role name and permission name.
    *
    * @return bool
    */
    public static function hasPermission($roleName, $permissionName)
    {
        $role = self::where('name', $roleName)->first();
        if($role instanceof Rol) {
            $role_permissions = $role->perms()->get();
            foreach ($role_permissions as $permission) {
                if ($permission->name == $permissionName) {
                    return true;
                }
            }
        }
        return false;
    }

    /**
     * Many-to-Many relations with the permission model.
     * Named "perms" for backwards compatibility. Also because "perms" is short and sweet.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany
     */
    public function perms()
    {
        return $this->belongsToMany(config('entrust.permission'), config('entrust.permission_role_table'), 'role_id', 'permission_id')->join('seguridad.modulo', 'modulo.codigo_modulo', '=', 'permiso_rol.codigo_modulo')->where('codigo_tipo_modulo', Modulo::getTypeModule('platform'));
    }
}
