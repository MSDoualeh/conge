@extends('layouts.app')
@section('title', 'Paramètres')
@section('breadcrumb')<li class="breadcrumb-item active">Paramètres</li>@endsection

@section('content')
<h4 class="fw-bold mb-4">Paramètres de l'Application</h4>

<form action="{{ route('settings.update') }}" method="POST" enctype="multipart/form-data">
    @csrf @method('PUT')

    <div class="row g-4">
        <div class="col-lg-6">
            <div class="card mb-4">
                <div class="card-header py-3"><i class="bi bi-building me-2"></i>Identité de l'Institution</div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label fw-500">Logo</label>
                            @if(!empty($settings['logo_path']))
                            <div class="mb-2">
                                <img src="{{ \Illuminate\Support\Facades\Storage::url($settings['logo_path']) }}" alt="Logo actuel" style="max-height:60px;">
                            </div>
                            @endif
                            <input type="file" name="logo" class="form-control" accept="image/png,image/jpg,image/jpeg">
                            <small class="text-muted">PNG, JPG — Max 2 Mo</small>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-500">Nom de l'institution <span class="text-danger">*</span></label>
                            <input type="text" name="institution_name" class="form-control" value="{{ old('institution_name', $settings['institution_name'] ?? '') }}" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-500">Sous-titre / Département</label>
                            <input type="text" name="institution_subtitle" class="form-control" value="{{ old('institution_subtitle', $settings['institution_subtitle'] ?? '') }}">
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-500">Adresse</label>
                            <textarea name="address" class="form-control" rows="2">{{ old('address', $settings['address'] ?? '') }}</textarea>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-500">Téléphone</label>
                            <input type="text" name="phone" class="form-control" value="{{ old('phone', $settings['phone'] ?? '') }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-500">Email</label>
                            <input type="email" name="email" class="form-control" value="{{ old('email', $settings['email'] ?? '') }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-500">Couleur principale</label>
                            <input type="color" name="primary_color" class="form-control form-control-color" value="{{ old('primary_color', $settings['primary_color'] ?? '#1a5276') }}" style="height:38px;">
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-500">Pied de page des documents</label>
                            <input type="text" name="footer_text" class="form-control" value="{{ old('footer_text', $settings['footer_text'] ?? '') }}">
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card mb-4">
                <div class="card-header py-3"><i class="bi bi-envelope me-2"></i>Configuration Email (SMTP)</div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-500">Nom expéditeur</label>
                            <input type="text" name="mail_from_name" class="form-control" value="{{ old('mail_from_name', $settings['mail_from_name'] ?? '') }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-500">Email expéditeur</label>
                            <input type="email" name="mail_from_address" class="form-control" value="{{ old('mail_from_address', $settings['mail_from_address'] ?? '') }}">
                        </div>
                        <div class="col-md-8">
                            <label class="form-label fw-500">Serveur SMTP</label>
                            <input type="text" name="mail_host" class="form-control" value="{{ old('mail_host', $settings['mail_host'] ?? '') }}" placeholder="smtp.gmail.com">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-500">Port</label>
                            <input type="number" name="mail_port" class="form-control" value="{{ old('mail_port', $settings['mail_port'] ?? '587') }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-500">Nom d'utilisateur</label>
                            <input type="text" name="mail_username" class="form-control" value="{{ old('mail_username', $settings['mail_username'] ?? '') }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-500">Mot de passe</label>
                            <input type="password" name="mail_password" class="form-control" placeholder="Laisser vide pour ne pas changer">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-500">Sécurité</label>
                            <select name="mail_encryption" class="form-select">
                                <option value="tls" {{ ($settings['mail_encryption'] ?? 'tls') === 'tls' ? 'selected' : '' }}>TLS</option>
                                <option value="ssl" {{ ($settings['mail_encryption'] ?? '') === 'ssl' ? 'selected' : '' }}>SSL</option>
                                <option value="starttls" {{ ($settings['mail_encryption'] ?? '') === 'starttls' ? 'selected' : '' }}>STARTTLS</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-header py-3"><i class="bi bi-info-circle me-2"></i>Comptes de Démonstration</div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-sm mb-0">
                            <thead class="table-light"><tr><th>Email</th><th>Rôle</th></tr></thead>
                            <tbody>
                                <tr><td><code class="small">admin@conge.app-adr.com</code></td><td><span class="badge bg-danger small">Super Admin</span></td></tr>
                                <tr><td><code class="small">admin.rh@conge.app-adr.com</code></td><td><span class="badge bg-primary small">Admin RH</span></td></tr>
                                <tr><td><code class="small">chef.si@conge.app-adr.com</code></td><td><span class="badge bg-info small">Chef Service</span></td></tr>
                                <tr><td><code class="small">chef.rh@conge.app-adr.com</code></td><td><span class="badge bg-warning small">Chef RH</span></td></tr>
                                <tr><td><code class="small">daf@conge.app-adr.com</code></td><td><span class="badge bg-success small">DAF</span></td></tr>
                            </tbody>
                        </table>
                    </div>
                    <p class="text-muted small mt-2 mb-0">Mot de passe : <code>Admin@2024!</code> / <code>Chef@2024!</code> / <code>Daf@2024!</code></p>
                </div>
            </div>
        </div>

        <div class="col-12 d-flex justify-content-end">
            <button type="submit" class="btn btn-primary px-4">
                <i class="bi bi-save me-2"></i>Enregistrer les paramètres
            </button>
        </div>
    </div>
</form>
@endsection
