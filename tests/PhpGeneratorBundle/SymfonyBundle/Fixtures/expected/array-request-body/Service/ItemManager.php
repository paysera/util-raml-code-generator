<?php

namespace Vendor\Test\ArrayRequestBodyApiBundle\Service;

use Symfony\Component\HttpFoundation\Response;
use Vendor\Test\ArrayRequestBodyApiBundle\Entity as Entities;
use Vendor\Test\ArrayRequestBodyApiBundle\Repository\ItemRepository;
use Doctrine\ORM\EntityManager;

class ItemManager
{
    private $itemRepository;
    private $entityManager;

    public function __construct(
        ItemRepository $itemRepository,
        EntityManager $entityManager
    ) {
        $this->itemRepository = $itemRepository;
        $this->entityManager = $entityManager;
    }

    /**
     * @param string $id
     * @return null
     */
    public function updateItemTag($id)
    {
        //TODO: generated_code
    }
    /**
     * @return null
     */
    public function createItem()
    {
        //TODO: generated_code
    }
}
