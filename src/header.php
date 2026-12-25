<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SkillHub</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f4f4;
            max-width: 1100px;
            margin: auto;
            padding: 30px;
        }
        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
            gap: 20px;
            margin-top: 20px;
        }
        .card {
            background: white;
            padding: 20px;
            border-radius: 10px;
        }
        .card img {
            width: 100%;
            height: 160px;
            object-fit: cover;
        }
        input, textarea, select {
            display: block;
            width: 100%;
            padding: 10px;
            margin: 10px 0;
            box-sizing: border-box;
        }
        button, .btn {
            display: inline-block;
            background: #2563eb;
            color: white;
            padding: 10px 15px;
            border: none;
            border-radius: 5px;
            text-decoration: none;
            cursor: pointer;
        }
        .danger { background: brown; }
        .error { background: #fee2e2; padding: 10px; }
        .success { background: #dcfce7; padding: 10px; }
    </style>
</head>
<body>
<h1>SkillHub - Formations</h1>
