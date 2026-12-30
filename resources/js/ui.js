// Liidese osad, mida kasutavad nii III mooduli leht kui ka IV mooduli back-end.

export const euro = (value) => `${value.toFixed(2).replace('.', ',')} €`;

export function menu() {
    const button = document.querySelector('[data-menu]');
    const nav = document.getElementById('menuu');
    if (!button || !nav) return;

    const toggle = (open) => {
        nav.classList.toggle('is-open', open);
        document.body.classList.toggle('menu-open', open);
        button.setAttribute('aria-expanded', String(open));
        button.textContent = open ? 'Sulge' : 'Menüü';
    };
    button.addEventListener('click', () => toggle(button.getAttribute('aria-expanded') !== 'true'));
    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && nav.classList.contains('is-open')) {
            toggle(false);
            button.focus();
        }
    });
    matchMedia('(min-width: 768px)').addEventListener('change', () => toggle(false));
}

export function sliders() {
    document.querySelectorAll('[data-slider]').forEach((slider) => {
        const track = slider.querySelector('[data-track]');
        const [prev, next] = [slider.querySelector('[data-prev]'), slider.querySelector('[data-next]')];
        const update = () => {
            prev.disabled = track.scrollLeft < 2;
            next.disabled = track.scrollLeft + track.clientWidth > track.scrollWidth - 2;
        };
        const move = (direction) => track.scrollBy({ left: direction * track.clientWidth * 0.5, behavior: 'smooth' });
        prev.addEventListener('click', () => move(-1));
        next.addEventListener('click', () => move(1));
        track.addEventListener('scroll', update, { passive: true });
        addEventListener('resize', update);
        update();
    });
}

export function gallery() {
    const root = document.querySelector('[data-gallery]');
    if (!root) return;
    const track = root.querySelector('[data-track]');
    const thumbs = [...root.querySelectorAll('[data-thumbs] button')];
    if (!thumbs.length) return;

    thumbs.forEach((thumb, i) => thumb.addEventListener('click', () => {
        track.scrollTo({ left: i * track.clientWidth, behavior: 'smooth' });
    }));
    track.addEventListener('scroll', () => {
        const current = Math.round(track.scrollLeft / track.clientWidth);
        thumbs.forEach((thumb, i) => (i === current ? thumb.setAttribute('aria-current', 'true') : thumb.removeAttribute('aria-current')));
    }, { passive: true });
}

/** Tarneviis muudab summat. Pakiautomaadi nime küsime ainult siis, kui seda on vaja. */
export function delivery(getSubtotal) {
    const form = document.querySelector('[data-order]');
    if (!form) return () => {};
    const address = form.querySelector('[data-address]');

    const update = () => {
        const method = form.querySelector('[name=delivery_method]:checked');
        const cost = Number(method.dataset.cost);
        const subtotal = getSubtotal();
        const needsAddress = method.value === 'automaat';
        address.hidden = !needsAddress;
        address.querySelector('input').required = needsAddress;
        form.querySelector('[data-subtotal]').textContent = euro(subtotal);
        form.querySelector('[data-delivery]').textContent = euro(cost);
        form.querySelector('[data-total]').textContent = euro(subtotal + cost);
    };
    form.querySelectorAll('[name=delivery_method]').forEach((input) => input.addEventListener('change', update));
    update();
    return update;
}

const messages = (input) => {
    if (input.validity.valueMissing) return 'See väli on kohustuslik.';
    if (input.type === 'email') return 'Kontrolli e-posti aadressi.';
    return 'Kontrolli seda välja.';
};

/** Näitab vigu eesti keeles välja all. Tagastab true, kui vorm on korras. */
export function validate(form) {
    const inputs = [...form.querySelectorAll('input:not([type=radio]), textarea')];
    inputs.forEach((input) => {
        const id = `${input.id}-viga`;
        document.getElementById(id)?.remove();
        input.removeAttribute('aria-invalid');
        input.removeAttribute('aria-describedby');
        if (input.checkValidity()) return;
        const error = Object.assign(document.createElement('p'), { id, className: 'error', textContent: messages(input) });
        input.setAttribute('aria-invalid', 'true');
        input.setAttribute('aria-describedby', id);
        input.after(error);
    });
    const first = inputs.find((input) => !input.checkValidity());
    first?.focus();
    return !first;
}
