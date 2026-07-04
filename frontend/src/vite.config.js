import { defineConfig } from 'vite'
import react from '@vitejs/plugin-react'

export default defineConfig({
  plugins: [react()],
  server: {
    host: 'localhost',             // открывает сервер на 0.0.0.0, доступ с любых устройств в LAN
    port: 5173,             // можно свой порт
    proxy: {
      '/broadcasting': {
        target: 'http://127.0.0.1:8000',
        changeOrigin: true,
      }
    }
  },
  loader: {'.js': '.jsx'}
})