import api from './api';
import Cookies from 'js-cookie';

export interface LoginCredentials {
  email: string;
  password: string;
}

export interface RegisterData {
  name: string;
  email: string;
  password: string;
  password_confirmation: string;
}

export interface User {
  id: number;
  name: string;
  email: string;
  role?: 'admin' | 'user';
}

export const authService = {
  async login(credentials: LoginCredentials) {
    const response = await api.post('/login', credentials);
    if (response.data.success && response.data.data.token) {
      Cookies.set('token', response.data.data.token, { expires: 7 });
    }
    return response.data;
  },

  async register(data: RegisterData) {
    const response = await api.post('/register', data);
    if (response.data.success && response.data.data.token) {
      Cookies.set('token', response.data.data.token, { expires: 7 });
    }
    return response.data;
  },

  async logout() {
    try {
      await api.post('/logout');
    } catch (error) {
      console.error('Logout error:', error);
    } finally {
      Cookies.remove('token');
      if (typeof window !== 'undefined') {
        window.location.href = '/login';
      }
    }
  },

  async getCurrentUser() {
    const response = await api.get('/me');
    return response.data;
  },

  isAuthenticated(): boolean {
    return !!Cookies.get('token');
  },

  async getUserRole(): Promise<'admin' | 'user' | null> {
    try {
      const response = await this.getCurrentUser();
      if (response.success && response.data) {
        return response.data.role || 'user';
      }
      return null;
    } catch (error) {
      return null;
    }
  },

  async isAdmin(): Promise<boolean> {
    const role = await this.getUserRole();
    return role === 'admin';
  },
};
