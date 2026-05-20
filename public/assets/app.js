document.querySelectorAll('.btn-delete').forEach(btn => {
    btn.addEventListener('click', async () => {
        if (!confirm('Delete this expense?')) return;
        const id = btn.dataset.id;
        try {
            const res = await fetch('delete.php?id=' + encodeURIComponent(id), {
                method: 'POST',
                credentials: 'same-origin',
            });
            const text = await res.text();
            if (!text) {
                throw new Error('Empty response from server');
            }
            const data = JSON.parse(text);
            if (data.success) {
                btn.closest('tr').remove();
                if (window.applyFilters) applyFilters();
            } else {
                alert(data.error || 'Could not delete.');
            }
        } catch (err) {
            console.error(err);
            alert('Could not delete. Check the browser console and that MySQL is running.');
        }
    });
});



const catFilter = document.querySelector('#filter-category');
const fromDate = document.querySelector('#filter-from');
const toDate = document.querySelector('#filter-to');
const liveTotal = document.querySelector('#live-total');

function rowSpentOn(row) {
    return (row.getAttribute('data-spent-on') || '').slice(0, 10);
}

function applyFilters() {
    if (!liveTotal) return;
    let total = 0;
    const catVal = (catFilter?.value || '').trim();
    const fromVal = (fromDate?.value || '').trim();
    const toVal = (toDate?.value || '').trim();

    document.querySelectorAll('.expense-row').forEach(row => {
        const cat = (row.getAttribute('data-category') || '').trim();
        const date = rowSpentOn(row);
        const amt = parseFloat(row.getAttribute('data-amount') || '0') || 0;

        const matchCat = catVal === '' || cat === catVal;
        const matchFrom = fromVal === '' || (date !== '' && date >= fromVal);
        const matchTo = toVal === '' || (date !== '' && date <= toVal);
        const visible = matchCat && matchFrom && matchTo;

        row.hidden = !visible;
        if (visible) total += amt;
    });
    liveTotal.textContent = 'KES ' + total.toLocaleString('en-KE', {
        minimumFractionDigits: 2,
        maximumFractionDigits: 2,
    });
}

window.applyFilters = applyFilters;  // so delete handler can call it
[catFilter, fromDate, toDate].forEach(el => {
    if (!el) return;
    el.addEventListener('change', applyFilters);
    el.addEventListener('input', applyFilters);
});
applyFilters();

console.log('before form selection')
const form = document.querySelector('#expense-form');
if (form) {
    console.log('form selected')
    form.addEventListener('submit', (e) => {
        const title = form.title.value.trim();
        const amount = parseFloat(form.amount.value);
        const date = form.spent_on.value;
        const today = new Date().toISOString().split('T')[0];
        if (!title) { e.preventDefault(); alert('Title required.'); return; }
        if (isNaN(amount) || amount <= 0) {
            e.preventDefault(); alert('Amount must be positive.'); return;
        }
        if (date > today) {
            e.preventDefault(); alert('Date cannot be in the future.'); return;
        }
    });
}