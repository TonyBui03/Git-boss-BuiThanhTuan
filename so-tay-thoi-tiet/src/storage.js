const STORAGE_KEY = 'saved_cities';

export function getSavedCities() {
    try {
        const data = localStorage.getItem(STORAGE_KEY);
        return data ? JSON.parse(data) : [];
    } catch {
        return [];
    }
}

export function saveCity(city) {
    const cities = getSavedCities();
    const exists = cities.some((c) => c.id === city.id);
    if (!exists) {
        cities.push(city);
        localStorage.setItem(STORAGE_KEY, JSON.stringify(cities));
    }
}

export function removeCity(cityId) {
    const cities = getSavedCities().filter((c) => c.id !== Number(cityId));
    localStorage.setItem(STORAGE_KEY, JSON.stringify(cities));
}

export function getCityById(cityId) {
    return getSavedCities().find((c) => c.id === Number(cityId));
}