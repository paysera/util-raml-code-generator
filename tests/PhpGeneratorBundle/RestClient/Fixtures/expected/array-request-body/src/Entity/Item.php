<?php

namespace Paysera\Test\ArrayRequestBodyClient\Entity;

use Paysera\Component\RestClientCommon\Entity\Entity;

class Item extends Entity
{
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }

    /**
     * @return string
     */
    public function getName()
    {
        return $this->get('name');
    }
    /**
     * @param string $name
     * @return $this
     */
    public function setName($name)
    {
        $this->set('name', $name);
        return $this;
    }
}
