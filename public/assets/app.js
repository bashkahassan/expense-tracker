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
