
function segnaErrore(campo, msg) {
    campo.classList.add('errore');
    let span = campo.parentNode.querySelector('.msg-errore');
    if (!span) {
        span = document.createElement('span');
        span.className = 'msg-errore';
        span.style.cssText = 'color:#c53030;font-size:0.8rem;margin-top:2px;';
        campo.parentNode.appendChild(span);
    }
    span.textContent = msg;
}

function rimuoviErrore(campo) {
    campo.classList.remove('errore');
    const span = campo.parentNode.querySelector('.msg-errore');
    if (span) span.remove();
}


function emailValida(email) {
    return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
}

const formLogin = document.getElementById('form-login');
if (formLogin) {
    formLogin.addEventListener('submit', function (e) {
        let ok = true;

        const email = document.getElementById('login-email');
        const pass  = document.getElementById('login-pass');

        rimuoviErrore(email);
        rimuoviErrore(pass);

        if (!email.value.trim()) {
            segnaErrore(email, "L'email è obbligatoria.");
            ok = false;
        } else if (!emailValida(email.value.trim())) {
            segnaErrore(email, "Inserisci un'email valida (es. nome@dominio.it).");
            ok = false;
        }

        if (!pass.value) {
            segnaErrore(pass, 'La password è obbligatoria.');
            ok = false;
        }

        if (!ok) {
            e.preventDefault();
            alert('Correggi i campi evidenziati prima di procedere.');
        }
    });
}

const formRegistra = document.getElementById('form-registra');
if (formRegistra) {
    formRegistra.addEventListener('submit', function (e) {
        let ok = true;

        const nome  = document.getElementById('reg-nome');
        const email = document.getElementById('reg-email');
        const pass  = document.getElementById('reg-pass');

        rimuoviErrore(nome);
        rimuoviErrore(email);
        rimuoviErrore(pass);

        if (!nome.value.trim()) {
            segnaErrore(nome, 'Il nome è obbligatorio.');
            ok = false;
        }

        if (!email.value.trim()) {
            segnaErrore(email, "L'email è obbligatoria.");
            ok = false;
        } else if (!emailValida(email.value.trim())) {
            segnaErrore(email, "Inserisci un'email valida (es. nome@dominio.it).");
            ok = false;
        }

        if (!pass.value) {
            segnaErrore(pass, 'La password è obbligatoria.');
            ok = false;
        } else if (pass.value.length < 6) {
            segnaErrore(pass, 'La password deve avere almeno 6 caratteri.');
            ok = false;
        }

        if (!ok) {
            e.preventDefault();
            alert('Correggi i campi evidenziati prima di procedere.');
        }
    });
}

const formViaggio = document.getElementById('form-viaggio');
if (formViaggio) {
    formViaggio.addEventListener('submit', function (e) {
        let ok = true;

        const dest = document.getElementById('destinazione');
        const data = document.getElementById('data_viaggio');

        rimuoviErrore(dest);
        rimuoviErrore(data);

        if (!dest.value.trim()) {
            segnaErrore(dest, 'Inserisci la destinazione.');
            ok = false;
        }

        if (!data.value) {
            segnaErrore(data, 'Seleziona la data del viaggio.');
            ok = false;
        }

        if (!ok) {
            e.preventDefault();
            alert('Compila i campi obbligatori prima di salvare.');
        }
    });
}

function toggleForm() {
    const wrapper = document.getElementById('form-viaggio-wrapper');
    const icona   = document.getElementById('toggle-icona');
    if (!wrapper) return;

    if (wrapper.style.display === 'none') {
        wrapper.style.display = 'block';
        if (icona) icona.textContent = '▼';
    } else {
        wrapper.style.display = 'none';
        if (icona) icona.textContent = '▶';
    }
}

function mostraForm(quale) {
    const login    = document.getElementById('form-login');
    const registra = document.getElementById('form-registra');
    const btnLogin = document.getElementById('btn-login');
    const btnReg   = document.getElementById('btn-registra');

    if (!login || !registra) return;

    if (quale === 'login') {
        login.style.display       = 'flex';
        login.style.flexDirection = 'column';
        registra.style.display    = 'none';
        btnLogin.classList.add('active');
        btnReg.classList.remove('active');
    } else {
        registra.style.display       = 'flex';
        registra.style.flexDirection = 'column';
        login.style.display          = 'none';
        btnReg.classList.add('active');
        btnLogin.classList.remove('active');
    }
}
