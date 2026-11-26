import Swal from 'sweetalert2';

const tema = {
    background: '#181c35',
    color: '#eceffd',
    confirmButtonColor: '#ff5d73',
    cancelButtonColor: '#2b3160',
};

// Confirmação de exclusão
document.addEventListener('submit', (e) => {
    const form = e.target;
    if (!form.dataset || !form.dataset.confirm) return;

    e.preventDefault();
    Swal.fire({
        ...tema,
        title: 'Tem certeza?',
        text: form.dataset.confirm,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Sim, excluir',
        cancelButtonText: 'Cancelar',
        reverseButtons: true,
    }).then((result) => {
        if (result.isConfirmed) form.submit();
    });
});

// Aviso de sucesso
function mostrarSucesso() {
    const el = document.getElementById('flash-sucesso');
    if (!el) return;
    const mensagem = el.dataset.mensagem;
    el.remove();

    Swal.fire({
        ...tema,
        toast: true,
        position: 'top-end',
        icon: 'success',
        title: mensagem,
        showConfirmButton: false,
        timer: 3000,
        timerProgressBar: true,
    });
}

document.addEventListener('DOMContentLoaded', mostrarSucesso);
document.addEventListener('livewire:navigated', mostrarSucesso);