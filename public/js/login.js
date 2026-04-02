function validarLogin()
{
    let usuario = document.getElementById("email").value;
    if(usuario === "")
    {
        alert("Ingrese su usuario");
        return false;
    }

    let password = document.getElementById("password").value;
    if(password === "")
    {
        alert("Ingrese su contraseña");
        return false;
    }

    return true;
}

// Opcional: prevenir submit si hay campos vacíos
document.getElementById("loginForm").onsubmit = function() {
    return validarLogin();
};
