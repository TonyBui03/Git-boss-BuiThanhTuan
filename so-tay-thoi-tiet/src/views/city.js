import { fetchWeather } from '../api.js';
import { getCityById } from '../storage.js';

export async function renderCity(container, cityId) {
    const city = getCityById(cityId);

    if (!city) {
        container.innerHTML = `
      <div class="max-w-2xl mx-auto p-6 text-center">
        <p class="text-red-600 mb-4">Không tìm thấy thông tin thành phố trong danh sách đã lưu.</p>
        <a href="#/" class="text-blue-600 underline">← Quay lại trang chủ</a>
      </div>
    `;
        return;
    }

    // Trạng thái Loading
    container.innerHTML = `
    <div class="max-w-2xl mx-auto p-6">
      <a href="#/" class="inline-block text-blue-600 hover:underline mb-4">← Quay lại danh sách</a>
      <div class="p-8 bg-white rounded-xl border border-slate-200 text-center text-slate-500">
        Đang tải dữ liệu thời tiết cho <strong>${city.name}</strong>...
      </div>
    </div>
  `;

    try {
        const data = await fetchWeather(city.latitude, city.longitude);
        const current = data.current_weather;
        const daily = data.daily;

        const forecastRows = daily.time
            .map(
                (date, i) => `
        <div class="flex items-center justify-between py-3 border-b border-slate-100 last:border-0">
          <span class="font-medium text-slate-700">${date}</span>
          <span class="text-sm text-sky-600">Mưa: ${daily.precipitation_probability_max[i]}%</span>
          <span class="text-sm text-slate-600">
            <strong class="text-blue-600">${daily.temperature_2m_min[i]}°C</strong> /
            <strong class="text-orange-500">${daily.temperature_2m_max[i]}°C</strong>
          </span>
        </div>
      `
            )
            .join('');

        container.innerHTML = `
      <div class="max-w-2xl mx-auto p-6">
        <a href="#/" class="inline-block text-blue-600 hover:underline mb-4">← Quay lại danh sách</a>

        <div class="bg-gradient-to-br from-blue-500 to-sky-600 text-white p-6 rounded-2xl shadow-md mb-6">
          <h1 class="text-3xl font-bold">${city.name}</h1>
          <p class="text-blue-100 mb-4">${city.country || ''}</p>
          <div class="text-5xl font-bold">${current.temperature}°C</div>
          <p class="text-sm text-blue-100 mt-2">Tốc độ gió: ${current.windspeed} km/h</p>
        </div>

        <div class="bg-white border border-slate-200 rounded-xl p-5 shadow-sm">
          <h2 class="text-lg font-semibold text-slate-800 mb-3">Dự báo 14 ngày tới</h2>
          ${forecastRows}
        </div>
      </div>
    `;
    } catch (err) {
        // Trạng thái Lỗi
        container.innerHTML = `
      <div class="max-w-2xl mx-auto p-6">
        <a href="#/" class="inline-block text-blue-600 hover:underline mb-4">← Quay lại danh sách</a>
        <div class="p-6 bg-red-50 border border-red-200 rounded-xl text-red-700">
          Đã xảy ra lỗi khi tải dữ liệu: ${err.message}
        </div>
      </div>
    `;
    }
}