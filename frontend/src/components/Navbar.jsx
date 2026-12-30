import { useEffect, useRef, useState } from 'react';
import { Link, useNavigate } from 'react-router-dom';
import { useAuth } from '../context/AuthContext';

export default function Navbar() {
  const { user, isAuthenticated, logout } = useAuth();
  const navigate = useNavigate();
  const [menuOpen, setMenuOpen] = useState(false);
  const menuRef = useRef(null);

  const role = String(user?.role ?? '').toLowerCase().trim();
  const isAdmin =
    role === 'admin' || role === 'super_admin' || user?.is_admin === true;

  const initials = (user?.name || user?.email || 'U')
    .trim()
    .slice(0, 2)
    .toUpperCase();

  useEffect(() => {
    const handleClickOutside = (e) => {
      if (menuRef.current && !menuRef.current.contains(e.target)) {
        setMenuOpen(false);
      }
    };

    document.addEventListener('mousedown', handleClickOutside);
    return () => document.removeEventListener('mousedown', handleClickOutside);
  }, []);

  const handleLogout = async () => {
    setMenuOpen(false);
    try {
      await logout();
    } finally {
      navigate('/login', { replace: true });
    }
  };

  return (
    <nav className="bg-white border-b px-6 py-3 flex items-center justify-between gap-4">
      <Link
        to={isAdmin ? '/admin' : '/evenements'}
        className="text-lg font-bold text-slate-900 shrink-0 whitespace-nowrap"
      >
        BDE ENAA
      </Link>

      <div className="flex items-center gap-4 text-sm shrink-0">
        <Link
          to="/evenements"
          className="text-slate-700 hover:text-slate-900 whitespace-nowrap"
        >
          Événements
        </Link>

        {isAuthenticated ? (
          <>
            {isAdmin ? (
              <>
                
                <Link
                  to="/admin/reservations"
                  className="text-slate-700 hover:text-slate-900 whitespace-nowrap"
                >
                  Réservations
                </Link>
              </>
            ) : (
              <Link
                to="/mes-reservations"
                className="text-slate-700 hover:text-slate-900 whitespace-nowrap"
              >
                Mes réservations
              </Link>
            )}

            <div className="flex items-center gap-2 shrink-0" ref={menuRef}>
              <div className="relative">
                <button
                  type="button"
                  onClick={() => setMenuOpen((prev) => !prev)}
                  title={user?.name || user?.email || 'Profil'}
                  className="w-9 h-9 rounded-full bg-slate-900 text-white font-semibold text-xs flex items-center justify-center hover:bg-slate-800 shrink-0 overflow-hidden"
                >
                  {user?.avatar_url ? (
                    <img
                      src={user.avatar_url}
                      alt="Profil"
                      className="w-full h-full object-cover"
                    />
                  ) : (
                    initials
                  )}
                </button>

                {menuOpen && (
                  <div className="absolute right-0 mt-2 w-60 bg-white border rounded-xl shadow-lg py-2 z-50">
                    <div className="px-4 py-2 border-b">
                      <p className="text-sm font-semibold text-slate-900 truncate">
                        {user?.name || (isAdmin ? 'Admin' : 'Étudiant')}
                      </p>
                      <p className="text-xs text-slate-500 truncate">
                        {user?.email}
                      </p>
                    </div>

                    <button
                      type="button"
                      onClick={handleLogout}
                      className="w-full text-left px-4 py-2 text-sm text-rose-600 hover:bg-rose-50"
                    >
                      Déconnexion
                    </button>
                  </div>
                )}
              </div>

              <button
                type="button"
                onClick={handleLogout}
                className="px-3 py-1.5 rounded-lg bg-rose-600 text-white text-xs font-medium hover:bg-rose-700 shrink-0 whitespace-nowrap"
              >
                Déconnexion
              </button>
            </div>
          </>
        ) : (
          <Link
            to="/login"
            className="px-3 py-1.5 rounded-lg bg-slate-900 text-white hover:bg-slate-800 shrink-0 whitespace-nowrap"
          >
            Connexion
          </Link>
        )}
      </div>
    </nav>
  );
}