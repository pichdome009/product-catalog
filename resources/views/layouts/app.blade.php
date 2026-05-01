<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product Catalog</title>
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;500;600;700&family=Epilogue:wght@300;400;500&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --bg:       #f7f5f2;
            --surface:  #ffffff;
            --surface2: #f0ede8;
            --border:   #e5e0d8;
            --border2:  #d0c8bc;
            --text:     #1a1714;
            --muted:    #8c8078;
            --muted2:   #6b6058;
            --accent:   #e85d26;
            --accent2:  #c44d1f;
            --green:    #2d7a4f;
            --amber:    #c47b1a;
            --red:      #c42b1a;
            --blue:     #1a4fc4;
        }

        body {
            background: var(--bg);
            color: var(--text);
            font-family: 'Epilogue', sans-serif;
            font-size: 14px;
            line-height: 1.6;
        }

        /* Top nav */
        .topnav {
            background: var(--text);
            padding: 0 40px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            height: 56px;
            position: sticky; top: 0; z-index: 100;
        }

        .nav-logo {
            font-family: 'Syne', sans-serif;
            font-weight: 700;
            font-size: 18px;
            color: #fff;
            text-decoration: none;
            letter-spacing: -0.5px;
        }

        .nav-logo span { color: var(--accent); }

        .nav-links { display: flex; gap: 4px; }

        .nav-link {
            color: rgba(255,255,255,0.55);
            text-decoration: none;
            font-size: 13px;
            padding: 6px 14px;
            border-radius: 6px;
            transition: all 0.15s;
            font-family: 'Syne', sans-serif;
            font-weight: 500;
        }
        .nav-link:hover { color: #fff; background: rgba(255,255,255,0.08); }
        .nav-link.active { color: #fff; background: var(--accent); }

        /* Wrapper */
        .wrapper { max-width: 1200px; margin: 0 auto; padding: 36px 24px 60px; }

        /* Page header */
        .page-hd {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            margin-bottom: 28px;
            padding-bottom: 20px;
            border-bottom: 1px solid var(--border);
        }

        .page-hd h1 {
            font-family: 'Syne', sans-serif;
            font-size: 28px;
            font-weight: 700;
            letter-spacing: -0.5px;
            color: var(--text);
        }

        .page-hd p {
            color: var(--muted);
            font-size: 13px;
            margin-top: 3px;
        }

        /* Buttons */
        .btn {
            display: inline-flex; align-items: center; gap: 7px;
            padding: 9px 20px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 500;
            font-family: 'Syne', sans-serif;
            border: none; cursor: pointer;
            text-decoration: none;
            transition: all 0.15s;
            white-space: nowrap;
        }

        .btn-primary {
            background: var(--accent);
            color: #fff;
        }
        .btn-primary:hover {
            background: var(--accent2);
            color: #fff;
            transform: translateY(-1px);
            box-shadow: 0 4px 16px rgba(232,93,38,0.3);
        }

        .btn-outline {
            background: transparent;
            color: var(--text);
            border: 1.5px solid var(--border2);
        }
        .btn-outline:hover { border-color: var(--text); background: rgba(0,0,0,0.03); }

        .btn-ghost {
            background: var(--surface2);
            color: var(--muted2);
            border: 1px solid var(--border);
        }
        .btn-ghost:hover { background: var(--border); color: var(--text); }

        .btn-danger {
            background: rgba(196,43,26,0.08);
            color: var(--red);
            border: 1px solid rgba(196,43,26,0.2);
        }
        .btn-danger:hover { background: rgba(196,43,26,0.15); }

        .btn-sm { padding: 5px 12px; font-size: 12px; }
        .btn-xs { padding: 4px 10px; font-size: 11px; }

        /* Stats */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 16px;
            margin-bottom: 28px;
        }

        .stat-card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 18px 20px;
        }

        .stat-label {
            font-size: 11px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.7px;
            color: var(--muted);
            font-family: 'Syne', sans-serif;
        }

        .stat-value {
            font-size: 28px;
            font-weight: 700;
            font-family: 'Syne', sans-serif;
            line-height: 1.1;
            margin-top: 8px;
        }

        /* Filter bar */
        .filter-bar {
            display: flex;
            gap: 10px;
            margin-bottom: 24px;
            flex-wrap: wrap;
        }

        .filter-input, .filter-select {
            height: 38px;
            background: var(--surface);
            border: 1.5px solid var(--border);
            border-radius: 8px;
            padding: 0 14px;
            font-size: 13px;
            color: var(--text);
            font-family: 'Epilogue', sans-serif;
            outline: none;
            transition: border 0.15s, box-shadow 0.15s;
        }
        .filter-input { flex: 1; min-width: 200px; }
        .filter-input::placeholder { color: var(--muted); }
        .filter-input:focus, .filter-select:focus {
            border-color: var(--accent);
            box-shadow: 0 0 0 3px rgba(232,93,38,0.1);
        }

        /* Product grid */
        .product-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
            gap: 20px;
            margin-bottom: 28px;
        }

        .product-card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 14px;
            overflow: hidden;
            transition: all 0.2s;
            position: relative;
        }
        .product-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 30px rgba(0,0,0,0.1);
            border-color: var(--border2);
        }

        .product-img-wrap {
            width: 100%;
            height: 200px;
            background: var(--surface2);
            position: relative;
            overflow: hidden;
        }

        .product-img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.3s;
        }
        .product-card:hover .product-img { transform: scale(1.04); }

        .product-no-img {
            width: 100%;
            height: 100%;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            color: var(--muted);
            font-size: 32px;
            gap: 8px;
        }
        .product-no-img span { font-size: 12px; font-family: 'Syne', sans-serif; }

        .status-ribbon {
            position: absolute;
            top: 12px; right: 12px;
            padding: 3px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
            font-family: 'Syne', sans-serif;
        }
        .ribbon-active { background: rgba(45,122,79,0.15); color: var(--green); border: 1px solid rgba(45,122,79,0.25); }
        .ribbon-inactive { background: rgba(140,128,120,0.15); color: var(--muted2); border: 1px solid var(--border); }

        .stock-ribbon {
            position: absolute;
            top: 12px; left: 12px;
            padding: 3px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
            font-family: 'Syne', sans-serif;
        }
        .stock-out { background: rgba(196,43,26,0.12); color: var(--red); border: 1px solid rgba(196,43,26,0.2); }
        .stock-low { background: rgba(196,123,26,0.12); color: var(--amber); border: 1px solid rgba(196,123,26,0.2); }

        .product-body { padding: 16px; }

        .product-category {
            font-size: 11px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.7px;
            color: var(--accent);
            font-family: 'Syne', sans-serif;
            margin-bottom: 4px;
        }

        .product-name {
            font-family: 'Syne', sans-serif;
            font-weight: 600;
            font-size: 15px;
            color: var(--text);
            line-height: 1.3;
            margin-bottom: 6px;
            text-transform: capitalize;
        }

        .product-desc {
            font-size: 12px;
            color: var(--muted);
            line-height: 1.5;
            margin-bottom: 12px;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .product-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-top: 12px;
            border-top: 1px solid var(--border);
        }

        .product-price {
            font-family: 'Syne', sans-serif;
            font-size: 18px;
            font-weight: 700;
            color: var(--accent);
        }

        .product-stock {
            font-size: 12px;
            color: var(--muted);
        }

        .product-actions {
            display: flex;
            gap: 6px;
            margin-top: 12px;
        }

        /* Alert */
        .alert-success {
            background: #f0fdf4;
            border: 1.5px solid #bbf7d0;
            color: var(--green);
            border-radius: 10px;
            padding: 12px 16px;
            font-size: 13px;
            margin-bottom: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .close-btn { background: none; border: none; cursor: pointer; font-size: 18px; opacity: 0.6; }
        .close-btn:hover { opacity: 1; }

        .alert-errors {
            background: #fff1f2;
            border: 1.5px solid #fecdd3;
            border-radius: 10px;
            padding: 14px 16px;
            margin-bottom: 24px;
        }
        .alert-errors p { color: var(--red); font-size: 13px; margin: 2px 0; }

        /* Form card */
        .form-card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 16px;
            max-width: 680px;
            overflow: hidden;
        }

        .form-card-header {
            padding: 20px 28px;
            border-bottom: 1px solid var(--border);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .form-card-header h2 {
            font-family: 'Syne', sans-serif;
            font-size: 17px;
            font-weight: 700;
        }

        .form-card-body { padding: 28px; }

        /* Fields */
        .grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 18px; }
        .grid-3 { display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 18px; }

        .field { margin-bottom: 18px; }

        .field > label {
            display: block;
            font-size: 11px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.7px;
            color: var(--muted2);
            font-family: 'Syne', sans-serif;
            margin-bottom: 7px;
        }

        .field input,
        .field select,
        .field textarea {
            width: 100%;
            background: var(--bg);
            border: 1.5px solid var(--border);
            border-radius: 8px;
            padding: 10px 13px;
            font-size: 14px;
            color: var(--text);
            font-family: 'Epilogue', sans-serif;
            outline: none;
            transition: border 0.15s, box-shadow 0.15s;
        }

        .field input::placeholder,
        .field textarea::placeholder { color: var(--muted); }

        .field input:focus,
        .field select:focus,
        .field textarea:focus {
            border-color: var(--accent);
            box-shadow: 0 0 0 3px rgba(232,93,38,0.1);
            background: #fff;
        }

        .field input.err,
        .field select.err,
        .field textarea.err {
            border-color: var(--red);
            box-shadow: 0 0 0 3px rgba(196,43,26,0.08);
        }

        .field textarea { resize: vertical; min-height: 100px; }
        .field-error { color: var(--red); font-size: 12px; margin-top: 5px; }
        .required { color: var(--accent); margin-left: 2px; }

        .section-sep {
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.9px;
            color: var(--muted);
            font-family: 'Syne', sans-serif;
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 20px;
            margin-top: 6px;
        }
        .section-sep::after { content: ''; flex: 1; height: 1px; background: var(--border); }

        /* Upload zone */
        .upload-zone {
            border: 2px dashed var(--border2);
            border-radius: 12px;
            padding: 32px 20px;
            text-align: center;
            cursor: pointer;
            transition: all 0.2s;
            position: relative;
            background: var(--bg);
        }
        .upload-zone:hover { border-color: var(--accent); background: rgba(232,93,38,0.03); }
        .upload-zone input[type="file"] {
            position: absolute; inset: 0; opacity: 0;
            cursor: pointer; width: 100%; height: 100%;
        }
        .upload-icon { font-size: 32px; margin-bottom: 10px; }
        .upload-text { color: var(--muted2); font-size: 13px; }
        .upload-text strong { color: var(--accent); }
        .upload-hint { color: var(--muted); font-size: 11px; margin-top: 5px; }

        .preview-box {
            display: none;
            margin-top: 14px;
            align-items: center;
            gap: 14px;
            padding: 12px;
            background: var(--surface2);
            border-radius: 10px;
            border: 1px solid var(--border);
        }

        .preview-box img {
            width: 72px; height: 72px;
            border-radius: 8px;
            object-fit: cover;
            border: 1px solid var(--border);
        }

        .preview-info { text-align: left; }
        .preview-name { font-size: 13px; font-weight: 500; color: var(--text); }
        .preview-size { font-size: 11px; color: var(--muted); margin-top: 2px; }

        .current-img {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 12px;
            background: var(--surface2);
            border-radius: 10px;
            border: 1px solid var(--border);
            margin-bottom: 12px;
        }
        .current-img img {
            width: 64px; height: 64px;
            border-radius: 8px;
            object-fit: cover;
        }
        .current-img-info { font-size: 12px; color: var(--muted); }
        .current-img-info strong { display: block; color: var(--text); font-size: 13px; margin-bottom: 2px; }

        /* Toggle switch (status) */
        .toggle-row {
            display: flex;
            gap: 10px;
        }
        .toggle-opt {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 10px;
            border: 1.5px solid var(--border);
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.15s;
            color: var(--muted2);
            font-size: 13px;
            font-family: 'Syne', sans-serif;
            font-weight: 500;
        }
        .toggle-opt input { display: none; }
        .toggle-opt:has(input:checked) { border-color: var(--accent); background: rgba(232,93,38,0.06); color: var(--accent); }

        /* Pagination */
        .pagination-wrap {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 18px 0 0;
            border-top: 1px solid var(--border);
        }
        .pagination-info { font-size: 12px; color: var(--muted); }
        .pagination-links { display: flex; gap: 4px; }
        .page-btn {
            min-width: 34px; height: 34px;
            display: inline-flex; align-items: center; justify-content: center;
            border: 1.5px solid var(--border);
            border-radius: 7px;
            font-size: 13px; color: var(--muted2);
            text-decoration: none;
            font-family: 'Syne', sans-serif;
            font-weight: 500;
            transition: all 0.15s;
        }
        .page-btn:hover { border-color: var(--border2); color: var(--text); }
        .page-btn.active { background: var(--accent); border-color: var(--accent); color: #fff; }
        .page-btn.disabled { opacity: 0.35; pointer-events: none; }

        /* Empty state */
        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: var(--muted);
        }
        .empty-icon { font-size: 48px; margin-bottom: 14px; opacity: 0.4; }
        .empty-state h3 { font-family: 'Syne', sans-serif; font-size: 16px; color: var(--muted2); margin-bottom: 6px; }
        .empty-state p { font-size: 13px; }
    </style>
