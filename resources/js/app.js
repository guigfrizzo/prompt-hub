import './bootstrap';
import './profile-image';

function openModal(title, content) {
    const modal = document.getElementById('cardModal');
    document.getElementById('modalTitle').textContent = title;
    document.getElementById('modalContent').textContent = content;
    modal.classList.remove('hidden');
}

function closeModal() {
    const modal = document.getElementById('cardModal');
    modal.classList.add('hidden');
}

document.querySelectorAll('.card').forEach(card => {
    card.addEventListener('click', () => {
        const title = card.querySelector('.card-title').textContent;
        const content = card.querySelector('.card-content').textContent;
        openModal(title, content);
    });
});

document.querySelectorAll('.view-btn').forEach(button => {
    button.addEventListener('click', (event) => {
        event.stopPropagation(); // Prevents the card click event
        const card = button.closest('.card');
        const title = card.querySelector('.card-title').textContent;
        const content = card.querySelector('.card-content').textContent;
        openModal(title, content);
    });
});

document.getElementById('copyButton').addEventListener('click', () => {
    const content = document.getElementById('promptContent').textContent;
    navigator.clipboard.writeText(content).then(() => {
        alert('Conteúdo copiado para a área de transferência!');
    }).catch(err => {
        console.error('Erro ao copiar:', err);
    });
});
