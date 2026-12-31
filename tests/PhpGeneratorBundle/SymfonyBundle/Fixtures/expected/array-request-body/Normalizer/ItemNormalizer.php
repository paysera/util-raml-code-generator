<?php

namespace Vendor\Test\ArrayRequestBodyApiBundle\Normalizer;

use Paysera\Component\Serializer\Normalizer\DenormalizerInterface;
use Paysera\Component\Serializer\Normalizer\NormalizerInterface;
use Vendor\Test\ArrayRequestBodyApiBundle\Entity\Item;

class ItemNormalizer implements NormalizerInterface, DenormalizerInterface
{
    
    /**
     * @param array $data
     *
     * @return Item
     */
    public function mapToEntity($data)
    {
        $entity = new Item();

        if (isset($data['name'])) {
            $entity->setName($data['name']);
        }
        
        return $entity;
    }

    /**
     * @param Item $entity
     *
     * @return array
     */
    public function mapFromEntity($entity)
    {
        return [
            'id' => $entity->getId(),
            'name' => $entity->getName(),
            
        ];
    }
}
