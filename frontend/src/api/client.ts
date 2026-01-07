import axios, { AxiosInstance } from 'axios';

const API_URL = import.meta.env.VITE_API_URL || 'http://localhost:8000';

class ApiClient {
  private client: AxiosInstance;

  constructor() {
    this.client = axios.create({
      baseURL: `${API_URL}/api`,
      headers: {
        'Content-Type': 'application/json',
      },
    });

    // Add auth token to requests
    this.client.interceptors.request.use((config) => {
      const token = localStorage.getItem('token');
      if (token) {
        config.headers.Authorization = `Bearer ${token}`;
      }
      return config;
    });

    // Handle 401 responses
    this.client.interceptors.response.use(
      (response) => response,
      (error) => {
        if (error.response?.status === 401) {
          localStorage.removeItem('token');
          localStorage.removeItem('user');
          window.location.href = '/login';
        }
        return Promise.reject(error);
      }
    );
  }

  // Auth
  async register(data: {
    name: string;
    email: string;
    password: string;
    company_name: string;
  }) {
    return this.client.post('/auth/register', data);
  }

  async login(data: { email: string; password: string }) {
    return this.client.post('/auth/login', data);
  }

  async logout() {
    return this.client.post('/auth/logout');
  }

  async getMe() {
    return this.client.get('/auth/me');
  }

  // Articles
  async getArticles() {
    return this.client.get('/articles');
  }

  async getArticle(id: number) {
    return this.client.get(`/articles/${id}`);
  }

  async createArticle(data: {
    title: string;
    content: string;
    excerpt?: string;
    featured_image?: string;
    status?: string;
  }) {
    return this.client.post('/articles', data);
  }

  async updateArticle(
    id: number,
    data: {
      title?: string;
      content?: string;
      excerpt?: string;
      featured_image?: string;
      status?: string;
    }
  ) {
    return this.client.put(`/articles/${id}`, data);
  }

  async deleteArticle(id: number) {
    return this.client.delete(`/articles/${id}`);
  }

  // Companies
  async getCompanies() {
    return this.client.get('/companies');
  }

  async getCompany(id: number) {
    return this.client.get(`/companies/${id}`);
  }

  // Modules
  async getModules() {
    return this.client.get('/modules');
  }

  async installModule(moduleName: string) {
    return this.client.post(`/modules/install/${moduleName}`);
  }

  async uninstallModule(moduleName: string) {
    return this.client.post(`/modules/uninstall/${moduleName}`);
  }
}

export default new ApiClient();
