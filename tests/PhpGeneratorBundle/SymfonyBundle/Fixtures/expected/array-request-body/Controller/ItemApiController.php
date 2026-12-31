<?php

namespace Vendor\Test\ArrayRequestBodyApiBundle\Controller;

use Vendor\Test\ArrayRequestBodyApiBundle\Entity as Entities;
use Symfony\Component\HttpFoundation\Response;
use Vendor\Test\ArrayRequestBodyApiBundle\Service\ItemManager;
use Vendor\Test\ArrayRequestBodyApiBundle\ItemPermissions;
use Paysera\Bundle\SecurityBundle\Service\AuthorizationChecker;
use Doctrine\ORM\EntityManager;

class ItemApiController
{
    private $authorizationChecker;
    private $entityManager;
    private $itemManager;
    
    public function __construct(
        ItemManager $itemManager,
        AuthorizationChecker $authorizationChecker,
        EntityManager $entityManager
    ) {
        $this->itemManager = $itemManager;
        $this->authorizationChecker = $authorizationChecker;
        $this->entityManager = $entityManager;
    }

    /**
     * Replace item tags
     * PUT /items/{id}/tags
     *
     * @param string $id
     * @return null
     */
    public function updateItemTag($id)
    {
        $this->authorizationChecker->check(ItemPermissions::UPDATE_ITEM_TAG);
        $this->itemManager->updateItemTag($id);
        $this->entityManager->flush();
        return null;
    }
    /**
     * Create items
     * POST /items
     *
     * @return null
     */
    public function createItem()
    {
        $this->authorizationChecker->check(ItemPermissions::CREATE_ITEM);
        $this->itemManager->createItem();
        $this->entityManager->flush();
        return null;
    }
}
