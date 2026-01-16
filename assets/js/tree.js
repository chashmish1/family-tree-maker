/**
 * Family Tree Builder - JavaScript
 * Modal management and interactive features
 */

// Modal functions
function showModal(modalId) {
    const modal = document.getElementById(modalId);
    if (modal) {
        modal.classList.add('active');
    }
}

function closeModal(modalId) {
    const modal = document.getElementById(modalId);
    if (modal) {
        modal.classList.remove('active');
    }
}

// Close modal when clicking outside
window.addEventListener('click', function(event) {
    if (event.target.classList.contains('modal')) {
        event.target.classList.remove('active');
    }
});

// Create tree modal
function showCreateTreeModal() {
    showModal('createTreeModal');
}

// Edit tree modal
function showEditTreeModal(treeId, treeName) {
    document.getElementById('edit_tree_id').value = treeId;
    document.getElementById('edit_tree_name').value = treeName;
    showModal('editTreeModal');
}

// Delete tree confirmation
function confirmDeleteTree(treeId, treeName) {
    if (confirm(`Are you sure you want to delete "${treeName}"? This will permanently delete all family members and relationships in this tree.`)) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = '/trees/delete.php';
        
        const csrfToken = document.querySelector('input[name="csrf_token"]').value;
        
        const csrfInput = document.createElement('input');
        csrfInput.type = 'hidden';
        csrfInput.name = 'csrf_token';
        csrfInput.value = csrfToken;
        
        const treeIdInput = document.createElement('input');
        treeIdInput.type = 'hidden';
        treeIdInput.name = 'tree_id';
        treeIdInput.value = treeId;
        
        form.appendChild(csrfInput);
        form.appendChild(treeIdInput);
        document.body.appendChild(form);
        form.submit();
    }
}

// Delete member confirmation
function confirmDeleteMember(memberId, memberName, treeId) {
    document.getElementById('deleteMessage').textContent = 
        `Are you sure you want to delete "${memberName}"? This action cannot be undone.`;
    document.getElementById('delete_member_id').value = memberId;
    document.getElementById('delete_tree_id').value = treeId;
    showModal('deleteModal');
}

// Form validation helpers
function validateForm(formId) {
    const form = document.getElementById(formId);
    if (!form) return true;
    
    const requiredFields = form.querySelectorAll('[required]');
    let isValid = true;
    
    requiredFields.forEach(field => {
        if (!field.value.trim()) {
            field.style.borderColor = '#E74C3C';
            isValid = false;
        } else {
            field.style.borderColor = '#E0E0E0';
        }
    });
    
    return isValid;
}

// Auto-hide alerts after 5 seconds
document.addEventListener('DOMContentLoaded', function() {
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(alert => {
        setTimeout(() => {
            alert.style.transition = 'opacity 0.5s ease';
            alert.style.opacity = '0';
            setTimeout(() => alert.remove(), 500);
        }, 5000);
    });
});

// Prevent parent/spouse selection of same member
document.addEventListener('DOMContentLoaded', function() {
    const parentSelect = document.getElementById('parent_id');
    const spouseSelect = document.getElementById('spouse_id');
    
    if (parentSelect && spouseSelect) {
        parentSelect.addEventListener('change', function() {
            const selectedParent = this.value;
            Array.from(spouseSelect.options).forEach(option => {
                if (option.value === selectedParent && selectedParent !== '') {
                    option.disabled = true;
                    if (spouseSelect.value === selectedParent) {
                        spouseSelect.value = '';
                    }
                } else {
                    option.disabled = false;
                }
            });
        });
        
        spouseSelect.addEventListener('change', function() {
            const selectedSpouse = this.value;
            Array.from(parentSelect.options).forEach(option => {
                if (option.value === selectedSpouse && selectedSpouse !== '') {
                    option.disabled = true;
                    if (parentSelect.value === selectedSpouse) {
                        parentSelect.value = '';
                    }
                } else {
                    option.disabled = false;
                }
            });
        });
    }
});
