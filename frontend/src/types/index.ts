export interface User {
  id: number;
  email: string;
  name: string;
  role: string;
  company_id: number;
}

export interface Article {
  id: number;
  company_id: number;
  user_id: number;
  title: string;
  slug: string;
  content: string;
  excerpt?: string;
  featured_image?: string;
  status: 'draft' | 'published' | 'archived';
  published_at?: string;
  created_at: string;
  updated_at: string;
  author?: User;
}

export interface Company {
  id: number;
  name: string;
  slug: string;
  domain?: string;
  is_active: boolean;
  created_at: string;
  updated_at: string;
}

export interface Module {
  name: string;
  slug: string;
  description?: string;
  version: string;
  is_installed: boolean;
  is_active: boolean;
}
