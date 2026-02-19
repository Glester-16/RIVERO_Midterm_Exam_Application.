<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Anime Nexus | Midterm Exam</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        /* --- Modern Reset & Variables --- */
        :root {
            --bg-main: #09090b; /* Deeper dark background */
            --bg-card: #18181b; /* Slightly lighter card background */
            --accent: #8b5cf6;  /* Vivid purple accent */
            --accent-glow: rgba(139, 92, 246, 0.5);
            --text-primary: #f4f4f5;
            --text-secondary: #a1a1aa;
            --price-color: #34d399; /* Neon green for price */
        }
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Poppins', sans-serif; }
        body { background-color: var(--bg-main); color: var(--text-primary); padding: 40px 20px; min-height: 100vh; }
        .container { max-width: 1200px; margin: 0 auto; }
        
        /* --- Header & Search Section --- */
        .header { text-align: center; margin-bottom: 50px; }
        .header h1 { 
            font-size: 3rem; font-weight: 700; margin-bottom: 20px; 
            background: linear-gradient(to right, var(--accent), #3b82f6);
            -webkit-background-clip: text; -webkit-text-fill-color: transparent;
            letter-spacing: 1px;
        }
        .search-container { position: relative; max-width: 500px; margin: 0 auto; }
        #searchInput { 
            width: 100%; padding: 15px 25px; border-radius: 50px; 
            border: 2px solid #27272a; background: var(--bg-card); color: var(--text-primary); 
            font-size: 1rem; transition: all 0.3s ease; outline: none;
        }
        #searchInput:focus { border-color: var(--accent); box-shadow: 0 0 20px var(--accent-glow); }
        #searchInput::placeholder { color: var(--text-secondary); }

        /* --- Product Grid & Aesthetic Cards --- */
        .grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 30px; }
        
        .card { 
            background: var(--bg-card); border-radius: 20px; overflow: hidden; /* Keeps image inside corners */
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
            transition: transform 0.3s ease, box-shadow 0.3s ease; border: 1px solid #27272a;
            display: flex; flex-direction: column; /* Ensures footer aligns at bottom */
        }
        .card:hover { transform: translateY(-10px); box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.2), 0 10px 10px -5px var(--accent-glow); border-color: var(--accent); }
        
        /* Image Area */
        .card-image-container { height: 220px; overflow: hidden; position: relative; }
        .card-image { width: 100%; height: 100%; object-fit: cover; transition: transform 0.5s ease; }
        .card:hover .card-image { transform: scale(1.05); } /* Subtle zoom effect */

        /* Content Area */
        .card-content { padding: 25px; flex-grow: 1; display: flex; flex-direction: column; }
        
        .category-badge { 
            display: inline-block; background: rgba(139, 92, 246, 0.2); color: var(--accent); 
            padding: 6px 12px; border-radius: 8px; font-size: 0.75rem; font-weight: 600; 
            text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 15px; align-self: flex-start;
        }
        
        .product-name { font-size: 1.25rem; font-weight: 600; margin-bottom: 15px; line-height: 1.4; flex-grow: 1; }
        
        .card-footer { margin-top: auto; display: flex; justify-content: space-between; align-items: center; }
        .price { font-size: 1.5rem; color: var(--price-color); font-weight: 700; }
        .buy-btn { padding: 8px 16px; background: var(--accent); border: none; border-radius: 8px; color: white; font-weight: 600; cursor: pointer; transition: background 0.3s; }
        .buy-btn:hover { background: #7c3aed; }
    </style>
</head>
<body>

    <div class="container">
        <div class="header">
            <h1>Anime Nexus Collection</h1>
            <div class="search-container">
                <input type="text" id="searchInput" onkeyup="filterProducts()" placeholder="Search figures, props, etc...">
            </div>
        </div>

        <div class="grid" id="productGrid">
            @foreach($products as $product)
                <div class="card product-item">
                    <div class="card-image-container">
                        <img src="{{ $product['image'] }}" alt="{{ $product['name'] }}" class="card-image">
                    </div>
                    <div class="card-content">
                        <span class="category-badge category">{{ $product['category'] }}</span>
                        <h2 class="product-name name">{{ $product['name'] }}</h2>
                        <div class="card-footer">
                             <p class="price">{{ $product['price'] }}</p>
                             <button class="buy-btn">View</button>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <script>
        function filterProducts() {
            let input = document.getElementById('searchInput').value.toLowerCase();
            let cards = document.getElementsByClassName('product-item');

            for (let i = 0; i < cards.length; i++) {
                // We added 'name' and 'category' classes to the h2 and span for easier selection
                let title = cards[i].getElementsByClassName('name')[0].innerText.toLowerCase();
                let category = cards[i].getElementsByClassName('category')[0].innerText.toLowerCase();
                
                if (title.includes(input) || category.includes(input)) {
                    cards[i].style.display = "flex"; // Kept as flex to maintain card layout
                } else {
                    cards[i].style.display = "none";
                }
            }
        }
    </script>
</body>
</html>