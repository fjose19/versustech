<!DOCTYPE html>
<html lang="pt-br"> 
<head>   
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sucesso! - Lider Materiais</title>   
    <style type="text/css">
        body { 
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f4f7f6;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            color: #333;
        }

        .card {
            background: white;
            padding: 2rem;
            border-radius: 20px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
            text-align: center;
            max-width: 450px;
            width: 90%;
            margin: 20px;
        }

        .status-badge {
            background-color: #e8f5e9;
            color: #2e7d32;
            padding: 8px 16px;
            border-radius: 50px;
            font-weight: bold;
            font-size: 14px;
            display: inline-block;
            margin-bottom: 1rem;
        }

        h1 { 
            color: #2e7d32; 
            font-size: 28px;
            margin-bottom: 10px;
        }

        p.description {
            font-size: 18px;
            line-height: 1.6;
            color: #555;
            margin-bottom: 25px;
        }

        .avatar-img {
            height: 15rem;
            width: auto;
            margin-bottom: 20px;
            /* Animação suave de flutuar */
            animation: float 3s ease-in-out infinite;
        }

        @keyframes float {
            0% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
            100% { transform: translateY(0px); }
        }

        .footer-info {
            font-size: 13px;
            color: #999;
            border-top: 1px solid #eee;
            padding-top: 15px;
        }

        /* Responsividade para telas muito pequenas */
        @media (max-width: 400px) {
            h1 { font-size: 22px; }
            .avatar-img { height: 12rem; }
        }
    </style>   
</head>   
<body>

    <div class="card">
        <div class="status-badge">✓ Cadastro Ativado</div>
        
        <h1>Tudo certo! 🎉</h1>
        
        <p class="description">
            Preparamos o melhor para sua obra! <br>
            Em breve, você receberá em seu <b>WhatsApp</b> nossas ofertas exclusivas e promoções imperdíveis. 🏗️💰
        </p>

        <div class="image-container">
            <?php 
                $avatar = base_url('/public/img/garoto.png');
                // Fallback caso a variável não exista
                $imgSrc = (isset($avatar)) ? $avatar : base_url('/public/img/garoto.png');
            ?>
            <img src="<?php echo $imgSrc; ?>" class="avatar-img" alt="Sucesso">
        </div>

        <div class="footer-info">
            Lider Materiais para Construção <br>
            Sempre presente no seu projeto.
        </div>
    </div>

</body>
</html>