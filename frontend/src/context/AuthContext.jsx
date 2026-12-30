import { createContext, useContext, useEffect, useState } from 'react';
import api from '../api/axios';

const AuthContext = createContext(null);

export function AuthProvider({ children }) {
  const [user, setUser] = useState(() => {
    const saved = localStorage.getItem('bde_user');
    return saved ? JSON.parse(saved) : null;
  });
  const [loading, setLoading] = useState(false);

  const login = async (email, password) => {
    setLoading(true);
    try {
      const { data } = await api.post('/login', { email, password });
      const token = data.token ?? data.access_token ?? data.data?.token;
      const authUser = data.user ?? data.data?.user;

      if (token) localStorage.setItem('bde_token', token);
      if (authUser) {
        localStorage.setItem('bde_user', JSON.stringify(authUser));
        setUser(authUser);
      }
      return authUser;
    } finally {
      setLoading(false);
    }
  };

  const register = async (payload) => {
    setLoading(true);
    try {
      const { data } = await api.post('/register', payload);
      const token = data.token ?? data.access_token ?? data.data?.token;
      const authUser = data.user ?? data.data?.user;

      if (token) localStorage.setItem('bde_token', token);
      if (authUser) {
        localStorage.setItem('bde_user', JSON.stringify(authUser));
        setUser(authUser);
      }
      return authUser;
    } finally {
      setLoading(false);
    }
  };

 const logout = async () => {
  try {
    await api.post('/logout');
  } catch (_) {
    // Ignorer 401/erreur ila kan token déjà invalide
  } finally {
    localStorage.removeItem('bde_token');
    localStorage.removeItem('bde_user');
    setUser(null);
  }
};

  useEffect(() => {
    const token = localStorage.getItem('bde_token');
    if (!token) return;

    api.get('/me')
      .then(({ data }) => {
        const authUser = data.user ?? data.data ?? data;
        setUser(authUser);
        localStorage.setItem('bde_user', JSON.stringify(authUser));
      })
      .catch(() => {
        localStorage.removeItem('bde_token');
        localStorage.removeItem('bde_user');
        setUser(null);
      });
  }, []);

  return (
    <AuthContext.Provider
      value={{ user, loading, login, register, logout, isAuthenticated: !!user }}
    >
      {children}
    </AuthContext.Provider>
  );
}

export const useAuth = () => useContext(AuthContext);