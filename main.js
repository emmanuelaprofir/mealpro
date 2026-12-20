const cards = [...document.querySelectorAll('article')];
function normalize(value) {
    return value.normalize('NFD').replace(/[\u0300-\u036f]/g, '').toLowerCase();
}
document.getElementById('filter').addEventListener('input', event => {
    const query = normalize(event.target.value.trim());
    let count = 0;
    for (const card of cards) {
        card.hidden = !normalize(card.querySelector('h2').textContent).includes(query);
        if (!card.hidden) count++;
    }
    document.querySelector('.section-count').textContent = count;
    document.getElementById('no-match').hidden = count > 0 || !cards.length;
});
