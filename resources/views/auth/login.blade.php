<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Connexion — Gestion des Congés</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; background: #f0f4f8; min-height: 100vh; display: flex; align-items: center; }
        .login-card { border: none; box-shadow: 0 4px 24px rgba(0,0,0,.08); border-radius: 16px; }
        .login-header { background: #1a5276; border-radius: 16px 16px 0 0; }
        .btn-login { background: #1a5276; border-color: #1a5276; }
        .btn-login:hover { background: #154360; border-color: #154360; }
    </style>
</head>
<body>
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-5 col-lg-4">
            <div class="card login-card">
                <div class="login-header text-center py-4 px-4">
                    <i class="bi bi-calendar2-check-fill text-white" style="font-size:3rem;"></i>
                    <h5 class="text-white fw-bold mt-2 mb-0">Gestion des Congés</h5>
                    <p class="text-white-50 small mb-0">Portail Ressources Humaines</p>
                </div>
                <div class="card-body p-4">
                    @if($errors->any())
                    <div class="alert alert-danger py-2 small">
                        <i class="bi bi-exclamation-circle me-1"></i>
                        @foreach($errors->all() as $error){{ $error }}@endforeach
                    </div>
                    @endif

                    <form method="POST" action="{{ route('login') }}">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label fw-500 small">Adresse Email</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-envelope text-muted"></i></span>
                                <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                                       value="{{ old('email') }}" required autofocus placeholder="votre@email.com">
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-500 small">Mot de Passe</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-lock text-muted"></i></span>
                                <input type="password" name="password" class="form-control @error('password') is-invalid @enderror"
                                       required placeholder="••••••••">
                            </div>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="remember" id="remember">
                                <label class="form-check-label small" for="remember">Se souvenir de moi</label>
                            </div>
                            @if(Route::has('password.request'))
                            <a href="{{ route('password.request') }}" class="small text-decoration-none">Mot de passe oublié ?</a>
                            @endif
                        </div>
                        <button type="submit" class="btn btn-login text-white w-100 fw-500">
                            <i class="bi bi-box-arrow-in-right me-2"></i>Se connecter
                        </button>
                    </form>
                </div>
                <div class="card-footer text-center bg-light rounded-bottom py-3">
                    <small class="text-muted">
                        {{ \App\Models\AppSetting::get('institution_name', 'Système de Gestion des Congés') }}
                    </small>
                </div>
            </div>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
