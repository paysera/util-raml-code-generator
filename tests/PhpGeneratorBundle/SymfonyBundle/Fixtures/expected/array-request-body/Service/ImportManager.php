<?php

namespace Vendor\Test\ArrayRequestBodyApiBundle\Service;

use Symfony\Component\HttpFoundation\Response;
use Vendor\Test\ArrayRequestBodyApiBundle\Entity as Entities;
use Vendor\Test\ArrayRequestBodyApiBundle\Repository\ImportRepository;
use Doctrine\ORM\EntityManager;

class ImportManager
{
    private $entityManager;

    public function __construct(
        EntityManager $entityManager
    ) {
        $this->entityManager = $entityManager;
    }

    /**
     * @return null
     */
    public function createImport()
    {
        //TODO: generated_code
    }
}
