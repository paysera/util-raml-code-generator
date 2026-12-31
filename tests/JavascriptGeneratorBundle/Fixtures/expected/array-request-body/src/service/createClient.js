import { createClient } from '@paysera/http-client-common';
import ArrayRequestBodyClient from './ArrayRequestBodyClient';

/**
 * @param {string} baseURL
 * @param {[]|null} middleware
 * @param {object} options
 *
 * @returns {ArrayRequestBodyClient}
 */
/* eslint import/prefer-default-export: ["off"] */
export const createArrayRequestBodyClient = ({
    baseURL = 'https://example.com/array-request-body/rest/v1/',
    middleware = null,
    options = {}
}) => {
    const defaultUrlParameters = {};
    
    if (Object.prototype.hasOwnProperty.call(options, 'urlParameters')) {
        const { urlParameters } = options;
        for (let [key, value] of Object.entries(defaultUrlParameters)) {
            if (!Object.prototype.hasOwnProperty.call(urlParameters, key)) {
                urlParameters[key] = value;
            }
        }
        options.urlParameters = urlParameters;
    }

    return new ArrayRequestBodyClient(
        createClient({
            baseURL,
            middleware,
            options
        })
    )
};
