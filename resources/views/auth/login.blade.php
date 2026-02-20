<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Login CMS</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">

    <!-- ICONS GOOGLE -->
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet" />
</head>

<body>

    <section id="sec-login" class="section">
        <div class="container h100">
            <div class="content w100 h100">
                <img src="{{asset('images/logo-izs-fc.webp')}}" alt="Logo Izzati" width="250">
                <form action="/login" method="post" class="login-form">
                    <span>Log into CMS</span>
                    <div class="username-wr wrapper">
                        <label for="username-input">Username</label>
                        <input type="text" class="username-input" id="username-input" required>
                    </div>
                    <div class="password-wr wrapper">
                        <label for="password-input">Password</label>
                        <input type="password" class="password-input" id="password-input" required>
                        <span class="see-hide">See</span>
                    </div>
                    <button type="submit" id="login-btn" disabled>
                        <span class="btn-text">Login</span>
                        <span class="loader hidden"></span>
                    </button>
                    <p class="error-msg hidden">
                        <span class="material-symbols-outlined">error</span>
                        <span class="error-text"></span>
                    </p>

                </form>
            </div>
        </div>
    </section>

    <script>
        document.addEventListener('DOMContentLoaded', () => {

            // VALIDATE INPUT
            const inputs = [...document.querySelectorAll('input')];
            const buttonSend = document.querySelector('#login-btn');

            const toggleLabel = (input, active) => {
                input.previousElementSibling?.classList.toggle('active', active);
            };

            const validateInputs = () => {
                return inputs.every(inp => {
                    if (inp.id === 'password-input') {
                        return inp.value.trim().length >= 8;
                    }
                    return inp.value.trim() !== '';
                });
            };

            inputs.forEach(input => {
                input.addEventListener('focus', () => {
                    toggleLabel(input, true);
                });

                input.addEventListener('blur', () => {
                    toggleLabel(input, input.value.trim() !== '');
                });

                input.addEventListener('input', () => {
                    const isValid = validateInputs();
                    buttonSend.classList.toggle('active', isValid);
                    buttonSend.disabled = !isValid;
                });
            });

            let seeHideBtn = document.querySelector('.see-hide');
            const usernameInput = document.querySelector('#username-input');
            const passwordInput = document.querySelector('#password-input');


            seeHideBtn.addEventListener('click', () => {
                seeHideBtn.innerText === 'SEE' ? (seeHideBtn.innerText = 'HIDE', passwordInput.type = 'text') : (seeHideBtn.innerText = 'SEE', passwordInput.type = 'password');
            })

            // LOGIN HANDLE

            const form = document.querySelector('.login-form');

            form.addEventListener('submit', (e) => {
                e.preventDefault();
                if (buttonSend.disabled) return;

                buttonSend.click();
            });


            buttonSend.addEventListener('click', () => {
                const btnText = buttonSend.querySelector('.btn-text');
                const loader = buttonSend.querySelector('.loader');
                hideError();

                btnText.classList.add('hidden');
                loader.classList.remove('hidden');
                buttonSend.disabled = true;

                const csrfToken = document.querySelector('meta[name="csrf-token"]').content;

                let data = new FormData();
                data.append('username', usernameInput.value);
                data.append('password', passwordInput.value);

                fetch('/kn-login', {
                        method: 'POST',
                        body: data,
                        headers: {
                            'X-CSRF-TOKEN': csrfToken,
                            'Accept': 'application/json'
                        }
                    })
                    .then(res => res.json())
                    .then(res => {
                        if (res.success) {
                            setTimeout(() => {
                                window.location.href = res.redirect;
                            }, 800);
                        } else {
                            setTimeout(() => {
                                showError(res.message || 'Username atau password salah');
                            }, 500);
                        }
                    })

                    .catch(() => {
                        errorMsg.textContent = 'Terjadi kesalahan server';
                    })
                    .finally(() => {
                        btnText.classList.remove('hidden');
                        loader.classList.add('hidden');
                        buttonSend.disabled = false;
                        // buttonSend.classList.add('active');
                    });
            });


            const showError = (message) => {
                const errorBox = document.querySelector('.error-msg');
                const errorText = errorBox.querySelector('.error-text');

                errorText.textContent = message;
                errorBox.classList.remove('hidden');
                errorBox.classList.add('show');
            };

            const hideError = () => {
                const errorBox = document.querySelector('.error-msg');
                errorBox.classList.remove('show');
            };



        });
    </script>

</body>

</html>