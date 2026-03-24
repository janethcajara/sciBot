class SciBot {
    constructor() {
        this.messages = [];
        this.context = {};
        this.initializeChatbot();
    }
    
    initializeChatbot() {
        this.addWelcomeMessage();
        this.setupEventListeners();
    }
    
    addWelcomeMessage() {
        this.addBotMessage("Hello! I'm SciBot, your science assistant. How can I help you today?");
    }
    
    setupEventListeners() {
        const sendButton = document.getElementById('sendMessage');
        const inputField = document.getElementById('chatInput');
        
        sendButton.addEventListener('click', () => this.sendMessage());
        inputField.addEventListener('keypress', (e) => {
            if (e.key === 'Enter') {
                this.sendMessage();
            }
        });
    }
    
    sendMessage() {
        const inputField = document.getElementById('chatInput');
        const message = inputField.value.trim();
        
        if (message) {
            this.addUserMessage(message);
            inputField.value = '';
            this.processMessage(message);
        }
    }
    
    addUserMessage(text) {
        this.addMessage(text, 'user');
    }
    
    addBotMessage(text) {
        this.addMessage(text, 'bot');
    }
    
    addMessage(text, sender) {
        const messagesContainer = document.getElementById('chatMessages');
        const messageDiv = document.createElement('div');
        messageDiv.className = `message ${sender}-message`;
        messageDiv.textContent = text;
        
        messagesContainer.appendChild(messageDiv);
        messagesContainer.scrollTop = messagesContainer.scrollHeight;
        
        this.messages.push({ text, sender, timestamp: new Date() });
    }
    
    async processMessage(message) {
        const lowerMessage = message.toLowerCase();
        
        // Science topics knowledge base
        const responses = {
            'biology': "Biology is the study of living organisms. Key topics include cell biology, genetics, evolution, and ecology.",
            'chemistry': "Chemistry studies matter and its properties. Topics include organic chemistry, inorganic chemistry, and biochemistry.",
            'physics': "Physics explores matter, energy, and their interactions. Areas include mechanics, thermodynamics, and quantum physics.",
            'astronomy': "Astronomy is the study of celestial objects. Topics include planets, stars, galaxies, and cosmology.",
            'help': "I can help with: Science topics, Research guidance, Study tips, Experiment ideas, and Science news.",
            'hello': "Hello! Ready to explore science? Ask me anything!",
            'hi': "Hi there! How can I assist with your science journey?"
        };
        
        // Find matching response
        let response = "I'm here to help with science topics! Try asking about biology, chemistry, physics, or astronomy.";
        
        for (const [keyword, reply] of Object.entries(responses)) {
            if (lowerMessage.includes(keyword)) {
                response = reply;
                break;
            }
        }
        
        // Simulate thinking delay
        await this.delay(1000);
        this.addBotMessage(response);
    }
    
    delay(ms) {
        return new Promise(resolve => setTimeout(resolve, ms));
    }
}

// Initialize chatbot when page loads
document.addEventListener('DOMContentLoaded', () => {
    window.scibot = new SciBot();
});