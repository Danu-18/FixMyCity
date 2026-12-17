export const PAKISTAN_CITIES = [
  'Karachi',
  'Lahore',
  'Islamabad',
  'Rawalpindi',
  'Faisalabad',
  'Multan',
  'Peshawar',
  'Quetta',
  'Other',
] as const;

export type PakistanCity = (typeof PAKISTAN_CITIES)[number];

export const PAKISTAN_CITY_COORDINATES: Record<string, [number, number]> = {
  Karachi: [24.8607, 67.0011],
  Lahore: [31.5204, 74.3587],
  Islamabad: [33.6844, 73.0479],
  Rawalpindi: [33.5651, 73.0169],
  Faisalabad: [31.4504, 73.135],
  Multan: [30.1575, 71.5249],
  Peshawar: [34.0151, 71.5249],
  Quetta: [30.1798, 66.975],
};

export function getCityCoordinates(city?: string | null): [number, number] | null {
  if (!city) return null;
  const trimmed = city.trim();
  if (!trimmed) return null;
  if (PAKISTAN_CITY_COORDINATES[trimmed]) {
    return PAKISTAN_CITY_COORDINATES[trimmed];
  }
  const lower = trimmed.toLowerCase();
  for (const [name, coords] of Object.entries(PAKISTAN_CITY_COORDINATES)) {
    if (lower === name.toLowerCase() || lower.includes(name.toLowerCase())) {
      return coords;
    }
  }
  return null;
}
