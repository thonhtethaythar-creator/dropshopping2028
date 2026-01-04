const Auth = {
  API_URL: 'http://dropshopping.great-site.net/api',

  getToken() {
    return localStorage.getItem('auth_token');
  },

  setToken(token) {
    localStorage.setItem('auth_token', token);
  },

  setUser(user) {
    localStorage.setItem('auth_user', JSON.stringify(user));
  },

  getUser() {
    const user = localStorage.getItem('auth_user');
    return user ? JSON.parse(user): null;
  },

  isLoggedIn() {
    return !!this.getToken();
  },

  logout() {
    localStorage.removeItem('auth_token');
    localStorage.removeItem('auth_user');
    window.location.href = '/dropship-platform/frontend/login.html';
  },

  async checkAuth() {
    const token = this.getToken();
    if (!token) {
      window.location.href = '/dropship-platform/frontend/login.html';
      return null;
    }

    try {
      const response = await fetch(`${this.API_URL}/auth/verify-token.php`, {
        headers: {
          'Authorization': `Bearer ${token}`
        }
      });

      const result = await response.json();

      if (!result.success) {
        this.logout();
        return null;
      }

      this.setUser(result.data.user);
      return result.data.user;

    } catch (error) {
      console.error('Auth check failed:', error);
      this.logout();
      return null;
    }
  },
  async register(data) {
    try {
      const response = await fetch(`${this.API_URL}/auth/register.php`, {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json'
        },
        body: JSON.stringify(data)
      });

      return await response.json();
    } catch (error) {
      return {
        success: false,
        message: 'Network error'
      };
    }
  },

  async login(email, password) {
    try {
      const response = await fetch(`${this.API_URL}/auth/login.php`, {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json'
        },
        body: JSON.stringify({
          email, password
        })
      });

      const result = await response.json();

      if (result.success) {
        this.setToken(result.data.token);
        this.setUser(result.data.user);
      }

      return result;
    } catch (error) {
      return {
        success: false,
        message: 'Network error'
      };
    }
  },

  redirectByRole(user) {
    if (user.role === 'admin') {
      window.location.href = '/dropship-platform/frontend/admin/dashboard.html';
    } else if (user.role === 'seller') {
      if (!user.store_status) {
        window.location.href = '/dropship-platform/frontend/seller/setup-store.html';
      } else if (user.store_status === 'pending') {
        window.location.href = '/dropship-platform/frontend/seller/pending-approval.html';
      } else if (user.store_status === 'approved') {
        window.location.href = '/dropship-platform/frontend/seller/dashboard.html';
      } else {
        window.location.href = '/dropship-platform/frontend/seller/setup-store.html';
      }
    } else {
      window.location.href = '/dropship-platform/frontend/index.html';
    }
  }
};