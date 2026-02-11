import api from './api';

export interface User {
  id: number;
  name: string;
  email: string;
  role: 'admin' | 'user';
  created_at: string;
  updated_at: string;
}

export interface UserFormData {
  name: string;
  email: string;
  password?: string;
  password_confirmation?: string;
  role: 'admin' | 'user';
}

export interface UsersResponse {
  success: boolean;
  data: User[];
  pagination: {
    current_page: number;
    last_page: number;
    per_page: number;
    total: number;
  };
}

export const userService = {
  async getAll(params?: {
    page?: number;
    per_page?: number;
    search?: string;
    role?: string;
    sort_by?: string;
    sort_order?: string;
  }): Promise<UsersResponse> {
    const response = await api.get('/users', { params });
    return response.data;
  },

  async getById(id: number): Promise<{ success: boolean; data: User }> {
    const response = await api.get(`/users/${id}`);
    return response.data;
  },

  async create(data: UserFormData): Promise<{ success: boolean; data: User }> {
    const response = await api.post('/users', data);
    return response.data;
  },

  async update(id: number, data: UserFormData): Promise<{ success: boolean; data: User }> {
    const response = await api.put(`/users/${id}`, data);
    return response.data;
  },

  async delete(id: number): Promise<{ success: boolean; message: string }> {
    const response = await api.delete(`/users/${id}`);
    return response.data;
  },
};
