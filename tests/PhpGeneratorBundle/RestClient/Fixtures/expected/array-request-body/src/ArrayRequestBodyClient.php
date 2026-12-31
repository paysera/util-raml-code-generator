<?php

namespace Paysera\Test\ArrayRequestBodyClient;

use Paysera\Test\ArrayRequestBodyClient\Entity as Entities;
use Fig\Http\Message\RequestMethodInterface;
use Paysera\Component\RestClientCommon\Entity\Entity;
use Paysera\Component\RestClientCommon\Client\ApiClient;

class ArrayRequestBodyClient
{
    private $apiClient;

    public function __construct(ApiClient $apiClient)
    {
        $this->apiClient = $apiClient;
    }

    public function withOptions(array $options)
    {
        return new ArrayRequestBodyClient($this->apiClient->withOptions($options));
    }

    /**
     * Replace item tags
     * PUT /items/{id}/tags
     *
     * @param string $id
     * @param Entities\Tag[] $tagList
     * @return null
     */
    public function updateItemTag($id, array $tagList)
    {
        $request = $this->apiClient->createRequest(
            RequestMethodInterface::METHOD_PUT,
            sprintf('items/%s/tags', rawurlencode($id)),
            new Entity(array_map(function (Entities\Tag $item) { return $item->getData(); }, array_values($tagList)))
        );
        $data = $this->apiClient->makeRequest($request);

        return null;
    }

    /**
     * Create items
     * POST /items
     *
     * @param Entities\Item[] $itemList
     * @return Entities\Item[]
     */
    public function createItem(array $itemList)
    {
        $request = $this->apiClient->createRequest(
            RequestMethodInterface::METHOD_POST,
            'items',
            new Entity(array_map(function (Entities\Item $item) { return $item->getData(); }, array_values($itemList)))
        );
        $data = $this->apiClient->makeRequest($request);

        return array_map(function ($item) { return new Entities\Item($item); }, $data);
    }

    /**
     * Replace prices, library item types are not supported yet
     * PUT /prices
     *
     * @return null
     */
    public function updatePrice()
    {
        $request = $this->apiClient->createRequest(
            RequestMethodInterface::METHOD_PUT,
            'prices',
            null
        );
        $data = $this->apiClient->makeRequest($request);

        return null;
    }

    /**
     * Import item names
     * POST /imports
     *
     * @return null
     */
    public function createImport()
    {
        $request = $this->apiClient->createRequest(
            RequestMethodInterface::METHOD_POST,
            'imports',
            null
        );
        $data = $this->apiClient->makeRequest($request);

        return null;
    }
}
