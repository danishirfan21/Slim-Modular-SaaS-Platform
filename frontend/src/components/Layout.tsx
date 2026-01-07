import { Link, useNavigate } from 'react-router-dom';
import { User } from '../types';

interface LayoutProps {
  children: React.ReactNode;
}

function Layout({ children }: LayoutProps) {
  const navigate = useNavigate();
  const userStr = localStorage.getItem('user');
  const user: User | null = userStr ? JSON.parse(userStr) : null;

  const handleLogout = () => {
    localStorage.removeItem('token');
    localStorage.removeItem('user');
    navigate('/login');
  };

  return (
    <>
      <div className="navbar">
        <h1>Slim Modular SaaS</h1>
        <nav>
          <Link to="/dashboard">Dashboard</Link>
          <Link to="/articles">Articles</Link>
          {user && <span>Welcome, {user.name}</span>}
          <button onClick={handleLogout}>Logout</button>
        </nav>
      </div>
      <div className="container">{children}</div>
    </>
  );
}

export default Layout;
