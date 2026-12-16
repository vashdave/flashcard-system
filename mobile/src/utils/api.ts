import { getToken } from './storage';

export const API_URL = 'http://YOUR_IPV4_HERE:8000/api';

export async function apiFetch(endpoint: string, options: RequestInit = {}) {
  const token = await getToken();

  const response = await fetch(`${API_URL}${endpoint}`, {
    ...options,
    headers: {
      'Content-Type': 'application/json',
      Accept: 'application/json',
      ...(token ? { Authorization: `Bearer ${token}` } : {}),
      ...options.headers,
    },
  });

  const data = await response.json().catch(() => ({}));

  if (!response.ok) {
    const firstError = data.errors
      ? Object.values(data.errors).flat()[0]
      : null;
    throw new Error((firstError as string) || data.message || 'Request failed');
  }

  return data;
}