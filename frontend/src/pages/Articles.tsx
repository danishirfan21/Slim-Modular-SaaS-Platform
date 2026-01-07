import { useEffect, useState } from 'react';
import { Link, useNavigate } from 'react-router-dom';
import Layout from '../components/Layout';
import apiClient from '../api/client';
import { Article } from '../types';

function Articles() {
  const navigate = useNavigate();
  const [articles, setArticles] = useState<Article[]>([]);
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState('');

  useEffect(() => {
    loadArticles();
  }, []);

  const loadArticles = async () => {
    try {
      const response = await apiClient.getArticles();
      if (response.data.success) {
        setArticles(response.data.data);
      }
    } catch (err: any) {
      setError('Failed to load articles. Make sure the Article module is installed.');
    } finally {
      setLoading(false);
    }
  };

  const handleDelete = async (id: number) => {
    if (!confirm('Are you sure you want to delete this article?')) {
      return;
    }

    try {
      const response = await apiClient.deleteArticle(id);
      if (response.data.success) {
        setArticles(articles.filter((a) => a.id !== id));
      }
    } catch (err) {
      alert('Failed to delete article');
    }
  };

  return (
    <Layout>
      <div className="card">
        <div className="header-actions">
          <h2>Articles</h2>
          <Link to="/articles/create" className="btn">
            Create New Article
          </Link>
        </div>
      </div>

      {loading ? (
        <div className="card">
          <div className="loading">Loading articles...</div>
        </div>
      ) : error ? (
        <div className="card">
          <div className="alert alert-error">{error}</div>
        </div>
      ) : articles.length === 0 ? (
        <div className="card">
          <div className="empty-state">
            <h3>No articles found</h3>
            <p>Create your first article to get started</p>
            <Link to="/articles/create" className="btn">
              Create Article
            </Link>
          </div>
        </div>
      ) : (
        <div className="articles-grid">
          {articles.map((article) => (
            <div key={article.id} className="article-card">
              <h3>{article.title}</h3>
              <p className="excerpt">{article.excerpt || 'No excerpt available'}</p>
              <div className="meta">
                <span className={`badge ${article.status}`}>{article.status}</span>
                <span>{new Date(article.created_at).toLocaleDateString()}</span>
              </div>
              <div style={{ marginTop: '1rem', display: 'flex', gap: '0.5rem' }}>
                <button
                  className="btn"
                  onClick={() => navigate(`/articles/edit/${article.id}`)}
                  style={{ padding: '0.5rem 1rem', fontSize: '0.875rem' }}
                >
                  Edit
                </button>
                <button
                  className="btn btn-danger"
                  onClick={() => handleDelete(article.id)}
                  style={{ padding: '0.5rem 1rem', fontSize: '0.875rem' }}
                >
                  Delete
                </button>
              </div>
            </div>
          ))}
        </div>
      )}
    </Layout>
  );
}

export default Articles;
