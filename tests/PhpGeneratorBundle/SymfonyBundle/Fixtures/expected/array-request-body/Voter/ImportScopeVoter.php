<?php

namespace Vendor\Test\ArrayRequestBodyApiBundle\Voter;

use Vendor\Test\ArrayRequestBodyApiBundle\ImportPermissions;
use Paysera\Bundle\SecurityBundle\Security\ContextAwareScopeVoter;
use Paysera\Bundle\SecurityBundle\Entity\AccessedBy;

class ImportScopeVoter extends ContextAwareScopeVoter
{
    public function getPermissionScopeMap()
    {
        return [
            ImportPermissions::CREATE_IMPORT => [
                // TODO: generated_code
            ],
        ];
    }

    public function checkAccessRights(AccessedBy $accessedBy, $permission, $subject)
    {
        // TODO: generated_code
    }
}
