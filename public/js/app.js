document.addEventListener('DOMContentLoaded', () => {
    // Les messages disparaissent après 4 secondes
    document.querySelectorAll('.alert-auto').forEach(a => {
        setTimeout(() => { a.style.transition = 'opacity .5s'; a.style.opacity = 0; setTimeout(() => a.remove(), 500); }, 4000);
    });

    // Demander confirmation avant de supprimer
    document.querySelectorAll('form[data-confirm]').forEach(f => {
        f.addEventListener('submit', e => { if (!confirm(f.dataset.confirm)) e.preventDefault(); });
    });

    // Calcul du sous-total en direct sur la page produit
    const qte = document.getElementById('quantite');
    const sous = document.getElementById('sous-total');
    if (qte && sous) {
        const prix = parseFloat(qte.dataset.prix);
        qte.addEventListener('input', () => {
            const n = Math.max(1, Math.min(parseInt(qte.value) || 1, parseInt(qte.max)));
            sous.textContent = (n * prix).toFixed(2);
        });
    }
});