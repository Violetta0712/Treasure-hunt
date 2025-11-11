// functions.js

// Confirmation before requesting a hint
function confirmHint(formId) {
    Swal.fire({
        title: 'Chcete získat nápovědu?',
        text: "Použití nápovědy vám může snížit skóre!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Ano, pokračovat',
        cancelButtonText: 'Ne, zpět'
    }).then((result) => {
        if (result.isConfirmed) {
            document.getElementById(formId).submit();
        }
    });
}

// Confirmation before giving up
function confirmGiveUp(formId) {
    Swal.fire({
        title: 'Opravdu se chcete vzdát?',
        text: "Tento úkol bude označen jako vyřešený.",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Ano, vzdát se',
        cancelButtonText: 'Ne, zpět'
    }).then((result) => {
        if (result.isConfirmed) {
            document.getElementById(formId).submit();
        }
    });
}
