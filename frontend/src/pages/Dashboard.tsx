import { useEffect, useState } from 'react';
import { Link } from 'react-router-dom';
import Layout from '../components/Layout';
import apiClient from '../api/client';
import { Article, User } from '../types';

function Dashboard() {
  const [articles, setArticles] = useState<Article[]>([]);
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState('');
  const userStr = localStorage.getItem('user');
  const user: User | null = userStr ? JSON.parse(userStr) : null;

  useEffect(() => {
    loadArticles();
  }, []);

  const loadArticles = async () => {
    try {
      const response = await apiClient.getArticles();
      if (response.data.success) {
        setArticles(response.data.data.slice(0, 5)); // Get last 5 articles
      }
    } catch (err: any) {
      setError('Failed to load articles. Make sure the Article module is installed.');
    } finally {
      setLoading(false);
    }
  };

  return (
    <Layout>
      <div className="card">
        <h2>Dashboard</h2>
        {user && (
          <div>
            <p>
              <strong>Welcome, {user.name}!</strong>
            </p>
            <p>Email: {user.email}</p>
            <p>Role: {user.role}</p>
          </div>
        )}
      </div>

      <div className="card">
        <div className="header-actions">
          <h3>Recent Articles</h3>
          <Link to="/articles/create" className="btn">
            Create Article
          </Link>
        </div>

        {loading ? (
          <div className="loading">Loading articles...</div>
        ) : error ? (
          <div className="alert alert-error">{error}</div>
        ) : articles.length === 0 ? (
          <div className="empty-state">
            <h3>No articles yet</h3>
            <p>Get started by creating your first article</p>
            <Link to="/articles/create" className="btn">
              Create Article
            </Link>
          </div>
        ) : (
          <>
            <div className="articles-grid">
              {articles.map((article) => (
                <div key={article.id} className="article-card">
                  <h3>{article.title}</h3>
                  <p className="excerpt">{article.excerpt || 'No excerpt available'}</p>
                  <div className="meta">
                    <span className={`badge ${article.status}`}>{article.status}</span>
                    <span>{new Date(article.created_at).toLocaleDateString()}</span>
                  </div>
                </div>
              ))}
            </div>
            <br />
            <Link to="/articles" className="btn">
              View All Articles
            </Link>
          </>
        )}
      </div>
    </Layout>
  );
}

export default Dashboard;
