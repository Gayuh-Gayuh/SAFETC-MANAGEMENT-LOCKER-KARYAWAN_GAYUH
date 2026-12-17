<?php 
$ci_user = $this->session->userdata('username') ?? ($username ?? '');
$ci_role = $this->session->userdata('role') ?? ($role ?? '');
$active_page = $current_page ?? $this->uri->segment(1) ?? '';
?>
<style>
/* ===== TACI Locker Control — Sidebar stylesheet ===== */
@import url('https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@500;600;700&family=Inter:wght@400;500;600;700&family=IBM+Plex+Mono:wght@500;600&display=swap');

:root{
  --ink:#151A21;
  --steel-900:#1B222C;
  --steel-800:#232B37;
  --steel-700:#313C4B;
  --amber:#E3A233;
  --amber-deep:#B97C1B;
  --paper:#EFF1EF;
  --focus:#1D6FD8;
}

/* ---------- Sidebar ---------- */
.sidebar{
  width:240px;
  flex:none;
  background:linear-gradient(180deg,#ffffff 0%,#f8fafc 100%);
  color:#1e293b;
  padding:22px 16px 20px;
  position:sticky;
  top:0;
  height:100vh;
  display:flex;
  flex-direction:column;
  gap:20px;
  border-right:1px solid #e2e8f0;
  box-shadow:2px 0 12px rgba(15,23,42,.05);
  box-sizing:border-box;
  z-index: 100;
  user-select: none;
}

/* ---------- Brand / Profile ---------- */
.brand{
  display:flex;
  flex-direction:column;
  align-items:center;
  gap:8px;
  padding:2px 4px 14px;
  border-bottom:1px solid rgba(0,0,0,.08);
}
.brand-mark{
  width:36px;height:36px;
  border-radius:6px;
  background:linear-gradient(155deg,var(--amber),var(--amber-deep));
  display:flex;align-items:center;justify-content:center;
  font-family:'Barlow Condensed',sans-serif;
  font-weight:700;font-size:18px;color:var(--steel-900);
  flex:none;
  position:relative;
  box-shadow: 0 2px 6px rgba(0,0,0,0.25);
}
.brand-mark::after{
  content:"";
  position:absolute;top:5px;right:5px;
  width:5px;height:5px;border-radius:50%;
  background:rgba(21,26,33,.35);
}
.brand-logo{
  background:#ffffff;
  border:1px solid #e2e8f0;
  border-radius:12px;
  padding:10px 16px;
  display:flex;
  align-items:center;
  justify-content:center;
  box-shadow:0 2px 8px rgba(15,23,42,.06);
}
.brand-logo img{
  height:56px;
  width:auto;
  display:block;
}
.brand-text{min-width:0;text-align:left;}
.brand-text .name{
  font-family:'Barlow Condensed',sans-serif;
  font-size:19px;font-weight:700;color:#1e293b;line-height:1.1;
  letter-spacing:.06em;
  white-space:nowrap;overflow:hidden;text-overflow:ellipsis;
}
.brand-text .name a{
  color:inherit;text-decoration:none;
}
.brand-text .sub{font-size:11px;color:#64748b;margin-top:2px;}

/* ---------- Navigation ---------- */
.nav{display:flex;flex-direction:column;gap:3px;}
.nav-label{
  font-size:10.5px;color:#94a3b8;
  text-transform:uppercase;letter-spacing:.08em;
  padding:0 10px;margin:8px 0 4px;
  font-weight: 600;
}
.nav-item{
  display:flex;align-items:center;justify-content:flex-start;gap:10px;
  padding:9px 12px;border-radius:6px;
  color:#475569;text-decoration:none;
  font-size:13.5px;font-weight:500;
  border:1px solid transparent;background:none;width:100%;text-align:left;
  transition:all .15s ease;
  box-sizing:border-box;
}
.nav-item:hover{background:rgba(15,23,42,.05);color:#1e293b;}
.nav-item.active{
  background:rgba(227,162,51,.16);color:#92400e;
  border-color:rgba(227,162,51,.4);
}
.nav-item.active .nav-ico{background:var(--amber);color:var(--steel-900);}
.nav-ico{
  width:24px;height:24px;border-radius:5px;
  display:flex;align-items:center;justify-content:center;flex:none;
  background:rgba(15,23,42,.06);color:#94a3b8;
  transition:background .15s ease,color .15s ease;
}
.nav-ico svg{width:13px;height:13px;}
.nav-item span.label{flex:1;min-width:0;white-space:nowrap;}
.nav-count{
  font-family:'IBM Plex Mono',monospace;
  font-size:11px;color:#94a3b8;
  background:rgba(15,23,42,.05);
  border-radius:10px;padding:1px 7px;
  min-width:22px;text-align:center;
}
.nav-item.active .nav-count{color:#b97c1b;}

/* ---------- Footer ---------- */
.sidebar-foot{
  margin-top:auto;padding-top:14px;border-top:1px solid rgba(0,0,0,.08);
  font-size:11px;color:#94a3b8;line-height:1.6;
}

/* ---------- Responsive ---------- */
@media (max-width:820px){
  .sidebar{
    width:100%;height:auto;position:relative;
    flex-direction:row;flex-wrap:nowrap;overflow-x:auto;
    align-items:center;padding:12px 16px;gap:14px;
  }
  .brand{border-bottom:none;padding-bottom:0;flex:none;}
  .brand-text .sub{display:none;}
  .nav{flex-direction:row;gap:6px;}
  .nav-label{display:none;}
  .sidebar-foot{display:none;}
}
</style>

<aside class="sidebar">
  <div class="brand">
    <div class="brand-logo">
      <img src="<?= base_url('assets/logo_taci.png'); ?>" alt="Logo TACI">
    </div>
    <div class="brand-text">
      <div class="name">SAFETC</div>
      <div class="sub">PT TD Automotive Compressor Indonesia &middot; <?= htmlspecialchars($ci_role ?: 'User'); ?></div>
    </div>
  </div>

  <nav class="nav">

  <?php if ($ci_role === 'Admin'): ?>
    <div class="nav-label">CONTROL</div>
    <a href="<?= site_url('dashboard'); ?>" class="nav-item <?= in_array($active_page, ['dashboard', 'dashboard.php']) ? 'active' : ''; ?>">
      <span class="nav-ico">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="9"/><rect x="14" y="3" width="7" height="5"/><rect x="14" y="12" width="7" height="9"/><rect x="3" y="16" width="7" height="5"/></svg>
      </span>
      <span class="label">Dashboard</span>
    </a>

    <a href="<?= site_url('request_locker'); ?>" class="nav-item <?= in_array($active_page, ['request_locker', 'request_locker.php']) ? 'active' : ''; ?>">
      <span class="nav-ico">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
      </span>
      <span class="label">Request Locker</span>
    </a>

    <a href="<?= site_url('locker_pria'); ?>" class="nav-item <?= in_array($active_page, ['locker_pria', 'locker_pria.php']) ? 'active' : ''; ?>">
      <span class="nav-ico">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="4" y="3" width="16" height="18" rx="1"/><line x1="4" y1="12" x2="20" y2="12"/><circle cx="8" cy="8" r="1" fill="currentColor" stroke="none"/></svg>
      </span>
      <span class="label">Locker Pria</span>
    </a>
    <a href="<?= site_url('locker_wanita'); ?>" class="nav-item <?= in_array($active_page, ['locker_wanita', 'locker_wanita.php']) ? 'active' : ''; ?>">
      <span class="nav-ico">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="4" y="3" width="16" height="18" rx="1"/><line x1="4" y1="12" x2="20" y2="12"/><circle cx="8" cy="8" r="1" fill="currentColor" stroke="none"/></svg>
      </span>
      <span class="label">Locker Wanita</span>
    </a>

    <a href="<?= site_url('locker_tidak_terpakai'); ?>" class="nav-item <?= in_array($active_page, ['locker_tidak_terpakai']) ? 'active' : ''; ?>">
      <span class="nav-ico">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="4" y="3" width="16" height="18" rx="1"/><line x1="4" y1="12" x2="20" y2="12"/><line x1="4" y1="17" x2="20" y2="17"/><line x1="10" y1="3" x2="10" y2="12"/><line x1="10" y1="17" x2="10" y2="21"/></svg>
      </span>
      <span class="label">Daftar Loker</span>
    </a>

    <?php endif; ?>
    
    <?php if ($ci_role === 'Employee'): ?>
    <a href="<?= site_url('locker_pribadi'); ?>" class="nav-item <?= in_array($active_page, ['locker_pribadi', 'locker_pribadi.php']) ? 'active' : ''; ?>">
      <span class="nav-ico">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
      </span>
      <span class="label">Locker <?= htmlspecialchars($ci_user); ?></span>
    </a>
    <?php endif; ?>

    <div class="nav-label">AKUN</div>
    <a href="<?= site_url('logout'); ?>" class="nav-item" onclick="return confirm('Apakah Anda yakin ingin logout?');">
      <span class="nav-ico">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 21H5a2 2 0 01-2-2V5a2 2 0 012-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
      </span>
      <span class="label">Logout</span>
    </a>
    <?php if ($ci_role === 'Admin'): ?>
    <a href="<?= site_url('daftar'); ?>" class="nav-item <?= in_array($active_page, ['daftar', 'daftar.php']) ? 'active' : ''; ?>">
      <span class="nav-ico">
        <svg  xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" viewBox="0 0 24 24" ><path d="M12 12c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5m0-8c1.65 0 3 1.35 3 3s-1.35 3-3 3-3-1.35-3-3 1.35-3 3-3M4 22h16c.55 0 1-.45 1-1v-1c0-3.86-3.14-7-7-7h-4c-3.86 0-7 3.14-7 7v1c0 .55.45 1 1 1m6-7h4c2.76 0 5 2.24 5 5H5c0-2.76 2.24-5 5-5"></path></svg>
      </span>
      <span class="label">Tambah User</span>
    </a>
    <?php endif; ?>
  </nav>
</aside>
