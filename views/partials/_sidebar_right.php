<?php
use yii\helpers\Html;
use yii\helpers\Url;

// Register custom CSS
$this->registerCss('
    .sidebar {
        max-width: 350px;
        padding: 20px;
        font-family: "Inter", sans-serif;
    }
    .sidebar .card {
        border: none;
        border-radius: 14px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
        margin-bottom: 1.8rem;
        background: #fff;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    .sidebar .card:hover {
        transform: translateY(-4px);
        box-shadow: 0 6px 24px rgba(0,0,0,0.12);
    }
    .sidebar .card-header {
        background: linear-gradient(135deg, #6e8efb, #a777e3);
        color: #fff;
        border-radius: 14px 14px 0 0;
        padding: 1rem 1.25rem;
        font-weight: 700;
        font-size: 1.15rem;
        text-shadow: 0 1px 3px rgba(0,0,0,0.2);
    }
    .sidebar .card-body {
        padding: 1.5rem 1.25rem;
    }
    .sidebar .card-title {
        font-size: 1rem;
        font-weight: 600;
        margin-bottom: 0.5rem;
    }
    .sidebar .card-text {
        color: #555;
        font-size: 0.9rem;
        margin-bottom: 0.5rem;
    }
    .sidebar .list-unstyled li {
        margin-bottom: 0.8rem;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    .sidebar .list-unstyled a {
        color: #333;
        text-decoration: none;
        font-size: 0.95rem;
        transition: color 0.3s ease, transform 0.2s ease;
    }
    .sidebar .list-unstyled a:hover {
        color: #6e8efb;
        transform: translateX(3px);
    }
    .sidebar .text-muted {
        font-size: 0.82rem;
        color: #999;
    }
    .sidebar hr {
        margin: 1.5rem 0;
        border-color: #e9ecef;
    }
    @media (max-width: 576px) {
        .sidebar {
            padding: 15px;
        }
        .sidebar .card {
            margin-bottom: 1.2rem;
        }
        .sidebar .card-body {
            padding: 1rem;
        }
    }
');
?>

<div class="sidebar">
    <!-- Active Discussions -->
    <div class="card">
        <div class="card-header">Active Discussions</div>
        <div class="card-body">
            <ul class="list-unstyled">
                <li><a href="#">Meme Monday</a> <small class="text-muted">71</small></li>
                <li><a href="#">CSS Time Bar</a> <small class="text-muted">6</small></li>
                <li><a href="#">Asana Alternatives</a> <small class="text-muted">3</small></li>
                <li><a href="#">RxJS Observables</a> <small class="text-muted">1</small></li>
                <li><a href="#">Cloud OS</a> <small class="text-muted">2</small></li>
            </ul>
        </div>
    </div>

    <hr>

    <!-- Challenges Section -->
    <div class="card">
        <div class="card-header">Challenges 🚀</div>
        <div class="card-body">
            <div class="mb-3">
                <h6 class="card-title">Google AI: $3,000</h6>
                <p class="card-text">Build an applet on AI Studio</p>
                <small class="text-muted">Due Sept 28</small>
            </div>
            <div>
                <h6 class="card-title">Heroku: $3,000</h6>
                <p class="card-text">Back-to-school app challenge</p>
                <small class="text-muted">Students only</small>
            </div>
        </div>
    </div>

    <hr>

    <!-- Discussion Threads -->
    <div class="card">
        <div class="card-header">Threads</div>
        <div class="card-body">
            <ul class="list-unstyled">
                <li><a href="#">Meme Monday</a> <small class="text-muted">71</small></li>
                <li><a href="#">C++ Debate</a> <small class="text-muted">New</small></li>
                <li><a href="#">Cleaner Code Tips</a> <small class="text-muted">7</small></li>
                <li><a href="#">Future of Work</a> <small class="text-muted">2</small></li>
            </ul>
        </div>
    </div>

    <hr>

    <!-- Trending Section -->
    <div class="card">
        <div class="card-header">Trending 🔥</div>
        <div class="card-body">
            <ul class="list-unstyled">
                <li><a href="#">Data Structures</a></li>
                <li><a href="#">Laravel Tips</a></li>
                <li><a href="#">Mental Health</a></li>
            </ul>
        </div>
    </div>
</div>
