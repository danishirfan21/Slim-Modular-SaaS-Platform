# Frontend - React SPA

Modern React single-page application built with TypeScript and Vite.

## Quick Start

1. Install dependencies:
   ```bash
   npm install
   ```

2. Copy environment file:
   ```bash
   cp .env.example .env
   ```

3. Configure API URL in `.env`:
   ```
   VITE_API_URL=http://localhost:8000
   ```

4. Start development server:
   ```bash
   npm run dev
   ```

5. Open browser: http://localhost:5173

## Available Scripts

```bash
npm run dev          # Start development server
npm run build        # Build for production
npm run preview      # Preview production build
npm run lint         # Run ESLint
```

## Project Structure

```
src/
├── api/
│   └── client.ts           # Axios API client
├── components/
│   └── Layout.tsx          # Shared layout component
├── pages/
│   ├── Login.tsx           # Login page
│   ├── Register.tsx        # Registration page
│   ├── Dashboard.tsx       # Dashboard
│   ├── Articles.tsx        # Article list
│   ├── CreateArticle.tsx   # Create article
│   └── EditArticle.tsx     # Edit article
├── types/
│   └── index.ts            # TypeScript type definitions
├── App.tsx                 # Main app component
├── App.css                 # Global styles
└── main.tsx                # Application entry point
```

## Features

- JWT authentication with automatic token handling
- Protected routes with redirect to login
- RESTful API integration
- Responsive design
- TypeScript for type safety
- Modern React hooks (useState, useEffect, useNavigate)

## API Integration

The application uses Axios for API calls. All requests automatically:
- Include JWT token from localStorage
- Redirect to login on 401 responses
- Handle CORS properly

Example API call:
```typescript
import apiClient from '../api/client';

const response = await apiClient.getArticles();
```

## Authentication Flow

1. User logs in via `/login`
2. JWT token stored in localStorage
3. Token included in all API requests via interceptor
4. Protected routes check for token
5. 401 responses automatically clear token and redirect

## Building for Production

```bash
npm run build
```

This creates an optimized build in the `dist/` directory ready for deployment.

## Deployment

### Static Hosting (Netlify, Vercel, etc.)

1. Build the project: `npm run build`
2. Upload `dist/` folder
3. Configure redirects for SPA routing
4. Set environment variable: `VITE_API_URL=https://your-api.com`

### Netlify Example (_redirects)
```
/*  /index.html  200
```

### Vercel Example (vercel.json)
```json
{
  "rewrites": [{ "source": "/(.*)", "destination": "/" }]
}
```

## Environment Variables

- `VITE_API_URL` - Backend API base URL

Note: All environment variables must be prefixed with `VITE_` to be accessible in the application.

## TypeScript Types

Type definitions are located in `src/types/index.ts`:

```typescript
interface User {
  id: number;
  email: string;
  name: string;
  role: string;
  company_id: number;
}

interface Article {
  id: number;
  title: string;
  content: string;
  status: 'draft' | 'published' | 'archived';
  // ...
}
```

## Styling

The application uses vanilla CSS for styling (no framework dependencies). Styles are organized in:

- `App.css` - Global styles and components
- Inline styles for component-specific overrides

## Browser Support

- Modern browsers (Chrome, Firefox, Safari, Edge)
- ES2020+ features
- No IE11 support

## Development Tips

### Hot Module Replacement (HMR)
Vite provides instant HMR - changes reflect immediately without full page reload.

### TypeScript Strict Mode
The project uses strict TypeScript for maximum type safety.

### API Proxy
Vite dev server can proxy API requests. Configure in `vite.config.ts`:

```typescript
server: {
  proxy: {
    '/api': 'http://localhost:8000'
  }
}
```

## Troubleshooting

### CORS Errors
- Ensure backend CORS settings include frontend URL
- Check backend `.env`: `CORS_ALLOWED_ORIGINS=http://localhost:5173`

### Token Issues
- Clear localStorage and login again
- Check token expiry time in backend JWT settings

### Build Errors
- Delete `node_modules` and reinstall: `npm install`
- Clear Vite cache: `rm -rf node_modules/.vite`
