<style>
.whatsapp-container {
    position: fixed;
    bottom: 22px;
    right: 30px;
    display: none;
    z-index: 1000;
}

.whatsapp-bubble {
    background: #25D366;
    color: white;
    border-radius: 50px;
    padding: 12px 24px;
    display: flex;
    align-items: center;
    gap: 12px;
    text-decoration: none;
    box-shadow: 0 4px 15px rgba(37, 211, 102, 0.3);
    transition: all 0.3s ease;
}

.whatsapp-bubble:hover {
    background: #128C7E;
    transform: translateY(-3px);
    box-shadow: 0 6px 20px rgba(37, 211, 102, 0.4);
}

.status-indicator {
    width: 10px;
    height: 10px;
    background: #4CAF50;
    border-radius: 50%;
    animation: pulse 2s infinite;
}

@keyframes pulse {
    0% { opacity: 1; }
    50% { opacity: 0.5; }
    100% { opacity: 1; }
}
</style>

<div class="whatsapp-container">
        <a href="https://wa.me/94769933219"
           class="whatsapp-bubble"
           target="_blank"
           aria-label="Chat on WhatsApp">
        <i class="fab fa-whatsapp"></i>
        <span>Message us</span>
    </a>
</div>

