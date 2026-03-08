<?php
require 'db.php';

$stmt = $pdo->query("SELECT * FROM settings WHERE id = 1");
$settings = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$settings) {
    $settings = [
        'name' => 'Rachab Zenebe',
        'age' => 16,
        'grade' => 'Grade 11',
        'title' => 'Creative Mind',
        'about_me' => 'I am a student...',
        'email' => 'email@example.com',
        'instagram' => '#',
        'profile_pic' => 'pp.jpg',
        'cv_path' => 'cv.pdf'
    ];
}

$nameParts = explode(' ', $settings['name']);
$firstName = $nameParts[0];

//  Fetch Portfolio Works
$workStmt = $pdo->query("SELECT * FROM works ORDER BY created_at DESC");
$works = $workStmt->fetchAll(PDO::FETCH_ASSOC);

// Fetch Blogs
$blogStmt = $pdo->query("SELECT * FROM blogs ORDER BY created_at DESC");
$blogs = $blogStmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rachab's Portfolio</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=Poppins:wght@300;400;500;600&family=Dancing+Script:wght@700&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            line-height: 1.6;
            color: #2d3436;
            overflow-x: hidden;
            background: #ffffff;
        }

        ::-webkit-scrollbar {
            width: 10px;
        }

        ::-webkit-scrollbar-track {
            background: #fff5f7;
        }

        ::-webkit-scrollbar-thumb {
            background: linear-gradient(135deg, #ff6b9d, #c44569);
            border-radius: 10px;
        }

        nav {
            position: fixed;
            top: 0;
            width: 100%;
            padding: 20px 50px;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            z-index: 1000;
            transition: all 0.3s ease;
        }

        nav.scrolled {
            padding: 15px 50px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
        }

        .nav-container {
            max-width: 1400px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .pp {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: linear-gradient(135deg, #ff6b9d, #c44569);
            margin-right: 15px;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2px;
        }

        .pp img {
            width: 100%;
            height: 100%;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid white;
        }

        .logo {
            font-family: 'Dancing Script', cursive;
            font-size: 2rem;
            color: #ff6b9d;
            text-decoration: none;
            font-weight: 700;
            margin-right: 620px;
        }

        .nav-links {
            display: flex;
            list-style: none;
            gap: 30px;
        }

        .nav-links a {
            color: #2d3436;
            text-decoration: none;
            font-weight: 500;
            position: relative;
            transition: color 0.3s ease;
        }

        .nav-links a::after {
            content: '';
            position: absolute;
            bottom: -5px;
            left: 0;
            width: 0;
            height: 2px;
            background: #ff6b9d;
            transition: width 0.3s ease;
        }

        .nav-links a:hover::after {
            width: 100%;
        }

        .nav-links a:hover {
            color: #ff6b9d;
        }

        .hero {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #fff5f7 0%, #fff 100%);
            position: relative;
            overflow: hidden;
        }

        .hero-bg-shapes {
            position: absolute;
            width: 100%;
            height: 100%;
            overflow: hidden;
        }

        .shape {
            position: absolute;
            border-radius: 50%;
            opacity: 0.1;
        }

        .shape-1 {
            width: 400px;
            height: 400px;
            background: #ff6b9d;
            top: -200px;
            right: -100px;
            animation: float 20s infinite ease-in-out;
        }

        .shape-2 {
            width: 300px;
            height: 300px;
            background: #f8b595;
            bottom: -150px;
            left: -100px;
            animation: float 15s infinite ease-in-out reverse;
        }

        .shape-3 {
            width: 200px;
            height: 200px;
            background: #c44569;
            top: 50%;
            left: 50%;
            animation: float 25s infinite ease-in-out;
        }

        @keyframes float {

            0%,
            100% {
                transform: translate(0, 0) rotate(0deg);
            }

            33% {
                transform: translate(30px, -30px) rotate(120deg);
            }

            66% {
                transform: translate(-20px, 20px) rotate(240deg);
            }
        }

        .hero-content {
            text-align: center;
            z-index: 2;
            max-width: 800px;
            padding: 0 20px;
        }

        .hero-subtitle {
            font-size: 1.2rem;
            color: #ff6b9d;
            margin-bottom: 20px;
            font-weight: 500;
            letter-spacing: 2px;
            animation: fadeInUp 0.8s ease;
        }

        .hero-title {
            font-family: 'Playfair Display', serif;
            font-size: 4rem;
            margin-bottom: 20px;
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            animation: fadeInUp 0.8s ease 0.2s both;
        }

        .hero-description {
            font-size: 1.1rem;
            color: var(--text-light);
            margin-bottom: 40px;
            line-height: 1.8;
            animation: fadeInUp 0.8s ease 0.4s both;
        }

        .hero-buttons {
            display: flex;
            gap: 20px;
            justify-content: center;
            flex-wrap: wrap;
            animation: fadeInUp 0.8s ease 0.6s both;
        }

        .btn {
            padding: 15px 35px;
            border: none;
            border-radius: 50px;
            font-size: 1rem;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
        }

        .btn-primary {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            color: white;
            box-shadow: 0 5px 15px rgba(255, 107, 157, 0.3);
        }

        .btn-outline {
            background: transparent;
            color: #ff6b9d;
            border: 2px solid #ff6b9d;
        }

        .btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(255, 107, 157, 0.4);
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* About */
        .about {
            padding: 100px 50px;
            background: white;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
        }

        .section-title {
            text-align: center;
            margin-bottom: 60px;
        }

        .section-title h2 {
            font-family: 'Playfair Display', serif;
            font-size: 3rem;
            margin-bottom: 15px;
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .section-title p {
            color: #636e72;
            font-size: 1.1rem;
        }

        .about-content {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 60px;
            align-items: center;
        }

        .about-image {
            position: relative;
            width: 500px;
            height: 500px;
            display: flex;
            justify-content: center;
            align-items: center;
            border-radius: 50%;
            margin: 0 auto;
        }

        .about-image::before {
            content: '';
            position: absolute;
            top: -6px;
            left: -6px;
            right: -6px;
            bottom: -6px;
            background: linear-gradient(45deg, #ff0000, #ff7300, #fffb00, #48ff00, #00ffd5, #002bff, #7a00ff, #ff00c8, #ff0000);
            background-size: 400%;
            border-radius: 50%;
            z-index: 0;
            animation: rainbow 20s linear infinite;
        }

        .img-content {
            position: relative;
            width: 100%;
            height: 100%;
            background-size: cover;
            background-position: center;
            border-radius: 50%;
            z-index: 1;
        }

        @keyframes rainbow {
            0% {
                background-position: 0% 50%;
            }

            50% {
                background-position: 100% 50%;
            }

            100% {
                background-position: 0% 50%;
            }
        }

        .about-image-badges {
            position: absolute;
            bottom: 25em;
            right: 35px;
            display: flex;
            gap: 15px;
        }

        .badge {
            background: white;
            padding: 15px 25px;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            font-weight: 600;
            color: #ff6b9d;
            z-index: 2;
        }

        .about-text h3 {
            font-family: 'Playfair Display', serif;
            font-size: 2.5rem;
            margin-bottom: 20px;
            color: #2d3436;
        }

        .about-text p {
            color: #636e72;
            margin-bottom: 20px;
            line-height: 1.8;
        }

        .about-skills {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 30px;
        }

        .skill-tag {
            background: #fff5f7;
            color: #ff6b9d;
            padding: 10px 20px;
            border-radius: 25px;
            font-size: 0.9rem;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .skill-tag:hover {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            color: white;
            transform: translateY(-3px);
        }

        /* Goals & Skills */
        .future-goals,
        .skills {
            padding: 100px 50px;
            background: #fff5f7;
        }

        .goals-container,
        .skills-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 40px;
            margin-top: 60px;
        }

        .goal-card,
        .skill-card {
            background: white;
            padding: 40px;
            border-radius: 20px;
            text-align: center;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .goal-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 5px;
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
        }

        .goal-card:hover,
        .skill-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
        }

        .goal-icon,
        .skill-icon-large {
            width: 80px;
            height: 80px;
            margin: 0 auto 25px;
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            color: white;
        }

        .goal-card h3,
        .skill-card h3 {
            font-size: 1.5rem;
            margin-bottom: 15px;
            color: #2d3436;
        }

        .goal-card p,
        .skill-card p {
            color: #636e72;
            line-height: 1.6;
        }

        /* Portfolio */
        .portfolio {
            padding: 100px 50px;
            background: white;
        }

        .portfolio-filters {
            display: flex;
            justify-content: center;
            gap: 20px;
            margin-bottom: 50px;
            flex-wrap: wrap;
        }

        .filter-btn {
            padding: 12px 30px;
            border: 2px solid #ff6b9d;
            background: transparent;
            color: #ff6b9d;
            border-radius: 50px;
            cursor: pointer;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .filter-btn.active,
        .filter-btn:hover {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            color: white;
            border-color: transparent;
        }

        .portfolio-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 40px;
        }

        .portfolio-item {
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
            cursor: pointer;
        }

        .portfolio-item.hide {
            display: none;
        }

        .portfolio-item.show {
            display: block;
            animation: fadeInUp 0.5s ease forwards;
        }

        .portfolio-item:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
        }

        .portfolio-image {
            position: relative;
            height: 250px;
            overflow: hidden;
        }

        .portfolio-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }

        .portfolio-item:hover .portfolio-image img {
            transform: scale(1.1);
        }

        .portfolio-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(to bottom, transparent 0%, rgba(0, 0, 0, 0.7) 100%);
            display: flex;
            align-items: flex-end;
            padding: 30px;
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .portfolio-item:hover .portfolio-overlay {
            opacity: 1;
        }

        .overlay-content {
            color: white;
        }

        .overlay-content h4 {
            font-size: 1.5rem;
            margin-bottom: 10px;
        }

        .portfolio-info {
            padding: 30px;
        }

        .portfolio-info h4 {
            font-size: 1.3rem;
            margin-bottom: 15px;
            color: #2d3436;
        }

        .portfolio-info p {
            color: #636e72;
            margin-bottom: 20px;
            line-height: 1.6;
        }

        .portfolio-tags {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        .portfolio-tag {
            background: #fff5f7;
            color: #ff6b9d;
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 500;
        }

        .read-more-btn {
            display: inline-block;
            margin-top: 10px;
            color: #ff6b9d;
            font-weight: 600;
            text-decoration: none;
            border-bottom: 2px solid transparent;
            transition: border-color 0.3s;
        }

        .read-more-btn:hover {
            border-bottom-color: #ff6b9d;
        }

        /* Blog */
        .blog {
            padding: 100px 50px;
            background: white;
        }

        .blog-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 40px;
            margin-top: 60px;
        }

        .blog-card {
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
        }

        .blog-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
        }

        .blog-image {
            height: 250px;
            overflow: hidden;
            position: relative;
        }

        .blog-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }

        .blog-card:hover .blog-image img {
            transform: scale(1.1);
        }

        .blog-date {
            position: absolute;
            top: 20px;
            left: 20px;
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            color: white;
            padding: 8px 15px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 500;
            z-index: 5;
        }

        .blog-content {
            padding: 30px;
        }

        .blog-content h3 {
            font-size: 1.3rem;
            margin-bottom: 15px;
            color: #2d3436;
        }

        .blog-content p {
            color: #636e72;
            margin-bottom: 20px;
            line-height: 1.6;
        }

        .blog-read-more {
            color: #ff6b9d;
            text-decoration: none;
            font-weight: 500;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }

        .blog-read-more:hover {
            gap: 10px;
        }

        /* Video Modal */
        .video-modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.92);
            z-index: 2000;
            justify-content: center;
            align-items: center;
        }

        .video-modal.active {
            display: flex;
        }

        .video-container {
            position: relative;
            width: 90%;
            max-width: 900px;
            background: #000;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.5);
        }

        .video-container video {
            width: 100%;
            display: block;
        }

        /* --- DETAIL MODAL --- */
        .detail-modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.9);
            z-index: 2000;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .detail-modal.active {
            display: flex;
        }

        /* The box that holds everything */
        .detail-content-box {
            background: white;
            width: 100%;
            max-width: 1000px;
            max-height: 90vh;
            border-radius: 20px;
            overflow-y: auto;
            overflow-x: hidden;
            display: block;
            position: relative;
            animation: slideUp 0.3s ease;
        }

        @keyframes slideUp {
            from {
                transform: translateY(50px);
                opacity: 0;
            }

            to {
                transform: translateY(0);
                opacity: 1;
            }
        }

        /* Container for Image */
        .detail-image-container {
            width: 100%;
            background: #000;
            line-height: 0;
        }

        /* IMAGE ITSELF */
        .detail-image-container img {
            width: 100%;
            height: auto;
            display: block;
        }

        /* Title Overlay */
        .detail-title-overlay {
            position: sticky;
            bottom: 0;
            left: 0;
            width: 100%;
            background: linear-gradient(transparent, rgba(0, 0, 0, 0.9));
            padding: 40px 30px 20px;
            color: white;
        }

        .detail-title-overlay h2 {
            font-family: 'Playfair Display', serif;
            font-size: 1.8rem;
            margin: 0;
        }

        .close-detail-modal {
            position: absolute;
            top: 15px;
            right: 15px;
            background: rgba(0, 0, 0, 0.6);
            color: white;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            z-index: 10;
            transition: background 0.2s;
        }

        .close-detail-modal:hover {
            background: #ff6b9d;
        }

        .close-modal {
            position: absolute;
            top: 20px;
            right: 30px;
            color: white;
            font-size: 40px;
            font-weight: bold;
            cursor: pointer;
            transition: transform 0.2s, color 0.2s;
            z-index: 2010;
            background: none;
            border: none;
        }

        .close-modal:hover {
            transform: rotate(90deg);
            color: #ff6b9d;
        }

        .play-btn-overlay {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 70px;
            height: 70px;
            background: rgba(255, 255, 255, 0.2);
            border: 2px solid white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.5rem;
            cursor: pointer;
            backdrop-filter: blur(5px);
            transition: all 0.3s ease;
            z-index: 10;
        }

        .play-btn-overlay:hover {
            background: #ff6b9d;
            transform: translate(-50%, -50%) scale(1.1);
        }

        /* Contact & Footer */
        .contact {
            padding: 100px 50px;
            background: white;
        }

        .contact-content {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 60px;
            align-items: center;
        }

        .contact-info {
            padding: 40px;
            background: #fff5f7;
            border-radius: 20px;
        }

        .contact-info h3 {
            font-size: 2rem;
            margin-bottom: 30px;
        }

        .contact-item {
            display: flex;
            align-items: center;
            gap: 20px;
            margin-bottom: 25px;
        }

        .contact-icon {
            width: 50px;
            height: 50px;
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.2rem;
        }

        .contact-form {
            background: white;
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        }

        .form-group {
            margin-bottom: 25px;
        }

        .form-group label {
            display: block;
            margin-bottom: 10px;
            color: #2d3436;
            font-weight: 500;
        }

        .form-group input,
        .form-group textarea {
            width: 100%;
            padding: 15px;
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            font-size: 1rem;
            font-family: 'Poppins', sans-serif;
        }

        .form-group input:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: #ff6b9d;
        }

        .submit-btn {
            width: 100%;
            padding: 15px;
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            color: white;
            border: none;
            border-radius: 50px;
            font-size: 1.1rem;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .submit-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(255, 107, 157, 0.4);
        }

        footer {
            padding: 60px 50px 30px;
            background: linear-gradient(135deg, #2d3436 0%, #2d3436 100%);
            color: white;
        }

        .footer-content {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 40px;
            max-width: 1200px;
            margin: 0 auto 40px;
        }

        .footer-column h3 {
            font-size: 1.5rem;
            margin-bottom: 20px;
            font-family: 'Dancing Script', cursive;
            color: #f8b595;
        }

        .footer-column p {
            color: rgba(255, 255, 255, 0.8);
            line-height: 1.6;
            margin-bottom: 20px;
        }

        .footer-column ul {
            list-style: none;
        }

        .footer-column ul li a {
            color: rgba(255, 255, 255, 0.8);
            text-decoration: none;
            transition: color 0.3s ease;
        }

        .footer-column ul li a:hover {
            color: #f8b595;
        }

        .social-icons {
            display: flex;
            gap: 15px;
            margin-top: 20px;
        }

        .social-icon {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.1);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .social-icon:hover {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            transform: translateY(-5px);
        }

        .footer-bottom {
            text-align: center;
            padding-top: 30px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            color: rgba(255, 255, 255, 0.6);
        }

        @media (max-width: 768px) {
            nav {
                padding: 15px 20px;
            }

            .nav-links {
                display: none;
            }

            .hero-title {
                font-size: 2.5rem;
            }

            .about-content,
            .contact-content {
                grid-template-columns: 1fr;
                gap: 40px;
            }

            .portfolio-grid,
            .blog-grid {
                grid-template-columns: 1fr;
            }

            .about-image {
                width: 300px;
                height: 300px;
            }

            .close-modal {
                top: 10px;
                right: 15px;
                font-size: 30px;
            }
        }
    </style>
</head>

<body>
    <nav id="navbar">
        <div class="nav-container">
            <div class="pp"><img src="<?php echo htmlspecialchars($settings['profile_pic']); ?>" alt="Admin"></div>
            <a href="#" class="logo"><?php echo htmlspecialchars($firstName); ?></a>
            <ul class="nav-links">
                <li><a href="#home" class="nav-home">Home</a></li>
                <li><a href="#about">About</a></li>
                <li><a href="#portfolio">Portfolio</a></li>
                <li><a href="#skills">Services</a></li>
                <li><a href="#blog">Blog</a></li>
                <li><a href="#contact">Contact</a></li>
            </ul>
        </div>
    </nav>

    <section id="home" class="hero">
        <div class="hero-bg-shapes">
            <div class="shape shape-1"></div>
            <div class="shape shape-2"></div>
            <div class="shape shape-3"></div>
        </div>
        <div class="hero-content">
            <p class="hero-subtitle">Hello, I'm</p>
            <h1 class="hero-title"><?php echo htmlspecialchars($settings['name']); ?></h1>
            <p class="hero-description">A creative high school student with a passion for art, design, and psychology.</p>
            <div class="hero-buttons">
                <a href="<?php echo htmlspecialchars($settings['cv_path']); ?>" class="btn btn-primary" download>Download CV</a>
                <a href="#portfolio" class="btn btn-primary">View My Work</a>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section id="about" class="about">
        <div class="container">
            <div class="section-title">
                <h2>About Me</h2>
                <p>A journey of creativity and passion for helping others</p>
            </div>
            <div class="about-content">
                <div class="about-image">
                    <div class="img-content" style="background-image: url('<?php echo htmlspecialchars($settings['profile_pic']); ?>');"></div>
                    <div class="about-image-badges">
                        <div class="badge">Age <?php echo htmlspecialchars($settings['age']); ?></div>
                        <div class="badge"><?php echo htmlspecialchars($settings['grade']); ?></div>
                    </div>
                </div>
                <div class="about-text">
                    <h3><?php echo htmlspecialchars($settings['title']); ?></h3>
                    <p><?php echo nl2br(htmlspecialchars($settings['about_me'])); ?></p>
                    <div class="about-skills">
                        <span class="skill-tag">Digital Design</span><span class="skill-tag">Creative Writing</span>
                        <span class="skill-tag">Visual Arts</span><span class="skill-tag">Psychology</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Goals & Skills -->
    <section id="future-goals" class="future-goals">
        <div class="container">
            <div class="section-title">
                <h2>My Future Goals</h2>
            </div>
            <div class="goals-container">
                <div class="goal-card">
                    <div class="goal-icon"><i class="fas fa-user-graduate"></i></div>
                    <h3>Become a Psychologist</h3>
                    <p>Pursue a degree in psychology.</p>
                </div>
                <div class="goal-card">
                    <div class="goal-icon"><i class="fas fa-paint-brush"></i></div>
                    <h3>Art Therapy Practice</h3>
                    <p>Combine art and psychology.</p>
                </div>
                <div class="goal-card">
                    <div class="goal-icon"><i class="fas fa-book"></i></div>
                    <h3>Write & Inspire</h3>
                    <p>Author books on mental health.</p>
                </div>
            </div>
        </div>
    </section>

    <section id="skills" class="skills">
        <div class="container">
            <div class="section-title">
                <h2>My Creative Skills</h2>
            </div>
            <div class="skills-grid">
                <div class="skill-card">
                    <div class="skill-icon-large"><i class="fas fa-palette"></i></div>
                    <h3>Design</h3>
                    <p>Creating visual content.</p>
                </div>
                <div class="skill-card">
                    <div class="skill-icon-large"><i class="fas fa-comments"></i></div>
                    <h3>Communication</h3>
                    <p>Connecting with others.</p>
                </div>
                <div class="skill-card">
                    <div class="skill-icon-large"><i class="fas fa-paint-brush"></i></div>
                    <h3>Art</h3>
                    <p>Digital and traditional art.</p>
                </div>
                <div class="skill-card">
                    <div class="skill-icon-large"><i class="fas fa-pen"></i></div>
                    <h3>Writing</h3>
                    <p>Expressing thoughts through words.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Portfolio Section -->
    <section id="portfolio" class="portfolio">
        <div class="container">
            <div class="section-title">
                <h2>My Creative Portfolio</h2>
                <p>Projects and artworks that showcase my journey</p>
            </div>
            <div class="portfolio-filters">
                <button class="filter-btn active" data-filter="all">All</button>
                <button class="filter-btn" data-filter="art">Art</button>
                <button class="filter-btn" data-filter="design">Design</button>
                <button class="filter-btn" data-filter="writing">Writing</button>
            </div>
            <div class="portfolio-grid">
                <?php if (!empty($works)): ?>
                    <?php foreach ($works as $work): ?>
                        <div class="portfolio-item show" data-category="<?php echo strtolower($work['category']); ?>">
                            <div class="portfolio-image">
                                <img src="<?php echo $work['image_path'] ?: 'https://picsum.photos/seed/default/400/300.jpg'; ?>" alt="<?php echo htmlspecialchars($work['title']); ?>">
                                <div class="portfolio-overlay">
                                    <div class="overlay-content">
                                        <div>
                                            <h4><?php echo htmlspecialchars($work['title']); ?></h4>
                                            <p><?php echo htmlspecialchars($work['category']); ?></p>
                                        </div>
                                    </div>
                                </div>
                                <?php if (!empty($work['video_path'])): ?>
                                    <div class="play-btn-overlay" data-video="<?php echo htmlspecialchars($work['video_path']); ?>"><i class="fas fa-play"></i></div>
                                <?php endif; ?>
                            </div>
                            <div class="portfolio-info">
                                <h4><?php echo htmlspecialchars($work['title']); ?></h4>
                                <p><?php echo htmlspecialchars($work['description']); ?></p>
                                <div class="portfolio-tags"><span class="portfolio-tag"><?php echo htmlspecialchars($work['category']); ?></span></div>
                                <a href="#" class="read-more-btn" data-title="<?php echo htmlspecialchars($work['title']); ?>" data-image="<?php echo $work['image_path']; ?>">View Details <i class="fas fa-arrow-right"></i></a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?><p style="grid-column: 1/-1; text-align:center; color:#636e72;">No portfolio items found.</p><?php endif; ?>
            </div>
        </div>
    </section>

    <!-- Blog Section -->
    <section id="blog" class="blog">
        <div class="container">
            <div class="section-title">
                <h2>My Blog</h2>
                <p>Thoughts on creativity, psychology, and growing up</p>
            </div>
            <div class="blog-grid">
                <?php if (!empty($blogs)): ?>
                    <?php foreach ($blogs as $blog): ?>
                        <article class="blog-card">
                            <div class="blog-image">
                                <img src="<?php echo $blog['image_path'] ?: 'https://picsum.photos/seed/blogdefault/400/250.jpg'; ?>" alt="<?php echo htmlspecialchars($blog['title']); ?>">
                                <div class="blog-date"><?php echo date("F d, Y", strtotime($blog['created_at'])); ?></div>
                                <?php if (!empty($blog['video_path'])): ?>
                                    <div class="play-btn-overlay" data-video="<?php echo htmlspecialchars($blog['video_path']); ?>"><i class="fas fa-play"></i></div>
                                <?php endif; ?>
                            </div>
                            <div class="blog-content">
                                <h3><?php echo htmlspecialchars($blog['title']); ?></h3>
                                <p><?php echo substr(htmlspecialchars($blog['content']), 0, 150); ?>...</p>
                                <a href="#" class="blog-read-more" data-title="<?php echo htmlspecialchars($blog['title']); ?>" data-image="<?php echo $blog['image_path']; ?>">Read More <i class="fas fa-arrow-right"></i></a>
                            </div>
                        </article>
                    <?php endforeach; ?>
                <?php else: ?><p style="grid-column: 1/-1; text-align:center; color:#636e72;">No blog posts found.</p><?php endif; ?>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section id="contact" class="contact">
        <div class="container">
            <div class="section-title">
                <h2>Let's Connect</h2>
            </div>
            <div class="contact-content">
                <div class="contact-info">
                    <h3>Get In Touch</h3>
                    <div class="contact-item">
                        <div class="contact-icon"><i class="fas fa-envelope"></i></div>
                        <div class="contact-text">
                            <h4>Email</h4>
                            <p><?php echo htmlspecialchars($settings['email']); ?></p>
                        </div>
                    </div>
                    <div class="contact-item">
                        <div class="contact-icon"><i class="fa-brands fa-instagram"></i></div>
                        <div class="contact-text">
                            <h4>Instagram</h4>
                            <p><a href="<?php echo htmlspecialchars($settings['instagram']); ?>" target="_blank" style="color:inherit; text-decoration:none;"><?php echo htmlspecialchars($settings['instagram']); ?></a></p>
                        </div>
                    </div>
                </div>
                <form class="contact-form" id="contactForm" method="post" action="save_contact.php">
                    <div class="form-group"><label>Your Name</label><input type="text" name="name" required></div>
                    <div class="form-group"><label>Your Email</label><input type="email" name="email" required></div>
                    <div class="form-group"><label>Message</label><textarea name="message" required></textarea></div>
                    <button type="submit" class="submit-btn">Send Message</button>
                </form>
            </div>
        </div>
    </section>

    <footer>
        <div class="footer-content">
            <div class="footer-column">
                <h3>Rachab Zenebe</h3>
                <p>A creative high school student dreaming of becoming a psychologist while nurturing my artistic passions.</p>
                <div class="social-icons">
                    <a href="https://www.instagram.com/rachabzenebe/" class="social-icon" target="_blank"><i class="fab fa-instagram"></i></a>
                    <a href="https://t.me/Richl98" class="social-icon" target="_blank"><i class="fa-brands fa-telegram"></i></a>
                    <a href="https://www.tiktok.com/@rachab.zenebe" class="social-icon" target="_blank"><i class="fa-brands fa-tiktok"></i></a>
                     
                </div>
            </div>
            <div class="footer-column">
                <h3>Quick Links</h3>
                <ul>
                    <li><a href="#home">Home</a></li>
                    <li><a href="#about">About</a></li>
                    <li><a href="#skills">Skills</a></li>
                    <li><a href="#portfolio">Portfolio</a></li>
                </ul>
            </div>
            <div class="footer-column">
                <h3>Creative Pursuits</h3>
                <ul>
                    <li><a href="#blog">My Blog</a></li>
                    <li><a href="#">Art Gallery</a></li>
                    <li><a href="#">Writing Samples</a></li>
                </ul>
            </div>
            <div class="footer-column">
                <h3>Stay Connected</h3>
                <p>Follow my journey as I balance high school, creativity, and my dream of becoming a psychologist!</p>
                <form id="subscribeForm" style="margin-top: 15px;"><input type="email" id="subscribeEmail" name="email" placeholder="Your email" required style="padding: 10px; border-radius: 25px; border: none; width: 100%; margin-bottom: 10px;"><button type="submit" id="subscribeBtn" class="btn btn-primary" style="width: 100%;">Subscribe</button></form>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; <?php echo date("Y"); ?> Rachab Zenebe. Made by Group 5.</p>
        </div>
    </footer>

    <!-- Video Modal -->
    <div id="videoModal" class="video-modal">
        <button class="close-modal">&times;</button>
        <div class="video-container"><video id="modalVideo" controls>
                <source src="" type="video/mp4">Your browser does not support the video tag.
            </video></div>
    </div>

    <!-- Detail Modal -->
    <div id="detailModal" class="detail-modal">
        <div class="detail-content-box">
            <div class="close-detail-modal"><i class="fas fa-times"></i></div>
            <div class="detail-image-container">
                <img id="detailImage" src="" alt="Detail Image">
            </div>
            <div class="detail-title-overlay">
                <h2 id="detailTitle"></h2>
            </div>
        </div>
    </div>

    <script>
        // --- 1. HOME TYPING ---
        const heroTitle = document.querySelector('.hero-title');
        const homeBtn = document.querySelector('.nav-home');
        const homeSection = document.querySelector('#home');
        const text = heroTitle.textContent;
        let index = 0;
        let typingStarted = false;

        function typeWriter() {
            if (index < text.length) {
                heroTitle.textContent = text.substring(0, index + 1);
                index++;
                setTimeout(typeWriter, 100);
            } else {
                typingStarted = false;
            }
        }

        function startTyping() {
            if (typingStarted) return;
            typingStarted = true;
            heroTitle.textContent = '';
            index = 0;
            typeWriter();
        }
        window.addEventListener('load', () => {
            setTimeout(startTyping, 500);
        });
        homeBtn.addEventListener('click', (e) => {
            e.preventDefault();
            document.querySelector('#home').scrollIntoView({
                behavior: 'smooth'
            });
            setTimeout(startTyping, 300);
        });
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) startTyping();
            });
        }, {
            threshold: 0.5
        });
        observer.observe(homeSection);

        // --- 2. FILTER ---
        const filterBtns = document.querySelectorAll('.filter-btn');
        const portfolioItems = document.querySelectorAll('.portfolio-item');
        filterBtns.forEach(btn => {
            btn.addEventListener('click', () => {
                filterBtns.forEach(b => b.classList.remove('active'));
                btn.classList.add('active');
                const filter = btn.getAttribute('data-filter');
                portfolioItems.forEach(item => {
                    if (filter === 'all' || item.getAttribute('data-category') === filter) {
                        item.classList.remove('hide');
                        item.classList.add('show');
                    } else {
                        item.classList.remove('show');
                        item.classList.add('hide');
                    }
                });
            });
        });

        // --- 3. VIDEO MODAL ---
        const videoModal = document.getElementById('videoModal');
        const modalVideo = document.getElementById('modalVideo');

        function openVideoModal(src) {
            modalVideo.src = src;
            videoModal.classList.add('active');
            modalVideo.play();
        }

        function closeVideoModal() {
            videoModal.classList.remove('active');
            modalVideo.pause();
            modalVideo.src = "";
        }
        document.querySelectorAll('.play-btn-overlay').forEach(btn => {
            btn.addEventListener('click', (e) => {
                e.stopPropagation();
                openVideoModal(btn.getAttribute('data-video'));
            });
        });
        document.querySelector('#videoModal .close-modal').addEventListener('click', closeVideoModal);
        videoModal.addEventListener('click', (e) => {
            if (e.target === videoModal) closeVideoModal();
        });

        // --- 4. DETAIL MODAL (Full Image) ---
        const detailModal = document.getElementById('detailModal');
        const detailImage = document.getElementById('detailImage');
        const detailTitle = document.getElementById('detailTitle');
        const closeDetailModalBtn = document.querySelector('.close-detail-modal');

        function openDetailModal(title, image) {
            detailTitle.innerText = title;
            detailImage.src = image || 'https://picsum.photos/seed/default/800/400.jpg';
            detailModal.classList.add('active');
        }

        function closeDetailModal() {
            detailModal.classList.remove('active');
        }

        // Attach to Portfolio
        document.querySelectorAll('.read-more-btn').forEach(btn => {
            btn.addEventListener('click', (e) => {
                e.preventDefault();
                openDetailModal(btn.getAttribute('data-title'), btn.getAttribute('data-image'));
            });
        });
        // Attach to Blog
        document.querySelectorAll('.blog-read-more').forEach(btn => {
            btn.addEventListener('click', (e) => {
                e.preventDefault();
                openDetailModal(btn.getAttribute('data-title'), btn.getAttribute('data-image'));
            });
        });

        closeDetailModalBtn.addEventListener('click', closeDetailModal);
        detailModal.addEventListener('click', (e) => {
            if (e.target === detailModal) closeDetailModal();
        });

        // --- 5. FORMS ---
        document.getElementById('contactForm').addEventListener('submit', function(e) {
            e.preventDefault();
            const formData = new FormData(this);
            const submitBtn = this.querySelector('.submit-btn');
            const originalText = submitBtn.textContent;
            submitBtn.textContent = 'Sending...';
            submitBtn.disabled = true;
            fetch('save_contact.php', {
                method: 'POST',
                body: formData
            }).then(response => response.text()).then(data => {
                if (data.trim() === "Success") {
                    showNotification('Message sent!', 'success');
                    this.reset();
                } else {
                    showNotification(data, 'error');
                }
            }).finally(() => {
                submitBtn.textContent = originalText;
                submitBtn.disabled = false;
            });
        });
        document.getElementById('subscribeForm').addEventListener('submit', function(e) {
            e.preventDefault();
            const formData = new FormData(this);
            const subscribeBtn = document.getElementById('subscribeBtn');
            const originalText = subscribeBtn.textContent;
            subscribeBtn.textContent = '...';
            subscribeBtn.disabled = true;
            fetch('save_subscribe.php', {
                method: 'POST',
                body: formData
            }).then(response => response.text()).then(data => {
                if (data.trim() === "Success") {
                    showNotification('Subscribed!', 'success');
                    this.reset();
                } else {
                    showNotification(data, 'error');
                }
            }).finally(() => {
                subscribeBtn.textContent = originalText;
                subscribeBtn.disabled = false;
            });
        });

        function showNotification(message, type) {
            const existingNotifications = document.querySelectorAll('.notification');
            existingNotifications.forEach(n => n.remove());
            const notification = document.createElement('div');
            notification.className = 'notification';
            notification.style.cssText = `position: fixed; top: 20px; right: 20px; padding: 15px 25px; background: ${type === 'success' ? 'linear-gradient(135deg, #ff6b9d, #c44569);' : 'linear-gradient(135deg, #f093fb 0%, #f5576c 100%)'}; color: white; border-radius: 10px; box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2); z-index: 10000; animation: slideIn 0.3s ease; font-family: 'Poppins', sans-serif; font-weight: 500; max-width: 300px;`;
            notification.textContent = message;
            document.body.appendChild(notification);
            setTimeout(() => {
                notification.style.animation = 'slideOut 0.3s ease';
                setTimeout(() => notification.remove(), 300);
            }, 5000);
        }
    </script>
</body>

</html>