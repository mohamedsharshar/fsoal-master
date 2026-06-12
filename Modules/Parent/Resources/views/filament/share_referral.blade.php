<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Share on Social Media</title>
    <!-- Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .share-container {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 1rem;
            padding: 1rem;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
        }
        
        .share-text {
            color: #374151;
            font-weight: 500;
            margin-bottom: 0.5rem;
        }
        
        .share-buttons {
            display: flex;
            flex-wrap: wrap;
            gap: 0.75rem;
            justify-content: center;
        }
        
        .share-button {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 50px;
            height: 50px;
            border-radius: 50%;
            color: #fff;
            text-decoration: none;
            transition: all 0.3s ease;
            font-size: 1.5rem;
            box-shadow: 0 2px 4px rgba(0,0,0,0.2);
        }
        
        .share-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0,0,0,0.3);
        }
        
        .whatsapp {
            background-color: #22c55e;
        }
        
        .whatsapp:hover {
            background-color: #16a34a;
        }
        
        .facebook {
            background-color: #2563eb;
        }
        
        .facebook:hover {
            background-color: #1d4ed8;
        }
        
        .email {
            background-color: #eab308;
        }
        
        .email:hover {
            background-color: #ca8a04;
        }
        
        .copy-link {
            background-color: #374151;
            border: none;
            cursor: pointer;
        }
        
        .copy-link:hover {
            background-color: #1f2937;
        }
        
        .tooltip {
            position: relative;
        }
        
        .tooltip-text {
            visibility: hidden;
            width: 120px;
            background-color: #555;
            color: #fff;
            text-align: center;
            border-radius: 6px;
            padding: 5px;
            position: absolute;
            z-index: 1;
            bottom: 125%;
            left: 50%;
            margin-left: -60px;
            opacity: 0;
            transition: opacity 0.3s;
            font-size: 0.8rem;
        }
        
        .tooltip:hover .tooltip-text {
            visibility: visible;
            opacity: 1;
        }
    </style>
</head>
<body>
    <div class="share-container">
        <p class="share-text">
            Choose platform to share
        </p>

        <div class="share-buttons">
            <!-- WhatsApp -->
            <a href="https://wa.me/?text=Join me on this platform! Check out this link: https://example.com"
               target="_blank"
               class="share-button whatsapp tooltip">
               <i class="fab fa-whatsapp"></i>
               <span class="tooltip-text">Share on WhatsApp</span>
            </a>

            <!-- Facebook -->
            <a href="https://www.facebook.com/sharer/sharer.php?u=https://example.com"
               target="_blank"
               class="share-button facebook tooltip">
               <i class="fab fa-facebook-f"></i>
               <span class="tooltip-text">Share on Facebook</span>
            </a>

            <!-- Email -->
            <a href="mailto:?subject=Join me!&body=Join me on this platform! Check out this link: https://example.com"
               class="share-button email tooltip">
               <i class="far fa-envelope"></i>
               <span class="tooltip-text">Share via Email</span>
            </a>

            <!-- Copy Link -->
            <button onclick="navigator.clipboard.writeText('https://example.com'); alert('Link copied to clipboard!')"
                    class="share-button copy-link tooltip">
               <i class="far fa-copy"></i>
               <span class="tooltip-text">Copy link</span>
            </button>
        </div>
    </div>
</body>
</html>