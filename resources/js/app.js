import { delivery, gallery, menu, sliders, validate } from './ui.js';

menu();
sliders();
gallery();

const order = document.querySelector('[data-order]');
delivery(() => Number(order.dataset.subtotalValue));

// Brauseri veateated asendame eestikeelsetega. Server kontrollib andmeid alati uuesti.
document.querySelectorAll('[data-validate]').forEach((form) => {
    form.noValidate = true;
    form.addEventListener('submit', (event) => {
        if (!validate(form)) event.preventDefault();
    });
});

// Koguse muutmisel arvutab uue summa server.
document.querySelectorAll('[data-quantity]').forEach((input) => {
    input.addEventListener('change', () => input.form.requestSubmit());
});
document.querySelector('[data-filters]')?.addEventListener('change', (event) => {
    if (event.target.matches('select')) event.currentTarget.requestSubmit();
});
