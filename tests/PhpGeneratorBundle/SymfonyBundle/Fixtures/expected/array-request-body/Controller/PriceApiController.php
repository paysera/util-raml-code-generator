<?php

namespace Vendor\Test\ArrayRequestBodyApiBundle\Controller;

use Vendor\Test\ArrayRequestBodyApiBundle\Entity as Entities;
use Symfony\Component\HttpFoundation\Response;
use Vendor\Test\ArrayRequestBodyApiBundle\Service\PriceManager;
use Vendor\Test\ArrayRequestBodyApiBundle\PricePermissions;
use Paysera\Bundle\SecurityBundle\Service\AuthorizationChecker;
use Doctrine\ORM\EntityManager;

class PriceApiController
{
    private $authorizationChecker;
    private $entityManager;
    private $priceManager;
    
    public function __construct(
        PriceManager $priceManager,
        AuthorizationChecker $authorizationChecker,
        EntityManager $entityManager
    ) {
        $this->priceManager = $priceManager;
        $this->authorizationChecker = $authorizationChecker;
        $this->entityManager = $entityManager;
    }

    /**
     * Replace prices, library item types are not supported yet
     * PUT /prices
     *
     * @return null
     */
    public function updatePrice()
    {
        $this->authorizationChecker->check(PricePermissions::UPDATE_PRICE);
        $this->priceManager->updatePrice();
        $this->entityManager->flush();
        return null;
    }
}