</head>
<body>

<!-- Top Nav -->
<nav class="topnav">
    <a href="{{ route('products.index') }}" class="nav-logo">
        CATALO<span>G</span>
    </a>
    <div class="nav-links">
        <a href="{{ route('products.index') }}"
           class="nav-link {{ request()->routeIs('products.index') ? 'active' : '' }}">
            All Products
        </a>
        <a href="{{ route('products.create') }}"
           class="nav-link {{ request()->routeIs('products.create') ? 'active' : '' }}">
            + Add Product
        </a>
    </div>
</nav>

<div class="wrapper">
    @yield('content')
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const input    = document.querySelector('input[type="file"][name="image"]');
    const box      = document.getElementById('preview-box');
    const img      = document.getElementById('preview-img');
    const nameEl   = document.getElementById('preview-name');
    const sizeEl   = document.getElementById('preview-size');

    if (input && box && img) {
        input.addEventListener('change', function () {
            const file = this.files[0];
            if (!file) return;
            const reader = new FileReader();
            reader.onload = e => {
                img.src = e.target.result;
                nameEl.textContent = file.name;
                sizeEl.textContent = (file.size / 1024).toFixed(1) + ' KB';
                box.style.display = 'flex';
            };
            reader.readAsDataURL(file);
        });
    }
});
</script>
</body>
</html>