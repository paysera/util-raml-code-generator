import { createRequest, ClientWrapper } from '@paysera/http-client-common';

import Item from '../entity/Item';
import Tag from '../entity/Tag';

class ArrayRequestBodyClient {
    /**
     * @param {ClientWrapper} client
     */
    constructor(client) {
        this.client = client;
    }

    /**
     * Replace item tags
     * PUT /items/{id}/tags
     *
     * @param {string} id
     * @param {Tag[]} tagList
     * @return {Promise.<null>}
     */
    updateItemTag(id, tagList) {
        const request = createRequest(
            'PUT',
            `items/${encodeURIComponent(id)}/tags`,
            tagList.map(item => item.getData()),
        );

        return this.client
            .performRequest(request)
            .then(data => null);
    }

    /**
     * Create items
     * POST /items
     *
     * @param {Item[]} itemList
     * @return {Promise.<Item[]>}
     */
    createItem(itemList) {
        const request = createRequest(
            'POST',
            `items`,
            itemList.map(item => item.getData()),
        );

        return this.client
            .performRequest(request)
            .then(data => data.map(item => new Item(item)));
    }

    /**
     * Replace prices, library item types are not supported yet
     * PUT /prices
     *
     * @return {Promise.<null>}
     */
    updatePrice() {
        const request = createRequest(
            'PUT',
            `prices`,
            null,
        );

        return this.client
            .performRequest(request)
            .then(data => null);
    }

    /**
     * Import item names
     * POST /imports
     *
     * @return {Promise.<null>}
     */
    createImport() {
        const request = createRequest(
            'POST',
            `imports`,
            null,
        );

        return this.client
            .performRequest(request)
            .then(data => null);
    }

}

export default ArrayRequestBodyClient;
