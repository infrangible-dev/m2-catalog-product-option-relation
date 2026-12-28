/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

define([
    'jquery',
    'priceUtils',
    'jquery-ui-modules/widget'
], function ($, utils) {
    'use strict';

    const ALLOW = 1,
        PROHIBIT = 2,
        ALLOW_HIDE = 3,
        PROHIBIT_HIDE = 4;

    /**
     * Enables, disables and hides the values of product options depending on the selected values.
     */
    return $.widget('infrangible.priceOptionRelations', {
        options: {
            optionsSelector: '.product-custom-option',
            choiceSelector: '.field.choice',
            priceHolderSelector: '.price-box',
            optionConfig: {}
        },

        /**
         * Applies the relations to the initial selection and to each change of it.
         */
        _create: function createPriceOptionRelations() {
            this.isUpdating = false;

            this._on(this._getElements(), {
                change: this.updateOptions
            });

            this.updateOptions();
        },

        /**
         * Applies the relations until no more value has to be deselected: this can affect further options.
         */
        updateOptions: function updateOptions() {
            if (this.isUpdating) {
                return;
            }

            this.isUpdating = true;

            const deselected = new Set();
            let element = this._updateElements();

            while (element) {
                deselected.add(element);
                element = this._updateElements();
            }

            deselected.forEach(this._notify.bind(this));

            this.isUpdating = false;
        },

        /**
         * Returns the elements of the options.
         *
         * @returns {jQuery}
         */
        _getElements: function getElements() {
            return $(this.options.optionsSelector, this.element);
        },

        /**
         * Updates all values, and stops at the first one that had to be deselected.
         *
         * @returns {HTMLElement|undefined} the element of the deselected value
         */
        _updateElements: function updateElements() {
            const selection = this.getOptionValues();

            return this._getElements().get().find((element) => {
                const relations = this.options.optionConfig[utils.findOptionId(element)] || {},
                    values = element.nodeName === 'SELECT' ? Array.from(element.options) : [element];

                return values.some(
                    (value) => relations[value.value] && this._updateValue(value, relations[value.value], selection)
                );
            });
        },

        /**
         * Updates one value.
         *
         * @param {HTMLOptionElement|HTMLInputElement} value
         * @param {Object} relations
         * @param {Object} selection
         * @returns {Boolean} whether the value had to be deselected
         */
        _updateValue: function updateValue(value, relations, selection) {
            const property = value.nodeName === 'OPTION' ? 'selected' : 'checked',
                violated = this._getViolatedTypes(relations, selection),
                isAvailable = violated.length === 0,
                isHidden = violated.includes(ALLOW_HIDE) || violated.includes(PROHIBIT_HIDE),
                isDeselected = !isAvailable && value[property];

            if (isDeselected) {
                value[property] = false;
            }

            value.disabled = !isAvailable;
            (property === 'selected' ? $(value) : $(value).closest(this.options.choiceSelector)).toggle(!isHidden);

            return isDeselected;
        },

        /**
         * Returns the types of the relations that make a value unavailable.
         *
         * @param {Object} relations
         * @param {Object} selection
         * @returns {Number[]}
         */
        _getViolatedTypes: function getViolatedTypes(relations, selection) {
            const violated = [];

            for (const [optionId, optionRelations] of Object.entries(relations)) {
                const selected = selection[optionId] || [],
                    values = Object.entries(optionRelations).map(([value, type]) => [value, Number(type)]),
                    allowed = values.filter(([, type]) => type === ALLOW || type === ALLOW_HIDE),
                    missing = allowed.filter(([value]) => !selected.includes(value));

                values.forEach(([value, type]) => {
                    if ((type === PROHIBIT || type === PROHIBIT_HIDE) && selected.includes(value)) {
                        violated.push(type);
                    }
                });

                // only one value of a single choice can be selected, so each of them is enough
                if (missing.length > (this._isMultiple(optionId) || !allowed.length ? 0 : allowed.length - 1)) {
                    violated.push(...missing.map(([, type]) => type));
                }
            }

            return violated;
        },

        /**
         * Checks whether several values of an option can be selected.
         *
         * @param {String} optionId
         * @returns {Boolean}
         */
        _isMultiple: function isMultiple(optionId) {
            return this._getElements().get().some(
                (element) => String(utils.findOptionId(element)) === optionId &&
                    ['checkbox', 'select-multiple'].includes(element.type)
            );
        },

        /**
         * Informs the price and other scripts about a deselected value.
         *
         * @param {HTMLElement} element
         */
        _notify: function notify(element) {
            $(element).trigger('change');

            if (element.type === 'radio') {
                // without a selected radio button, Magento keeps the price of the last one
                $(this.options.priceHolderSelector).trigger('updatePrice', {[element.name]: {}});
            }
        },

        /**
         * Returns the selected values of each option.
         *
         * @returns {Object}
         */
        getOptionValues: function getOptionValues() {
            const selection = {};

            this._getElements().each(function () {
                const isSelect = this.nodeName === 'SELECT';

                if (isSelect || ['checkbox', 'radio'].includes(this.type)) {
                    const optionId = utils.findOptionId(this),
                        values = Array.from(isSelect ? this.selectedOptions : [this])
                            .filter((value) => isSelect || value.checked);

                    selection[optionId] = (selection[optionId] || []).concat(
                        values.map((value) => value.value).filter(Boolean)
                    );
                }
            });

            return selection;
        }
    });
});
