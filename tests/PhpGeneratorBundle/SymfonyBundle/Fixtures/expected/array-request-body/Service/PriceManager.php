<?php

namespace Vendor\Test\ArrayRequestBodyApiBundle\Service;

use Symfony\Component\HttpFoundation\Response;
use Vendor\Test\ArrayRequestBodyApiBundle\Entity as Entities;
use Vendor\Test\ArrayRequestBodyApiBundle\Repository\PriceRepository;
use Doctrine\ORM\EntityManager;

class PriceManager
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
    public function updatePrice()
    {
        //TODO: generated_code
    }
}
