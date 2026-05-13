<?= $this->extend('layout/app') ?>

<?= $this->section('content') ?>
<?php $active = 'employes'; ?>
<div class="app-wrap">

  <?= $this->include('layout/partials/admin_sidebar') ?>

  <div class="main">
    <div class="topbar">
      <div>
        <div class="topbar-title">Gestion des employes</div>
        <div class="topbar-breadcrumb"><a href="<?= site_url('admin/dashboard') ?>">Admin</a> <i class="bi bi-chevron-right" style="font-size:.6rem"></i> Employes</div>
      </div>
      <div class="topbar-actions">
        <a href="#" class="btn-forest" style="padding:7px 14px;font-size:.82rem"><i class="bi bi-person-plus"></i> Ajouter</a>
      </div>
    </div>

    <div class="content">

      <div class="form-section">
        <h3><i class="bi bi-person-plus" style="color:var(--forest);margin-right:6px"></i>Ajouter un employe</h3>
        <div class="form-grid-2" style="margin-bottom:1rem">
          <div class="f-group">
            <label class="f-label">Prenom</label>
            <input type="text" class="f-input" placeholder="Jean"/>
          </div>
          <div class="f-group">
            <label class="f-label">Nom</label>
            <input type="text" class="f-input" placeholder="Rakoto"/>
          </div>
          <div class="f-group">
            <label class="f-label">Email</label>
            <input type="email" class="f-input" placeholder="jean.rakoto@techmada.mg"/>
          </div>
          <div class="f-group">
            <label class="f-label">Mot de passe initial</label>
            <input type="password" class="f-input" placeholder="A communiquer a l'employe"/>
          </div>
          <div class="f-group">
            <label class="f-label">Departement</label>
            <select class="f-select">
              <option>IT</option>
              <option>Finance</option>
              <option>Marketing</option>
              <option>RH</option>
            </select>
          </div>
          <div class="f-group">
            <label class="f-label">Role</label>
            <select class="f-select">
              <option value="employe">Employe</option>
              <option value="rh">Responsable RH</option>
              <option value="admin">Administrateur</option>
            </select>
          </div>
          <div class="f-group">
            <label class="f-label">Date d'embauche</label>
            <input type="date" class="f-input" value="2025-06-13"/>
          </div>
        </div>
        <div class="flash flash-info" style="margin-bottom:1rem">
          <i class="bi bi-info-circle-fill"></i>
          <span style="font-size:.82rem">Les soldes de conges seront initialises automatiquement selon les types de conge configures.</span>
        </div>
        <div class="form-actions">
          <button class="btn-forest"><i class="bi bi-plus"></i> Creer l'employe</button>
          <button class="btn-secondary">Reinitialiser</button>
        </div>
      </div>

      <div class="data-card">
        <div class="data-card-head">
          <h3>Tous les employes</h3>
          <div style="display:flex;gap:6px">
            <input type="text" class="f-input" placeholder="Rechercher..." style="width:200px;padding:6px 10px;font-size:.8rem"/>
            <select class="f-select" style="font-size:.8rem;padding:6px 10px;width:auto">
              <option>Tous les depts</option>
              <option>IT</option>
              <option>Finance</option>
            </select>
          </div>
        </div>
        <table class="tbl">
          <thead>
            <tr><th>Employe</th><th>Departement</th><th>Role</th><th>Embauche</th><th>Statut</th><th>Solde annuel</th><th>Actions</th></tr>
          </thead>
          <tbody>
            <tr>
              <td>
                <div class="profile-row">
                  <div class="avatar av-green" style="width:32px;height:32px;font-size:.68rem">SR</div>
                  <div class="profile-info"><div class="pname">Soa Rakoto</div><div class="pdept">soa@techmada.mg</div></div>
                </div>
              </td>
              <td class="td-muted">IT</td>
              <td><span class="type-badge" style="background:#f1efe8;color:#444441">employe</span></td>
              <td class="td-muted td-mono" style="font-size:.78rem">2022-03-01</td>
              <td><span class="statut s-approuvee" style="font-size:.68rem">actif</span></td>
              <td><span style="font-family:'DM Mono',monospace;font-size:.82rem;color:var(--forest)">18 / 30 j</span></td>
              <td>
                <div class="action-btns">
                  <button class="btn-sm btn-edit"><i class="bi bi-pencil"></i> Editer</button>
                  <button class="btn-sm btn-del"><i class="bi bi-slash-circle"></i></button>
                </div>
              </td>
            </tr>
            <tr>
              <td>
                <div class="profile-row">
                  <div class="avatar av-blue" style="width:32px;height:32px;font-size:.68rem">MR</div>
                  <div class="profile-info"><div class="pname">Marie Rabe</div><div class="pdept">rh@techmada.mg</div></div>
                </div>
              </td>
              <td class="td-muted">RH</td>
              <td><span class="type-badge t-maladie">rh</span></td>
              <td class="td-muted td-mono" style="font-size:.78rem">2020-01-15</td>
              <td><span class="statut s-approuvee" style="font-size:.68rem">actif</span></td>
              <td><span style="font-family:'DM Mono',monospace;font-size:.82rem;color:var(--forest)">25 / 30 j</span></td>
              <td>
                <div class="action-btns">
                  <button class="btn-sm btn-edit"><i class="bi bi-pencil"></i> Editer</button>
                  <button class="btn-sm btn-del"><i class="bi bi-slash-circle"></i></button>
                </div>
              </td>
            </tr>
            <tr style="opacity:.5">
              <td>
                <div class="profile-row">
                  <div class="avatar av-amber" style="width:32px;height:32px;font-size:.68rem">TF</div>
                  <div class="profile-info"><div class="pname">Tsiry Fidy</div><div class="pdept">tsiry@techmada.mg</div></div>
                </div>
              </td>
              <td class="td-muted">Finance</td>
              <td><span class="type-badge" style="background:#f1efe8;color:#444441">employe</span></td>
              <td class="td-muted td-mono" style="font-size:.78rem">2019-07-10</td>
              <td><span class="statut s-annulee" style="font-size:.68rem">inactif</span></td>
              <td><span style="font-family:'DM Mono',monospace;font-size:.82rem;color:var(--muted)">- / - j</span></td>
              <td>
                <div class="action-btns">
                  <button class="btn-sm btn-view"><i class="bi bi-arrow-counterclockwise"></i> Reactiver</button>
                </div>
              </td>
            </tr>
          </tbody>
        </table>
      </div>

    </div>
    <div class="footer-app"><i class="bi bi-c-circle"></i> 2025 <span>TechMada RH</span></div>
  </div>

</div>
<?= $this->endSection() ?>
