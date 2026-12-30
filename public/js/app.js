const baseSelect = document.getElementById('base');
const loadBtn = document.getElementById('load');
const statusEl = document.getElementById('status');
const ratesEl = document.getElementById('rates');

async function loadRates() {
    const base = baseSelect.value;
    statusEl.textContent = 'Loading...';
    ratesEl.innerHTML = '';

    try {
        const res = await fetch(`api/rates.php?base=${encodeURIComponent(base)}`);
        const data = await res.json();

        if (!res.ok) {
            throw new Error(data.error || 'Failed to load rates');
        }

        statusEl.textContent = `1 ${data.base} (as of ${data.date}):`;
        for (const [code, rate] of Object.entries(data.rates)) {
            const li = document.createElement('li');
            li.textContent = `${code}: ${rate}`;
            ratesEl.appendChild(li);
        }
    } catch (err) {
        statusEl.textContent = `Error: ${err.message}`;
    }
}

loadBtn.addEventListener('click', loadRates);
loadRates();