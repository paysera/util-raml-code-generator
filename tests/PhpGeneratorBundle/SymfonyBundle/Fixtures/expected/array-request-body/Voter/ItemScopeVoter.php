<?php

namespace Vendor\Test\ArrayRequestBodyApiBundle\Voter;

use Vendor\Test\ArrayRequestBodyApiBundle\ItemPermissions;
use Paysera\Bundle\SecurityBundle\Security\ContextAwareScopeVoter;
use Paysera\Bundle\SecurityBundle\Entity\AccessedBy;

class ItemScopeVoter extends ContextAwareScopeVoter
{
    public function getPermissionScopeMap()
    {
        return [
            ItemPermissions::CREATE_ITEM => [
                // TODO: generated_code
            ],
            ItemPermissions::UPDATE_ITEM_TAG => [
                // TODO: generated_code
            ],
        ];
    }

    public function checkAccessRights(AccessedBy $accessedBy, $permission, $subject)
    {
        // TODO: generated_code
    }
}
