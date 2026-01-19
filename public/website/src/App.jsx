import { Routes, Route, Navigate } from 'react-router-dom'
import Dashboard from './pages/Dashboard'
import Login from './pages/Login'
import Register from './pages/Register'
import ProductList from './pages/ProductList'
import ProductForm from './pages/ProductForm'
import ProductView from './pages/ProductView'
import Profile from './pages/Profile'
import ChangePassword from './pages/ChangePassword'
import CMSList from './pages/CMSList'
import CMSForm from './pages/CMSForm'

function App() {
  return (
    <Routes>
      <Route path="/" element={<Navigate to="/dashboard" />} />
      <Route path="/login" element={<Login />} />
      <Route path="/register" element={<Register />} />
      <Route path="/dashboard" element={<Dashboard />} />
      <Route path="/products" element={<ProductList />} />
      <Route path="/products/new" element={<ProductForm />} />
      <Route path="/products/:id" element={<ProductView />} />
      <Route path="/profile" element={<Profile />} />
      <Route path="/change-password" element={<ChangePassword />} />
      <Route path="/cms" element={<CMSList />} />
      <Route path="/cms/new" element={<CMSForm />} />
    </Routes>
  )
}

export default App