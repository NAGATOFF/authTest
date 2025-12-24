<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Posts</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 50%, #f093fb 100%);
            padding: 20px;
            margin: 0;
            min-height: 100vh;
            animation: fadeIn 1s ease-out;
            position: relative;
            overflow-x: hidden;
        }

        body::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: radial-gradient(circle at 20% 80%, rgba(120, 119, 198, 0.2) 0%, transparent 50%),
                        radial-gradient(circle at 80% 20%, rgba(255, 119, 198, 0.2) 0%, transparent 50%),
                        radial-gradient(circle at 40% 40%, rgba(120, 219, 226, 0.2) 0%, transparent 50%);
            animation: float 25s ease-in-out infinite;
            pointer-events: none;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            25% { transform: translateY(-15px) rotate(0.5deg); }
            50% { transform: translateY(15px) rotate(-0.5deg); }
            75% { transform: translateY(-10px) rotate(0.3deg); }
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        .top-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 35px;
            flex-wrap: wrap;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(15px);
            padding: 25px;
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.15), 0 0 0 1px rgba(255, 255, 255, 0.2);
            transition: all 0.4s cubic-bezier(0.25, 0.46, 0.45, 0.94);
            animation: slideDown 0.8s ease-out;
            position: relative;
            overflow: hidden;
        }

        .top-bar::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 5px;
            background: linear-gradient(90deg, #ff6b6b, #4ecdc4, #45b7d1, #96ceb4, #ff6b6b);
            background-size: 300% 100%;
            animation: rainbow 5s linear infinite;
        }

        @keyframes rainbow {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        @keyframes slideDown {
            from { opacity: 0; transform: translateY(-30px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .top-bar:hover {
            transform: translateY(-3px);
            box-shadow: 0 20px 45px rgba(0, 0, 0, 0.2);
        }

        .top-bar h1 {
            margin: 0;
            color: #2c3e50;
            font-weight: 800;
            font-size: 32px;
            text-shadow: 0 3px 6px rgba(0, 0, 0, 0.1);
            background: linear-gradient(135deg, #667eea, #764ba2);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .top-bar .buttons {
            display: flex;
            gap: 18px;
            flex-wrap: wrap;
            align-items: center;
        }

        .btn {
            display: inline-block;
            padding: 12px 20px;
            text-decoration: none;
            border-radius: 10px;
            font-size: 15px;
            font-weight: 700;
            color: #fff;
            transition: all 0.4s cubic-bezier(0.25, 0.46, 0.45, 0.94);
            border: none;
            cursor: pointer;
            position: relative;
            overflow: hidden;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
            transition: left 0.6s ease;
        }

        .btn:hover::before {
            left: 100%;
        }

        .btn:hover {
            transform: translateY(-3px) scale(1.05);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.3);
        }

        .create-btn {
            background: linear-gradient(135deg, #28a745 0%, #20c997 50%, #17a2b8 100%);
        }

        .create-btn:hover {
            background: linear-gradient(135deg, #1e7e34 0%, #138496 50%, #117a65 100%);
        }

        .my-posts-btn {
            background: linear-gradient(135deg, #6c757d 0%, #495057 50%, #343a40 100%);
        }

        .my-posts-btn:hover {
            background: linear-gradient(135deg, #5a6268 0%, #212529 50%, #1d2124 100%);
        }

        .logout-btn {
            background: linear-gradient(135deg, #dc3545 0%, #e74c3c 50%, #c0392b 100%);
        }

        .logout-btn:hover {
            background: linear-gradient(135deg, #c82333 0%, #a93226 50%, #922b21 100%);
        }

        /* Post card */
        .post {
            display: flex;
            flex-direction: column;
            background: rgba(255, 255, 255, 0.98);
            backdrop-filter: blur(15px);
            padding: 30px;
            margin-bottom: 30px;
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1), 0 0 0 1px rgba(255, 255, 255, 0.2);
            transition: all 0.5s cubic-bezier(0.25, 0.46, 0.45, 0.94);
            position: relative;
            overflow: hidden;
            animation: slideInUp 0.8s ease-out both;
            animation-delay: calc(var(--index, 0) * 0.15s);
        }

        .post:nth-child(1) { --index: 1; }
        .post:nth-child(2) { --index: 2; }
        .post:nth-child(3) { --index: 3; }
        .post:nth-child(4) { --index: 4; }
        .post:nth-child(5) { --index: 5; }
        /* Add more if needed */

        @keyframes slideInUp {
            from { opacity: 0; transform: translateY(40px) scale(0.95); }
            to { opacity: 1; transform: translateY(0) scale(1); }
        }

        .post::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 6px;
            background: linear-gradient(90deg, #ff6b6b, #4ecdc4, #45b7d1, #96ceb4, #ff6b6b);
            background-size: 300% 100%;
            animation: rainbow 6s linear infinite;
        }

        .post:hover {
            transform: translateY(-8px) scale(1.03);
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.2), 0 0 0 1px rgba(255, 255, 255, 0.3);
        }

        .post img {
            width: 100%;
            max-height: 280px;
            object-fit: cover;
            border-radius: 15px;
            margin-bottom: 20px;
            transition: all 0.4s ease;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        .post:hover img {
            transform: scale(1.08) rotate(1deg);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
        }

        .post h2 {
            margin: 0 0 15px 0;
            color: #2c3e50;
            font-weight: 700;
            font-size: 24px;
            transition: all 0.3s ease;
            background: linear-gradient(135deg, #667eea, #764ba2);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .post:hover h2 {
            transform: translateX(5px);
            background: linear-gradient(135deg, #764ba2, #f093fb);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .post p {
            color: #34495e;
            line-height: 1.7;
            margin-bottom: 15px;
            font-size: 16px;
        }

        .post small {
            color: #7f8c8d;
            font-size: 13px;
            margin-bottom: 15px;
            display: block;
            font-style: italic;
        }

        .post .btn {
            margin-top: 10px;
            background: linear-gradient(135deg, #3498db 0%, #2980b9 50%, #1f4e79 100%);
            align-self: flex-start;
            transition: all 0.4s ease;
            box-shadow: 0 4px 15px rgba(52, 152, 219, 0.3);
        }

        .post .btn:hover {
            background: linear-gradient(135deg, #2980b9 0%, #1f4e79 50%, #0f3460 100%);
            transform: translateY(-3px) scale(1.05);
            box-shadow: 0 8px 25px rgba(52, 152, 219, 0.4);
        }

        /* No posts message */
        p {
            text-align: center;
            font-size: 20px;
            color: #34495e;
            background: rgba(255, 255, 255, 0.95);
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
            animation: fadeIn 1s ease-out 0.5s both;
            backdrop-filter: blur(10px);
            font-weight: 500;
        }

        /* Responsive design */
        @media (max-width: 768px) {
            .top-bar {
                flex-direction: column;
                text-align: center;
                gap: 20px;
                padding: 20px;
            }

            .top-bar h1 {
                font-size: 28px;
            }

            .top-bar .buttons {
                justify-content: center;
            }

            .post {
                padding: 25px;
            }

            .post h2 {
                font-size: 20px;
            }

            .btn {
                padding: 10px 16px;
                font-size: 13px;
            }

            .post img {
                max-height: 200px;
            }
        }
    </style>
</head>
<body>

<div class="top-bar">
    <h1>Posts</h1>
    <div class="buttons">
        <span>Hi, {{ auth()->user()->name }}</span>
        <a href="{{ route('posts.create') }}" class="btn create-btn">Create Post</a>
        <a href="{{ route('posts.my') }}" class="btn my-posts-btn">My Posts</a>
        <form method="POST" action="{{ route('logout') }}" style="display:inline;">
            @csrf
            <button type="submit" class="btn logout-btn">Logout</button>
        </form>
    </div>
</div>

@if($posts->count())
    @foreach($posts as $post)
        <div class="post">
            @if($post->image)
                <img src="{{ asset('uploads/'.$post->image) }}" alt="Post Image">
            @endif
            <h2>{{ $post->title }}</h2>
            <p>{{ Str::limit($post->des, 150) }}</p>
            <small>Posted by {{ $post->user->name ?? 'Unknown' }} at {{ $post->created_at }}</small><br>
            <a href="{{ route('posts.show', $post->id) }}" class="btn">Show Details</a>
        </div>
    @endforeach
@else
    <p>No posts found.</p>
@endif

</body>
</html>