import { searchCities } from '../api.js';
import { getSavedCities, saveCity, removeCity } from '../storage.js';

export function renderHome(container) {
    container.innerHTML = `
    <div class="max-w-2xl mx-auto p-6">
      <h1 class="text-3xl font-bold text-slate-800 mb-2">🌤 Sổ tay thời tiết</h1>
      <p class="text-slate-500 mb-6">Tìm kiếm và lưu các thành phố bạn quan tâm</p>

      <form id="search-form" class="flex gap-2 mb-6">
        <input
          id="search-input"
          type="text"
          placeholder="Nhập tên thành phố (VD: Hanoi, Ho Chi Minh, Tokyo...)"
          class="flex-1 px-4 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
          required
        />
        <button
          type="submit"
          class="px-5 py-2 bg-blue-600 text-white font-medium rounded-lg hover:bg-blue-700 cursor-pointer"
        >
          Tìm kiếm
        </button>
      </form>

      <div id="search-status" class="mb-6"></div>
      <div id="search-results" class="space-y-2 mb-8"></div>

      <h2 class="text-xl font-semibold text-slate-800 mb-3">Thành phố đã lưu</h2>
      <div id="saved-list" class="space-y-3"></div>
    </div>
  `;

    const form = container.querySelector('#search-form');
    const input = container.querySelector('#search-input');
    const statusEl = container.querySelector('#search-status');
    const resultsEl = container.querySelector('#search-results');
    const savedListEl = container.querySelector('#saved-list');

    function renderSaved() {
        const cities = getSavedCities();
        if (cities.length === 0) {
            savedListEl.innerHTML = `
        <div class="p-6 text-center bg-slate-50 border border-dashed border-slate-300 rounded-lg text-slate-500">
          Chưa có thành phố nào được lưu. Hãy tìm kiếm ở trên!
        </div>
      `;
            return;
        }

        savedListEl.innerHTML = cities
            .map(
                (c) => `
        <div class="flex items-center justify-between p-4 bg-white border border-slate-200 rounded-xl shadow-sm hover:shadow transition">
          <a href="#/city/${c.id}" class="flex-1">
            <div class="font-semibold text-slate-800 text-lg">${c.name}</div>
            <div class="text-sm text-slate-500">${c.country || ''} ${c.admin1 ? `• ${c.admin1}` : ''}</div>
          </a>
          <div class="flex gap-2">
            <a href="#/city/${c.id}" class="px-3 py-1.5 text-sm bg-blue-50 text-blue-600 rounded-lg hover:bg-blue-100">
              Xem dự báo
            </a>
            <button data-remove="${c.id}" class="px-3 py-1.5 text-sm bg-red-50 text-red-600 rounded-lg hover:bg-red-100 cursor-pointer">
              Xóa
            </button>
          </div>
        </div>
      `
            )
            .join('');

        savedListEl.querySelectorAll('[data-remove]').forEach((btn) => {
            btn.addEventListener('click', () => {
                removeCity(btn.dataset.remove);
                renderSaved();
            });
        });
    }

    form.addEventListener('submit', async (e) => {
        e.preventDefault();
        const query = input.value.trim();
        if (!query) return;

        statusEl.innerHTML = `<p class="text-blue-600 text-sm">Đang tìm kiếm...</p>`;
        resultsEl.innerHTML = '';

        try {
            const results = await searchCities(query);
            if (results.length === 0) {
                statusEl.innerHTML = `<p class="text-amber-600 text-sm">Không tìm thấy thành phố nào phù hợp với "${query}".</p>`;
                return;
            }

            statusEl.innerHTML = `<p class="text-sm text-slate-500">Kết quả tìm kiếm:</p>`;
            resultsEl.innerHTML = results
                .map(
                    (city, idx) => `
          <div class="flex items-center justify-between p-3 bg-slate-50 border border-slate-200 rounded-lg">
            <div>
              <div class="font-medium text-slate-800">${city.name}</div>
              <div class="text-xs text-slate-500">${city.country || ''} ${city.admin1 ? `• ${city.admin1}` : ''}</div>
            </div>
            <button data-save-idx="${idx}" class="px-3 py-1 text-sm bg-emerald-600 text-white rounded-lg hover:bg-emerald-700 cursor-pointer">
              + Lưu
            </button>
          </div>
        `
                )
                .join('');

            resultsEl.querySelectorAll('[data-save-idx]').forEach((btn) => {
                btn.addEventListener('click', () => {
                    const city = results[Number(btn.dataset.saveIdx)];
                    saveCity({
                        id: city.id,
                        name: city.name,
                        country: city.country,
                        admin1: city.admin1,
                        latitude: city.latitude,
                        longitude: city.longitude,
                    });
                    btn.textContent = 'Đã lưu ✓';
                    btn.disabled = true;
                    btn.className = 'px-3 py-1 text-sm bg-slate-300 text-slate-600 rounded-lg cursor-not-allowed';
                    renderSaved();
                });
            });
        } catch (err) {
            statusEl.innerHTML = `<p class="text-red-600 text-sm">Lỗi: ${err.message}</p>`;
        }
    });

    renderSaved();
}