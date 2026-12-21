// Tìm kiếm thành phố theo tên
export async function searchCities(query) {
    const url = `https://geocoding-api.open-meteo.com/v1/search?name=${encodeURIComponent(query)}&count=5&language=vi&format=json`;
    const res = await fetch(url);
    if (!res.ok) throw new Error('Không thể kết nối máy chủ tìm kiếm.');
    const data = await res.json();
    return data.results || [];
}

// Lấy dự báo thời tiết hiện tại & 14 ngày tới
export async function fetchWeather(lat, lon) {
    const url = `https://api.open-meteo.com/v1/forecast?latitude=${lat}&longitude=${lon}&current_weather=true&daily=temperature_2m_max,temperature_2m_min,precipitation_probability_max&timezone=auto&forecast_days=14`;
    const res = await fetch(url);
    if (!res.ok) throw new Error('Không thể tải dữ liệu thời tiết.');
    return res.json();
}