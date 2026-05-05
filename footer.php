<style>
    .site-footer {
        background-color: #fff;
        padding: 50px 20px 30px;
        text-align: center;
        border-top: 1px solid #faedef;
        margin-top: 60px;
    }
    .site-footer h2 {
        font-family: 'Georgia', serif;
        color: #d4a373;
        letter-spacing: 3px;
        margin-top: 0;
        margin-bottom: 25px;
    }
    .social-links {
        display: flex;
        justify-content: center;
        align-items: center;
        flex-wrap: wrap;
        gap: 25px;
        margin-bottom: 30px;
    }
    .social-links a {
        color: #777;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        justify-content: center;
        width: 45px;
        height: 45px;
        border-radius: 50%;
        background-color: #fdfbfb;
        border: 1px solid #eee;
    }
    /* Efek melayang dan berubah warna saat di-hover */
    .social-links a:hover {
        color: white;
        background-color: #d4a373;
        border-color: #d4a373;
        transform: translateY(-5px);
        box-shadow: 0 5px 15px rgba(212, 163, 115, 0.4);
    }
    .footer-bottom {
        color: #aaa;
        font-size: 0.85em;
        border-top: 1px solid #f5f5f5;
        padding-top: 20px;
        max-width: 600px;
        margin: 0 auto;
    }
</style>

<footer class="site-footer">
    <h2>AURAQUINA</h2>
    <div class="social-links">
        
        <a href="https://instagram.com/auraquina" target="_blank" title="Instagram">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <rect x="2" y="2" width="20" height="20" rx="5" ry="5"></rect>
                <path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path>
                <line x1="17.5" y1="6.5" x2="17.51" y2="6.5"></line>
            </svg>
        </a>

        <a href="https://wa.me/6281288395949" target="_blank" title="WhatsApp">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"></path>
            </svg>
        </a>

        <a href="https://shopee.co.id/auraquina" target="_blank" title="Shopee">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"></path>
                <line x1="3" y1="6" x2="21" y2="6"></line>
                <path d="M16 10a4 4 0 0 1-8 0"></path>
            </svg>
        </a>

        <a href="https://tiktok.com/@auraquina_" target="_blank" title="TikTok">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M9 12a4 4 0 1 0 4 4V4a5 5 0 0 0 5 5"></path>
            </svg>
        </a>

    </div>
    <div class="footer-bottom">
        &copy; <?php echo date("Y"); ?> Auraquina. Elegansi dalam Setiap Balutan.<br>
        Bekasi, Jawa Barat, Indonesia.
    </div>
</footer>