import axios from 'axios';
const api=axios.create({
    baseURL:import.meta.env.VITE_API_URL ||'http://127.0.0.1:8000/api',
    headers:{
        Accept:'application/json',
        'Content-Type':'application/json'
    }
});
api.interceptors.request.use((config)=>{
    const token=localStorage.getItem('bde_token');
    if(token){
        config.headers.Authorization='Bearer ${token}';
    }
    return config;
});
api.interceptors.response.use(
  (response) => response,
  (error) => {
    if (error.response?.status === 401) {
      localStorage.removeItem('bde_token');
      localStorage.removeItem('bde_user');
    }
    return Promise.reject(error);
  }
);
export default api;
