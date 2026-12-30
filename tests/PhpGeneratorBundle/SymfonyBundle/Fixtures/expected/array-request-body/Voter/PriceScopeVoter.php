<?php

namespace Vendor\Test\ArrayRequestBodyApiBundle\Voter;

use Vendor\Test\ArrayRequestBodyApiBundle\PricePermissions;
use Paysera\Bundle\SecurityBundle\Security\ContextAwareScopeVoter;
use Paysera\Bundle\SecurityBundle\Entity\AccessedBy;

class PriceScopeVoter extends ContextAwareScopeVoter
{
    public function getPermissionScopeMap()
    {
        return [
            PricePermissions::UPDATE_PRICE => [
                // TODO: generated_code
            ],
        ];
    }

    public function checkAccessRights(AccessedBy $accessedBy, $permission, $subject)
    {
        // TODO: generated_code
    }
}
