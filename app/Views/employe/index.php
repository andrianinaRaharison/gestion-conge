<?= $this->extend('layout/app') ?>

<?= $this->section('content') ?>
<?php $active = 'index'; ?>
<div class="app-wrap">

  <?= $this->include('layout/partials/employe_sidebar') ?>

  <div class="main">
    <div class="topbar">
      <div>
        <div class="topbar-title">Mes demandes de conge</div>
        <div class="topbar-breadcrumb"><a href="<?= site_url('employe/dashboard') ?>">Accueil</a> <i class="bi bi-chevron-right" style="font-size:.6rem"></i> Mes demandes</div>
      </div>
      <div class="topbar-actions">
        <a href="<?= site_url('employe/create') ?>" class="btn-forest" style="padding:7px 14px;font-size:.82rem"><i class="bi bi-plus-lg"></i> Nouvelle demande</a>
      </div>
    </div>

    <div class="content">
      <div class="data-card">
        <div class="data-card-head">
          <h3>Toutes mes demandes</h3>
          <div style="display:flex;gap:6px">
            <select class="f-select" style="font-size:.8rem;padding:6px 10px;width:auto">
              <option>Tous les statuts</option>
              <option>En attente</option>
              <option>Approuvee</option>
              <option>Refusee</option>
              <option>Annulee</option>
            </select>
          </div>
        </div>
        <table class="tbl">
          <thead>
            <tr><th>Type</th><th>Debut</th><th>Fin</th><th>Duree</th><th>Statut</th><th>Commentaire RH</th><th>Action</th></tr>
          </thead>
          <tbody>
            <tr>
              <td><span class="type-badge t-annuel">Annuel</span></td>
              <td class="td-muted">23 juin 2025</td>
              <td class="td-muted">27 juin 2025</td>
              <td class="td-mono">5 j</td>
              <td><span class="statut s-attente">en attente</span></td>
              <td class="td-muted" style="font-size:.78rem">-</td>
              <td><button class="btn-sm btn-cancel"><i class="bi bi-x"></i> Annuler</button></td>
            </tr>
            <tr>
              <td><span class="type-badge t-maladie">Maladie</span></td>
              <td class="td-muted">2 juin 2025</td>
              <td class="td-muted">3 juin 2025</td>
              <td class="td-mono">2 j</td>
              <td><span class="statut s-approuvee">approuvee</span></td>
              <td style="font-size:.78rem;color:var(--success)"><i class="bi bi-check-circle"></i> Valide</td>
              <td><span class="td-muted" style="font-size:.75rem">-</span></td>
            </tr>
            <tr>
              <td><span class="type-badge t-annuel">Annuel</span></td>
              <td class="td-muted">12 mai 2025</td>
              <td class="td-muted">16 mai 2025</td>
              <td class="td-mono">5 j</td>
              <td><span class="statut s-approuvee">approuvee</span></td>
              <td style="font-size:.78rem;color:var(--success)"><i class="bi bi-check-circle"></i> OK</td>
              <td><span class="td-muted" style="font-size:.75rem">-</span></td>
            </tr>
            <tr>
              <td><span class="type-badge t-special">Special</span></td>
              <td class="td-muted">5 avr. 2025</td>
              <td class="td-muted">5 avr. 2025</td>
              <td class="td-mono">1 j</td>
              <td><span class="statut s-refusee">refusee</span></td>
              <td style="font-size:.78rem;color:var(--danger)">Chevauchement detecte</td>
              <td><span class="td-muted" style="font-size:.75rem">-</span></td>
            </tr>
            <tr>
              <td><span class="type-badge t-sans-solde">Sans solde</span></td>
              <td class="td-muted">10 mars 2025</td>
              <td class="td-muted">12 mars 2025</td>
              <td class="td-mono">3 j</td>
              <td><span class="statut s-annulee">annulee</span></td>
              <td class="td-muted" style="font-size:.78rem">Annule par l'employe</td>
              <td><span class="td-muted" style="font-size:.75rem">-</span></td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
    <div class="footer-app"><i class="bi bi-c-circle"></i> 2025 <span>TechMada RH</span></div>
  </div>

</div>
<?= $this->endSection() ?>
