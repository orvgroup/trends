
async function loadTrends() {
    const container = document.getElementById('trends');

    container.innerHTML = 'Loading global trends...';

    try {
        const response = await fetch('api/trends.php');
        const data = await response.json();

        container.innerHTML = data.trends.map((trend, index) => `
            <div class="trend-item">
                <span>${index + 1}</span>
                <div>
                    <strong>${escapeHTML(trend.title)}</strong>
                    <small>${escapeHTML(trend.country)}</small>
                </div>
                <span>${escapeHTML(trend.traffic || 'N/A')}</span>
            </div>
        `).join('');

    } catch (error) {
        container.textContent = 'Unable to load trends.';
    }
}

function escapeHTML(value) {
    return String(value).replace(/[&<>"']/g, char => ({
        '&': '&amp;',
        '<': '&lt;',
        '>': '&gt;',
        '"': '&quot;',
        "'": '&#039;'
    })[char]);
}

loadTrends();
