

import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.start();

document.addEventListener('DOMContentLoaded', () => {
    const form = document.querySelector('[data-sale-form]');

    if (!form) {
        return;
    }

    const itemList = form.querySelector('[data-item-list]');
    const itemTemplate = form.querySelector('[data-item-template]');
    const totalDisplay = form.querySelector('[data-sale-total]');
    const currency = new Intl.NumberFormat('pt-BR', {
        style: 'currency',
        currency: 'BRL',
    });
    let nextIndex = Math.max(0, ...Array.from(itemList.querySelectorAll('[data-sale-item]'), (row) => {
        const match = row.querySelector('[name]')?.name.match(/^items\[(\d+)\]/);
        return match ? Number(match[1]) + 1 : 0;
    }));

    const digits = (value, limit) => value.replace(/\D/g, '').slice(0, limit);
    const maskCpfCnpj = (value) => {
        const numbers = digits(value, 14);

        if (numbers.length <= 11) {
            return numbers
                .replace(/(\d{3})(\d)/, '$1.$2')
                .replace(/(\d{3})(\d)/, '$1.$2')
                .replace(/(\d{3})(\d{1,2})$/, '$1-$2');
        }

        return numbers
            .replace(/^(\d{2})(\d)/, '$1.$2')
            .replace(/^(\d{2})\.(\d{3})(\d)/, '$1.$2.$3')
            .replace(/\.(\d{3})(\d)/, '.$1/$2')
            .replace(/(\d{4})(\d)/, '$1-$2');
    };
    const maskPhone = (value) => {
        const numbers = digits(value, 11);

        if (numbers.length < 3) {
            return numbers ? `(${numbers}` : '';
        }

        const areaCode = numbers.slice(0, 2);
        const number = numbers.slice(2);
        const split = numbers.length > 10 ? 5 : 4;

        if (number.length <= split) {
            return `(${areaCode}) ${number}`;
        }

        return `(${areaCode}) ${number.slice(0, split)}-${number.slice(split)}`;
    };
    const maskCurrency = (input) => {
        const cents = digits(input.value, 9);

        if (!cents) {
            input.value = '';
            return;
        }

        const amount = Number(cents);
        input.value = `${Math.floor(amount / 100).toLocaleString('pt-BR')},${String(amount % 100).padStart(2, '0')}`;
    };

    form.querySelectorAll('[data-mask]').forEach((input) => {
        const applyMask = input.dataset.mask === 'phone' ? maskPhone : maskCpfCnpj;
        input.value = applyMask(input.value);
        input.addEventListener('input', () => {
            input.value = applyMask(input.value);
        });
    });

    form.querySelectorAll('[data-item-price]').forEach(maskCurrency);

    const updateTotals = () => {
        let saleTotalCents = 0;

        itemList.querySelectorAll('[data-sale-item]').forEach((row) => {
            const quantity = Math.max(0, Number.parseInt(row.querySelector('[data-item-quantity]').value, 10) || 0);
            const priceCents = Number.parseInt(digits(row.querySelector('[data-item-price]').value, 9), 10) || 0;
            const lineTotalCents = quantity * priceCents;

            saleTotalCents += lineTotalCents;
            row.querySelector('[data-item-total]').textContent = currency.format(lineTotalCents / 100);
        });

        totalDisplay.textContent = currency.format(saleTotalCents / 100);
    };

    form.querySelector('[data-add-item]').addEventListener('click', () => {
        if (itemList.querySelectorAll('[data-sale-item]').length >= 100) {
            return;
        }

        itemList.insertAdjacentHTML('beforeend', itemTemplate.innerHTML.replaceAll('__INDEX__', String(nextIndex++)));
        updateTotals();
        itemList.querySelector('[data-sale-item]:last-child [data-item-description]').focus();
    });

    itemList.addEventListener('click', (event) => {
        const removeButton = event.target.closest('[data-remove-item]');

        if (!removeButton) {
            return;
        }

        const rows = itemList.querySelectorAll('[data-sale-item]');

        if (rows.length > 1) {
            removeButton.closest('[data-sale-item]').remove();
            updateTotals();
        }
    });

    form.addEventListener('input', (event) => {
        if (event.target.matches('[data-item-price]')) {
            maskCurrency(event.target);
            updateTotals();
        } else if (event.target.matches('[data-item-quantity]')) {
            updateTotals();
        }
    });

    form.addEventListener('submit', () => {
        form.querySelectorAll('[data-item-price]').forEach((input) => {
            const cents = Number.parseInt(digits(input.value, 9), 10) || 0;
            input.value = (cents / 100).toFixed(2);
        });
    });

    updateTotals();
});
