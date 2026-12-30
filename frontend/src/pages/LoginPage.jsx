import { useState } from 'react';
import { useNavigate } from 'react-router-dom';
import { useAuth } from '../context/AuthContext';

export default function LoginPage() {
  const { login, loading } = useAuth();
  const navigate = useNavigate();

  const [email, setEmail] = useState('');
  const [password, setPassword] = useState('');
  const [error, setError] = useState('');

  const handleSubmit = async (e) => {
    e.preventDefault();
    setError('');

    try {
      await login(email, password);
      navigate('/evenements');
    } catch (err) {
      const msg =
        err.response?.data?.message ||
        'Email ou mot de passe incorrect.';
      setError(msg);
    }
  };

  return (
    <div className="min-h-[calc(100vh-64px)] flex items-center justify-center p-4 bg-[radial-gradient(ellipse_at_top_left,_#3b1c6d_0%,_#180d2d_50%,_#0d0818_100%)]">
      <div className="w-full max-w-4xl flex flex-col md:flex-row items-stretch justify-center">
        {/* Left Panel - Dark Purple */}
        <div className="relative z-0 md:w-[42%] bg-gradient-to-b from-[#2b1d52]/95 to-[#1c1336]/95 border border-white/10 rounded-t-3xl md:rounded-l-3xl md:rounded-tr-none p-8 md:p-10 flex flex-col justify-between text-white shadow-2xl md:-mr-6">
          <div className="space-y-4">
            <h1 className="text-4xl md:text-5xl font-black tracking-tight leading-none uppercase">
              BDE
              <span className="block text-[#b99aff] mt-1">EVENT</span>
            </h1>
            <p className="text-white/70 text-base font-medium tracking-wide">
              Billetterie du Campus ENAA
            </p>
          </div>

          <div className="mt-10 md:mt-16 space-y-4 text-sm">
            <div className="flex items-center gap-3">
              <span className="w-6 h-6 rounded-full bg-white text-[#241645] font-bold text-xs flex items-center justify-center shrink-0">
                1
              </span>
              <span className="font-medium text-white">Connexion</span>
            </div>
            <div className="flex items-center gap-3 text-white/45">
              <span className="w-6 h-6 rounded-full border border-white/30 text-xs flex items-center justify-center shrink-0">
                2
              </span>
              <span>Réserver un événement</span>
            </div>
            <div className="flex items-center gap-3 text-white/45">
              <span className="w-6 h-6 rounded-full border border-white/30 text-xs flex items-center justify-center shrink-0">
                3
              </span>
              <span>Obtenir votre ticket</span>
            </div>
          </div>
        </div>

        {/* Right Panel - White Rounded Card */}
        <div className="relative z-10 md:w-[58%] bg-white rounded-3xl shadow-2xl p-8 md:p-12 flex flex-col justify-center">
          <div className="text-center mb-8 space-y-1">
            <h2 className="text-2xl md:text-3xl font-bold text-slate-900">
              Connexion à votre compte
            </h2>
            <p className="text-sm text-slate-500">
              Connectez-vous pour réserver vos tickets d’événements
            </p>
          </div>

          {error && (
            <div className="mb-5 p-3 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-sm">
              {error}
            </div>
          )}

          <form onSubmit={handleSubmit} className="space-y-5">
            <div className="space-y-1.5">
              <label className="text-sm font-medium text-slate-700">Email</label>
              <input
                type="email"
                required
                value={email}
                onChange={(e) => setEmail(e.target.value)}
                placeholder="etudiant@enaa.ma"
                className="w-full px-4 py-3 border border-slate-200 rounded-xl text-slate-900 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-[#7C19EE] focus:border-transparent transition"
              />
            </div>

            <div className="space-y-1.5">
              <label className="text-sm font-medium text-slate-700">
                Mot de passe
              </label>
              <input
                type="password"
                required
                value={password}
                onChange={(e) => setPassword(e.target.value)}
                placeholder="••••••••"
                className="w-full px-4 py-3 border border-slate-200 rounded-xl text-slate-900 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-[#7C19EE] focus:border-transparent transition"
              />
            </div>

            <button
              type="submit"
              disabled={loading}
              className="w-full mt-2 py-3.5 rounded-full bg-[#7C19EE] text-white font-semibold text-base shadow-lg shadow-[#7C19EE]/30 hover:bg-[#6712cb] transition disabled:opacity-50"
            >
              {loading ? 'Connexion...' : 'Se connecter'}
            </button>
          </form>
        </div>
      </div>
    </div>
  );
}