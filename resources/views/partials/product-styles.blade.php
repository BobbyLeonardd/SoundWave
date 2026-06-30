<style>
    .product-card {
        transition: all 0.3s ease;
        border-radius: 15px;
        border: 1px solid #f0f0f0;
        background: #fff;
    }

    .product-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1) !important;
        border-color: #03e9f4;
    }

    .image-container {
        height: 220px;
        width: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        background-color: #f8f9fa;
        border-bottom: 1px solid #eee;
        overflow: hidden;
    }

    .image-container img {
        max-height: 180px;
        max-width: 85%;
        object-fit: contain;
        transition: transform 0.3s;
    }

    .product-card:hover .image-container img {
        transform: scale(1.1);
    }

    .product-card .card-title {
        font-size: 16px;
        font-weight: bold;
        min-height: 48px;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
        margin-bottom: 10px;
        color: #333;
        text-decoration: none;
    }

    .overlay-buttons {
        bottom: -50px;
        transition: all 0.3s;
        opacity: 0;
    }

    .product-card:hover .overlay-buttons {
        bottom: 15px;
        opacity: 1;
    }

    .product-action-button {
        width: 42px;
        height: 42px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border: 0;
        color: #cbd5e1 !important; /* Muted gray by default */
        transition: all 0.3s;
    }

    .product-action-button:hover,
    .product-action-button.wishlist-active {
        background-color: #111 !important;
        color: #ff4d6d !important; /* Red when hovered/active */
    }

    .product-action-button.wishlist-active i {
        color: #ff4d6d !important;
    }

    .add-cart-btn {
        transition: 0.3s;
        font-weight: 600;
        text-decoration: none;
    }

    .add-cart-btn:hover {
        background-color: #03e9f4;
        color: black;
        border-color: #03e9f4;
        box-shadow: 0 0 10px #03e9f4;
    }

    .product-preview-image {
        min-height: 320px;
        background: #f8f9fa;
    }

    .product-preview-image img {
        max-height: 280px;
        max-width: 90%;
        object-fit: contain;
    }

    /* Ultra Premium Hero Section */
    .catalog-hero {
        background: linear-gradient(135deg, #09090b 0%, #18181b 100%);
        color: #fff;
        border-radius: 0 0 40px 40px;
        position: relative;
        overflow: hidden;
        box-shadow: 0 20px 40px rgba(0,0,0,0.2);
        border-bottom: 1px solid rgba(255,255,255,0.05);
    }
    
    /* Animated Gradient Mesh / Orbs */
    .catalog-hero::before, .catalog-hero::after {
        content: '';
        position: absolute;
        border-radius: 50%;
        filter: blur(80px);
        z-index: 0;
        animation: floatOrb 10s infinite alternate ease-in-out;
    }

    .catalog-hero::before {
        width: 400px;
        height: 400px;
        background: rgba(3, 233, 244, 0.15); /* Cyan orb */
        top: -100px;
        left: -100px;
    }

    .catalog-hero::after {
        width: 500px;
        height: 500px;
        background: rgba(139, 92, 246, 0.15); /* Purple orb */
        bottom: -200px;
        right: -100px;
        animation-delay: -5s;
    }

    @keyframes floatOrb {
        0% { transform: translate(0, 0) scale(1); }
        100% { transform: translate(50px, 50px) scale(1.1); }
    }

    /* Decorative grid pattern */
    .hero-grid {
        position: absolute;
        top: 0; left: 0; right: 0; bottom: 0;
        background-image: 
            linear-gradient(rgba(255,255,255,0.03) 1px, transparent 1px),
            linear-gradient(90deg, rgba(255,255,255,0.03) 1px, transparent 1px);
        background-size: 30px 30px;
        z-index: 0;
        mask-image: radial-gradient(circle at center, black 40%, transparent 80%);
        -webkit-mask-image: radial-gradient(circle at center, black 40%, transparent 80%);
    }

    .catalog-hero .container {
        position: relative;
        z-index: 1;
        padding-top: 5rem !important;
        padding-bottom: 5rem !important;
    }

    .hero-title {
        font-size: 3.5rem;
        font-weight: 800;
        letter-spacing: -1px;
        background: linear-gradient(to right, #ffffff, #94a3b8);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        margin-bottom: 1rem;
    }

    .hero-subtitle {
        font-size: 1.15rem;
        color: #94a3b8;
        max-width: 600px;
        line-height: 1.6;
    }

    .btn-wishlist-hero {
        background: rgba(255,255,255,0.05);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255,255,255,0.1);
        color: #fff;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .btn-wishlist-hero:hover {
        background: rgba(255,255,255,0.15);
        color: #fff;
        transform: translateY(-3px);
        box-shadow: 0 10px 25px rgba(0,0,0,0.3);
        border-color: rgba(255,255,255,0.2);
    }

    /* Modern Category Pills */
    .filter-pill {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        color: #64748b;
        padding: 10px 24px;
        border-radius: 50px;
        font-weight: 600;
        font-size: 14px;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        text-decoration: none;
        box-shadow: 0 2px 4px rgba(0,0,0,0.02);
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }

    .filter-pill:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 16px rgba(3, 233, 244, 0.15);
        border-color: #03e9f4;
        color: #03e9f4;
    }

    .filter-pill.active {
        background: linear-gradient(135deg, #03e9f4 0%, #02b6c0 100%);
        color: #000;
        border: none;
        box-shadow: 0 8px 16px rgba(3, 233, 244, 0.3);
    }

    .pill-container {
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
        padding-bottom: 10px;
    }

    .catalog-results {
        scroll-margin-top: 110px;
    }

    .empty-state {
        border: 1px dashed #d8dde3;
        background: #fff;
        border-radius: 16px;
    }
</style>
