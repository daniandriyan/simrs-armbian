<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Klinik Cikao' ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root { --bs-primary: #0d6efd; --sidebar-width: 260px; }
        body { 
            font-family: 'Inter', sans-serif; 
            background: #f8f9fa; 
            margin: 0;
            padding: 0;
        }
        
        .sidebar { 
            width: var(--sidebar-width); 
            height: 100vh; 
            height: 100dvh; /* Dynamic viewport height for mobile */
            position: fixed; 
            top: 0;
            left: 0;
            background: #fff; 
            border-right: 1px solid #eee;
            transition: all 0.3s ease;
            z-index: 1000;
            overflow-y: auto;
            overflow-x: hidden;
            display: flex;
            flex-direction: column;
        }
        
        .sidebar.collapsed {
            margin-left: calc(-1 * var(--sidebar-width));
        }
        
        .sidebar-header {
            flex-shrink: 0;
            padding: 1.5rem;
            border-bottom: 1px solid #eee;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .sidebar-nav {
            flex: 1;
            overflow-y: auto;
            padding: 0.5rem 0;
        }
        
        .main-content { 
            margin-left: var(--sidebar-width); 
            padding: 2rem;
            transition: all 0.3s ease;
        }
        
        .main-content.expanded {
            margin-left: 0;
        }
        
        .nav-link { 
            padding: 0.8rem 1.5rem; 
            border-radius: 10px; 
            margin: 0.2rem 1rem; 
            color: #666;
            transition: all 0.2s;
            display: block;
        }
        
        .nav-link:hover {
            background: #f0f0f0;
        }
        
        .nav-link.active { 
            background: var(--bs-primary); 
            color: #fff;
        }
        
        .toggle-btn {
            position: fixed;
            top: 1rem;
            left: calc(var(--sidebar-width) + 1rem);
            z-index: 999;
            transition: all 0.3s ease;
            background: var(--bs-primary);
            color: white;
            border: none;
            width: 40px;
            height: 40px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .toggle-btn:hover {
            background: #0b5ed7;
        }
        
        .sidebar.collapsed + .main-content .toggle-btn {
            left: 1rem;
        }
        
        .sidebar-brand {
            font-size: 1.25rem;
            font-weight: 700;
            color: var(--bs-primary);
            margin: 0;
        }
        
        .nav-section {
            padding: 0.5rem 0;
        }
        
        .nav-section-title {
            font-size: 0.75rem;
            font-weight: 600;
            color: #999;
            text-transform: uppercase;
            padding: 0.5rem 1.5rem;
            letter-spacing: 0.5px;
            position: sticky;
            top: 0;
            background: #fff;
        }
        
        /* Scrollbar styling */
        .sidebar::-webkit-scrollbar,
        .sidebar-nav::-webkit-scrollbar {
            width: 6px;
        }
        
        .sidebar::-webkit-scrollbar-track,
        .sidebar-nav::-webkit-scrollbar-track {
            background: #f1f1f1;
        }
        
        .sidebar::-webkit-scrollbar-thumb,
        .sidebar-nav::-webkit-scrollbar-thumb {
            background: #888;
            border-radius: 5px;
        }
        
        .sidebar::-webkit-scrollbar-thumb:hover,
        .sidebar-nav::-webkit-scrollbar-thumb:hover {
            background: #555;
        }
    </style>
</head>
<body>
    <!-- Toggle Button -->
    <button class="toggle-btn" onclick="toggleSidebar()" title="Toggle Sidebar">
        <i class="bi bi-list"></i>
    </button>
    
    <!-- Sidebar -->
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <h5 class="sidebar-brand text-primary">🏥 Klinik Cikao</h5>
        </div>
        <nav class="sidebar-nav" id="sidebar-nav">
            <?php 
            $menu = $GLOBALS['app']->moduleManager->getSidebarMenu();
            foreach($menu as $m): 
            ?>
                <div class="nav-section">
                    <div class="nav-section-title">📁 <?= $m['name'] ?></div>
                    <?php foreach($m['items'] as $item): ?>
                        <a href="<?= $item['url'] ?>" class="nav-link <?= (strpos($_SERVER['REQUEST_URI'], $item['url']) !== false) ? 'active' : '' ?>">
                            <i class="bi <?= $m['icon'] ?> me-2"></i> <?= $item['label'] ?>
                        </a>
                    <?php endforeach; ?>
                </div>
            <?php endforeach; ?>
        </nav>
    </aside>
    
    <!-- Main Content -->
    <main class="main-content" id="main-content">
        <?= $content ?>
    </main>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const mainContent = document.getElementById('main-content');
            const toggleBtn = document.querySelector('.toggle-btn');
            
            sidebar.classList.toggle('collapsed');
            mainContent.classList.toggle('expanded');
            
            // Change icon
            const icon = toggleBtn.querySelector('i');
            if (sidebar.classList.contains('collapsed')) {
                icon.classList.remove('bi-list');
                icon.classList.add('bi-chevron-right');
                localStorage.setItem('sidebarCollapsed', 'true');
            } else {
                icon.classList.remove('bi-chevron-right');
                icon.classList.add('bi-list');
                localStorage.setItem('sidebarCollapsed', 'false');
            }
        }
        
        // Restore sidebar state from localStorage
        document.addEventListener('DOMContentLoaded', function() {
            const savedState = localStorage.getItem('sidebarCollapsed');
            if (savedState === 'true') {
                toggleSidebar();
            }
        });
    </script>
</body>
</html>
