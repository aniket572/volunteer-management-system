import api from './api';

export interface Volunteer {
  id: number;
  name: string;
  email: string;
  country_code: string;
  mobile: string;
  profile_image: string | null;
  status: 'active' | 'inactive';
  created_at: string;
  updated_at: string;
}

export interface VolunteerFormData {
  name: string;
  email: string;
  country_code: string;
  mobile: string;
  profile_image?: File | null;
  status: 'active' | 'inactive';
}

export interface VolunteersResponse {
  success: boolean;
  data: Volunteer[];
  pagination: {
    current_page: number;
    last_page: number;
    per_page: number;
    total: number;
  };
}

export interface StatisticsResponse {
  success: boolean;
  data: {
    total: number;
    active: number;
    inactive: number;
  };
}

export const volunteerService = {
  async getAll(params?: {
    page?: number;
    per_page?: number;
    search?: string;
    status?: string;
    sort_by?: string;
    sort_order?: string;
  }): Promise<VolunteersResponse> {
    const response = await api.get('/volunteers', { params });
    return response.data;
  },

  async getById(id: number): Promise<{ success: boolean; data: Volunteer }> {
    const response = await api.get(`/volunteers/${id}`);
    return response.data;
  },

  async create(data: VolunteerFormData): Promise<{ success: boolean; data: Volunteer }> {
    const formData = new FormData();
    formData.append('name', data.name);
    formData.append('email', data.email);
    formData.append('country_code', data.country_code);
    formData.append('mobile', data.mobile);
    formData.append('status', data.status);
    
    if (data.profile_image) {
      formData.append('profile_image', data.profile_image);
    }

    const response = await api.post('/volunteers', formData, {
      headers: {
        'Content-Type': 'multipart/form-data',
      },
    });
    return response.data;
  },

  async update(id: number, data: VolunteerFormData): Promise<{ success: boolean; data: Volunteer }> {
    const formData = new FormData();
    formData.append('name', data.name);
    formData.append('email', data.email);
    formData.append('country_code', data.country_code);
    formData.append('mobile', data.mobile);
    formData.append('status', data.status);
    formData.append('_method', 'PUT');
    
    if (data.profile_image) {
      formData.append('profile_image', data.profile_image);
    }

    const response = await api.post(`/volunteers/${id}`, formData, {
      headers: {
        'Content-Type': 'multipart/form-data',
      },
    });
    return response.data;
  },

  async delete(id: number): Promise<{ success: boolean; message: string }> {
    const response = await api.delete(`/volunteers/${id}`);
    return response.data;
  },

  async toggleStatus(id: number): Promise<{ success: boolean; data: Volunteer }> {
    const response = await api.post(`/volunteers/${id}/toggle-status`);
    return response.data;
  },

  async getStatistics(): Promise<StatisticsResponse> {
    const response = await api.get('/volunteers/statistics');
    return response.data;
  },

  async importExcel(file: File): Promise<{ success: boolean; message: string; data: { imported: number; errors: string[] } }> {
    const formData = new FormData();
    formData.append('file', file);

    const response = await api.post('/volunteers/import', formData, {
      headers: {
        'Content-Type': 'multipart/form-data',
      },
    });
    return response.data;
  },

  async downloadTemplate(): Promise<void> {
    const response = await api.get('/volunteers/import/template', {
      responseType: 'blob',
    });
    
    const blob = new Blob([response.data], {
      type: 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
    });
    
    const url = window.URL.createObjectURL(blob);
    const link = document.createElement('a');
    link.href = url;
    link.setAttribute('download', `volunteer_import_template_${new Date().toISOString().split('T')[0]}.xlsx`);
    document.body.appendChild(link);
    link.click();
    link.remove();
    window.URL.revokeObjectURL(url);
  },
};
