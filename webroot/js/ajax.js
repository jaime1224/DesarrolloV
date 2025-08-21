function assign(data) {
    document.getElementById('email').innerText = data.email
    document.getElementById('method').innerText = data.method
}


function setCookie() {
    // example of setting a cookie in js
    document.cookie = "username=John Doe; expires=Thu, 18 Dec 2056 12:00:00 UTC; path=/";
}

async function get() {
    const res = await fetch('/posts/ajax?token=bbbb&method=get', {
        method: 'get',
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'Accept': 'application/json'
        }
    })

    const data = await res.json();

    assign(data);

    console.log(data);
}

async function post() {
    const res = await fetch('/posts/ajax?method=post', {
        method: 'post',
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'Authorization': 'Token aaaa',
            'Accept': 'application/json',
            'X-CSRF-Token': csrfToken
        }
    })

    const data = await res.json();

    assign(data);

    console.log(data);
}
// JS personalizado para ampliar comportamiento si se desea
document.addEventListener('DOMContentLoaded', function () {
    const carousel = document.querySelector('#welcomeCarousel');
    if (carousel) {
        // Reiniciar automáticamente cada 10 segundos está definido por `data-bs-interval`
        // Aquí puedes añadir lógica personalizada si deseas pausar al pasar el mouse, etc.
    }
});

 $('#myCarousel').carousel({
    interval: 3000,
 })

