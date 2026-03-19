// Sidebar toggle functionality
const sidebarToggle = document.getElementById('sidebarToggle');
const sidebar = document.querySelector('.sidebar');
const mainContent = document.querySelector('.main-content');

if (sidebarToggle) {
    sidebarToggle.addEventListener('click', () => {
        sidebar.classList.toggle('active');
        mainContent.classList.toggle('expanded');
    });
}

// Responsive sidebar
window.addEventListener('resize', () => {
    if (window.innerWidth <= 768) {
        sidebar.classList.remove('active');
        mainContent.classList.remove('expanded');
    } else {
        sidebar.classList.add('active');
        mainContent.classList.add('expanded');
    }
});

// Initialize sidebar state
if (window.innerWidth <= 768) {
    sidebar.classList.remove('active');
    mainContent.classList.remove('expanded');
}

// Table row click
document.querySelectorAll('.table tbody tr').forEach(row => {
    row.addEventListener('click', (e) => {
        // Check if click was on a button
        if (!e.target.closest('.btn-sm')) {
            row.style.backgroundColor = row.style.backgroundColor === '#f8f9fa' ? '' : '#f8f9fa';
        }
    });
});

// Message item click
document.querySelectorAll('.message-item').forEach(item => {
    item.addEventListener('click', (e) => {
        if (!e.target.closest('.btn-sm')) {
            item.style.backgroundColor = item.style.backgroundColor === '#e9ecef' ? '' : '#e9ecef';
        }
    });
});

// Form validation
document.querySelectorAll('form').forEach(form => {
    form.addEventListener('submit', (e) => {
        const requiredInputs = form.querySelectorAll('[required]');
        let isValid = true;
        
        requiredInputs.forEach(input => {
            if (!input.value.trim()) {
                isValid = false;
                input.style.borderColor = '#dc3545';
                input.parentElement.style.color = '#dc3545';
            }
        });
        
        if (!isValid) {
            e.preventDefault();
            alert('Por favor, preencha todos os campos obrigatórios.');
        }
    });
});

// Input focus effects
document.querySelectorAll('input, textarea, select').forEach(input => {
    input.addEventListener('focus', () => {
        input.style.borderColor = '#e94560';
    });
    
    input.addEventListener('blur', () => {
        if (input.hasAttribute('required') && !input.value.trim()) {
            input.style.borderColor = '#dc3545';
        } else {
            input.style.borderColor = '';
        }
    });
});

// Confirmation dialogs for delete actions
document.querySelectorAll('.btn-sm-danger').forEach(button => {
    button.addEventListener('click', (e) => {
        e.stopPropagation();
        const confirmed = confirm('Tem certeza que deseja excluir este item?');
        if (confirmed) {
            // Perform delete operation
            console.log('Item deleted');
        }
    });
});

// Notification click
const notificationIcon = document.querySelector('.notification-icon');
if (notificationIcon) {
    notificationIcon.addEventListener('click', () => {
        alert('Você tem 3 notificações não lidas');
    });
}

// User profile click
const userProfile = document.querySelector('.user-profile');
if (userProfile) {
    userProfile.addEventListener('click', () => {
        alert('Perfil do usuário');
    });
}