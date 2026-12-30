<?php

namespace Vendor\Test\ArrayRequestBodyApiBundle\Normalizer;

use Paysera\Component\Serializer\Normalizer\DenormalizerInterface;
use Paysera\Component\Serializer\Normalizer\NormalizerInterface;
use Vendor\Test\ArrayRequestBodyApiBundle\Entity\Tag;

class TagNormalizer implements NormalizerInterface, DenormalizerInterface
{
    
    /**
     * @param array $data
     *
     * @return Tag
     */
    public function mapToEntity($data)
    {
        $entity = new Tag();

        if (isset($data['label'])) {
            $entity->setLabel($data['label']);
        }
        
        return $entity;
    }

    /**
     * @param Tag $entity
     *
     * @return array
     */
    public function mapFromEntity($entity)
    {
        return [
            'id' => $entity->getId(),
            'label' => $entity->getLabel(),
            
        ];
    }
}
