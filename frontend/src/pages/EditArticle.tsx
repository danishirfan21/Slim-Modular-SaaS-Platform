import { useState, useEffect } from 'react';
import { useNavigate, Link, useParams } from 'react-router-dom';
import Layout from '../components/Layout';
import apiClient from '../api/client';

function EditArticle() {
  const navigate = useNavigate();
  const { id } = useParams<{ id: string }>();
  const [formData, setFormData] = useState({
    title: '',
    slug: '',
    content: '',
    excerpt: '',
    featured_image: '',
    status: 'draft',
  });
  const [error, setError] = useState('');
  const [loading, setLoading] = useState(false);
  const [loadingArticle, setLoadingArticle] = useState(true);

  useEffect(() => {
    loadArticle();
  }, [id]);

  const loadArticle = async () => {
    if (!id) return;

    try {
      const response = await apiClient.getArticle(parseInt(id));
      if (response.data.success) {
        const article = response.data.data;
        setFormData({
          title: article.title,
          slug: article.slug,
          content: article.content,
          excerpt: article.excerpt || '',
          featured_image: article.featured_image || '',
          status: article.status,
        });
      } else {
        setError('Failed to load article');
      }
    } catch (err) {
      setError('Network error occurred');
    } finally {
      setLoadingArticle(false);
    }
  };

  const handleChange = (
    e: React.ChangeEvent<HTMLInputElement | HTMLTextAreaElement | HTMLSelectElement>
  ) => {
    const { name, value } = e.target;
    setFormData({
      ...formData,
      [name]: value,
    });
  };

  const handleSubmit = async (e: React.FormEvent) => {
    e.preventDefault();
    if (!id) return;

    setError('');
    setLoading(true);

    try {
      const response = await apiClient.updateArticle(parseInt(id), formData);
      if (response.data.success) {
        navigate('/articles');
      } else {
        setError(response.data.message || 'Failed to update article');
      }
    } catch (err: any) {
      setError(err.response?.data?.message || 'Network error occurred');
    } finally {
      setLoading(false);
    }
  };

  if (loadingArticle) {
    return (
      <Layout>
        <div className="card">
          <div className="loading">Loading article...</div>
        </div>
      </Layout>
    );
  }

  return (
    <Layout>
      <div className="card">
        <h2>Edit Article</h2>
      </div>

      {error && (
        <div className="card">
          <div className="alert alert-error">{error}</div>
        </div>
      )}

      <div className="card">
        <form onSubmit={handleSubmit}>
          <div className="form-group">
            <label>Title *</label>
            <input
              type="text"
              name="title"
              value={formData.title}
              onChange={handleChange}
              required
            />
          </div>

          <div className="form-group">
            <label>Slug</label>
            <input
              type="text"
              name="slug"
              value={formData.slug}
              onChange={handleChange}
            />
          </div>

          <div className="form-group">
            <label>Content *</label>
            <textarea
              name="content"
              value={formData.content}
              onChange={handleChange}
              required
            />
          </div>

          <div className="form-group">
            <label>Excerpt</label>
            <input
              type="text"
              name="excerpt"
              value={formData.excerpt}
              onChange={handleChange}
              placeholder="Optional short description"
            />
          </div>

          <div className="form-group">
            <label>Featured Image URL</label>
            <input
              type="url"
              name="featured_image"
              value={formData.featured_image}
              onChange={handleChange}
              placeholder="https://example.com/image.jpg"
            />
          </div>

          <div className="form-group">
            <label>Status *</label>
            <select name="status" value={formData.status} onChange={handleChange}>
              <option value="draft">Draft</option>
              <option value="published">Published</option>
              <option value="archived">Archived</option>
            </select>
          </div>

          <div className="form-actions">
            <button type="submit" className="btn" disabled={loading}>
              {loading ? 'Updating...' : 'Update Article'}
            </button>
            <Link to="/articles" className="btn" style={{ background: '#95a5a6' }}>
              Cancel
            </Link>
          </div>
        </form>
      </div>
    </Layout>
  );
}

export default EditArticle;
