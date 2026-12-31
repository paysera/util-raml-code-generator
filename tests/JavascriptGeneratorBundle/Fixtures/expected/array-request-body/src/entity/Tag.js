import { Entity } from '@paysera/http-client-common';

class Tag extends Entity {
    constructor(data = {}) {
        super(data);
    }

    /**
     * @return {string}
     */
    getLabel() {
        return this.get('label');
    }

    /**
     * @param {string} label
     */
    setLabel(label) {
        this.set('label', label);
    }
}

export default Tag;
