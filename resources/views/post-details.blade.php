<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Post Details</title>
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

        .container {
            max-width: 800px;
            margin: 0 auto;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(15px);
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15), 0 0 0 1px rgba(255, 255, 255, 0.2);
            animation: slideInUp 0.8s ease-out;
            position: relative;
            overflow: hidden;
        }

        .container::before {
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

        @keyframes slideInUp {
            from { opacity: 0; transform: translateY(40px) scale(0.95); }
            to { opacity: 1; transform: translateY(0) scale(1); }
        }

        @keyframes rainbow {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        h1 {
            color: #2c3e50;
            font-weight: 800;
            font-size: 36px;
            margin-bottom: 20px;
            text-shadow: 0 3px 6px rgba(0, 0, 0, 0.1);
            background: linear-gradient(135deg, #667eea, #764ba2);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            animation: fadeInUp 1s ease-out 0.2s both;
        }

        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        img {
            max-width: 100%;
            height: auto;
            margin-bottom: 20px;
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
            transition: all 0.4s ease;
            animation: fadeInUp 1s ease-out 0.4s both;
        }

        img:hover {
            transform: scale(1.05) rotate(1deg);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2);
        }

        p {
            color: #34495e;
            line-height: 1.8;
            font-size: 18px;
            margin-bottom: 20px;
            animation: fadeInUp 1s ease-out 0.6s both;
        }

        small {
            color: #7f8c8d;
            display: block;
            margin-bottom: 25px;
            font-size: 14px;
            font-style: italic;
            animation: fadeInUp 1s ease-out 0.8s both;
        }

        .btn {
            display: inline-block;
            padding: 12px 20px;
            text-decoration: none;
            border-radius: 10px;
            font-size: 15px;
            font-weight: 700;
            color: #12c16c;
            border: none;
            cursor: pointer;
            transition: all 0.4s cubic-bezier(0.25, 0.46, 0.45, 0.94);
            position: relative;
            overflow: hidden;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-right: 15px;
            margin-bottom: 10px;
            animation: fadeInUp 1s ease-out 1s both;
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

        .delete-btn {
            background: linear-gradient(135deg, #dc3545 0%, #e74c3c 50%, #c0392b 100%);
        }

        .delete-btn:hover {
            background: linear-gradient(135deg, #c82333 0%, #a93226 50%, #922b21 100%);
        }
        .back-btn {
            background: linear-gradient(135deg, #6c757d 0%, #495057 50%, #343a40 100%);
        }
        .back-btn:hover {
            background: linear-gradient(135deg, #5a6268 0%, #212529 50%, #1d2124 100%);
        }ax
        /* Responsive design */
        @media (max-width: 768px) {
            .container {
                padding: 30px 20px;
                margin: 20px;
            }

            h1 {
                font-size: 28px;
            }

            p {
                font-size: 16px;
            }

            .btn {
                padding: 10px 16px;
                font-size: 13px;
                margin-right: 10px;
            }
            .edit-btn {
                background-color: #ffc107;
                color: #000000;
                padding: 8px 14px;
                border-radius: 6px;
                text-decoration: none;
                font-weight: 500;
                display: inline-block;
                cursor: pointer;

        /* IMPORTANT */
                border: 1px solid #e0a800;
                box-shadow: 0 2px 4px rgba(0,0,0,0.15);

                transition: all 0.3s ease;
            }


            .edit-btn:hover {
                background-color: #e0a800;
                box-shadow: 0 4px 8px rgba(0,0,0,0.2);
            }

        }
    </style>
</head>
<body>

<div class="container">
    <h1>{{ $post->title }}</h1>

    @if($post->image)
        <img src="{{ asset('uploads/'.$post->image) }}" alt="Post Image">
    @endif

    <p>{{ $post->des }}</p>

    <small>
        Posted by <strong>{{ $post->user->name ?? 'Unknown' }}</strong>
        at {{ $post->created_at }}
    </small>

    <!-- Edit & Delete buttons only for the post owner -->
    @if(auth()->check() && auth()->id() === $post->user_id)

        <a href="{{ route('posts.edit', $post->id) }}">
            <button type="button" class="btn edit-btn">
                Edit Post
            </button>
        </a>

        <form method="POST" action="{{ route('posts.destroy', $post->id) }}" style="display:inline;">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn delete-btn"
                    onclick="return confirm('Are you sure you want to delete this post?');">
                Delete Post
            </button>
        </form>

    @endif

    <br><br>

    <a href="{{ route('posts.index') }}">← Back to posts</a>

</div>

</body>

</html>