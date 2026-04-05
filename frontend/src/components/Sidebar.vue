<template>
  <aside class="crm-sidebar">
    <div class="sidebar-brand">
      <div class="d-flex align-items-center">
        <span class="brand-name">CRM</span>
        <span class="brand-badge">SaaS</span>
      </div>
    </div>

    <div class="sidebar-section-label">Menu</div>

    <nav class="sidebar-nav">
      <ul class="nav flex-column">
        <li class="nav-item">
          <RouterLink to="/dashboard" class="nav-link" active-class="active">
            <i class="bi bi-grid-1x2"></i>
            Dashboard
          </RouterLink>
        </li>
        <li class="nav-item">
          <RouterLink to="/users" class="nav-link" active-class="active">
            <i class="bi bi-people"></i>
            Users
          </RouterLink>
        </li>
        <li class="nav-item">
          <RouterLink to="/customers" class="nav-link" active-class="active">
            <i class="bi bi-building"></i>
            Customers
          </RouterLink>
        </li>
        <li class="nav-item">
          <RouterLink to="/contacts" class="nav-link" active-class="active">
            <i class="bi bi-person-lines-fill"></i>
            Contacts
          </RouterLink>
        </li>
      </ul>
    </nav>
  </aside>
</template>
