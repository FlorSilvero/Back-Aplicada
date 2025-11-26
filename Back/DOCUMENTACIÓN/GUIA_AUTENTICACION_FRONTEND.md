# 🚀 Guía de Autenticación para Frontend
*Sistema de Gestión Académica UAP*

## 📋 Tabla de Contenidos
- [🔐 Autenticación](#autenticación)
- [👤 Registro de Usuarios](#registro-de-usuarios)  
- [🔑 Login](#login)
- [🚪 Logout](#logout)
- [🔄 Renovar Token](#renovar-token)
- [👨‍💼 Información del Usuario](#información-del-usuario)
- [🔒 Cambiar Contraseña](#cambiar-contraseña)
- [🛡️ Middleware y Seguridad](#middleware-y-seguridad)
- [💡 Ejemplos Prácticos](#ejemplos-prácticos)

---

## 🔐 Autenticación

El sistema utiliza **JWT (JSON Web Tokens)** para la autenticación. Todos los tokens tienen una duración configurable y deben incluirse en las cabeceras de las peticiones.

### Base URL
```
http://localhost:8000/api/auth
```

---

## 👤 Registro de Usuarios

### Endpoint
```http
POST /api/auth/register
```

### Headers
```json
{
  "Content-Type": "application/json",
  "Accept": "application/json"
}
```

### Datos Requeridos

| Campo | Tipo | Requerido | Descripción | Validaciones |
|-------|------|-----------|-------------|-------------|
| `name` | string | ✅ | Nombre completo del usuario | Máximo 255 caracteres |
| `email` | string | ✅ | Correo electrónico único | Válido, único en BD |
| `password` | string | ✅ | Contraseña | Mínimo 6 caracteres |
| `password_confirmation` | string | ✅ | Confirmación de contraseña | Debe coincidir con password |
| `role` | string | ❌ | Rol del usuario | `admin` o `user` (por defecto: `user`) |

### 👨‍💼 Crear Usuario Regular

```javascript
const userData = {
  "name": "Juan Pérez",
  "email": "juan@example.com", 
  "password": "123456",
  "password_confirmation": "123456"
  // role se asigna automáticamente como "user"
};

const response = await fetch('http://localhost:8000/api/auth/register', {
  method: 'POST',
  headers: {
    'Content-Type': 'application/json',
    'Accept': 'application/json'
  },
  body: JSON.stringify(userData)
});
```

### 👑 Crear Administrador

```javascript
const adminData = {
  "name": "Admin Usuario",
  "email": "admin@example.com",
  "password": "123456", 
  "password_confirmation": "123456",
  "role": "admin"  // 🔑 Campo clave para crear admin
};

const response = await fetch('http://localhost:8000/api/auth/register', {
  method: 'POST',
  headers: {
    'Content-Type': 'application/json',
    'Accept': 'application/json'
  },
  body: JSON.stringify(adminData)
});
```

### Respuesta Exitosa (201)
```json
{
  "success": true,
  "message": "Usuario registrado exitosamente",
  "data": {
    "token": "eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9...",
    "token_type": "bearer",
    "expires_in": 3600,
    "user": {
      "id": 1,
      "name": "Juan Pérez",
      "email": "juan@example.com",
      "role": "user",
      "is_active": true
    }
  }
}
```

### Respuesta de Error (422)
```json
{
  "success": false,
  "message": "Datos de entrada inválidos",
  "errors": {
    "email": ["El email ya está registrado"],
    "password": ["La contraseña debe tener al menos 6 caracteres"]
  }
}
```

---

## 🔑 Login

### Endpoint
```http
POST /api/auth/login
```

### Datos Requeridos

| Campo | Tipo | Requerido | Descripción |
|-------|------|-----------|-------------|
| `email` | string | ✅ | Correo electrónico |
| `password` | string | ✅ | Contraseña (mínimo 6 caracteres) |

### Ejemplo
```javascript
const loginData = {
  "email": "juan@example.com",
  "password": "123456"
};

const response = await fetch('http://localhost:8000/api/auth/login', {
  method: 'POST',
  headers: {
    'Content-Type': 'application/json',
    'Accept': 'application/json'
  },
  body: JSON.stringify(loginData)
});
```

### Respuesta Exitosa (200)
```json
{
  "success": true,
  "message": "Login exitoso",
  "data": {
    "token": "eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9...",
    "token_type": "bearer",
    "expires_in": 3600,
    "user": {
      "id": 1,
      "name": "Juan Pérez",
      "email": "juan@example.com",
      "role": "user",
      "is_active": true
    }
  }
}
```

---

## 🚪 Logout

### Endpoint
```http
POST /api/auth/logout
```

### Headers Requeridos
```json
{
  "Authorization": "Bearer tu_token_jwt_aqui",
  "Accept": "application/json"
}
```

### Ejemplo
```javascript
const response = await fetch('http://localhost:8000/api/auth/logout', {
  method: 'POST',
  headers: {
    'Authorization': `Bearer ${localStorage.getItem('token')}`,
    'Accept': 'application/json'
  }
});
```

---

## 🔄 Renovar Token

### Endpoint
```http
POST /api/auth/refresh
```

### Headers Requeridos
```json
{
  "Authorization": "Bearer tu_token_jwt_actual",
  "Accept": "application/json"
}
```

### Ejemplo
```javascript
const response = await fetch('http://localhost:8000/api/auth/refresh', {
  method: 'POST',
  headers: {
    'Authorization': `Bearer ${localStorage.getItem('token')}`,
    'Accept': 'application/json'
  }
});
```

### Respuesta Exitosa
```json
{
  "success": true,
  "message": "Token renovado",
  "data": {
    "token": "nuevo_token_jwt_aqui",
    "token_type": "bearer",
    "expires_in": 3600
  }
}
```

---

## 👨‍💼 Información del Usuario

### Endpoint
```http
GET /api/auth/me
```

### Headers Requeridos
```json
{
  "Authorization": "Bearer tu_token_jwt_aqui",
  "Accept": "application/json"
}
```

### Ejemplo
```javascript
const response = await fetch('http://localhost:8000/api/auth/me', {
  method: 'GET',
  headers: {
    'Authorization': `Bearer ${localStorage.getItem('token')}`,
    'Accept': 'application/json'
  }
});
```

### Respuesta Exitosa
```json
{
  "success": true,
  "data": {
    "id": 1,
    "name": "Juan Pérez",
    "email": "juan@example.com",
    "role": "user",
    "is_active": true,
    "created_at": "2025-11-03T10:30:00.000000Z"
  }
}
```

---

## 🔒 Cambiar Contraseña

### Endpoint
```http
POST /api/auth/change-password
```

### Headers Requeridos
```json
{
  "Authorization": "Bearer tu_token_jwt_aqui",
  "Content-Type": "application/json",
  "Accept": "application/json"
}
```

### Datos Requeridos

| Campo | Tipo | Requerido | Descripción |
|-------|------|-----------|-------------|
| `current_password` | string | ✅ | Contraseña actual |
| `new_password` | string | ✅ | Nueva contraseña (mínimo 6 caracteres) |
| `new_password_confirmation` | string | ✅ | Confirmación de nueva contraseña |

### Ejemplo
```javascript
const passwordData = {
  "current_password": "123456",
  "new_password": "nueva123456",
  "new_password_confirmation": "nueva123456"
};

const response = await fetch('http://localhost:8000/api/auth/change-password', {
  method: 'POST',
  headers: {
    'Authorization': `Bearer ${localStorage.getItem('token')}`,
    'Content-Type': 'application/json',
    'Accept': 'application/json'
  },
  body: JSON.stringify(passwordData)
});
```

---

## 🛡️ Middleware y Seguridad

### Roles del Sistema

| Rol | Descripción | Permisos |
|-----|-------------|----------|
| `user` | Usuario regular | Solo lectura de contenido publicado |
| `admin` | Administrador | Acceso completo (CRUD), ve todo el contenido |

### Endpoints que Requieren Autenticación

**TODOS los endpoints de la API** (excepto registro y login) requieren el token JWT en el header:

```json
{
  "Authorization": "Bearer tu_token_jwt_aqui"
}
```

### Endpoints Solo para Admins

Los siguientes endpoints requieren rol `admin`:

- `POST /api/materials` - Crear material
- `PUT /api/materials/{id}` - Actualizar material  
- `DELETE /api/materials/{id}` - Eliminar material
- Y las operaciones de escritura en otros recursos...

---

## 💡 Ejemplos Prácticos

### 🔧 React Hook para Autenticación

```javascript
// hooks/useAuth.js
import { useState, useEffect } from 'react';

export const useAuth = () => {
  const [user, setUser] = useState(null);
  const [token, setToken] = useState(localStorage.getItem('token'));
  const [isAdmin, setIsAdmin] = useState(false);

  useEffect(() => {
    if (token) {
      fetchUserInfo();
    }
  }, [token]);

  const fetchUserInfo = async () => {
    try {
      const response = await fetch('http://localhost:8000/api/auth/me', {
        headers: {
          'Authorization': `Bearer ${token}`,
          'Accept': 'application/json'
        }
      });
      
      if (response.ok) {
        const data = await response.json();
        setUser(data.data);
        setIsAdmin(data.data.role === 'admin');
      }
    } catch (error) {
      console.error('Error al obtener info del usuario:', error);
      logout();
    }
  };

  const login = async (email, password) => {
    try {
      const response = await fetch('http://localhost:8000/api/auth/login', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'Accept': 'application/json'
        },
        body: JSON.stringify({ email, password })
      });
      
      const data = await response.json();
      
      if (data.success) {
        localStorage.setItem('token', data.data.token);
        setToken(data.data.token);
        setUser(data.data.user);
        setIsAdmin(data.data.user.role === 'admin');
        return { success: true };
      } else {
        return { success: false, message: data.message };
      }
    } catch (error) {
      return { success: false, message: 'Error de conexión' };
    }
  };

  const logout = async () => {
    if (token) {
      await fetch('http://localhost:8000/api/auth/logout', {
        method: 'POST',
        headers: {
          'Authorization': `Bearer ${token}`,
          'Accept': 'application/json'
        }
      });
    }
    
    localStorage.removeItem('token');
    setToken(null);
    setUser(null);
    setIsAdmin(false);
  };

  return {
    user,
    token,
    isAdmin,
    login,
    logout,
    isAuthenticated: !!token
  };
};
```

### 🔐 Componente de Login

```jsx
// components/LoginForm.jsx
import { useState } from 'react';
import { useAuth } from '../hooks/useAuth';

export const LoginForm = () => {
  const [email, setEmail] = useState('');
  const [password, setPassword] = useState('');
  const [error, setError] = useState('');
  const { login } = useAuth();

  const handleSubmit = async (e) => {
    e.preventDefault();
    setError('');
    
    const result = await login(email, password);
    
    if (!result.success) {
      setError(result.message);
    }
  };

  return (
    <form onSubmit={handleSubmit}>
      <div>
        <label>Email:</label>
        <input
          type="email"
          value={email}
          onChange={(e) => setEmail(e.target.value)}
          required
        />
      </div>
      
      <div>
        <label>Contraseña:</label>
        <input
          type="password"
          value={password}
          onChange={(e) => setPassword(e.target.value)}
          required
          minLength="6"
        />
      </div>
      
      {error && <div style={{color: 'red'}}>{error}</div>}
      
      <button type="submit">Iniciar Sesión</button>
    </form>
  );
};
```

### 👑 Formulario de Registro de Admin

```jsx
// components/AdminRegisterForm.jsx
import { useState } from 'react';

export const AdminRegisterForm = () => {
  const [formData, setFormData] = useState({
    name: '',
    email: '',
    password: '',
    password_confirmation: '',
    role: 'admin' // Fijo para admin
  });
  const [errors, setErrors] = useState({});
  const [success, setSuccess] = useState(false);

  const handleSubmit = async (e) => {
    e.preventDefault();
    setErrors({});
    
    try {
      const response = await fetch('http://localhost:8000/api/auth/register', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'Accept': 'application/json'
        },
        body: JSON.stringify(formData)
      });
      
      const data = await response.json();
      
      if (data.success) {
        setSuccess(true);
        setFormData({
          name: '',
          email: '',
          password: '',
          password_confirmation: '',
          role: 'admin'
        });
      } else {
        setErrors(data.errors || { general: data.message });
      }
    } catch (error) {
      setErrors({ general: 'Error de conexión' });
    }
  };

  return (
    <form onSubmit={handleSubmit}>
      <h3>Crear Administrador</h3>
      
      <div>
        <label>Nombre:</label>
        <input
          type="text"
          value={formData.name}
          onChange={(e) => setFormData({...formData, name: e.target.value})}
          required
          maxLength="255"
        />
        {errors.name && <span style={{color: 'red'}}>{errors.name[0]}</span>}
      </div>
      
      <div>
        <label>Email:</label>
        <input
          type="email"
          value={formData.email}
          onChange={(e) => setFormData({...formData, email: e.target.value})}
          required
        />
        {errors.email && <span style={{color: 'red'}}>{errors.email[0]}</span>}
      </div>
      
      <div>
        <label>Contraseña:</label>
        <input
          type="password"
          value={formData.password}
          onChange={(e) => setFormData({...formData, password: e.target.value})}
          required
          minLength="6"
        />
        {errors.password && <span style={{color: 'red'}}>{errors.password[0]}</span>}
      </div>
      
      <div>
        <label>Confirmar Contraseña:</label>
        <input
          type="password"
          value={formData.password_confirmation}
          onChange={(e) => setFormData({...formData, password_confirmation: e.target.value})}
          required
          minLength="6"
        />
      </div>
      
      <div>
        <label>Rol:</label>
        <select 
          value={formData.role}
          onChange={(e) => setFormData({...formData, role: e.target.value})}
        >
          <option value="user">Usuario Regular</option>
          <option value="admin">Administrador</option>
        </select>
      </div>
      
      {errors.general && <div style={{color: 'red'}}>{errors.general}</div>}
      {success && <div style={{color: 'green'}}>¡Usuario creado exitosamente!</div>}
      
      <button type="submit">Crear Usuario</button>
    </form>
  );
};
```

### 🔒 Interceptor de Axios para Token Automático

```javascript
// utils/axiosConfig.js
import axios from 'axios';

const API = axios.create({
  baseURL: 'http://localhost:8000/api',
  headers: {
    'Accept': 'application/json',
    'Content-Type': 'application/json'
  }
});

// Interceptor para agregar token automáticamente
API.interceptors.request.use(
  (config) => {
    const token = localStorage.getItem('token');
    if (token) {
      config.headers.Authorization = `Bearer ${token}`;
    }
    return config;
  },
  (error) => Promise.reject(error)
);

// Interceptor para manejar respuestas y tokens expirados
API.interceptors.response.use(
  (response) => response,
  (error) => {
    if (error.response?.status === 401) {
      // Token expirado o inválido
      localStorage.removeItem('token');
      window.location.href = '/login';
    }
    return Promise.reject(error);
  }
);

export default API;
```

---

## 📝 Notas Importantes

1. **🔐 Seguridad**: Nunca almacenes contraseñas en texto plano en el frontend
2. **⏰ Expiración**: Los tokens JWT tienen duración limitada (configurable en el backend)
3. **🔄 Renovación**: Implementa renovación automática de tokens para mejor UX
4. **👥 Roles**: Verifica siempre el rol del usuario antes de mostrar funcionalidades admin
5. **🚫 Logout**: Siempre limpia el localStorage al hacer logout
6. **🛡️ HTTPS**: En producción, usa siempre HTTPS para las peticiones de autenticación

---

## ⚠️ Códigos de Error Comunes

| Código | Descripción | Solución |
|--------|-------------|----------|
| 401 | Token inválido o expirado | Renovar token o hacer login |
| 422 | Datos de validación incorrectos | Verificar campos requeridos |
| 403 | Sin permisos (no admin) | Verificar rol del usuario |
| 500 | Error interno del servidor | Contactar soporte técnico |

---

**¡Listo! Con esta guía tienes todo lo necesario para implementar autenticación en tu frontend.** 🚀