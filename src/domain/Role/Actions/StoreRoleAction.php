<?php

namespace Domain\Role\Actions;

use Domain\Role\Data\RoleData;
use Spatie\Permission\Models\Role;

class StoreRoleAction
{
    public function execute(
        RoleData $roleData,
        Role $role = new Role(),
        ?string $method = 'store'
    ): Role {
        if($method === 'store') {
            $role->forceFill([
                'name' => slugGenerator($roleData->name),
                'display_name' => $roleData->name,
            ])->save();

            $role->refresh();
        }

        return $role;
    }
}
