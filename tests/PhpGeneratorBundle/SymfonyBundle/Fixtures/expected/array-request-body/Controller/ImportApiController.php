<?php

namespace Vendor\Test\ArrayRequestBodyApiBundle\Controller;

use Vendor\Test\ArrayRequestBodyApiBundle\Entity as Entities;
use Symfony\Component\HttpFoundation\Response;
use Vendor\Test\ArrayRequestBodyApiBundle\Service\ImportManager;
use Vendor\Test\ArrayRequestBodyApiBundle\ImportPermissions;
use Paysera\Bundle\SecurityBundle\Service\AuthorizationChecker;
use Doctrine\ORM\EntityManager;

class ImportApiController
{
    private $authorizationChecker;
    private $entityManager;
    private $importManager;
    
    public function __construct(
        ImportManager $importManager,
        AuthorizationChecker $authorizationChecker,
        EntityManager $entityManager
    ) {
        $this->importManager = $importManager;
        $this->authorizationChecker = $authorizationChecker;
        $this->entityManager = $entityManager;
    }

    /**
     * Import item names
     * POST /imports
     *
     * @return null
     */
    public function createImport()
    {
        $this->authorizationChecker->check(ImportPermissions::CREATE_IMPORT);
        $this->importManager->createImport();
        $this->entityManager->flush();
        return null;
    }
}
