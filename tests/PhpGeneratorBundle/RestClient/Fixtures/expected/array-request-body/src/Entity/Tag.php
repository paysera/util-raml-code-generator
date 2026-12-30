<?php

namespace Paysera\Test\ArrayRequestBodyClient\Entity;

use Paysera\Component\RestClientCommon\Entity\Entity;

class Tag extends Entity
{
    public function __construct(array $data = [])
    {
        parent::__construct($data);
    }

    /**
     * @return string
     */
    public function getLabel()
    {
        return $this->get('label');
    }
    /**
     * @param string $label
     * @return $this
     */
    public function setLabel($label)
    {
        $this->set('label', $label);
        return $this;
    }
}
