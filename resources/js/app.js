import './bootstrap';

import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.start();

// ── Toast Notification ───────────────────────────────────────
window.showToast = function(msg, type = 'default') {
    const toast = document.getElementById('toast');
    if (!toast) return;
    toast.querySelector('#toast-msg').textContent = msg;
    toast.classList.add('show');
    setTimeout(() => toast.classList.remove('show'), 3000);
};

// ── Like toggle ──────────────────────────────────────────────
document.addEventListener('DOMContentLoaded', () => {
    const likeBtn = document.getElementById('like-btn');
    if (likeBtn) {
        likeBtn.addEventListener('click', () => {
            const isLiked = likeBtn.dataset.liked === 'true';
            const countEl = likeBtn.querySelector('#like-count');
            const current = parseInt(countEl.textContent.replace(/,/g, ''));
            likeBtn.dataset.liked = (!isLiked).toString();
            countEl.textContent = (isLiked ? current - 1 : current + 1).toLocaleString();
            likeBtn.classList.toggle('bg-amber-pale', !isLiked);
            likeBtn.classList.toggle('border-amber', !isLiked);
            likeBtn.classList.toggle('text-amber', !isLiked);
        });
    }

    // Status selector (post form)
    document.querySelectorAll('[data-status-opt]').forEach(opt => {
        opt.addEventListener('click', () => {
            opt.closest('[data-status-group]').querySelectorAll('[data-status-opt]')
               .forEach(o => o.classList.remove('selected'));
            opt.classList.add('selected');
        });
    });

    // Tag chip removal
    document.addEventListener('click', e => {
        if (e.target.matches('[data-remove-tag]')) {
            e.target.closest('[data-tag-chip]').remove();
        }
    });

    // Tag input — add on Enter/comma
    document.querySelectorAll('[data-tag-input]').forEach(input => {
        input.addEventListener('keydown', e => {
            if (e.key === 'Enter' || e.key === ',') {
                e.preventDefault();
                const val = input.value.trim().replace(',', '');
                if (!val) return;
                const chip = document.createElement('div');
                chip.dataset.tagChip = '';
                chip.className = 'flex items-center gap-1 bg-cream-mid rounded-full px-3 py-1 text-xs font-medium';
                chip.innerHTML = `${val} <button data-remove-tag type="button" class="text-gray-400 hover:text-red-500 leading-none">×</button>`;
                input.parentNode.insertBefore(chip, input);
                input.value = '';
            }
        });
    });

    // Filter pills
    document.querySelectorAll('[data-filter-pill]').forEach(pill => {
        pill.addEventListener('click', () => {
            pill.closest('[data-filter-group]').querySelectorAll('[data-filter-pill]')
                .forEach(p => p.classList.remove('active'));
            pill.classList.add('active');
        });
    });

    // Build chart bars
    buildDashboardChart();

    // Notification tabs
    document.querySelectorAll('[data-notif-tab]').forEach(tab => {
        tab.addEventListener('click', () => {
            document.querySelectorAll('[data-notif-tab]').forEach(t => t.classList.remove('active'));
            tab.classList.add('active');
        });
    });
});

function buildDashboardChart() {
    const container = document.getElementById('chart-bars');
    const labels   = document.getElementById('chart-labels');
    if (!container) return;

    const vals  = [42,58,35,70,88,95,76,62,78,85,92,68,45,38,72,88,95,78,65,82,90];
    const days  = ['M','T','W','T','F','S','S','M','T','W','T','F','S','S','M','T','W','T','F','S','S'];
    const max   = Math.max(...vals);

    container.innerHTML = vals.map((v, i) =>
        `<div class="chart-bar${i === 16 ? ' highlight' : ''}" style="height:${Math.round(v/max*100)}%" title="${v}k views"></div>`
    ).join('');

    if (labels) {
        labels.innerHTML = days.map(d =>
            `<div class="flex-1 text-center text-[10px] text-gray-400">${d}</div>`
        ).join('');
    }
}

