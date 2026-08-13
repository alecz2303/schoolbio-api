<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1"
    >

    <title>
        Iniciar sesión - SchoolBio
    </title>

    <style>
        * {
            box-sizing: border-box;
        }

        html,
        body {
            margin: 0;
            min-height: 100%;
        }

        body {
            min-height: 100vh;

            display: grid;
            place-items: center;

            padding: 30px;

            font-family:
                Inter,
                "Segoe UI",
                Arial,
                sans-serif;

            background:
                radial-gradient(
                    circle at top left,
                    rgba(59,130,246,.18),
                    transparent 35%
                ),
                radial-gradient(
                    circle at bottom right,
                    rgba(124,58,237,.16),
                    transparent 35%
                ),
                #f8fafc;

            color: #0f172a;
        }

        .login-shell {
            width: 100%;
            max-width: 1020px;

            display: grid;
            grid-template-columns:
                minmax(0, 1.1fr)
                minmax(380px, .9fr);

            background: white;

            border:
                1px solid #e2e8f0;

            border-radius: 28px;

            overflow: hidden;

            box-shadow:
                0 30px 80px
                rgba(15,23,42,.12);
        }

        .login-brand {
            min-height: 600px;

            padding: 55px;

            display: flex;
            flex-direction: column;
            justify-content: space-between;

            color: white;

            background:
                linear-gradient(
                    145deg,
                    #0f172a,
                    #172554 55%,
                    #312e81
                );
        }

        .brand-top {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .brand-mark {
            width: 52px;
            height: 52px;

            border-radius: 16px;

            display: grid;
            place-items: center;

            font-size: 22px;
            font-weight: 900;

            background:
                linear-gradient(
                    135deg,
                    #3b82f6,
                    #8b5cf6
                );

            box-shadow:
                0 12px 28px
                rgba(59,130,246,.35);
        }

        .brand-name {
            font-size: 23px;
            font-weight: 850;
        }

        .brand-subtitle {
            margin-top: 3px;

            color: #a5b4fc;

            font-size: 12px;
        }

        .brand-message {
            max-width: 440px;
        }

        .brand-message h1 {
            margin: 0;

            font-size: 42px;
            line-height: 1.08;

            letter-spacing: -1.8px;
        }

        .brand-message p {
            margin: 18px 0 0;

            max-width: 400px;

            color: #cbd5e1;

            font-size: 15px;
            line-height: 1.7;
        }

        .brand-footer {
            color: #94a3b8;

            font-size: 11px;
        }

        .login-panel {
            padding: 55px 50px;

            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .login-title {
            margin: 0;

            font-size: 30px;
            font-weight: 850;

            letter-spacing: -1px;
        }

        .login-description {
            margin-top: 8px;

            color: #64748b;

            font-size: 14px;
        }

        .form {
            margin-top: 35px;
        }

        .field {
            margin-bottom: 19px;
        }

        .field label {
            display: block;

            margin-bottom: 8px;

            color: #475569;

            font-size: 12px;
            font-weight: 800;
        }

        .control {
            width: 100%;
            height: 48px;

            padding: 0 14px;

            border:
                1px solid #dbe3ee;

            border-radius: 12px;

            outline: none;

            font-size: 14px;

            transition: .15s ease;
        }

        .control:focus {
            border-color: #60a5fa;

            box-shadow:
                0 0 0 4px
                rgba(59,130,246,.10);
        }

        .remember-row {
            display: flex;
            align-items: center;
            gap: 8px;

            margin-bottom: 22px;

            color: #64748b;

            font-size: 12px;
        }

        .btn-login {
            width: 100%;
            height: 48px;

            border: 0;

            border-radius: 12px;

            cursor: pointer;

            color: white;

            font-size: 13px;
            font-weight: 850;

            background:
                linear-gradient(
                    135deg,
                    #2563eb,
                    #4f46e5
                );

            box-shadow:
                0 12px 25px
                rgba(37,99,235,.22);
        }

        .error-box {
            margin-top: 18px;

            padding: 12px 14px;

            border-radius: 11px;

            color: #b91c1c;
            background: #fef2f2;

            font-size: 12px;

            border:
                1px solid #fecaca;
        }

        @media (max-width: 850px) {
            .login-shell {
                grid-template-columns: 1fr;
            }

            .login-brand {
                display: none;
            }

            .login-panel {
                padding: 40px 28px;
            }
        }
    </style>
</head>

<body>

<div class="login-shell">

    <section class="login-brand">

        <div class="brand-top">

            <div class="brand-mark">
                S
            </div>

            <div>

                <div class="brand-name">
                    SchoolBio
                </div>

                <div class="brand-subtitle">
                    Control biométrico escolar
                </div>

            </div>

        </div>


        <div class="brand-message">

            <h1>
                Asistencia escolar,
                más simple y confiable.
            </h1>

            <p>
                Administra alumnos, periodos,
                dispositivos y registros biométricos
                desde un solo lugar.
            </p>

        </div>


        <div class="brand-footer">
            SchoolBio Administration
        </div>

    </section>


    <section class="login-panel">

        <h2 class="login-title">
            Bienvenido
        </h2>

        <div class="login-description">
            Inicia sesión para acceder al panel administrativo.
        </div>


        <form
            method="POST"
            action="{{ route('login.store') }}"
            class="form"
        >

            @csrf

            <div class="field">

                <label>
                    Correo electrónico
                </label>

                <input
                    type="email"
                    name="email"
                    class="control"
                    value="{{ old('email') }}"
                    required
                    autofocus
                >

            </div>


            <div class="field">

                <label>
                    Contraseña
                </label>

                <input
                    type="password"
                    name="password"
                    class="control"
                    required
                >

            </div>


            <label class="remember-row">

                <input
                    type="checkbox"
                    name="remember"
                    value="1"
                >

                Mantener sesión iniciada

            </label>


            <button
                type="submit"
                class="btn-login"
            >
                Iniciar sesión
            </button>


            @if($errors->any())

                <div class="error-box">
                    {{ $errors->first() }}
                </div>

            @endif

        </form>

    </section>

</div>

</body>
</html>