// Toggle chatbot visibility
function toggleChatbot() {
    const chatbotWindow = document.getElementById('chatbotWindow');
    chatbotWindow.style.display = chatbotWindow.style.display === 'flex' ? 'none' : 'flex';
}

// Close chatbot
function closeChatbot() {
    document.getElementById('chatbotWindow').style.display = 'none';
}

// Search functionality
function searchTopics() {
    const query = document.getElementById('searchInput').value;
    if (query.trim() === '') return;
    
    const container = document.getElementById('searchResults');
    container.innerHTML = '<p style="text-align: center;">Searching...</p>';
    
    fetch('api/search.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: 'query=' + encodeURIComponent(query)
    })
    .then(response => response.json())
    .then(data => {
        displaySearchResults(data);
    })
    .catch(error => {
        console.error('Error:', error);
        container.innerHTML = '<p class="no-results">Error searching. Please try again.</p>';
    });
}

function displaySearchResults(results) {
    const container = document.getElementById('searchResults');
    container.innerHTML = '';
    
    if (results.length === 0) {
        container.innerHTML = '<p class="no-results">No results found</p>';
        return;
    }
    
    results.forEach(result => {
        const div = document.createElement('div');
        div.className = 'search-result';
        div.innerHTML = `
            <h4>${result.icon} ${result.name}</h4>
            <p>${result.description}</p>
        `;
        div.onclick = () => window.location.href = `modules/${result.name.toLowerCase()}/`;
        container.appendChild(div);
    });
}

// Module navigation
function navigateToModule(moduleName) {
    window.location.href = `modules/${moduleName.toLowerCase()}/`;
}

// Form validation
function validateForm(formId) {
    const form = document.getElementById(formId);
    const inputs = form.querySelectorAll('input[required]');
    
    for (let input of inputs) {
        if (!input.value.trim()) {
            alert(`Please fill in the ${input.name} field`);
            input.focus();
            return false;
        }
    }
    
    return true;
}

// Initialize on page load
document.addEventListener('DOMContentLoaded', function() {
    // Auto-hide alerts
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(alert => {
        setTimeout(() => {
            alert.style.display = 'none';
        }, 5000);
    });
    
    // Enter key for search
    const searchInput = document.getElementById('searchInput');
    if (searchInput) {
        searchInput.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                searchTopics();
            }
        });
    }
});