@extends('layouts.app')

@section('content')
<style>
    body {
        background: url('https://images.unsplash.com/photo-1508780709619-79562169bc64?ixlib=rb-4.0.3&auto=format&fit=crop&w=1470&q=80');
        background-size: cover;
        background-position: center;
        font-family: 'Poppins', sans-serif;
    }

    .forgot-password-container {
        background-color: rgba(255, 255, 255, 0.8);
        padding: 40px;
        border-radius: 15px;
        max-width: 400px;
        margin: 80px auto;
        color: #333;
        box-shadow: 0 8px 16px rgba(0,0,0,0.3);
        animation: fadeInDown 1s ease;
    }

    .forgot-password-container h2 {
        text-align: center;
        margin-bottom: 30px;
        font-weight: bold;
        color: #2e8b57;
    }

    .btn-primary {
        background-color: #2e8b57;
        color: #fff;
        border: none;
    }

    .btn-primary:hover {
        background-color: #246b45;
        color: #fff;
    }

    @keyframes fadeInDown {
        0% {
            opacity: 0;
            transform: translateY(-50px);
        }
        100% {
            opacity: 1;
            transform: translateY(0);
        }
    }
</style>

<div class="forgot-password-container">
    <h2>Mot de passe oublié</h2>
    <form method="POST" action="{{ route('password.email') }}">
        @csrf
        <div class="mb-3">
            <label for="email" class="form-label">Adresse Email</label>
            <input type="email" name="email" id="email" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-primary w-100">Envoyer le lien de réinitialisation</button>
    </form>
</div>
@endsection
