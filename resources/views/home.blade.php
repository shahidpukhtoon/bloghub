
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BlogHub - Community Blog Platform</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Playfair+Display:wght@600;700;800&display=swap" rel="stylesheet">

    
    <link rel="stylesheet" type="text/css" href="assets/css/bootstrap.min.css">
<link rel="stylesheet" type="text/css" href="assets/icons/bootstrap-icons.min.css">
<script src="assets/js/bootstrap.bundle.min.js"></script>
    <style>
        :root {
            --primary-color: #2563eb;
            --primary-dark: #1d4ed8;
            --secondary-color: #64748b;
            --accent-color: #f59e0b;
            --bg-light: #f8fafc;
            --bg-white: #ffffff;
            --text-dark: #0f172a;
            --text-muted: #64748b;
            --border-color: #e2e8f0;
            --shadow-sm: 0 1px 2px 0 rgb(0 0 0 / 0.05);
            --shadow-md: 0 4px 6px -1px rgb(0 0 0 / 0.1);
            --shadow-lg: 0 10px 15px -3px rgb(0 0 0 / 0.1);
            --shadow-xl: 0 20px 25px -5px rgb(0 0 0 / 0.1);
            --radius-sm: 8px;
            --radius-md: 12px;
            --radius-lg: 16px;
            --radius-xl: 24px;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--bg-light);
            color: var(--text-dark);
            line-height: 1.6;
            overflow-x: hidden;
        }

        h1, h2, h3, h4, h5, h6 {
            font-family: 'Playfair Display', serif;
            font-weight: 700;
        }

        /* Navbar */
        .navbar {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            border-bottom: 1px solid var(--border-color);
            padding: 0.75rem 0;
            position: sticky;
            top: 0;
            z-index: 1000;
            transition: all 0.3s ease;
        }

        .navbar.scrolled {
            box-shadow: var(--shadow-md);
        }

        .navbar-brand {
            font-family: 'Playfair Display', serif;
            font-size: 1.75rem;
            font-weight: 800;
            color: var(--primary-color) !important;
            letter-spacing: -0.5px;
        }

        .navbar-brand i {
            color: var(--accent-color);
            margin-right: 0.5rem;
        }

        .nav-link {
            font-weight: 500;
            color: var(--text-dark) !important;
            padding: 0.5rem 1rem !important;
            border-radius: var(--radius-sm);
            transition: all 0.2s ease;
            position: relative;
        }

        .nav-link:hover, .nav-link.active {
            color: var(--primary-color) !important;
            background: rgba(37, 99, 235, 0.08);
        }

        .nav-link.active::after {
            content: '';
            position: absolute;
            bottom: -2px;
            left: 1rem;
            right: 1rem;
            height: 2px;
            background: var(--primary-color);
            border-radius: 2px;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--primary-color), var(--primary-dark));
            border: none;
            padding: 0.6rem 1.5rem;
            font-weight: 600;
            border-radius: var(--radius-md);
            box-shadow: 0 4px 14px rgba(37, 99, 235, 0.3);
            transition: all 0.3s ease;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(37, 99, 235, 0.4);
        }

        .btn-outline-primary {
            border: 2px solid var(--primary-color);
            color: var(--primary-color);
            font-weight: 600;
            border-radius: var(--radius-md);
            padding: 0.6rem 1.5rem;
            transition: all 0.3s ease;
        }

        .btn-outline-primary:hover {
            background: var(--primary-color);
            color: white;
            transform: translateY(-2px);
        }

        /* Hero Section */
        .hero-section {
            background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
            color: white;
            padding: 5rem 0;
            position: relative;
            overflow: hidden;
        }

        .hero-section::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -10%;
            width: 600px;
            height: 600px;
            background: radial-gradient(circle, rgba(37, 99, 235, 0.15) 0%, transparent 70%);
            border-radius: 50%;
        }

        .hero-section::after {
            content: '';
            position: absolute;
            bottom: -30%;
            left: -5%;
            width: 400px;
            height: 400px;
            background: radial-gradient(circle, rgba(245, 158, 11, 0.1) 0%, transparent 70%);
            border-radius: 50%;
        }

        .hero-title {
            font-size: 3.5rem;
            font-weight: 800;
            line-height: 1.1;
            margin-bottom: 1.5rem;
            position: relative;
            z-index: 1;
        }

        .hero-title span {
            background: linear-gradient(135deg, #60a5fa, #f59e0b);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .hero-subtitle {
            font-size: 1.25rem;
            color: #94a3b8;
            max-width: 600px;
            margin-bottom: 2rem;
            position: relative;
            z-index: 1;
        }

        .hero-stats {
            display: flex;
            gap: 2rem;
            margin-top: 3rem;
            position: relative;
            z-index: 1;
        }

        .hero-stat {
            text-align: center;
        }

        .hero-stat-number {
            font-size: 2rem;
            font-weight: 800;
            color: white;
            display: block;
        }

        .hero-stat-label {
            font-size: 0.875rem;
            color: #94a3b8;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .hero-image {
            position: relative;
            z-index: 1;
        }

        .hero-image img {
            border-radius: var(--radius-xl);
            box-shadow: var(--shadow-xl);
            transform: perspective(1000px) rotateY(-5deg) rotateX(5deg);
            transition: transform 0.5s ease;
        }

        .hero-image:hover img {
            transform: perspective(1000px) rotateY(0deg) rotateX(0deg);
        }

        /* Search & Filter Bar */
        .filter-bar {
            background: white;
            padding: 1.5rem 0;
            border-bottom: 1px solid var(--border-color);
            position: sticky;
            top: 73px;
            z-index: 999;
            box-shadow: var(--shadow-sm);
        }

        .search-box {
            position: relative;
            max-width: 400px;
        }

        .search-box input {
            padding-left: 2.75rem;
            border-radius: var(--radius-lg);
            border: 2px solid var(--border-color);
            font-size: 0.95rem;
            transition: all 0.3s ease;
        }

        .search-box input:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.1);
        }

        .search-box i {
            position: absolute;
            left: 1rem;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-muted);
        }

        .category-pills {
            display: flex;
            gap: 0.5rem;
            flex-wrap: wrap;
        }

        .category-pill {
            padding: 0.4rem 1rem;
            border-radius: 50px;
            border: 1px solid var(--border-color);
            background: white;
            color: var(--text-muted);
            font-size: 0.875rem;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.2s ease;
            white-space: nowrap;
        }

        .category-pill:hover, .category-pill.active {
            background: var(--primary-color);
            color: white;
            border-color: var(--primary-color);
            box-shadow: 0 2px 8px rgba(37, 99, 235, 0.2);
        }

        /* Article Cards */
        .article-card {
            background: white;
            border-radius: var(--radius-lg);
            overflow: hidden;
            border: 1px solid var(--border-color);
            transition: all 0.3s ease;
            height: 100%;
            display: flex;
            flex-direction: column;
        }

        .article-card:hover {
            transform: translateY(-8px);
            box-shadow: var(--shadow-xl);
            border-color: transparent;
        }

        .article-card-image {
            position: relative;
            height: 220px;
            overflow: hidden;
        }

        .article-card-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }

        .article-card:hover .article-card-image img {
            transform: scale(1.08);
        }

        .article-category-badge {
            position: absolute;
            top: 1rem;
            left: 1rem;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            padding: 0.35rem 0.85rem;
            border-radius: 50px;
            font-size: 0.75rem;
            font-weight: 600;
            color: var(--primary-color);
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .article-card-body {
            padding: 1.5rem;
            flex: 1;
            display: flex;
            flex-direction: column;
        }

        .article-meta {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            margin-bottom: 1rem;
        }

        .article-author-avatar {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid white;
            box-shadow: var(--shadow-sm);
        }

        .article-author-info {
            flex: 1;
        }

        .article-author-name {
            font-weight: 600;
            font-size: 0.875rem;
            color: var(--text-dark);
            margin: 0;
        }

        .article-date {
            font-size: 0.75rem;
            color: var(--text-muted);
        }

        .article-card-title {
            font-size: 1.25rem;
            font-weight: 700;
            line-height: 1.4;
            margin-bottom: 0.75rem;
            color: var(--text-dark);
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .article-card-excerpt {
            font-size: 0.9rem;
            color: var(--text-muted);
            line-height: 1.6;
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
            margin-bottom: 1.25rem;
            flex: 1;
        }

        .article-card-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding-top: 1rem;
            border-top: 1px solid var(--border-color);
        }

        .article-stats {
            display: flex;
            gap: 1.25rem;
        }

        .article-stat {
            display: flex;
            align-items: center;
            gap: 0.4rem;
            font-size: 0.875rem;
            color: var(--text-muted);
            cursor: pointer;
            transition: color 0.2s ease;
        }

        .article-stat:hover {
            color: var(--primary-color);
        }

        .article-stat i {
            font-size: 1.1rem;
        }

        .article-stat.liked {
            color: #ef4444;
        }

        .article-stat.liked i {
            animation: heartBeat 0.3s ease;
        }

        @keyframes heartBeat {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.3); }
        }

        /* Featured Article */
        .featured-article {
            background: white;
            border-radius: var(--radius-xl);
            overflow: hidden;
            border: 1px solid var(--border-color);
            margin-bottom: 3rem;
            display: grid;
            grid-template-columns: 1fr 1fr;
            min-height: 400px;
        }

        .featured-image {
            position: relative;
            overflow: hidden;
        }

        .featured-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.6s ease;
        }

        .featured-article:hover .featured-image img {
            transform: scale(1.05);
        }

        .featured-badge {
            position: absolute;
            top: 1.5rem;
            left: 1.5rem;
            background: linear-gradient(135deg, var(--accent-color), #d97706);
            color: white;
            padding: 0.5rem 1rem;
            border-radius: 50px;
            font-size: 0.75rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            box-shadow: var(--shadow-md);
        }

        .featured-content {
            padding: 3rem;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .featured-category {
            display: inline-block;
            background: rgba(37, 99, 235, 0.1);
            color: var(--primary-color);
            padding: 0.35rem 1rem;
            border-radius: 50px;
            font-size: 0.8rem;
            font-weight: 600;
            margin-bottom: 1rem;
            width: fit-content;
        }

        .featured-title {
            font-size: 2.25rem;
            font-weight: 800;
            line-height: 1.2;
            margin-bottom: 1rem;
            color: var(--text-dark);
        }

        .featured-excerpt {
            font-size: 1.1rem;
            color: var(--text-muted);
            line-height: 1.7;
            margin-bottom: 1.5rem;
        }

        .featured-author {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .featured-author img {
            width: 48px;
            height: 48px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid white;
            box-shadow: var(--shadow-md);
        }

        /* Article Detail Page */
        .article-detail {
            background: white;
            border-radius: var(--radius-xl);
            overflow: hidden;
            box-shadow: var(--shadow-lg);
        }

        .article-detail-header {
            position: relative;
            height: 450px;
            overflow: hidden;
        }

        .article-detail-header img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .article-detail-header::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            height: 200px;
            background: linear-gradient(to top, rgba(0,0,0,0.7), transparent);
        }

        .article-detail-meta-overlay {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            padding: 2rem;
            z-index: 2;
            color: white;
        }

        .article-detail-title {
            font-size: 2.75rem;
            font-weight: 800;
            line-height: 1.2;
            margin-bottom: 1rem;
            text-shadow: 0 2px 10px rgba(0,0,0,0.3);
        }

        .article-detail-body {
            padding: 3rem;
            max-width: 800px;
            margin: 0 auto;
        }

        .article-content {
            font-size: 1.125rem;
            line-height: 1.8;
            color: var(--text-dark);
        }

        .article-content p {
            margin-bottom: 1.5rem;
        }

        .article-content h2 {
            font-size: 1.75rem;
            margin-top: 2.5rem;
            margin-bottom: 1rem;
            color: var(--text-dark);
        }

        .article-content blockquote {
            border-left: 4px solid var(--primary-color);
            padding-left: 1.5rem;
            margin: 2rem 0;
            font-style: italic;
            color: var(--text-muted);
            font-size: 1.25rem;
        }

        /* Engagement Bar */
        .engagement-bar {
            position: sticky;
            top: 140px;
            background: white;
            border-radius: var(--radius-lg);
            padding: 1rem;
            box-shadow: var(--shadow-md);
            border: 1px solid var(--border-color);
            display: flex;
            flex-direction: column;
            gap: 1rem;
            align-items: center;
        }

        .engagement-btn {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            border: 1px solid var(--border-color);
            background: white;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.2s ease;
            color: var(--text-muted);
            font-size: 1.25rem;
        }

        .engagement-btn:hover {
            background: var(--bg-light);
            color: var(--primary-color);
            transform: scale(1.1);
        }

        .engagement-btn.active {
            background: var(--primary-color);
            color: white;
            border-color: var(--primary-color);
        }

        .engagement-btn.like-btn.active {
            background: #ef4444;
            border-color: #ef4444;
        }

        .engagement-count {
            font-size: 0.75rem;
            font-weight: 600;
            color: var(--text-muted);
        }

        /* Comments Section */
        .comments-section {
            background: white;
            border-radius: var(--radius-xl);
            padding: 2.5rem;
            margin-top: 2rem;
            box-shadow: var(--shadow-lg);
        }

        .comments-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 2rem;
            padding-bottom: 1rem;
            border-bottom: 2px solid var(--border-color);
        }

        .comments-count {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--text-dark);
        }

        .comment-form {
            background: var(--bg-light);
            border-radius: var(--radius-lg);
            padding: 1.5rem;
            margin-bottom: 2rem;
        }

        .comment-form textarea {
            border: 2px solid var(--border-color);
            border-radius: var(--radius-md);
            resize: vertical;
            min-height: 120px;
            font-size: 1rem;
            transition: all 0.3s ease;
        }

        .comment-form textarea:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.1);
        }

        .comment-item {
            display: flex;
            gap: 1rem;
            padding: 1.5rem 0;
            border-bottom: 1px solid var(--border-color);
        }

        .comment-item:last-child {
            border-bottom: none;
        }

        .comment-avatar {
            width: 48px;
            height: 48px;
            border-radius: 50%;
            object-fit: cover;
            flex-shrink: 0;
            border: 2px solid white;
            box-shadow: var(--shadow-sm);
        }

        .comment-content {
            flex: 1;
        }

        .comment-header {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            margin-bottom: 0.5rem;
        }

        .comment-author {
            font-weight: 700;
            color: var(--text-dark);
            font-size: 0.95rem;
        }

        .comment-time {
            font-size: 0.8rem;
            color: var(--text-muted);
        }

        .comment-text {
            color: var(--text-dark);
            line-height: 1.6;
            margin-bottom: 0.75rem;
        }

        .comment-actions {
            display: flex;
            gap: 1rem;
        }

        .comment-action {
            font-size: 0.85rem;
            color: var(--text-muted);
            cursor: pointer;
            transition: color 0.2s ease;
            font-weight: 500;
        }

        .comment-action:hover {
            color: var(--primary-color);
        }

        .comment-action i {
            margin-right: 0.25rem;
        }

        /* Create Post Page */
        .create-post-container {
            background: white;
            border-radius: var(--radius-xl);
            padding: 3rem;
            box-shadow: var(--shadow-lg);
            max-width: 900px;
            margin: 0 auto;
        }

        .create-post-title {
            font-size: 2rem;
            font-weight: 800;
            margin-bottom: 2rem;
            text-align: center;
        }

        .form-floating > .form-control {
            border: 2px solid var(--border-color);
            border-radius: var(--radius-md);
        }

        .form-floating > .form-control:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.1);
        }

        .image-upload-area {
            border: 2px dashed var(--border-color);
            border-radius: var(--radius-lg);
            padding: 3rem;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s ease;
            background: var(--bg-light);
        }

        .image-upload-area:hover {
            border-color: var(--primary-color);
            background: rgba(37, 99, 235, 0.03);
        }

        .image-upload-area i {
            font-size: 3rem;
            color: var(--text-muted);
            margin-bottom: 1rem;
        }

        .editor-toolbar {
            display: flex;
            gap: 0.5rem;
            padding: 0.75rem;
            background: var(--bg-light);
            border-radius: var(--radius-md) var(--radius-md) 0 0;
            border: 2px solid var(--border-color);
            border-bottom: none;
        }

        .editor-toolbar button {
            width: 36px;
            height: 36px;
            border: none;
            background: white;
            border-radius: var(--radius-sm);
            color: var(--text-muted);
            cursor: pointer;
            transition: all 0.2s ease;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .editor-toolbar button:hover {
            background: var(--primary-color);
            color: white;
        }

        .editor-content {
            border: 2px solid var(--border-color);
            border-radius: 0 0 var(--radius-md) var(--radius-md);
            min-height: 400px;
            padding: 1.5rem;
            font-size: 1.1rem;
            line-height: 1.8;
            outline: none;
        }

        .editor-content:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.1);
        }

        /* Profile Page */
        .profile-header {
            background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
            color: white;
            padding: 4rem 0;
            position: relative;
            overflow: hidden;
        }

        .profile-header::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -10%;
            width: 500px;
            height: 500px;
            background: radial-gradient(circle, rgba(37, 99, 235, 0.2) 0%, transparent 70%);
            border-radius: 50%;
        }

        .profile-avatar-large {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            object-fit: cover;
            border: 4px solid white;
            box-shadow: var(--shadow-xl);
            position: relative;
            z-index: 1;
        }

        .profile-name {
            font-size: 2rem;
            font-weight: 800;
            margin-top: 1rem;
            position: relative;
            z-index: 1;
        }

        .profile-bio {
            color: #94a3b8;
            max-width: 500px;
            margin: 0.5rem auto 0;
            position: relative;
            z-index: 1;
        }

        .profile-stats-bar {
            display: flex;
            justify-content: center;
            gap: 3rem;
            margin-top: 2rem;
            position: relative;
            z-index: 1;
        }

        .profile-stat-item {
            text-align: center;
        }

        .profile-stat-value {
            font-size: 1.75rem;
            font-weight: 800;
            color: white;
            display: block;
        }

        .profile-stat-label {
            font-size: 0.875rem;
            color: #94a3b8;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .profile-content {
            margin-top: -3rem;
            position: relative;
            z-index: 2;
        }

        .profile-tabs {
            background: white;
            border-radius: var(--radius-lg);
            padding: 0.5rem;
            display: inline-flex;
            gap: 0.5rem;
            box-shadow: var(--shadow-md);
        }

        .profile-tab {
            padding: 0.75rem 1.5rem;
            border-radius: var(--radius-md);
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s ease;
            color: var(--text-muted);
            border: none;
            background: none;
        }

        .profile-tab.active {
            background: var(--primary-color);
            color: white;
        }

        .profile-tab:hover:not(.active) {
            background: var(--bg-light);
            color: var(--text-dark);
        }

        /* Trending Sidebar */
        .trending-sidebar {
            position: sticky;
            top: 160px;
        }

        .sidebar-card {
            background: white;
            border-radius: var(--radius-lg);
            padding: 1.5rem;
            box-shadow: var(--shadow-md);
            border: 1px solid var(--border-color);
            margin-bottom: 1.5rem;
        }

        .sidebar-title {
            font-size: 1.1rem;
            font-weight: 700;
            margin-bottom: 1.25rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .sidebar-title i {
            color: var(--accent-color);
        }

        .trending-item {
            display: flex;
            gap: 1rem;
            padding: 0.75rem 0;
            border-bottom: 1px solid var(--border-color);
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .trending-item:last-child {
            border-bottom: none;
        }

        .trending-item:hover {
            background: var(--bg-light);
            margin: 0 -1.5rem;
            padding-left: 1.5rem;
            padding-right: 1.5rem;
        }

        .trending-number {
            font-size: 1.5rem;
            font-weight: 800;
            color: var(--border-color);
            line-height: 1;
            min-width: 30px;
        }

        .trending-item:hover .trending-number {
            color: var(--primary-color);
        }

        .trending-content h4 {
            font-size: 0.95rem;
            font-weight: 600;
            margin-bottom: 0.25rem;
            color: var(--text-dark);
            line-height: 1.4;
        }

        .trending-content span {
            font-size: 0.8rem;
            color: var(--text-muted);
        }

        .tag-cloud {
            display: flex;
            flex-wrap: wrap;
            gap: 0.5rem;
        }

        .tag {
            padding: 0.4rem 0.85rem;
            background: var(--bg-light);
            border-radius: 50px;
            font-size: 0.85rem;
            color: var(--text-muted);
            cursor: pointer;
            transition: all 0.2s ease;
            border: 1px solid transparent;
        }

        .tag:hover {
            background: var(--primary-color);
            color: white;
            transform: translateY(-2px);
        }

        /* Footer */
        .footer {
            background: #0f172a;
            color: #94a3b8;
            padding: 4rem 0 2rem;
            margin-top: 5rem;
        }

        .footer-brand {
            font-family: 'Playfair Display', serif;
            font-size: 1.75rem;
            font-weight: 800;
            color: white;
            margin-bottom: 1rem;
        }

        .footer-links h5 {
            color: white;
            font-size: 1rem;
            font-weight: 600;
            margin-bottom: 1.25rem;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .footer-links a {
            display: block;
            color: #94a3b8;
            text-decoration: none;
            margin-bottom: 0.75rem;
            transition: color 0.2s ease;
        }

        .footer-links a:hover {
            color: white;
        }

        .footer-bottom {
            border-top: 1px solid #1e293b;
            margin-top: 3rem;
            padding-top: 2rem;
            text-align: center;
        }

        /* Toast Notifications */
        .toast-container {
            position: fixed;
            bottom: 2rem;
            right: 2rem;
            z-index: 9999;
        }

        .custom-toast {
            background: white;
            border-radius: var(--radius-md);
            padding: 1rem 1.5rem;
            box-shadow: var(--shadow-xl);
            border-left: 4px solid var(--primary-color);
            display: flex;
            align-items: center;
            gap: 0.75rem;
            animation: slideIn 0.3s ease;
            margin-bottom: 0.75rem;
        }

        .custom-toast.success {
            border-left-color: #10b981;
        }

        .custom-toast.error {
            border-left-color: #ef4444;
        }

        @keyframes slideIn {
            from {
                transform: translateX(100%);
                opacity: 0;
            }
            to {
                transform: translateX(0);
                opacity: 1;
            }
        }

        /* Loading Skeleton */
        .skeleton {
            background: linear-gradient(90deg, #f1f5f9 25%, #e2e8f0 50%, #f1f5f9 75%);
            background-size: 200% 100%;
            animation: shimmer 1.5s infinite;
            border-radius: var(--radius-sm);
        }

        @keyframes shimmer {
            0% { background-position: 200% 0; }
            100% { background-position: -200% 0; }
        }

        /* Responsive */
        @media (max-width: 991.98px) {
            .hero-title {
                font-size: 2.5rem;
            }
            
            .featured-article {
                grid-template-columns: 1fr;
            }
            
            .featured-image {
                height: 250px;
            }
            
            .engagement-bar {
                position: fixed;
                bottom: 0;
                left: 0;
                right: 0;
                top: auto;
                flex-direction: row;
                justify-content: space-around;
                border-radius: var(--radius-lg) var(--radius-lg) 0 0;
                z-index: 1000;
                padding: 0.75rem;
            }
            
            .article-detail-body {
                padding: 1.5rem;
            }
        }

        @media (max-width: 767.98px) {
            .hero-section {
                padding: 3rem 0;
                text-align: center;
            }
            
            .hero-stats {
                justify-content: center;
            }
            
            .hero-image {
                margin-top: 2rem;
            }
            
            .filter-bar .d-flex {
                flex-direction: column;
                gap: 1rem;
            }
            
            .search-box {
                max-width: 100%;
            }
        }

        /* Animations */
        .fade-in {
            animation: fadeIn 0.5s ease;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .scale-in {
            animation: scaleIn 0.3s ease;
        }

        @keyframes scaleIn {
            from { transform: scale(0.9); opacity: 0; }
            to { transform: scale(1); opacity: 1; }
        }

        /* Page transitions */
        .page-section {
            display: none;
        }

        .page-section.active {
            display: block;
            animation: fadeIn 0.4s ease;
        }

        /* Modal */
        .modal-content {
            border-radius: var(--radius-xl);
            border: none;
            box-shadow: var(--shadow-xl);
        }

        .modal-header {
            border-bottom: 1px solid var(--border-color);
            padding: 1.5rem;
        }

        .modal-body {
            padding: 1.5rem;
        }

        .modal-footer {
            border-top: 1px solid var(--border-color);
            padding: 1.5rem;
        }

        /* Auth Forms */
        .auth-form .form-control {
            padding: 0.875rem 1rem;
            border: 2px solid var(--border-color);
            border-radius: var(--radius-md);
            font-size: 1rem;
        }

        .auth-form .form-control:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.1);
        }

        .social-btn {
            width: 100%;
            padding: 0.75rem;
            border: 2px solid var(--border-color);
            background: white;
            border-radius: var(--radius-md);
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.75rem;
        }

        .social-btn:hover {
            background: var(--bg-light);
            border-color: var(--primary-color);
        }

        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 4rem 2rem;
        }

        .empty-state i {
            font-size: 4rem;
            color: var(--border-color);
            margin-bottom: 1.5rem;
        }

        .empty-state h3 {
            font-size: 1.5rem;
            margin-bottom: 0.5rem;
        }

        .empty-state p {
            color: var(--text-muted);
        }
    </style>
</head>
<body>

    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg">
        <div class="container">
            <a class="navbar-brand" href="#" onclick="showPage('home')">
                <i class="bi bi-pen-fill"></i>BlogHub
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center">
                    <li class="nav-item">
                        <a class="nav-link active" href="#" onclick="showPage('home')">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#" onclick="showPage('explore')">Explore</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#" onclick="showPage('create')">
                            <i class="bi bi-plus-lg me-1"></i>Write
                        </a>
                    </li>
                    <li class="nav-item ms-lg-3">
                        <div class="dropdown">
                            <a href="#" class="d-flex align-items-center text-decoration-none dropdown-toggle" data-bs-toggle="dropdown">
                                <img src="https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?w=100&h=100&fit=crop&crop=face" alt="User" class="rounded-circle" width="36" height="36" style="object-fit: cover; border: 2px solid white; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end border-0 shadow-lg" style="border-radius: 12px; min-width: 200px;">
                                <li><a class="dropdown-item py-2" href="#" onclick="showPage('profile')"><i class="bi bi-person me-2"></i>Profile</a></li>
                                <li><a class="dropdown-item py-2" href="#"><i class="bi bi-bookmark me-2"></i>Saved Articles</a></li>
                                <li><a class="dropdown-item py-2" href="#"><i class="bi bi-gear me-2"></i>Settings</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item py-2 text-danger" href="#" onclick="showLoginModal()"><i class="bi bi-box-arrow-right me-2"></i>Sign Out</a></li>
                            </ul>
                        </div>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Toast Container -->
    <div class="toast-container" id="toastContainer"></div>

    <!-- HOME PAGE -->
    <section id="homePage" class="page-section active">
        <!-- Hero Section -->
        <div class="hero-section">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-lg-6">
                        <h1 class="hero-title">Share Your Story With <span>The World</span></h1>
                        <p class="hero-subtitle">Join our community of writers and readers. Publish your thoughts, discover amazing stories, and connect with passionate creators.</p>
                        <div class="d-flex gap-3">
                            <button class="btn btn-primary btn-lg" onclick="showPage('create')">
                                <i class="bi bi-pen me-2"></i>Start Writing
                            </button>
                            <button class="btn btn-outline-light btn-lg" onclick="showPage('explore')">
                                <i class="bi bi-compass me-2"></i>Explore
                            </button>
                        </div>
                        <div class="hero-stats">
                            <div class="hero-stat">
                                <span class="hero-stat-number">12.5K</span>
                                <span class="hero-stat-label">Writers</span>
                            </div>
                            <div class="hero-stat">
                                <span class="hero-stat-number">48K</span>
                                <span class="hero-stat-label">Articles</span>
                            </div>
                            <div class="hero-stat">
                                <span class="hero-stat-number">1.2M</span>
                                <span class="hero-stat-label">Readers</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6 hero-image">
                        <img src="https://images.unsplash.com/photo-1499750310107-5fef28a66643?w=600&h=450&fit=crop" alt="Blogging" class="img-fluid">
                    </div>
                </div>
            </div>
        </div>

        <!-- Filter Bar -->
        <div class="filter-bar">
            <div class="container">
                <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
                    <div class="search-box">
                        <i class="bi bi-search"></i>
                        <input type="text" class="form-control" placeholder="Search articles..." id="searchInput">
                    </div>
                    <div class="category-pills">
                        <button class="category-pill active">All</button>
                        <button class="category-pill">Technology</button>
                        <button class="category-pill">Design</button>
                        <button class="category-pill">Business</button>
                        <button class="category-pill">Lifestyle</button>
                        <button class="category-pill">Travel</button>
                        <button class="category-pill">Health</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <div class="container py-5">
            <!-- Featured Article -->
            <div class="featured-article" onclick="showArticleDetail(1)" style="cursor: pointer;">
                <div class="featured-image">
                    <img src="https://images.unsplash.com/photo-1497366216548-37526070297c?w=800&h=600&fit=crop" alt="Featured">
                    <span class="featured-badge"><i class="bi bi-star-fill me-1"></i>Featured</span>
                </div>
                <div class="featured-content">
                    <span class="featured-category">Technology</span>
                    <h2 class="featured-title">The Future of AI: How Machine Learning is Reshaping Our World</h2>
                    <p class="featured-excerpt">Explore the groundbreaking developments in artificial intelligence and how they're transforming industries from healthcare to creative arts...</p>
                    <div class="featured-author">
                        <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=100&h=100&fit=crop&crop=face" alt="Author">
                        <div>
                            <h5 class="mb-0" style="font-family: 'Inter', sans-serif; font-weight: 600;">Michael Chen</h5>
                            <small class="text-muted">8 min read · 2 days ago</small>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <!-- Articles Grid -->
                <div class="col-lg-8">
                    <div class="d-flex align-items-center justify-content-between mb-4">
                        <h3 class="mb-0" style="font-family: 'Inter', sans-serif; font-weight: 700; font-size: 1.5rem;">Latest Articles</h3>
                        <div class="dropdown">
                            <button class="btn btn-outline-secondary btn-sm dropdown-toggle" data-bs-toggle="dropdown">
                                <i class="bi bi-funnel me-1"></i>Sort by
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end border-0 shadow">
                                <li><a class="dropdown-item active" href="#">Most Recent</a></li>
                                <li><a class="dropdown-item" href="#">Most Popular</a></li>
                                <li><a class="dropdown-item" href="#">Most Discussed</a></li>
                            </ul>
                        </div>
                    </div>

                    <div class="row g-4" id="articlesGrid">
                        <!-- Article 1 -->
                        <div class="col-md-6">
                            <article class="article-card" onclick="showArticleDetail(2)">
                                <div class="article-card-image">
                                    <img src="https://images.unsplash.com/photo-1555066931-4365d14bab8c?w=600&h=400&fit=crop" alt="Article">
                                    <span class="article-category-badge">Technology</span>
                                </div>
                                <div class="article-card-body">
                                    <div class="article-meta">
                                        <img src="https://images.unsplash.com/photo-1494790108377-be9c29b29330?w=100&h=100&fit=crop&crop=face" class="article-author-avatar" alt="Author">
                                        <div class="article-author-info">
                                            <p class="article-author-name">Sarah Johnson</p>
                                            <span class="article-date">5 hours ago</span>
                                        </div>
                                    </div>
                                    <h3 class="article-card-title">Building Scalable Web Applications with Modern Architecture</h3>
                                    <p class="article-card-excerpt">Learn the best practices for designing web applications that can handle millions of users without breaking a sweat...</p>
                                    <div class="article-card-footer">
                                        <div class="article-stats">
                                            <span class="article-stat" onclick="toggleLike(event, this)">
                                                <i class="bi bi-heart"></i> 234
                                            </span>
                                            <span class="article-stat">
                                                <i class="bi bi-chat"></i> 45
                                            </span>
                                            <span class="article-stat">
                                                <i class="bi bi-eye"></i> 1.2k
                                            </span>
                                        </div>
                                        <span class="article-stat">
                                            <i class="bi bi-bookmark"></i>
                                        </span>
                                    </div>
                                </div>
                            </article>
                        </div>

                        <!-- Article 2 -->
                        <div class="col-md-6">
                            <article class="article-card" onclick="showArticleDetail(3)">
                                <div class="article-card-image">
                                    <img src="https://images.unsplash.com/photo-1561070791-2526d30994b5?w=600&h=400&fit=crop" alt="Article">
                                    <span class="article-category-badge">Design</span>
                                </div>
                                <div class="article-card-body">
                                    <div class="article-meta">
                                        <img src="https://images.unsplash.com/photo-1500648767791-00dcc994a43e?w=100&h=100&fit=crop&crop=face" class="article-author-avatar" alt="Author">
                                        <div class="article-author-info">
                                            <p class="article-author-name">David Park</p>
                                            <span class="article-date">12 hours ago</span>
                                        </div>
                                    </div>
                                    <h3 class="article-card-title">The Art of Minimalist Design: Less is More</h3>
                                    <p class="article-card-excerpt">Discover how minimalist principles can transform your design work and create more impactful user experiences...</p>
                                    <div class="article-card-footer">
                                        <div class="article-stats">
                                            <span class="article-stat" onclick="toggleLike(event, this)">
                                                <i class="bi bi-heart"></i> 189
                                            </span>
                                            <span class="article-stat">
                                                <i class="bi bi-chat"></i> 32
                                            </span>
                                            <span class="article-stat">
                                                <i class="bi bi-eye"></i> 890
                                            </span>
                                        </div>
                                        <span class="article-stat">
                                            <i class="bi bi-bookmark"></i>
                                        </span>
                                    </div>
                                </div>
                            </article>
                        </div>

                        <!-- Article 3 -->
                        <div class="col-md-6">
                            <article class="article-card" onclick="showArticleDetail(4)">
                                <div class="article-card-image">
                                    <img src="https://images.unsplash.com/photo-1460925895917-afdab827c52f?w=600&h=400&fit=crop" alt="Article">
                                    <span class="article-category-badge">Business</span>
                                </div>
                                <div class="article-card-body">
                                    <div class="article-meta">
                                        <img src="https://images.unsplash.com/photo-1438761681033-6461ffad8d80?w=100&h=100&fit=crop&crop=face" class="article-author-avatar" alt="Author">
                                        <div class="article-author-info">
                                            <p class="article-author-name">Emma Wilson</p>
                                            <span class="article-date">1 day ago</span>
                                        </div>
                                    </div>
                                    <h3 class="article-card-title">Startup Growth Strategies That Actually Work in 2024</h3>
                                    <p class="article-card-excerpt">From bootstrapping to scaling, here are proven strategies that successful startups used to achieve rapid growth...</p>
                                    <div class="article-card-footer">
                                        <div class="article-stats">
                                            <span class="article-stat" onclick="toggleLike(event, this)">
                                                <i class="bi bi-heart"></i> 567
                                            </span>
                                            <span class="article-stat">
                                                <i class="bi bi-chat"></i> 89
                                            </span>
                                            <span class="article-stat">
                                                <i class="bi bi-eye"></i> 3.4k
                                            </span>
                                        </div>
                                        <span class="article-stat">
                                            <i class="bi bi-bookmark"></i>
                                        </span>
                                    </div>
                                </div>
                            </article>
                        </div>

                        <!-- Article 4 -->
                        <div class="col-md-6">
                            <article class="article-card" onclick="showArticleDetail(5)">
                                <div class="article-card-image">
                                    <img src="https://images.unsplash.com/photo-1501785888041-af3ef285b470?w=600&h=400&fit=crop" alt="Article">
                                    <span class="article-category-badge">Travel</span>
                                </div>
                                <div class="article-card-body">
                                    <div class="article-meta">
                                        <img src="https://images.unsplash.com/photo-1506794778202-cad84cf45f1d?w=100&h=100&fit=crop&crop=face" class="article-author-avatar" alt="Author">
                                        <div class="article-author-info">
                                            <p class="article-author-name">James Miller</p>
                                            <span class="article-date">2 days ago</span>
                                        </div>
                                    </div>
                                    <h3 class="article-card-title">Hidden Gems: Exploring Southeast Asia's Best Kept Secrets</h3>
                                    <p class="article-card-excerpt">Venture off the beaten path and discover breathtaking destinations that most tourists never get to see...</p>
                                    <div class="article-card-footer">
                                        <div class="article-stats">
                                            <span class="article-stat" onclick="toggleLike(event, this)">
                                                <i class="bi bi-heart"></i> 892
                                            </span>
                                            <span class="article-stat">
                                                <i class="bi bi-chat"></i> 156
                                            </span>
                                            <span class="article-stat">
                                                <i class="bi bi-eye"></i> 5.1k
                                            </span>
                                        </div>
                                        <span class="article-stat">
                                            <i class="bi bi-bookmark"></i>
                                        </span>
                                    </div>
                                </div>
                            </article>
                        </div>

                        <!-- Article 5 -->
                        <div class="col-md-6">
                            <article class="article-card" onclick="showArticleDetail(6)">
                                <div class="article-card-image">
                                    <img src="https://images.unsplash.com/photo-1512621776951-a57141f2eefd?w=600&h=400&fit=crop" alt="Article">
                                    <span class="article-category-badge">Health</span>
                                </div>
                                <div class="article-card-body">
                                    <div class="article-meta">
                                        <img src="https://images.unsplash.com/photo-1544005313-94ddf0286df2?w=100&h=100&fit=crop&crop=face" class="article-author-avatar" alt="Author">
                                        <div class="article-author-info">
                                            <p class="article-author-name">Lisa Anderson</p>
                                            <span class="article-date">3 days ago</span>
                                        </div>
                                    </div>
                                    <h3 class="article-card-title">The Science of Healthy Eating: Nutrition Myths Debunked</h3>
                                    <p class="article-card-excerpt">Separate fact from fiction with evidence-based insights into what really makes a healthy diet...</p>
                                    <div class="article-card-footer">
                                        <div class="article-stats">
                                            <span class="article-stat" onclick="toggleLike(event, this)">
                                                <i class="bi bi-heart"></i> 445
                                            </span>
                                            <span class="article-stat">
                                                <i class="bi bi-chat"></i> 67
                                            </span>
                                            <span class="article-stat">
                                                <i class="bi bi-eye"></i> 2.8k
                                            </span>
                                        </div>
                                        <span class="article-stat">
                                            <i class="bi bi-bookmark"></i>
                                        </span>
                                    </div>
                                </div>
                            </article>
                        </div>

                        <!-- Article 6 -->
                        <div class="col-md-6">
                            <article class="article-card" onclick="showArticleDetail(7)">
                                <div class="article-card-image">
                                    <img src="https://images.unsplash.com/photo-1499951360447-b19be8fe80f5?w=600&h=400&fit=crop" alt="Article">
                                    <span class="article-category-badge">Lifestyle</span>
                                </div>
                                <div class="article-card-body">
                                    <div class="article-meta">
                                        <img src="https://images.unsplash.com/photo-1534528741775-53994a69daeb?w=100&h=100&fit=crop&crop=face" class="article-author-avatar" alt="Author">
                                        <div class="article-author-info">
                                            <p class="article-author-name">Anna Roberts</p>
                                            <span class="article-date">4 days ago</span>
                                        </div>
                                    </div>
                                    <h3 class="article-card-title">Digital Detox: Reclaiming Your Life from Screen Addiction</h3>
                                    <p class="article-card-excerpt">Practical strategies for balancing technology use and maintaining mental wellness in a hyper-connected world...</p>
                                    <div class="article-card-footer">
                                        <div class="article-stats">
                                            <span class="article-stat" onclick="toggleLike(event, this)">
                                                <i class="bi bi-heart"></i> 723
                                            </span>
                                            <span class="article-stat">
                                                <i class="bi bi-chat"></i> 98
                                            </span>
                                            <span class="article-stat">
                                                <i class="bi bi-eye"></i> 4.2k
                                            </span>
                                        </div>
                                        <span class="article-stat">
                                            <i class="bi bi-bookmark"></i>
                                        </span>
                                    </div>
                                </div>
                            </article>
                        </div>
                    </div>

                    <div class="text-center mt-5">
                        <button class="btn btn-outline-primary btn-lg" id="loadMoreBtn">
                            <i class="bi bi-arrow-down-circle me-2"></i>Load More Articles
                        </button>
                    </div>
                </div>

                <!-- Sidebar -->
                <div class="col-lg-4">
                    <div class="trending-sidebar">
                        <!-- Trending -->
                        <div class="sidebar-card">
                            <h4 class="sidebar-title"><i class="bi bi-fire"></i> Trending Now</h4>
                            <div class="trending-item" onclick="showArticleDetail(8)">
                                <span class="trending-number">01</span>
                                <div class="trending-content">
                                    <h4>React Server Components Explained</h4>
                                    <span>2.3k views</span>
                                </div>
                            </div>
                            <div class="trending-item" onclick="showArticleDetail(9)">
                                <span class="trending-number">02</span>
                                <div class="trending-content">
                                    <h4>The Rise of Remote Work Culture</h4>
                                    <span>1.8k views</span>
                                </div>
                            </div>
                            <div class="trending-item" onclick="showArticleDetail(10)">
                                <span class="trending-number">03</span>
                                <div class="trending-content">
                                    <h4>Investing in Green Technology</h4>
                                    <span>1.5k views</span>
                                </div>
                            </div>
                            <div class="trending-item" onclick="showArticleDetail(11)">
                                <span class="trending-number">04</span>
                                <div class="trending-content">
                                    <h4>Mastering TypeScript Generics</h4>
                                    <span>1.2k views</span>
                                </div>
                            </div>
                            <div class="trending-item" onclick="showArticleDetail(12)">
                                <span class="trending-number">05</span>
                                <div class="trending-content">
                                    <h4>Minimalism in Modern Architecture</h4>
                                    <span>980 views</span>
                                </div>
                            </div>
                        </div>

                        <!-- Popular Tags -->
                        <div class="sidebar-card">
                            <h4 class="sidebar-title"><i class="bi bi-tags"></i> Popular Tags</h4>
                            <div class="tag-cloud">
                                <span class="tag">#javascript</span>
                                <span class="tag">#design</span>
                                <span class="tag">#startup</span>
                                <span class="tag">#ai</span>
                                <span class="tag">#productivity</span>
                                <span class="tag">#health</span>
                                <span class="tag">#travel</span>
                                <span class="tag">#coding</span>
                                <span class="tag">#creativity</span>
                                <span class="tag">#business</span>
                            </div>
                        </div>

                        <!-- Newsletter -->
                        <div class="sidebar-card" style="background: linear-gradient(135deg, var(--primary-color), var(--primary-dark)); color: white;">
                            <h4 class="sidebar-title" style="color: white;"><i class="bi bi-envelope-fill"></i> Newsletter</h4>
                            <p class="mb-3" style="font-size: 0.9rem; opacity: 0.9;">Get the best articles delivered to your inbox every week.</p>
                            <div class="input-group">
                                <input type="email" class="form-control" placeholder="Your email" style="border: none; border-radius: 8px 0 0 8px;">
                                <button class="btn btn-light" style="border-radius: 0 8px 8px 0; font-weight: 600;">Join</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ARTICLE DETAIL PAGE -->
    <section id="articleDetailPage" class="page-section">
        <div class="container py-4">
            <button class="btn btn-outline-secondary mb-4" onclick="showPage('home')">
                <i class="bi bi-arrow-left me-2"></i>Back to Articles
            </button>
            
            <div class="row">
                <div class="col-lg-1 d-none d-lg-block">
                    <div class="engagement-bar">
                        <button class="engagement-btn like-btn" onclick="toggleEngagementLike(this)">
                            <i class="bi bi-heart"></i>
                        </button>
                        <span class="engagement-count" id="likeCount">1.2k</span>
                        
                        <button class="engagement-btn" onclick="scrollToComments()">
                            <i class="bi bi-chat"></i>
                        </button>
                        <span class="engagement-count">89</span>
                        
                        <button class="engagement-btn" onclick="showToast('Bookmarked!', 'success')">
                            <i class="bi bi-bookmark"></i>
                        </button>
                        
                        <button class="engagement-btn" onclick="showToast('Link copied!', 'success')">
                            <i class="bi bi-share"></i>
                        </button>
                    </div>
                </div>

                <div class="col-lg-8">
                    <article class="article-detail">
                        <div class="article-detail-header">
                            <img src="https://images.unsplash.com/photo-1497366216548-37526070297c?w=1200&h=600&fit=crop" alt="Article Header">
                            <div class="article-detail-meta-overlay">
                                <span class="badge bg-primary mb-2" style="font-size: 0.85rem; padding: 0.5rem 1rem;">Technology</span>
                                <h1 class="article-detail-title">The Future of AI: How Machine Learning is Reshaping Our World</h1>
                                <div class="d-flex align-items-center gap-3 mt-3">
                                    <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=80&h=80&fit=crop&crop=face" class="rounded-circle" width="48" height="48" style="object-fit: cover; border: 3px solid rgba(255,255,255,0.3);">
                                    <div>
                                        <h5 class="mb-0" style="font-family: 'Inter', sans-serif; font-weight: 600;">Michael Chen</h5>
                                        <small style="opacity: 0.8;">Published on May 20, 2026 · 8 min read</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="article-detail-body">
                            <div class="article-content">
                                <p>Artificial Intelligence has moved beyond the realm of science fiction and into our daily lives in ways we often don't even notice. From the recommendation algorithms that suggest your next favorite song to the voice assistants that manage our smart homes, AI is everywhere.</p>
                                
                                <h2>The Current State of Machine Learning</h2>
                                <p>Machine learning, a subset of AI, has seen exponential growth in the past decade. What started as simple pattern recognition has evolved into complex neural networks capable of generating art, writing code, and even diagnosing diseases with accuracy that rivals human experts.</p>
                                
                                <p>The key breakthrough came with the development of transformer architectures, which allowed models to process and generate human-like text with unprecedented coherence. This led to the creation of large language models that can understand context, nuance, and even humor.</p>
                                
                                <blockquote>
                                    "The real question is not whether machines think, but whether men do. The question of machine intelligence is ultimately a question about the nature of human intelligence."
                                </blockquote>
                                
                                <h2>Impact on Industries</h2>
                                <p>Healthcare is perhaps the most promising field for AI application. Machine learning algorithms can analyze medical images with superhuman accuracy, predict patient outcomes, and even suggest personalized treatment plans based on genetic profiles.</p>
                                
                                <p>In the creative industries, AI tools are augmenting human creativity rather than replacing it. Designers use AI to generate variations of their work, writers use it to overcome blocks, and musicians collaborate with algorithms to create new sounds.</p>
                                
                                <h2>Ethical Considerations</h2>
                                <p>With great power comes great responsibility. The rapid advancement of AI raises important ethical questions about privacy, bias, and the future of work. It's crucial that we develop these technologies with human values at their core.</p>
                                
                                <p>Transparency in AI decision-making, fairness in training data, and clear guidelines for AI use are essential components of responsible AI development. The tech community must work alongside policymakers to ensure that AI benefits all of humanity.</p>
                                
                                <h2>Looking Ahead</h2>
                                <p>The next decade will likely see AI become even more integrated into our lives. We can expect more sophisticated personal assistants, autonomous vehicles becoming mainstream, and AI helping us tackle global challenges like climate change and disease.</p>
                                
                                <p>The key is to approach this future with both excitement and caution, embracing the benefits while being mindful of the risks. After all, technology is a tool, and it's up to us to use it wisely.</p>
                            </div>
                            
                            <div class="mt-5 pt-4 border-top">
                                <h4 style="font-family: 'Inter', sans-serif; font-weight: 700; margin-bottom: 1rem;">Tags</h4>
                                <div class="d-flex gap-2 flex-wrap">
                                    <span class="badge bg-light text-dark border" style="padding: 0.5rem 1rem; font-size: 0.9rem;">#artificial-intelligence</span>
                                    <span class="badge bg-light text-dark border" style="padding: 0.5rem 1rem; font-size: 0.9rem;">#machine-learning</span>
                                    <span class="badge bg-light text-dark border" style="padding: 0.5rem 1rem; font-size: 0.9rem;">#technology</span>
                                    <span class="badge bg-light text-dark border" style="padding: 0.5rem 1rem; font-size: 0.9rem;">#future</span>
                                    <span class="badge bg-light text-dark border" style="padding: 0.5rem 1rem; font-size: 0.9rem;">#innovation</span>
                                </div>
                            </div>
                        </div>
                    </article>

                    <!-- Comments Section -->
                    <div class="comments-section" id="commentsSection">
                        <div class="comments-header">
                            <h3 class="comments-count" style="font-family: 'Inter', sans-serif;">Comments (89)</h3>
                            <div class="dropdown">
                                <button class="btn btn-outline-secondary btn-sm dropdown-toggle" data-bs-toggle="dropdown">
                                    Top Comments
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end border-0 shadow">
                                    <li><a class="dropdown-item active" href="#">Top Comments</a></li>
                                    <li><a class="dropdown-item" href="#">Newest First</a></li>
                                    <li><a class="dropdown-item" href="#">Oldest First</a></li>
                                </ul>
                            </div>
                        </div>

                        <div class="comment-form">
                            <div class="d-flex gap-3 mb-3">
                                <img src="https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?w=100&h=100&fit=crop&crop=face" class="rounded-circle" width="40" height="40" style="object-fit: cover;">
                                <div class="flex-grow-1">
                                    <textarea class="form-control" placeholder="Share your thoughts on this article..." id="commentInput"></textarea>
                                </div>
                            </div>
                            <div class="d-flex justify-content-end">
                                <button class="btn btn-primary" onclick="postComment()">
                                    <i class="bi bi-send me-2"></i>Post Comment
                                </button>
                            </div>
                        </div>

                        <div id="commentsList">
                            <div class="comment-item">
                                <img src="https://images.unsplash.com/photo-1494790108377-be9c29b29330?w=100&h=100&fit=crop&crop=face" class="comment-avatar" alt="User">
                                <div class="comment-content">
                                    <div class="comment-header">
                                        <span class="comment-author">Sarah Johnson</span>
                                        <span class="comment-time">2 hours ago</span>
                                    </div>
                                    <p class="comment-text">This is such a comprehensive overview of AI's impact! I particularly appreciated the section on healthcare applications. The potential for early disease detection through machine learning is truly game-changing.</p>
                                    <div class="comment-actions">
                                        <span class="comment-action" onclick="toggleLikeComment(this)"><i class="bi bi-heart"></i> 24</span>
                                        <span class="comment-action" onclick="showReplyForm(this)"><i class="bi bi-reply"></i> Reply</span>
                                        <span class="comment-action"><i class="bi bi-flag"></i> Report</span>
                                    </div>
                                </div>
                            </div>

                            <div class="comment-item">
                                <img src="https://images.unsplash.com/photo-1500648767791-00dcc994a43e?w=100&h=100&fit=crop&crop=face" class="comment-avatar" alt="User">
                                <div class="comment-content">
                                    <div class="comment-header">
                                        <span class="comment-author">David Park</span>
                                        <span class="comment-time">5 hours ago</span>
                                    </div>
                                    <p class="comment-text">Great article! However, I think we need to discuss more about the environmental impact of training large AI models. The energy consumption is a real concern that often gets overlooked in these discussions.</p>
                                    <div class="comment-actions">
                                        <span class="comment-action" onclick="toggleLikeComment(this)"><i class="bi bi-heart"></i> 18</span>
                                        <span class="comment-action" onclick="showReplyForm(this)"><i class="bi bi-reply"></i> Reply</span>
                                        <span class="comment-action"><i class="bi bi-flag"></i> Report</span>
                                    </div>
                                    
                                    <!-- Nested Reply -->
                                    <div class="comment-item mt-3" style="border-bottom: none; padding-bottom: 0;">
                                        <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=100&h=100&fit=crop&crop=face" class="comment-avatar" style="width: 36px; height: 36px;" alt="User">
                                        <div class="comment-content">
                                            <div class="comment-header">
                                                <span class="comment-author">Michael Chen</span>
                                                <span class="badge bg-primary" style="font-size: 0.7rem;">Author</span>
                                                <span class="comment-time">4 hours ago</span>
                                            </div>
                                            <p class="comment-text" style="font-size: 0.95rem;">You're absolutely right, David. That's a crucial point I should have addressed. The carbon footprint of training large models is significant, and there's growing research into more efficient architectures and green AI initiatives.</p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="comment-item">
                                <img src="https://images.unsplash.com/photo-1438761681033-6461ffad8d80?w=100&h=100&fit=crop&crop




















                                <div class="comment-content">
                                    <div class="comment-header">
                                        <span class="comment-author">Emma Wilson</span>
                                        <span class="comment-time">8 hours ago</span>
                                                                           <span class=" </div>
                                    <p class="comment-text">I'vecomment-author">Emma Wilson</span>
                                        <span class been=" followingcomment AI-time developments closely, and">8 hours ago</span>
                                    </div this article perfectly captures the current landscape. The ethical considerations section>
 is particularly                                    important -  we need more discussions like this in the tech community.</p>
                                    <div class="<p class="comment-text">comment-actionsI've">
                                         been<span following class AI="comment-action developments" onclick=" closely,toggleLike andComment(this)"> this<i class="bi article bi-heart"></ perfectlyi>  captures42</span>
 the                                        <span class="comment current-action" onclick="showReplyForm(this landscape)"><i. class="bi The bi-reply"></i> Reply ethical</span>
 considerations                                        <span section class=" iscomment-action"><i particularly class="bi bi important --flag"></ wei need> Report</span more discussions>
                                    </ likediv>
 this in                                the </ techdiv community.</>
p                           >
 </                                    <div class="div>

comment-actions">
                                                                    <div<span class="comment class-action" onclick="="toggleLikeCommentcomment(this)">-item">
<i class="bi                                bi-heart"></i>  42</span>
<img src                                        <span class="="comment-action" onclick="showReplyForm(this)https://images"><i class=".unbi bi-resplash.comply"></i>/photo Reply</span>
                                       - <span class150679="comment-action477"><i class8202="bi bi-c-flagad84"></i> Reportcf</span>
45f                                    </1div>
d                                </?wdiv>
=                            </100div&>

                           h <div= class100&="commentfit=c-item">
rop                                &<img srccrop="=facehttps://images".un classsplash="comment.com-/avatarphoto" alt-="150User679">
                               477 <div820 class="2comment-content-c">
ad                                    <div84 class="comment-headercf45">
f                                        <span class1="commentd-author">James? Miller</spanw>
=                                        100<span class="comment&-timeh">=12 hours100 ago</span&>
fit                                    </=cdiv>
                                   rop <p& class="comment-textcrop">As someone=face working in" healthcare tech, class I can confirm that=" AI is alreadycomment making huge strides-. We're seeing diagnosticavatar accuracy improvements of" 15-20 alt="%User in radiology departments using">
 ML-assisted                                 tools.</p<div>
                                    class=" <div classcomment="comment-content">
-actions">
                                                                            <div class<span="comment class-header">
                                        ="comment<span class-action"="comment-author onclick">James Miller</span="toggle>
                                        <spanLike class="comment-timeComment">12 hours(this ago</span>
                                    </div)>
                                    <p"> class="comment<i-text">As someone working in healthcare class=" tech, I canbi confirm that AI is bi already making huge strides-heart. We're seeing"></i diagnostic accuracy improvements>  of 1531-20%</span>
 in radi                                        ology departments using<span class ML-assisted="comment tools.</-actionp>
                                   " onclick=" show<div classReplyForm(this="comment)-actions">
"><i class                                        <span class="bi bi="comment-reply-action"></i" onclick>=" ReplytoggleLike</span>
Comment                                        (this)<span"> class<i=" class="comment-actionbi"> bi-heart<i"></ class="ibi> bi-flag "></i31> Report</span</span>
                                       >
                                    </div >
                               <span </div>
 class="                            </div>

                            comment-action<div class"="comment-item onclick">
                                ="<img src="showReplyhttps://Formimages.unsplash.com(this)/photo">-154400<i5313 class="-94biddf028 bi6-redfply"></2?wi>= Reply</span100&>
h                                        =<span class100&="commentfit-action">=c<i classrop="&bi bi-flagcrop="></iface"> Report</span class>
                                    </="commentdiv-avatar>
                                </" altdiv>
="User                            </div">
                               >

                            <div <div class="comment class="comment-content">
-item                                    <div">
                                 class="<img src="comment-headerhttps://">
images.unsplash                                        <span class.com/="commentphoto--author154">Lisa4005313 Anderson</span-94>
ddf028                                        6df2<span class?w="=comment100&h-time=100">1&fit=crop day ago&crop</span>
=face                                   " class </div="comment-avatar>
                                    <p" class=" alt="comment-textUser">
">The creative                                 industry applications<div you mentioned class=" are fascinating.comment-content I've started using">
 AI tools in                                     my design<div class workflow and they've=" actually enhancedcomment-header my creativity rather than replacing it. Great read!</p">
                                        <span class=">
comment-author                                    <div class="">Lisa Anderson</spancomment-actions">
                                        <span class="comment-action">
                                        <span class="comment-time">1 day ago</span>
                                    onclick="toggleLikeComment(this)"><i class="bi bi-heart"></i> </div>
                                    <p class="comment-text">The creative industry applications you mentioned are 15</span>
                                        <span class="comment-action" onclick="showReplyForm(this)"><i class=" fascinating. I've started using AI tools in my design workflow and they've actually enhanced my creativity ratherbi bi-reply"></i> Reply</span>
                                        <span class=" than replacing it. Great read!</p>
                                    <div class="comment-actions">
                                       comment-action"><i class="bi bi-flag"></ <span class="comment-action" onclick="toggleLikeComment(this)"><i class="i> Report</span>
                                    </bi bi-heart"></i> 15</span>
                                        <span class="comment-actiondiv>
                                </div>
" onclick="showReplyForm(this)"><i class="bi bi                            </div>
                        </div-reply"></i> Reply</span>
                                       >

                        <div class="text-center mt <span class="comment-action"><i class-4">
                            <button="bi bi-flag"></ class="btni> Report btn-outline-primary"</span>
                                    onclick </="div>
load                               MoreComments </div()">
>
                                                           </ div<i>
                        class=" </divbi bi>

-arrow                       -down -circle<div me class-2=""></texti>-centerLoad mt More- Comments
4                            </">
button                           >
                        </ div<button>
                    </ classdiv>
="               btn </div>

 btn               -outline <div class-primary="col"-lg- onclick3">
="                   load <div classMore="tCommentsrending-sidebar()">
                       ">
 <div                                class="sidebar -card">
                            <h4<i class="sidebar-title class"><i class="="bi bi-person"></i> About thebi Author</h4>
                            bi <div class="-arrowtext-center">
                                <img src="-downhttps://images.un-circlesplash.com/ mephoto-150-70032111629-0"></a1idd722>8fLoad2 Mored?w= Comments
150                            </&buttonh=>
                       150 </div&>
fit                    </div=c>
               rop </div&>

                <divcrop class="col-lg=face-3">
                   " <div class=" classtrending-sidebar">
                       ="rounded <div class="sidebar-card-circle">
                            <h4 class=" mbsidebar-title"><i class="bi-3 bi-person"></i>" About the Author</h4>
 width="                            <div class80"="text-center">
 height                                <img src="80="https://"images.unsplash.com style="/photoobject-fit-150700: cover3211169; border-0a1: dd72238fpx solid2d white?w; box=-shadow150&:h= var150(--shadow&fit=crop-md);&">
crop                               = face"<h class5=" stylerounded="-circle mbfont--family3:" ' widthInter="',80 sans-serif;" height font-weight="80": 700;"> styleMichael=" Chen</h5object>
                               -fit <p: class=" covertext-muted" style="; borderfont-size:: 0 .9rem3;">AI Researchpxer & solid Tech Writer. Exploring the white intersection of technology; and humanity box.</p-shadow>
                               : <div var class="(--shadowd-md-flex justify);-content">
-center gap-                               3  mb-3<h5">
                                     style<span class="="fonttext-center">-family<strong>48</strong: '><br><small class="text-muted">Articles</small></span>
                                    <span classInter',="text-center sans-serif"><strong>12; font-weight.5: k</strong700;">Michael><br Chen</h5><small>
                                class=" <p class="text-mutedtext-muted">" style="font-size: 0Followers</small.9rem;">AI Researcher></span & Tech Writer. Exploring the>
 intersection of technology and humanity.</                                </p>
                                <div classdiv="d-flex justify-content-center>
 gap-3 mb-                               3">
                                    <span  class="text-center<button"><strong class=">48</strong><brbtn><small class=" btntext-muted">-primaryArticles</small></ wspan>
                                   - <span100 class="text"-center"> onclick<strong>12="showToast.5k('</strong>Following Michael<br Chen><small!', ' class="successtext')">
-muted                                   "> <i class="Followers</smallbi bi></-person-plusspan>
 me-                               2"></ </idiv>Follow>

                                                               </ button>
<button                            class </div="btn>
                        btn-primary </div w>

-                        <div100" class=" onclicksidebar="-cardshow">
                           Toast ('<h4Following class=" Michaelsidebar Chen-title"><i class!', '="bi bi-journalsuccess-text"></')i> More">
 from Michael                                   </h4>
                             <i<div class=" classt="rending-item" onclickbi="show biArticleDetail-person(13)">
-plus me                                -<div class2=""></trending-contenti>">
Follow                                   
                                <h </4button>
>Understanding                            Neural </div Networks:>
                        A Visual </ Guidediv>

</h4>
                                                            <div class<span>3="sidebar days ago ·-card">
                            5 min <h4 read</span>
 class="                                </divsidebar-title">>
                            </<i class="divbi bi-j>
                            <divournal-text"></ class="ti> Morerending from Michael</h4-item" onclick>
                            ="show<div class="tArticleDetailrending-item"(14 onclick="showArticle)">
Detail(13)                               ">
 <div                                <div class="t class="rendingt-content">
                                    rend<h4>ing-contentUnderstanding Neural Networks">
: A Visual                                    Guide</h4 >
                                    <h<span>43 days ago>The Ethics ·  of5 min read Aut</span>
onomous                                </div>
 Vehicles                            </</hdiv>
4                            >
<div class="                                   t rending-item<span" onclick>="showArticle1Detail week(14 ago)">
                                <div class ·=" t7rend mining-content read</span">
>
                                                                    </<hdiv>
4>The Ethics                            </div of>
 Aut                            onomous<div Vehicles class</h="4trend>
                                   ing-item "<span onclick>="1show weekArticleDetail ago( ·15 )7">
                                min <div read</span class="trend>
ing-content                               ">
                                    </ <h4div>Quantum>
 Computing:                            The Next Frontier</h4>
 </                                    <spandiv>2 weeks ago · >
6 min read                           </span>
                                 </div>
                            </<divdiv>
                        </div class=">

                        <div classt="sidebarrend-card">
ing                            <h4-item class"="sidebar onclick="-title"><i classshow="bi bi-tagsArticle"></i> RelatedDetail Topics</h4(15)>
                            <div class="tag-cloud">
                               ">
 <span                                 class="tag">#artificial<div-intelligence</span>
 class                                <span class="t="tag">rend#machine-learninging-content</span>
                               ">
 <span class                                    ="tag<h4">#deep-learning>Quantum Computing: The</span>
 Next Frontier                                </h4>
<span class                                    ="<span>2 weeks ago ·tag"> 6 min read</span#>
                                </div>
                           neural </div>
                        </div>

-network                        <div classs="sidebar-card">
                            <h4</span>
 class="sidebar-title"><i                                class="bi bi-tags"></ i> Related Topics<span</h4>
                             class<div class="tag-cloud">
                                ="<span class="tag">tag#artificial">-intelligence</span>
#                                <spandata-sc class="iencetag">#</spanmachine-learning>
</span>
                                                               <span  class="<spantag"> class="#tagdeep-learning">#</span>
tech                               - <spanethics class</span=">
tag">                            </#divneural>
                        </-networkdivs</span>
>
                    </                               div >
<span                class </div="tag>
            </">div#>
data       -sc </iencediv>
</span   >
 </                               section>

    <!--  CREATE<span POST PAGE -->
 class    <section id="="createPagetag" class="">page-section">
        #<div class="containertech py-5-">
            <div classeth="create-postics-container">
               </span <h2 class=">
create-post-title                            </">Create New Article</hdiv2>
>
                
                                        </<form iddiv="create>
Post                   Form" on </submitdiv>
="               publish </Articlediv(event>
)            </">
div>
                           </div >
<div    </section>

 class    <!--=" CREATE POST PAGE -->
   mb <section- id="createPage4" class="page-section">
">
                               <div class=" container py-<div5">
            class <div class="="createimage-post-container">
                -upload<h2-area class="create"-post-title onclick="">Createdocument New Article.get</h2ElementBy>
Id('                
               cover Image').click()">
<form                            <i id=" class="bicreate bi-image"></PostFormi>
                            <h" on5>Upload Cover Imagesubmit</h5>
                            ="<p class="textpublishArticle-muted mb-0">Click to(event upload or drag and drop</p>
)">
                            <input type="                   file" id=" <divcoverImage" hidden class accept="image/*="mb" onchange-4="previewImage">
                       (this) ">
                        </<div class="div>
image-upload                        -area"<div id onclick="document="image.getElementById('coverImagePreview" class="').click()">
mt-                            <i3 class="bi bi d-none-image"></i>
">
                                                       <h5> <imgUpload Cover Image</h src="" class5>
                            <p="img-fluid rounded class="text-muted mb-0">" style="max-height: 300px; width:Click to upload or drag and drop</p>
                            <input type="file" 100 id="%; object-fit: covercoverImage" hidden accept="image;">
                            /*" onchange<button type="="previewbuttonImage(this" class=")">
                        </btn btn-sm btndiv>
                        -outline<div id-danger=" mtimagePreview-"2 class="mt" onclick="removeImage()">
                                <i class="-3 d-none">
                            <img src="" class="img-fluid rounded" style="max-heightbi bi: 300px; width-trash: 100 me%; object--fit: cover1;">
                           "></ i><button typeRemove
                           ="button" class="btn btn-sm btn-outline-danger mt </button>
                        </div>
                   -2" onclick="removeImage </div>

                   ()">
                                <div class <i="form-floating mb- class="bi bi-trash4">
                        <input type=" me-1"></i>textRemove" class="
form-control" id="articleTitle" placeholder="Article Title" required>
                        <label for="articleTitle">Article Title</label>
                    </div>

                    <div class="row mb-4">
                        <div class                            </button>
                        </div>
                    </div>

                    <div class="form-f="col-md-6">
                            <div class="loatingform mb-floating">
                                -<select class="form-select4">
" id="                       articleCategory">
                                     <option value<input="technology">Technology type</option>
                                    <option=" value="design">textDesign</option>
                                   " <option value=" classbusiness">Business</option=">
                                    <optionform value="l-controlifestyle">L" idifestyle</option>
="article                                    <optionTitle" value=" placeholdertravel="Article">Travel</option Title">
 required                                    >
                       <option value <label for="articleTitle="health">Article Title"></label>
                   Health</option </div>

                    <div class>
="row mb-4                               ">
                         </<div class="colselect-md-6">
                            <div class>
="form-floating">
                                                               <select class="form-select" id=" <labelarticleCategory">
                                    <option value="technology">Technology</option>
                                    for=" <option value="designarticle">Design</optionCategory>
                                    <option"> value="business">CategoryBusiness</option</label>
                                    <option>
 value="                           lifestyle"> </divLifestyle>
</option>
                        </                                    div<option value>
="travel                        "><divTravel class="</option>
                                   col -md-<option value6="">
                           health ">Health<div</option class=">
form                               -f </loating">
select                               >
                                 <input<label type=" fortext=""article classCategory">="form-control"Category id="</labelarticleTags>
" placeholder                           ="Tags </ (commadiv separated)">
                                >
<label for="article                       Tags">Tags </ (comma separateddiv)</label>
                            </div>
>
                        </                       div>
                    </ div>

<div                    <div class class="mb-4="">
                       col <div-md class="editor-toolbar-">
                           6 <button">
 type                           ="button" <div onclick class="format="Textform('bold-floating')">">
<i class                               ="bi <input bi-type-bold"></ type="texti></"button>
 class="                            <buttonform-control type="" idbutton" onclick="article="formatTags"Text(' placeholder="Tagsitalic')"> (<i classcomma separated)">
="bi                                <label bi-type for="articleTags-italic">Tags ("></icomma separated)</label>
                           ></button>
                            </div>
                        </div >
                    </<button typediv>

                    ="<div classbutton"="mb-4">
 onclick                        <div class="="formatText('editor-toolbar">
                            <button type="button"underline onclick="format')">Text('bold<i')"><i class=" class="bi bi-typebi bi-type-bold"></i-underline></button"></i>
                            ></button>
                            <button type="button<button type="button" onclick="" onclick="formatText('h2')"><i class="bi bi-type-h2"></i></button>
formatText('italic')"><i class="bi                            <button type="button" onclick="formatText('quote')"><i bi-type-italic"></i></button>
                            <button type="button" class=" onclick="formatTextbi bi('underline-quote"></')">i<i></ class="bibutton>
 bi                            <button type="button"-type-underline"></i></button onclick="formatText('>
                            <button type="link')button"><i" onclick class="bi="format bi-link-Text('45degh2"></i></')">button>
<i                            class=" <button typebi bi-type="button"-h onclick2"></i="formatText></('listbutton>
                           ') "><i<button type=" class="button" onclickbi bi="formatText-list-ul('quote')"></">i<i class="></buttonbi bi-quote>
                        </"></i></buttondiv>
                           >
 <button type                       ="button" onclick ="format<divText class('link')">="<i classeditor="bi bi-content-link"-45deg"></i></button id="article>
Editor                            <button" type content="button" onclick="formateditable="trueText('list')">" placeholder="<i classStart writing your article...="bi bi-list">
                            <p>Start writing your amazing article here...</p>
                        </div-ul"></i></button>
>
                    </div>

                                           <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <button type="button" class="btn btn-outline-secondary me-2" onclick="saveDraft()">
                                <i </div>
                        <div class=" class="bi bi-save me-2"></i>Save Draft
                            </button>
                            <button type="button"editor-content" id="articleEditor" content class="btn btn-outline-secondary" onclick="previewArticle()">
                                <i class="bi bi-eye me-2"></i>Preview
                           editable="true" placeholder </button>
                        </="div>
Start writing                        <button your article type="submit" class...">
                            <p="btn btn-primary>Start writing your btn-lg">
 amazing article                            here...</p>
                        <i </div>
                    </div>

 class="                    <div class="d-flex justify-contentbi bi-between align-items-center">
                        <div>
                            <button type="button" class="btn btn-send-fill-outline-secondary me-2" onclick="saveDraft()">
                                 me<i class="bi bi-save me-2"></i>-2Save Draft
                            </button>
"></                            <button type="buttoni" class="btn> btn-outline-secondary"Publish onclick="previewArticle()">
                                Article
 <i class="bi bi-eye me-2                       "></i> </Preview
                            </buttonbutton>
                       >
                    </div </>
                       div <button>
                type="submit" class </form="btn btn>
           -primary btn </-lgdiv">
>
                                   </ <idiv class>
="bi    bi </section-send>

-fill    me <!--- PROFILE PAGE -->
2"></    i><section idPublish Article="profile
Page                       " </ class="button>
page-section                   ">
        </ div<div>
 class               =" </profileform-header>
           ">
 </           div <div>
        class=" </divcontainer>
 text-center    </">
section               >

    <img <!-- src PROFILE=" PAGEhttps -->
://   images .un<sectionsplash id=".comprofilePage/"photo- class147="209page964-section578">
5-       565 8abf<div4 classff4="eprofile-header?w">
=           200 &h<div= class200="&containerfit text=crop-center&">
crop               = face<img" class src="="profile-avatarhttps-large://" alt="Profileimages">
.un                splash<h1 class=".comprofile-name">/Alex Thompsonphoto</h1>
                -<p class="147profile-bio">Full-stack developer209, tech blogger964, and open578-source enthusiast. Writing about code5, design,- and the565 future of8 technology.</pabf>
                4<div classff="profile4-statse-bar">
?                    w<div class=200="profile&-stat-item">
h=                        200&<span class="fitprofile-stat=crop-value">24&</span>
                       crop= <span class="face"profile-stat class="-label">Articles</spanprofile-avatar>
-large                    </div>
                   " alt="Profile <div class="profile">
                -stat<h1 class="profile-item">
                       -name">Alex Thompson</h <span1>
                 class="<p class="profileprofile-st-bio">Full-stack developer,at tech blogger,-value"> and open-source enthusiast. Writing about code8, design, and the future. of technology.</p>
               5k <div class="</spanprofile-stats-bar">
                   >
 <div class="                        profile-stat<span-item">
                        <span class class="profile-st="profileat-value">24</span-st>
                        at<span class-label="profile-st">at-labelFollow">Articlesers</span>
</span                    </>
div>
                    <div                    </div class>
="profile                   -st <divat-item">
 class="profile                        -stat<span-item">
 class="                        <spanprofile-st class="atprofile-st-value">at8-value">.342</span5>
k                        </span<span>
 class                       ="profile -st<spanat-label class">Following</span="profile>
-st                   at </-labeldiv>
">Follow                    ers<div</span class>
="profile                   -stat </-item">
div                        >
<span                    class=" profile-stat-value<div class">125k</span=">
                        profile<span class-st="atprofile-stat-label-item">Total">
 Views</span>
                                           </div>
                 </div<span>
                class <div=" class="mt-profile-st4">
at                   -value <button"> class="342btn</span>
 btn                       -light me <span- class="profile2" onclick="-stshowToastat-label('Profile">Following updated!',</span>
 'success                    </')">
div>
                        <i                     class<div class="bi bi-pencil="profile-st me-2"></at-item">
                        <span class="profile-stati>Edit Profile
                    </button-value">125k</span>
                        <span class="profile-stat-label">Total Views</span>
>
                    <button class="btn btn-outline-light">
                        <i class="bi bi-gear me-2"></                    </div>
                </div>
                <div class="mt-4">
                    <buttoni class=">Settingsbtn btn
-light me-2                   " onclick=" </buttonshowToast>
('Profile updated               !', ' </success')">
div                        >
<i            class=" </divbi bi-pencil me->
       2"></ </divi>Edit>

 Profile
                           <div class=" </button>
container                     profile<button class="-content">
           btn btn-outline-light">
 <div class="text-center                        <i class="bi bi-gear me- mb-4">
                <div class="profile-tabs">
                    <button class="profile-tab active" onclick="switchProfileTab(this, 'articles')">Articles2"></i>Settings
                    </button>
                </div>
            </div>
        </</button>
                    <button class="profile-tab" onclick="switchProfileTab(this, 'saveddiv>

        <div class="container profile-content">
')">Saved</button>
            <div                    <button class class="="profile-tab" onclicktext-center="switch mbProfileTab-(this,4">
 'liked               ')"> L<diviked</button class=">
profile                    -tabs<button">
                    class ="profile<button-tab class="" onclickprofile-tab=" activeswitchProfile" onclickTab(this="switchProfile, 'about')Tab(this">About, '</button>
               articles') </div">Articles>
           </button>
 </div>

                                <div<button class id="profile="profileArticles"-tab class="profile" onclick="-tab-contentswitchProfile">
                <divTab(this, class=" 'savedrow g-')">4">
Saved</button                    >
                    <div class<button class="col="profile-md-tab"-6 onclick="switch">
                       ProfileTab(this , 'liked<article class')">="Liked</button>
article                    -card"<button class onclick="profile-tab="" onclick="showswitchProfileArticleTab(this,Detail 'about')(">About</button>
               16) </div>
">
                                       </ div>

           <div class=" <div id="articleprofileArticles-card" class-image">
="profile                                -tab-content<img">
                src=" <divhttps:// classimages="row.un g-splash.com/4photo">
                    -146174928068<div4 class="-dcccolba630-md-6e2f6">
                        <article class?w="=600article-card&" onclick="h=400show&ArticleDetailfit(=c16)">
                            <div class="articlerop" alt="Article-card-image">
                                <img src="">
                                <span class="article-category-badgehttps">://images.unsplash.com/photo-146174928068Technology</span>
                            </div>
                            <div class="article-card-body">
                                <h4-dccba630e2f6?w=3 class="article-card-title">Getting Started with WebAssembly: A Practical Guide</h6003>
&h=400&fit=crop" alt="                                <p class="article-card-excerpt">Article">
                                <span class="article-category-badge">Technology</span>
                            </div>
                            <div class="article-card-body">
                                <h3 class="article-card-title">Getting Started with WebAssembly: A Practical GuideLearn how to leverage WebAssembly to bring near-native performance to your web applications...</p>
                                <div class="article-card-footer">
                                    <div class="article-stats">
                                        <span class="article-stat"><i class="bi bi-heart"></i> </h3>
                               456</span>
                                        <p class="article-card-excerpt">Learn how to leverage WebAssembly to bring near-native performance to your web <span class="article-stat applications...</p>
                                <div class="article-card-footer">
                                    <div class="article-stats">
                                        <span class="article-stat"><i"><i class="bi bi-chat"></i> 78</span>
                                        <span class="article-stat"><i class class="bi="bi bi-eye bi"></-hearti>"></ i5>. 2k456</span</span>
>
                                    </div>
                                    <span class="text                                        <span class="article-stat">-muted<i class" style="="bifont bi-chat-size: 0.85rem;">"></i> 78</span>
                                       2 days  ago<span class</span>
                               =" </div>
                           article-st </atdiv>
">                        </article<i>
                    </ classdiv>

                   ="bi <div class="col bi-md-6-eye">
                       "></ <articlei class="article>-card" onclick ="5.2k</span>
                                    </div>
showArticleDetail(17)">
                            <div class="article-card                                    <span class="text-image">
                                <img src-muted" style="font="https://images.unsplash.com/photo-1550439062-609e-size: 0.85rem;">2 days ago</span>
                                </div>
                            </div>
                        </article>
                    </div>

                    <div class="col-md-6">
1531270e?w=600&h=400&fit=crop" alt="Article">
                                <span class="article                        <article class="-category-badge">Designarticle-card" onclick="</span>
                            </showArticleDetail(17)">
                            div>
                            <div class="article-card-body">
                                <h<div class="article-card-image">
                                <img src="https://images.unsplash.com/photo-31550439062-609 class="e1531270earticle-card?w=600&h=400&fit=crop" alt-title">Color Theory for Developers: Beyond="Article">
                                the Basics</h3>
                                 <span class="article-category-badge">Design</span<p class="article-card-excerpt">Understanding>
 color                            psychology </ and accessibilitydiv in modern>
                             web design<div class...</p>
="article-card                                <div class="article-body">
                                <h3 class="article-card-footer">
                                    <div class="article-card-stats-title">
">                                       Color <span Theory for Developers: Beyond the Basics</h3>
                                 class="article-stat"><i class="bi bi-heart"></i> 234</span>
                                        <p class="article-card-excerpt"><span class="article-stat"><i class="bi bi-chat"></i> Understanding color psychology and accessibility in modern web design...</p>
                                <div45</span>
                                        <span class="article-stat"><i class="bi bi-eye"></i> 3.1k</span>
                                    </div>
                                    <span class class="article-card-footer">
                                    <div class="article-stats">
                                        <span class="article-stat"><i class="text-muted" style="font-size: 0="bi bi-heart"></i> 234</span>
                                        .85rem;">1 week<span class="article-stat ago</span>
                                </div>
                            </div>
                        </article>
                    </div>

                    <div class="col-md-6">
                        <article class="article-card"><i class="bi bi-chat"></i> 45</span>
                                        <span class="article-stat"><i class="bi bi-eye"></i> 3.1k</span>
                                    </div>
                                    <span class="text-muted" onclick="showArticleDetail(18" style="font-size: 0).">
                            <div class="85rem;">1 week ago</span>
article-card-image">
                                <img src="https://images.unsplash.com/photo-1517694712202                                </div>
                            </div>
                        </article>
                   -14 </divdd9538aa97?w=600&h>

                    <div class="col-md-6">
=400                        &fit<article class="article=c-card"rop onclick="showArticleDetail(18)" alt="Article">
">
                            <div class="article-card-image">
                                                                <span class="article<img src="https://images.unsplash.com/photo-1517694712202--category-badge">Technology</span>
                            </div>
                            <div class="article-card-body">
                                <h3 class="article14dd9538aa97?w=-card600-title">&hDocker= for400 Beginners&fit:=c Containerizerop Your Applications"</h alt3=">
                                Article<p">
 class="article-card                                -excerpt"><spanA step-by class-step guide=" to understanding and implementingarticle Docker in your-category development workflow...</p-badge>
                                <div"> class="article-cardTechnology-footer">
                                    </span<div>
 class="article-stats">
                                                                   </ <span classdiv="article>
-stat"><i class                            ="<divbi bi class-heart=""></iarticle>-card -body678</span">
                               >
                                        <h 3 class="<span class="article-card-title">article-stDocker for Beginat">ners: Container<i class="ize Your Applications</h3bi bi>
                                <p class="-chat"></article-cardi>-excerpt">A 92</span step-by-step>
 guide to understanding and                                         implementing Docker in<span class=" your development workflow...</particle-stat>
                                "><div class="article<i class="-card-footer">
bi bi                                    <div-eye"></ class="articlei>-stats ">
                                       8. <span class="article7k-stat</span">>
                                   <i class=" </bi bidiv-heart"></>
i>                                    678 </span>
<span                                         class="<span classtext="article-muted-st"at"> style<i class="bi="font bi-chat"></i-size> :92</span >
0                                        <span class="article-stat"><i class=".85rem;">2 weeks ago</span>
                                </bi bidiv>
                            </-eye"></div>
i>                        </article>
                     </div8>

                    .<div class7="colk-md-</span6">
>
                        <article class                                   ="article </-card" onclick="divshowArticleDetail>
(                                   19 )">
                           <span <div class class="="articletext-card-image-muted">
"                                style <img=" src="font-size: 0.85rem;">https://images.unsplash.com/photo2 weeks- ago155</span>
                               506 </div693>
                            </1-div>
                        </4365article>
                    </divd>

                    <div14bab class="col-md-68">
                       c <article? class="warticle-card="600 onclick="show&ArticleDetail(h=19)">
400                           & <div class="article-card-image">
fit=crop" alt="                                <img src="https://images.unsplash.com/photo-155506Article">
                                <span class="article-category-badge">Business</span>
6931                           - </4365div>
                           d14 <divbab8 class="carticle-card?w-body">
                                =<h3600& class="harticle-card=-title">Freel400&ancing in Tech: Buildingfit a Sustainable Career</h3=crop" alt=">
                                <p class="article-card-excerpt">Tips and strategies for thriving as an independent developer in today's market...</p>
                                <div class="article-card-footer">
                                    <div class="article-stats">
                                       Article">
                                <span class="article-category-badge <span class="article-stat"><i class="bi bi-heart"></i> 345</span>
                                        <span class="article-stat">">Business</span>
                            </<i class="bi bi-chat"></idiv>
                            > 56</span<div class=">
                                        <spanarticle-card class="-bodyarticle-st">
                               at <h">3<i class=" classarticle="-cardbi bi-eye"></-title">Freelancing in Tech: Building a Sustainable Career</h3i>
                                <p class="article-card-ex> 4.3kcerpt">Tips and strategies for thriving as an independent developer in today's market...</p>
                                <div class="article-card-footer">
                                    <div class="article-stats">
                                        <span class="article-stat"><i class="bi bi-heart"></i> 345</span>
                                        <span class="article-stat"><i class="bi bi-chat"></i> 56</span>
                                        <span class="article-stat"><i class="bi bi-eye"></i> 4</span>
                                    </div>
                                    <span class="text-muted" style="font-size: 0.85rem;">3 weeks ago</span>
                                </div>
                            </div>
                        </article>
                    </div>
                </div>
            </div>

            .3k</span>
                                    </div>
                                    <span class="<divtext id="profile-muted"Saved" class style="profile-tab="-content" style="displayfont-size: none;">
                <div: 0 class="empty-state">
.85rem                    <i class="bi bi-bookmark"></i;">3 weeks ago>
                    <h3>No Saved Articles</h3>
</span>
                                                   <p>Articles you save will appear here for easy access.</p>
                    <button class="btn btn-primary mt </div>
                            </div>
                        </article>
                    </div>
                </div>
-3           " onclick="showPage </div>

           ('explore')">Explore Articles <div id</button>
                </="profileSaved"div>
            </div class="profile-tab-content>

            " style="display<div: none;">
 id="                <divprofileL class="empty-stateiked"">
                    <i class=" class="bi biprofile-tab-bookmark"></i>
-content                    <h3">No Saved Articles</h3 style>
                    ="<p>Articles you savedisplay will appear: none here for easy access.</p>
                   ;">
                <button class="btn btn -primary mt-<div3" onclick class="showPage="('rowexplore') g">Explore Articles-</button>
               4 </div">
>
                               </div>

             <div<div id=" classprofileL="ikedcol" class-md="profile--tab6-content">
" style                       =" display<article: class none=";">
article-card               "  onclick<div=" class="showArticleDetailrow(20) g">
-                           4 <div class">
="                   article -card-image">
<div                                class <img=" srccol="https-md://images.un-6splash.com/">
photo-                       149805010 8023<article-c524 class9f4df085?="w=600article&h=400&fit=c-cardrop" alt"="Article">
                                onclick <span class="="article-category-badge">Technology</spanshow>
                           Article </div>
                            <div classDetail="article(-card-body">
20                                <h3) class="">
article-card                           -title ">The<div Complete class Guide to="article-card TypeScript-image</h3">
>
                                                                <img<p src class="https="article-card://images-excerpt.unsplash">Master.com/ TypeScriptphoto-149 from basics to805010 advanced patterns8023-c524 with practical9f4 examples...</pdf085?w>
                                <div=600&h=400 class="article&fit=crop-card-footer" alt="Article">
">
                                                                    <span class="<div classarticle-category-badge">Technology="article</span>
                            </div-stats>
                            <div class">
                                        ="article-card-body<span">
 class                                <h="3 classarticle="article-st-card-title">The Complete Guide to TypeScript</h3>
at liked"><i class="                                <p class="biarticle-card bi-heart-excerpt">Master Type-fill"></Script fromi basics to advanced> patterns with 892</span practical>
 examples...</                                       p <span>
 class="article                                <div-st classat">="article<i class-card="bi bi-footer">
                                   -chat"></i ><div  class134</span>
="                                    </div>
article-stats">
                                        <span                                </div>
                            </div class>
                       =" </articlearticle>
-st                   at liked"><i </div>
                </div class="bi>
            bi </div-heart-fill>

            <div"></i> id 892</span="profileAbout>
"                                         class="<span classprofile-tab="-content" stylearticle-stat="display:"> none;">
<i                 class="<divbi class="row bi">
-chat                    "></i<div class="> 134</span>
                                    </divcol-lg-8 mx-auto">
                        <div class="sidebar-card">
                            <h4 class="sidebar-title"><i class="bi>
                                </div>
                            </div>
                        </article>
                    </div>
                </div>
            bi-info-circle </div"></i>

           > About Me <div id</h4>
="profileAbout                            <p" class>I'm a="profile-tab passionate full-stack-content" developer with over  style="8display: none years of experience building web;">
                applications. I <div specialize in React class=", Node.jsrow">
, and                    <div cloud architecture.</ class="p>
col-lg-                            <p8 mx-auto>When">
 I'm not                        <div class coding="sidebar, you'll-card">
                            find <h me writing4 class about="sidebar-title technology"><i class,="bi contributing to bi-info-circle"></ openi> About Me-source projects</h4,>
                            or exploring new hiking <p> trails.</I'm ap>
 passionate full-stack                            
 developer with                             over 8<h5 years of experience building class web applications.="mt I-4 specialize in React mb-,3" style Node.js,="font and cloud-family: architecture 'Inter.</p', sans>
                           -serif; <p font-weight>When:  I'm not700;"> coding,Skills you'll</h5 find me>
 writing                             about<div technology, class contributing to="tag open-cloud-source projects">
,                                or exploring <span new hiking class trails=".</ptag>
">                            
                            <hJavaScript</span5 class="mt-4 mb-3" style="font>
                                <span class="tag">TypeScript-family:</span>
 'Inter                                ',<span sans class="-seriftag;">React font-weight</span:>
                                 700<span;"> class="Skills</htag">5Node.js>
</span                           >
                                 <span<div class class="="tag">tagPython</span>
                                -cloud">
                                <span class="tag"><span class="tag">AWS</span>
                                JavaScript<span class="tag">Docker</span>
                                <span class="tag">GraphQL</span>
</span>
                                <span class="tag">TypeScript</span>
                            </div>

                            <h5 class="mt-4 mb-3" style="font-family: 'Inter', sans-serif; font-weight: 700                                <span;">Connect</h5 class="tag>
                           ">React <div</span>
 class                               ="d <span-flex class="tag gap">Node-.js</span>
3                                <span class="tag">Python">
                                </span>
                               <a href <span="#" class="tag">AWS class</span>
                                <span="btn btn-outline class="tag">Docker</span>
                                <span-primary"> class="tag"><i classGraphQL</span>
                           ="bi </ bi-githubdiv>

                            <h5 me-2 class="mt-"></i4 mb->Git3Hub" style</a="font>
                               -family : '<aInter', sans-serif; font-weight href="#" class=": 700btn btn-outline-primary">;">Connect<i</h5 class=">
                           bi <div bi-t class="witterd-flex me- gap-23"></">
i>T                                <awitter href</a="#" class>
="                               btn  btn<a-outline-primary"> href="#" class="<i class="bibtn btn-outline-primary"> bi-github<i class me="bi- bi-link2edin me-"></i2"></>i>LinkedGitHubIn</a>
</a                           >
 </div>
                                                       </ div>
                   <a </div>
 href                </="#" classdiv>
="            </btndiv btn-outline>
        </div-primary">>
<i class    </="sectionbi>

 bi-t    <!--witter EXP me-LORE2"></ PAGE -->
   i>Twitter </a<section>
 id                               =" expl<aore hrefPage"="#" class class="="page-sectionbtn">
        btn-outline <div class="container py-5">
-primary"><i class="bi            <div class="text-center mb bi-linkedin me-2"></-5i>">
                LinkedIn</a<h1>
                            style=" </divfont>
                       -size: </div >
                    </div2.5>
               rem; </div font>
           -weight </div>
:        800 </div>
   ;"> </section>

   Explore Topics</h <!-- EXPLO1RE PAGE>
 -->
                    <section id<p="expl class="orePagetext-muted" class">="pageDiscover articles across-section">
        various  categories<div</p>
 class="            </divcontainer py->

            5">
<div class            <div class="="row g-4 mbtext-center-5">
 mb-               5 ">
                <h<div class="col-md-41 style="">
                   font-size :<div  class="2.card5rem border-0; font-weight shadow: -sm h800-;">Explore100 Topics" style</h1=">
               border -radius:<p var class="(--radius-lgtext-muted); overflow">Discover: hidden; articles cursor: across pointer various;" onclick categories="</pfilterByCategory('technology')">
                        >
            </div<div class="position-relative">
                            <img src="https://images.unsplash.com/photo>

            <div class="row g-4 mb-5">
                <div-151877066 class0439="col--md463-4619">
0                   af <div class="475?w=card border-0 shadow-sm600& h-100" style="h=300&border-radius: var(--radiusfit-lg); overflow=c:rop" hidden; cursor: pointer;" onclick class="="filtercardByCategory-img('-toptechnology')"">
 alt                        ="<div classTechnology="position">
                           -relative">
                            <div  class<img src="="position-absolute top-0 start-0 w-100 h-https://images.unsplash.com/photo-1518770660439-463619100" style0="afbackground475: linear?-gradient(tow=600& top, rgbah=(3000&,fit=c0,0,0rop" class="card-img.7),-top" transparent alt=");"></Technologydiv>
">
                                                       <div class <div="position- class="absolute bottom-0position- start-0 p-3absolute top text-white-">
                                0<h4 start class="-0mb-0 w" style-="font100-family: h '-Inter',100 sans-serif" style;=" font-weightbackground::  linear700-gradient;">(toTechnology</h top, rgba(0,0,04>
                                <small>1.2k, articles</small0.>
                           7), </div>
 transparent);                        </"></div>
div>
                    </div                           >
 <div class                </div>
="position                <div-absolute bottom-0 start class="col-md-4">
-0 p-                    <div class="card border3 text-white">
                                <h4 class="-0 shadow-smmb-0 h-" style="100"font-family style=": 'Interborder-radius', sans:-serif; font-weight var(--: radius700;">Technology</h4-lg>
                                );<small> overflow1.2:k hidden articles</small>
;                            </div>
                        </div>
                    cursor: pointer;" onclick="filterByCategory('design')">
                        <div </div>
                </div>
                <div class="col-md-4">
 class="                   position -relative<div">
                            class ="<img srccard border="https://images.unsplash-0 shadow-sm.com/photo- h-1561070791-252100" style="6borderd309-radius94b: var5?(--wradius=600-lg&); overflowh:= hidden300;& cursorfit=crop": pointer;" class="card onclick="-img-top" alt="Design">
                            <divfilterByCategory('design')">
                        <div class="position-absolute top-0 start- class="position-relative">
                            <img src="0 w-100 h-100" style="background: linear-gradienthttps(to:// top,images rgba.un(splash0,.com0/photo,0-1561070791,0.7), transparent);"></div-2526d30994b>
5                           ?w =600<div class="&h=300position-absolute bottom-0 start-0 p-3 text-white">
                                <h4 class="mb-0" style="font-family&fit=crop" class="card-img-top" alt="Design">
                            <div class="position-absolute top-0 start-0 w-100 h-100" style="background: linear-gradient(to top,: 'Inter', sans-serif rgba(0; font,-weight0:, 7000;">,Design</h40.7), transparent);"></>
                                <small>856 articlesdiv>
                            <div class="position-</small>
                            </div>
absolute bottom-0 start-0 p-3 text-white">
                                                        </div>
                    </div>
                </<h4 classdiv>
="mb-               0"  style="<divfont-family class: 'Inter', sans-serif="col-md-; font-weight: 700;">Design</h4">
                    <div class="card border4->
0                                shadow-sm h-100" <small>856 articles</small>
                            </div>
 style="border-radius: var(--radius-lg                       ); overflow: </ hiddendiv; cursor>
: pointer;"                    onclick=" </filterBydivCategory('business')">
>
                                       <div class="position-relative">
                            <img src="https://images.unsplash </div>
.com                <div/photo-1460925895917-afdab827c52f?w=600 class&="h=300&fit=crop" class="card-img-top" alt="Businesscol-md-4">
                   ">
                            <div class="card border-0 shadow-sm h-100" style="border-radius: <div class="position-absolute top-0 start-0 w-100 h-100 var(--radius-lg" style); overflow: hidden; cursor:="background: linear-gradient pointer;" onclick="filterByCategory('business')">
                        <div(to top, rgba(0, class="position-relative">
                           0,0,0.7 <img src="https://images.unsplash.com/photo-1460925895917-), transparent);"></afdab827cdiv52f?w=600>
                            &h=300&fit=crop<div class="position-"absolute bottom-0 class="card-img-top" alt="Business">
 start-0 p-3 text-white">
                                <h4 class="mb-0" style="font-family: 'Inter', sans-serif; font-weight: 700;">Business</h4>
                                <small>643 articles</small>
                            </div>
                        </div>
                    </div>
                </div>
                                           <div class="position-absolute top-0 start-0 w-100 h-100" style="background: linear-gradient(to top, rgba(0,0,0,0.7), transparent);"></div>
                            <div class="position-absolute bottom-0 start-0 p-3 text-white">
                                <div <h class="col4-md class-="4">
mb                    <div-0 class="card" style border-0="font shadow-sm h-100-family:" style=" 'Interborder-radius: var(--radius',-lg); overflow sans: hidden;-serif cursor:; pointer;" onclick font="-weightfilterByCategory:('lifestyle')">
                        <div 700;">Business</h4>
                                <small>643 class="position-relative">
                            <img src="https://images articles</small>
                            </div>
.unsplash.com/photo-1499951360447-b                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    19<div classbe8="card border-fe800 shadow-sm h-f5100?" style="borderw=600-radius&h=300&fit=crop" class="card-img-top" alt="Lifestyle">
                            : var(--radius-lg); overflow: hidden; cursor: pointer;" onclick="filterByCategory('lifestyle')">
                        <div class="position-relative">
                            <div class="position-absolute top-<img src="https://images.unsplash.com0 start-0 w-100 h-100/photo-1499951360447-b19be8fe80f5" style?w="background=:600 linear&h-gradient(to top=,300&fit=crop" class="card-img-top rgba(0,0,0,0.7), transparent);"></div>
                            <div class="" altposition-absolute=" bottomL-0 startifestyle-">
0 p-                           3 text <div-white">
 class                               =" <hposition-4 class="absolute topmb--0 start0"-0 style=" wfont-100-family: h- 'Inter100"', sans style="-serifbackground; font-weight::  linear-gradient(to700;">Lifestyle top, rgba</h4>
                               ( 0,<small>0432 articles,0</small,0>
                            </div>
                       .7), transparent);"></ </div>
                    </div>
div>
                                            </div<div class>
="position                -absolute<div bottom class-0 start="col-0-md p--34 text-white">
                                <h4 class="mb-0" style="font-family: 'Inter', sans-serif; font-weight: 700;">L">
                    <div class="card border-0 shadow-sm h-100" style="borderifestyle</h4>
                                <small-radius: var(-->432 articles</smallradius-lg);>
                            </ overflow: hiddendiv>
                        </div>
                    </div>
; cursor: pointer;" onclick="filterByCategory('travel')">
                                        </div>
                <div class="col<div class="position-relative">
                            <img src="https://images.unsplash.com/photo--md-4">
                    <div class="card border-1500 shadow178588-sm h804-1-af100"3ef style="285bborder470-radius?:w=600&h= var(--radius-lg);300&fit=crop overflow:" class="card-img-top" alt="Travel">
                            <div class="position-absolute top-0 start hidden; cursor: pointer;" onclick="filterByCategory('travel')-0 w">
-100 h                        <div-100" style class="="position-relativebackground">
:                            linear -gradient<img src(to="https://images.unsplash.com/photo top, rgba(0,0,0,0.7), transparent);"></-1501785888041-af3ef285b470?w=600&h=300&fitdiv>
                           =crop <div" class=" class="card-imgposition--top"absolute bottom- alt="0 startTravel">
-0                            p <div-3 class text-white">
                                <h4 class="mb="position-absolute top-0 start-0 w-100 h-100" style="-0" style="font-family: 'Interbackground: linear',-gradient sans(to-serif top,; rgba font(0,-weight: 700;">0,0,0.7),Travel</h4>
                                 transparent);"></div>
                            <small>389 articles</small>
                            </<div class="divposition>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm h-absolute bottom-0 start-0 p-3 text-white">
                                <h4 class="mb-0" style="font-family: 'Inter', sans-100" style="border-radius: var(--radius-serif; font-weight: 700;">Travel</h4>
                                <small>-lg); overflow: hidden; cursor: pointer;" onclick="filterByCategory('health')">
                        <div class="position-relative">
                            <img src="https://images.unsplash.com/photo-1512621776951-a57141f2eefd?w=600&h=300&fit=crop" class389 articles</small>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm h-100" style="border-radius: var(--radius-lg); overflow: hidden; cursor: pointer;" onclick="filterByCategory('health')">
                        ="card-img-top" alt="Health">
                            <div class="position-absolute<div class="position-relative">
                            <img src top-0 start-0 w="https://images.unsplash.com/-100 h-100" style="background: linearphoto-151262-gradient(to top,1776951-a rgba(0,0,0,057141f2eefd?.7w=600&), transparent);"></div>
                           h=300&fit=crop" class ="card<div class-img-top=""position alt="Health">
-absolute bottom-0                            <div start-0 class="position p-3 text-absolute top-0 start-white">
                                <h4 class="mb--0 w-1000" style="font h-100"-family: 'Inter', sans-serif; font-weight: 700 style="background: linear-gradient(to;">Health</h4>
                                <small>521 top, rgba(0,0,0,0.7), transparent);"></ articles</small>
                            </div>
                        </div>
                    </div>
                </divdiv>
                            <div class="position-absolute bottom-0 start-0 p-3 text-white">
                                <h>
            </div>
        </div>
   4 class="mb-0 </section>

    <!-- LOGIN MODAL -->
" style="font-family:    <div class="modal fade" id="loginModal" tabindex="-1">
        <div class 'Inter', sans-serif; font-weight: 700;">Health</h4>
                                <small="modal-dialog modal-dialog-centered">
            <div class>521 articles</small>
                            </div>
                        </div>
                    </div>
="modal-content">
                <div class="modal-header border-0 pb-                </div>
            </div>
        </div>
    </section>

   0">
                     <!-- LOGIN MODAL -->
    <div class="modal fade" id="loginModal" tabindex<h3 class="modal-title w-100 text-center" style="font-family: 'Playfair Display', serif; font-weight: 800;">Welcome Back="-1">
        <div class="modal-dialog</h3>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body pt-4">
                    <form class="auth-form">
                        <div class="mb-3">
                            <input type="email" class="form-control" placeholder="Email address" required>
                        </div>
                        <div class="mb-3">
                            <input type="password" class="form-control" placeholder="Password" required>
                        </div>
                        <div class="d modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header border-0 pb-0">
                    <h3 class="modal-title w-100 text-center" style="font-family: 'Playfair Display', serif; font-weight: 800;">Welcome Back</h3>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body pt-4">
                    <form class="auth-form">
                        <div class="mb-3">
                            <input type="email" class="form-control" placeholder="Email address" required>
                        </div>
                        <div class="mb-3">
                            <input type="password" class="form-control" placeholder="Password" required>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="rememberMe">
                               -flex justify-content-between align-items-center mb-4">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="rememberMe">
                                <label class="form-check-label" for="rememberMe">Remember me</label>
                            </div>
                            <a href="#" class="text-primary text-decoration-none">Forgot password?</a>
                        </div>
                        <button type="submit" class="btn btn-primary w-100 mb-3">Sign In</button>
                        
                        <div class <label class="form-check-label" for="remember="text-center mb-3">
                            <spanMe"> class="textRemember-muted"> meor</label>
 continue                            with</span </div>
>
                        </div>
                        
                                                    <a href="#" class="text-primary text-decoration-none">Forgot password?</a>
                        </div>
                        <button type="<button type="button" class="social-btn mb-2">
                            <i class="bi bisubmit" class="-google"></i>btn btn Google-primary w-
                        </button100 mb>
-                        3"><button type="Sign Inbutton</button">
 class                        
="social                        <div-btn class">
="text-center                            <i mb-3">
                            class="bi <span class="text-muted">or bi-github"></i> GitHub
                        </ continue with</span>
                        </div>
                        
                        <button typebutton>
="button" class="social-btn mb-2">
                            <i class="bi bi                    </form>
                </div>
                <div class="modal-google"></-footer border-i0> Google justify-content-center
">
                        </                    <pbutton class>
="mb                       -0 <button"> typeDon't have an account="button? <a" class=" href="#" class="text-primarysocial-btn">
 text                           -decoration-none fw-bold">Sign up</a></p>
                </div>
            </div>
        </ <i class="bi bi-github"></i> GitHub
                        </button>
                    </form>
                </div>
                div<div class=">
modal   -footer border- </div>

    <!-- FOOTER -->
0 justify-content-center">
                    <p class="mb-0">Don't    have an account <footer? class=" <afooter href="#"">
        class ="<divtext-primary class=" textcontainer-decoration">
-none             fw-bold<div class="">Signrow">
 up                <div</a class="col></-lg-4 mbp>
               -4">
                    <h3 class="footer-brand"><i class="bi bi-pen-fill" </div style="color: var>
            </(--accent-color);"></i> BlogHub</h3>
                    div>
<p>A community-driven platform where writers and readers come together to share knowledge, stories        </div>
    </div>

    <!--, and ideas.</p>
                    <div class="d-flex gap-3 mt-3">
 FOOTER -->
                            <footer class<a href="="#"footer">
        class=" <div classtext="container-light">
            "><div class="row">
<i                class <div class="col-lg-4 mb-4">
                   =" <h3 classbi bi="footer-brand"><i class="bi bi-pen-fill" style="color:-t varwitter(--accent-color);"></i> Blog fsHub</h3>
                   - <p>A community-driven5 platform where writers and readers"></ come together toi></ share knowledge, stories,a and ideas>
.</p                       >
                    <div class <a="d href-flex="#" gap- class3 mt="-text3">
-light                        "><i<a class href="#"=" classbi="text bi-light-facebook"><i fs class-5="bi"></i bi-t></awitter fs>
-5                        "></<ai href></="#"a class>
="                       text -light<a href"><i="#" class class="bi="text bi-instagram-light fs">-<i5"></i class></="a>
bi                        <a bi- href="#" class="textfacebook-light"> fs<i class-="bi bi5-linkedin fs-"></5"></ii></></a>
a                    </>
div>
                                       </ div>
               <a <div class=" hrefcol-lg="#"-2 col-md class-4 mb-="4">
                    <div classtext="footer-links">
                        <h5>-light">Platform</h5>
                        <a<i href="#">About Us class</a>
                        ="<a href="#">Carebiers</a>
                         bi-inst<a href="#">agramPress</a>
 fs                        <a href-5="#">Blog"></i</a>
></a                    </div>
>
                                       <a href </="#" class="div>
text-light"><i                 class="bi<div bi-linkedin class fs-5"></="i></a>
                   col-lg </div>
                </div>
                <div class-2="col-lg-2 col-md-4 mb col-4">
                    <div class="footer-links-md">
                        <h5>-4Platform</h5>
                        <a mb href="#">About Us</a->
                        4<a href="#">Care">
ers</a                   >
                         <a<div href="#">Press</a class=">
                        footer<a href="#">Blog-links">
</a>
                                            </<hdiv>
5>               Resources </</hdiv>
5                >
                       <div <a class="col href-lg="#">Help- Center2</a col>
-md                       - 4<a mb href-="#">4Guidelines">
                    </a>
<div                         class<a href="footer-links="#">">
API                        Docs </a<h>
                       5> Resources<a</h href5="#">>
Community                       </a >
<a                    href </="#">divHelp>
 Center               </a </>
div                       >
                 <a href<div class="#">="colGuidelines</a-lg-2 col>
-md-4                        mb- <a href="#">API Docs</a4">
                    <div class="footer-links">
                        <h5>Legal</h5>
                        <a href="#">Privacy</a>
                        <a href="#">Terms</a>
                        <a href="#">Cookie>
                        Policy</a>
                        <a href="#">Licenses</a>
                    </div >
                </div<a>
                <div class href="col-lg-2 col-md-4 mb-4">
                    ="#">Community</a>
                    </div>
<div class="footer-links">
                                       <h </div>
5>Mobile               </h5 >
                       <div class ="col-lg-2 col-md-<a href="#"><i class="bi bi-apple4 mb- me-24">
                   "></i <div class=">iOS Appfooter-links">
</a                        >
                       <h5>Legal </h5>
                       <a href <a href="#">="#"><i classPrivacy</a>
                        <a href="#">="bi bi-androidTerms</a>
                        <a href="#">Cookie Policy</a>
                         me-<a href="#">Lic2"></enses</a>
                    </div>
               i>Android App </div>
                <div class="col-lg-2 col</a>
                    </-md-4 mb-4">
div                    >
<div                class=" </footer-links">
div                        >
<h5>           Mobile</h5>
                         </div>
            <div class="footer-bottom">
               <a href="#"><i class="bi bi-apple me-2"></i>iOS App</a>
                        <a <p class="mb- href="#"><i class0"> ="202bi6 bi BlogHub-android me. All rights- reserved2"></i>Android App</a>
                    </div>
               . Made with <i class="bi bi-heart-fill text-danger"></i> by our community.</p>
            </div>
            </div>
        </ </divdiv>
>
               </ footer<div class>

   ="footer <script-bottom src">
               =" https<p:// class="cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/jsmb-0"> 2026 BlogHub. All rights reserved. Made with <i class="/bootstrapbi bi-heart-fill.bundle text-danger"></i> by our community.</p>
            </div>
.min       .js </"></divscript>
>
        </footer<script>
       >

<!-- Page  Navigation -->







    <script
 src       =" functionhttps showPage://(pageNamecdn).jsdelivr {
.net           /npm ///bootstrap Hide@5.3.2 all pages
            document.querySelectorAll/dist('.page-section/js')./bootstrapforEach.bundle(page => {
.min                page.class.js"></List.remove('active');
            });

 Show selected page   
            const  selectedPage = document<script.getElementById(page>
Name        + 'Page');
            if // Page Navigation
        function showPage (selectedPage) {
                selectedPage.classList.add('active');
            }
            
            // Update nav active state
(page            document.querySelectorAll('.Namenav-link').forEach(link =>) {
                link.classList.remove('active');
            });
            
            // Scroll to {
            // Hide all pages top
            window.scrollTo(0, 0
            document.querySelectorAll('.page-section').forEach(page => {
                page.classList.remove('active');
            });
            
);
            
            // Update navbar brand if needed
            if (pageName === 'home') {
                document.querySelector('.navbar-brand').click();
            }
            // Show selected page
            const selectedPage = document.getElementById(pageName + 'Page');
            if (selectedPage) {
                selectedPage.classList.add('active');
            }
            
            // Update nav active state
            document.querySelectorAll('.nav       -link').forEach(link }

        => {
                link.class functionList.remove('active show');
            });
            
Article            //Detail Scroll to top
           (article window.scrollIdTo()0 {
, 0);
            show            
           Page // Update('article navbarDetail');
 brand if needed
            // In            if ( a real app,pageName === 'home you would') load {
                article document data based on ID
.querySelector('.navbar           -brand').click();
            }
        console.log('Loading article:', }

        articleId);
        }

        // Like Function function showArticleDetail(articleId)ality
        function {
 toggleLike           (event, show element)Page {
            event('.stopPropagationarticle();
            elementDetail.class');
List.toggle('liked           ');
            // In a real app, you would const icon = element.querySelector('i');
            const count = parseInt(element.textContent.trim());
            
            if load ( articleelement.class dataList.contains based(' onliked')) ID {
                icon
.class           List console.remove('bi-heart.log');
('                icon.classList.add('bi-heart-fill');
Loading article:', articleId                element.innerHTML = '<i class="bi bi-heart);
       -fill"></i }

> '        // + (count Like + 1);
                Functionality showToast('
       Article function liked!', toggleLike '(event, element) {
success');
            }            event.stopPropagation();
            element.classList.toggle('liked');
            const icon = element.querySelector('i');
            const count = parseInt(element.textContent.trim());
            
            else {
                icon.classList.remove('bi-heart if (element.classList.contains-fill');
('liked')) {
                icon.classList.remove                icon('bi-heart');
                icon.classList.add.classList.add('bi-heart-fill');
               (' element.innerHTML =bi-heart '<i class="');
               bi bi-heart element-fill"></i>.innerHTML ' + (count = '<i class + 1);
="bi bi                showToast('-heart"></Article likedi>!', ' ' + (countsuccess');
 -             }1 else {
);
            }
        }

                       icon.classList.remove function toggle('EngagementbiLike(button-heart-fill)');
 {
                           icon button.class.classList.addList('.toggle('bi-heartactive');
');
                           element const icon.inner =HTML button = '.querySelector('<ii');
 class            const=" countElement =bi button.nextElement bi-heartSibling;
"></            leti count = parseInt>(countElement.text 'Content.replace(' + (k', 'count000'));
 -            
             if (button1.classList);
           .contains('active }
'))        {
                }

        icon.classList function.remove(' togglebi-heartEngagementLike');
(button)                icon {
           .class buttonList.classList.add('bi.toggle('active-heart-fill');
           ');
 const                count icon++;
 =                button.query showToast('Selector('i');
Article liked!',            const countElement ' = buttonsuccess');
            }.nextElementSibling else {
;
                           icon.class let count = parseList.remove('Int(countbi-heartElement-fill');
               .textContent.replace icon('k',.classList.add(' '000'));
bi-heart            
            if');
                count (button.class--;
           List.contains('active')) }
            
            {
                icon.classList countElement.remove('.textContentbi-heart = count');
                icon >=.classList 100.add('bi-heart0-fill');
                ? count++;
 (                showcountToast('Article/ liked!',1000 'success');
).           toFixed } else {
(                icon1.class)List.remove + '('bik' :-heart-fill count');
               ;
        }

 icon.classList        // Comment.add(' Functionalitybi-heart
       ');
 function post               Comment() count--;
 {
            const            }
 input =            
 document.getElement            countByIdElement.text('commentContentInput =');
            count >=  const text =100 input.value0 ?.trim();
 (            
count/           1000 if (!).textto)Fixed {
(               1) showToast +(' 'Pleasek write a comment' : count first',;
        'error }

       ');
                // return;
            Comment }
            
            Functionality const commentsList =
 document.get       ElementById(' function postcommentsList');
Comment           () {
            const newComment = document.createElement const('div');
 input            newComment =.className document = '.getElementBycomment-item fade-in';
Id            new('Commentcomment.innerInputHTML = `
');
            const                 text =<img src input.value.trim="https();
            
://            if (!images.untext) {
splash.com/                showToastphoto-147('Please write a comment first209964', 'error');
               5785 return;
           -565 }
            
           8abf4 const commentsList =ff document.getElement4e?ByIdw('comments=List100&');
h=100            const newComment&fit = document.createElement('div=crop&crop=face');
            new" class="Comment.className =comment-avatar" 'comment alt="-item fade-in';
            newUser">
                <divComment.inner class="HTML =comment `
-content                <img">
                     src="<divhttps://images class="comment.unsplash-header.com/">
photo-                        147<span2099645785-5658 class="commentabf-author4ff">4e?wAlex Thompson</span=100>
                       & <spanh=100 class="&commentfit-time=c">rop&crop=face"Just now</span>
                    </div>
                    <p class="comment-text">${escapeHtml(text)}</p>
                     class="comment-avatar" alt="User">
                <div<div class class="comment-actions">
="comment-content">
                                            <span class<div class="comment="comment-header-action"">
                        <span class="comment-author">Alex Thompson</span>
                        <span class="comment-time">Just now</span>
 onclick="toggleLikeComment(this)"><i class="bi bi-heart"></i>                     </div>
                    <p0</span>
                        <span class=" class="comment-actioncomment-text">${escapeHtml" onclick="showReply(text)}</p>
                    <div class="comment-actions">
                        <span class="comment-actionForm(this)"><i class="bi bi-reply"></i> Reply</span>
                        <span class="comment-action">"<i onclick class="="togglebiLikeComment bi-flag(this"></)i"><i class> Report</span="bi>
                    </div bi-heart"></i> 0</span>
                        <span class="comment-action" onclick="showReplyForm(this)"><i class="bi bi-reply"></i> Reply</span>
                        <span class="comment-action"><i class="bi bi-flag"></i> Report</span>
                </div>
            `;
            
            commentsList.insertBefore(newComment, commentsList.firstChild);
            input.value = '';
            showToast('Comment posted successfully!', 'success');
            
            // Update comment count
            const countElement = document.querySelector('.comments-count');
            const currentCount = parse>
                    </divInt(countElement>
                </div>
            `;
            
            commentsList.insertBefore(newComment, commentsList.firstChild);
            input.value = '';
            showToast('Comment posted successfully!', 'success');
            
            // Update comment count
.textContent.match(/\d+/)[0]);
            countElement.textContent = `Comments (${currentCount + 1})`;
        }

        function toggleLikeComment(element) {
            const icon = element.querySelector('i            const countElement = document');
.query           Selector('. constcomments count-count =');
            const parse currentIntCount =(element parse.textContent.trim());
            
            ifInt(countElement.textContent.match (icon.classList.contains('bi-heart')) {
                icon.classList(/\d+/)[0]);
            countElement.textContent =.remove('bi-heart');
                icon.classList.add('bi-heart-fill');
                element.innerHTML = '<i class="bi bi-heart-fill"></i `Comments (${currentCount + 1})`;
        }

        function toggleLikeComment(element) {
            const icon = element>.querySelector ' +('i (');
           count const count = parseInt + 1);
(element.textContent.trim());
            
            if (icon.classList.contains('bi-heart'))                element.style.color = '#ef4444';
            } else {
                icon.class {
                icon.classListList.remove('bi-heart.remove('bi-heart-fill');
                icon.classList.add('bi-heart');
                element.innerHTML = '<i class="bi bi-heart"></');
                icon.classList.add('bi-heart-fill');
                element.innerHTML = '<i class="bii bi> ' +-heart-fill"></ (counti> - ' 1 + (count);
 +                 element1.style);
.color =                element '';
.style           .color }
        }

 = '#ef        function showReply4444Form(element) {
';
                       const comment } elseContent = element.closest('.comment-content {
                icon.class');
            const existingFormList.remove = comment('Contentbi.querySelector-heart('.reply-fill-form');
');
                           
            if icon.class (existingFormList.add) {
               ('bi-heart');
                existingForm.remove element();
               .innerHTML = return ';
<i class            }
="bi bi-heart"></i            
            const reply> ' + (countForm -  =1);
 document                element.create.style.color =Element '';
            }
        }

        function showReplyForm(element) {
            const commentContent = element.closest('div');
            replyForm.className = 'reply-form mt('.comment-content');
            const existingForm = commentContent.querySelector('.reply-3';
-form');
            
                       if reply (Form.innerHTMLexistingForm =) `
 {
                <div class                existingForm.remove();
="d-flex gap-2">
                return;
                    <img            }
            
            const replyForm src="https://images.unsplash = document.createElement('div');
            replyForm.com/photo-1472099645785-5658abf4ff4e.class?w=100&Name =h=100&fit=crop&crop= 'replyface" class="-formrounded-circle" width=" mt32" height="32-" style3';
            replyForm.inner="object-fit: cover;">
                    <div class="flex-grow-1">
                        <textarea class="form-control form-control-smHTML = `
               " rows <div class="d="2"-flex placeholder=" gap-2Write">
                    a reply <img src="https://images.unsplash.com/..."></textarea>
                        photo-1472099645785-5658abf4ff4e?w=100&h=100&fit=crop<div class="d-flex justify-content-end gap-2 mt-2">
                            <button class="btn btn-sm btn-outline-secondary" onclick="this.closest&crop=face" class="rounded-circle" width="32" height="32" style="object-fit: cover;">
                    <div class="('.reply-formflex-grow-1">
                       '). <textarea classremove="form()-control form">-controlCancel-sm</button">
 rows="                           2"  placeholder="Write a reply..."></textarea>
                        <div class="d-flex justify-content<button class="btn btn-sm btn-primary" onclick="postReply(this)-end gap-2 mt-2">
">Reply</button>
                        </div>
                    </div                            <button class="btn btn>
                </div>
            `;
            
            commentContent.appendChild(replyForm-sm btn);
        }

-outline       -secondary function post"Reply(button onclick) {
="           this const textarea.closest('. = buttonreply.closest('.reply-form').querySelector('textarea');
            const text = textarea.value.trim();
-form').remove()">Cancel</button>
                            <button class="btn            
            if btn-sm btn (!text) {
                showToast('Please write a reply first', 'error-primary" onclick="postReply(this)">Reply</button>
');
                return;
            }
            
            showToast('Reply posted!', 'success');
            button.closest                        </div>
                    </div>
                </div>
            `;
            
            commentContent.appendChild(replyForm);
        }

        function postReply(button) {
            const textarea = button('.reply-form').remove();
.closest('.reply-form').querySelector('textarea');
            const text = textarea.value.trim();
            
            if (!text) {
                       }

        function scrollToComments() {
            document.getElementById('commentsSection').scrollIntoView({ behavior showToast('Please write a reply first', 'error');
                return;
            }
            
            showToast('Reply posted: '!', 'smooth'success');
            button.closest('.reply-form').remove();
        }

 });
        }

        function loadMoreComments() {
            showToast('Loading        function scrollToComments() {
            more comments...', 'success');
            // In a document.get real appElement,By this would fetchId more(' comments fromcomments the serverSection
        }

        // Toast Notifications
        function showToast').scrollIntoView({ behavior: '(message, type = 'success') {
            const container = document.getElementById('toastContainer');
            const toast =smooth' });
        document.createElement('div');
            toast.className = ` }

        function loadMorecustom-toast ${Comments() {
type}`;
            show            
            const icon = type === 'success' ? 'bi-check-circleToast('Loading more comments...', 'success');
            // In a real app, this would-fill' : 'bi-exclamation fetch more comments from the server
        }

        // Toast-circle-fill';
            Notifications const
 color        function = show typeToast ===(message, ' type =success' 'success ? '#') {
10           b981' : '#ef444 const container = document.getElementById('4toastContainer');
           ';
            
            toast const toast =.innerHTML = document.createElement('div');
 `
                            toast.className = `custom<i class="bi-toast ${type}`;
            
            const icon = type === 'success' ? 'bi-check-circle-fill' : ${icon}" style="color: ${color}; font-size 'bi: 1.25rem-exclamation-circle-fill';
            const color = type === 'success';"></ ?i>
 '#10b981' :                <span style '#ef4444="font-weight: 500';
            
            toast.innerHTML = `
                <i class="bi;">${message}</span>
            `;
            
            container.appendChild(toast);
            
            setTimeout ${icon}" style="color: ${color}; font(()-size: 1.25rem => {
                toast.style.animation = 'slideIn ;"></i0.3>
s ease reverse';
                set                <spanTimeout(() => style toast.remove(), 300=");
            }, 300font0);
-weight        }

        // Create: Post  Functionality
        function preview500Image(input) {
            if;"> (input.files && input${message.files[0])}</span {
                const reader>
            = new FileReader `;
();
                           
            reader.onload = function container(e.appendChild) {
(toast                    const preview);
            
 =            set document.getElementTimeout(() =>ById {
('image                toast.stylePreview');
.animation =                    preview 'slide.querySelectorIn ('0.img3s').src ease reverse = e.target';
                setTimeout.result;
(() => toast                    preview.remove(), 300);
            }, 3000);
       .classList.remove('d-none');
                }

        // Create Post Function };
                readerality
        function.read previewImage(inputAs) {
Data            ifURL (input(input.files &&.files input[0.files[0])]);
 {
                           }
 const reader = new        File }

       Reader();
                reader.onload = function(e function removeImage) {
                   () const preview = document {
            document.getElementById('.getElementByimagePreview');
                   Id('coverImage preview.query').value =Selector('img').src '';
            document.getElementBy = eId('image.target.resultPreview').class;
                   List.add('d preview.class-none');
       List }

       .remove function formatText(command('d-none');
) {
            const editor                };
 = document                reader.getElementBy.readAsId('DataarticleURL(inputEditor');
.files            editor[0.focus]);
();
            }
            
                   }

        switch(command) function removeImage() {
                {
            case ' document.getbold':
Element                   By documentId('.execCommandcover('boldImage').value =', false, null '';
            document);
                   .getElementBy break;
                caseId 'italic('imagePreview':
                   '). document.execCommandclassList.add('italic',('d-none');
 false, null);
                           }

        break;
 function format                caseText 'underline(command)':
                    {
            document const editor.execCommand =(' document.getunderlineElement',ById false('article, nullEditor');
);
                    break;
                case 'h2':
            editor.focus();
            
            switch(command) {
                case 'bold':
                    document                    document.exec.execCommandCommand('('boldformat', false,Block', null false, ');
H2');
                                       break;
 break;
                case                case 'italic':
                    'quote':
                    document.exec document.execCommandCommand('formatBlock('italic', false',, false, 'BLOCK nullQUOTE');
                   );
                    break break;
;
                case                ' caselink 'underline':
':
                    const                    url document =.execCommand prompt('('underline',Enter URL false,: null);
');
                                       break;
                if ( caseurl 'h) document2':
.exec                    document.execCommand('createLinkCommand('format', falseBlock',, false, url);
 '                   H2 break;
                case 'list':
                    document.execCommand('insertUnorderedList');
                    break;
                case 'quote':
                    document.execCommand('', false, nullformatBlock);
                    break;
            }
       ', false, 'BLOCKQUOTE }

       ');
                    function save break;
                caseDraft() {
 '            showlinkToast':
                   (' const urlDraft saved = successfully!', prompt(' 'successEnter URL:');
                   ');
        }

        function preview if (urlArticle() {
           ) document showToast('Preview.execCommand mode activated',('create 'success');
        }

       Link', false function publishArticle(event), url {
            event);
                    break.preventDefault;
();
                           case ' showToast('Article publishedlist':
 successfully!', '                   success');
 document.exec            setCommand('Timeout(() =>insertUnordered showPageList',('home false,'),  null);
                   1500 break;
            }
        }

       );
        }

 function saveDraft        //() {
            show ProfileToast(' TabsDraft saved successfully!', '
       success');
 function switch        }

        function previewProfileTabArticle() {
(tab,            showToast(' contentId)Preview mode activated', ' {
            //success');
        }

 Update active tab        function publish
            documentArticle(event).querySelectorAll {
            event('.profile.preventDefault();
-tab').for            showEach(t => tToast('Article.classList published successfully.remove('active!', ''));
           success');
 tab.class            setTimeoutList.add(()(' => showPageactive');
('            
            //home'),  Show150 corresponding content0);

        }

                   // document.query Profile TabsSelector
All       ('. functionprofile-tab switchProfile-content').Tab(tab,forEach(content contentId => {
                content) {
           .style.display = // Update 'none';
 active            });
            tab
 document.getElementBy           Id document('profile'.query +SelectorAll contentId.charAt('.profile-tab(0).').toUpperforEach(tCase() + contentId => t.class.slice(1List))..removestyle('active.display ='));
 'block            tab';
.classList        }

.add('       active');
 // Category Filter
            
            // Show        corresponding content function filterBy
Category           (category) document.query {
Selector            showPageAll('.('profile-tab-content').home');
            showToast(`forEach(contentShowing ${ =>category} articles {
               `, 'success content.style');
.display = 'none';
            });
            document.getElementById('profile' + contentId            // In a real app, this would filter the articles
        }

        // Search Functionality.charAt(0
        document).to.getElementUpperCaseBy() + contentId('Id.slice(1search)).Input')?.style.display = 'block';
        }

addEventListener('        // Category Filter
        function filterinputByCategory(category',) {
 function            show(ePage('home');
)            showToast {
(`Showing ${category} articles`, '            const searchsuccess');
            // In a real app, thisTerm = e.target would filter the articles
.value.to       Lower }

       Case // Search();
 Function           ality
        const articles = document.querySelector document.getElementById('searchInput')?.addEventAll('.article-card');
            
            articlesListener.for('Eachinput(',article function => {
(e                const) {
            const searchTerm = e title = article.querySelector('.article-card-title').text.target.valueContent.toLowerCase();
                const excerpt.toLower = articleCase.querySelector('.();
article-card-ex           cerpt').text constContent.toLower articlesCase();
                
 = document.querySelector                if (title.includes(searchTerm) || excerpt.includes(searchTerm)) {
                    article.closestAll('.col-md('.-6').stylearticle.display = '';
-card               ');
            
 } else {
                    article.closest('.col           -md-6 articles').style.display = '.fornone';
                }
            });
        });

Each(        // Categoryarticle Pills
        document =>.querySelectorAll {
('.category-pill').                constforEach(pill => title {
            pill =.addEventListener('click', function() {
 article.querySelector('.                document.querySelectorarticle-card-titleAll('.').categorytextContent-p.toLowerillCase();
').for                const excerptEach = article.querySelector('.article-card(p =>-excerpt').textContent.to p.classLowerCase();
                
                ifList (title.includes(searchTerm) || excerpt.includes(searchTerm)) {
                    article.closest.remove('active('.col-md-6').style.display = '';
               '));
                } else {
                    article.closest('. thiscol-md-6').style.display = 'none';
.class                }
            });
       List });

        // Category Pills
       .add document.query('SelectorAll('.categoryactive');
                
-pill').forEach                const category = this(pill => {
            pill.addEventListener('click',.text function()Content {
               .toLower document.queryCaseSelectorAll('.();
               category if-pill (').category ===for 'Eachall(p =>') p {
.classList                    document.remove.querySelector('activeAll('.'));
               article-card this')..classforListEach(article.add('active => {
                        article');
                
                const.closest('. categorycol-md- =6'). thisstyle.textContent.toLower.display = '';
                    });
                } else {
                   Case();
 document.querySelectorAll('.article-card').               forEach(article if => ( {
                        const badgecategory === 'all') {
 = article.querySelector('.article-category-badge');
                        if (badge && badge.textContent                    document.toLowerCase() === category.query)Selector {
                            articleAll.closest('.article('.col-md-card').forEach-6').style.display = '';
(article =>                        } {
                        else {
                            article.closest article.closest('.('.colcol-md-md--6').style.display6 =').style.display = 'none';
 '';
                                           }
                    });
                });
                } }
            });
 else {
                    document.query        });

        //SelectorAll('. Login Modalarticle-card').for
        function showEach(articleLoginModal => {
                        const badge = article() {
.querySelector('.article-category-badge');
            const modal = new bootstrap                        if (badge && badge.textContent.toLowerCase.Modal(document() === category.get) {
                           Element article.closestBy('.colId-md-6').('style.displaylogin = '';
                        } elseModal'));
 {
                            article.closest('.col-md-6').            modal.show();
style.display = 'none        }

        //';
                        Utility }
                    Functions
 });
                       function }
            });
 escapeHtml(text        });

) {
        //            const div = Login Modal document.createElement('div');

        function showLoginModal()            div.textContent = {
            const text;
            return modal div.inner =HTML new;
        bootstrap }

.Mod       al(document // Navbar.get ScrollElement Effect
       ById window.addEvent('loginModal'));
           Listener('scroll modal.show',();
 function       () }

 {
                   const navbar // Utility = document.querySelector Functions
       ('.navbar');
            function escapeHtml(text) if (window.scroll {
           Y >  const50) {
 div                = navbar.classList document.createElement.add('scrolled');
            }('div');
            else {
                div navbar.text.classList.remove('Content = textscrolled;
');
                       return }
        div.innerHTML;
 });

        //        }

        Load More Articles // Navbar Scroll
        document.get Effect
Element        windowBy.addEventListenerId('('scroll', functionloadMore() {
           Btn')?. const navbar = documentadd.querySelector('.navbarEventListener('');
            ifclick', ( function()window.scrollY >  {
            showToast('50) {
               Loading more navbar articles....classList', '.add('success');
            //scrolled In a real');
            } app, this else {
                would fetch navbar more articles from.classList.remove the server
('sc        });

rolled');
                   // }
        });

 Initialize
               // document Load.addEvent More ArticlesListener
       (' documentDOM.getElementContentLoaded',ById('load function() {
            console.log('BlogHubMoreBtn')?.addEventListener('click', function() {
            initialized showToast');
('       Loading });
 more    </ articles...script',>
 '</bodysuccess>
 </script>
</html');
            // In>