import { Entity } from '@paysera/http-client-common';

export interface ItemProperties {
    name: string;
}

declare class Item extends Entity {
    getName(): string;
    setName(name: string): this;

    getData(): ItemProperties;
}

export interface TagProperties {
    label: string;
}

declare class Tag extends Entity {
    getLabel(): string;
    setLabel(label: string): this;

    getData(): TagProperties;
}


interface ClientConfigurationOptions {
    urlParameters?: {
        [key: string]: string,
    },
    [key: string]: any,
}

interface ClientConfiguration {
    baseURL: string,
    middleware?: object[],
    options?: ClientConfigurationOptions
}

export function createArrayRequestBodyClient(configuration: ClientConfiguration): ArrayRequestBodyClient;

export interface ArrayRequestBodyClient {
    updateItemTag(id: string, tagList: Tag[]): Promise<null>
    createItem(itemList: Item[]): Promise<Item[]>
    updatePrice(): Promise<null>
    createImport(): Promise<null>
}
