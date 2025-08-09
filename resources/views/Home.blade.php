<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <link rel="stylesheet" href="{{ asset('build/assets/style.css') }}">
    <title>Paulistão</title>
</head>
<header>
    <div class="nav-bar">
        <div class="logo">
            <img src="{{ asset('build/assets/logo.png') }}" alt="">
        
        </div>
        <nav>
            <ul>
                <li>Inicio</li>
                <li>Historia</li>
                <li>Maior campeão</li>
            </ul>
        </nav>
    </div>
</header>
<body>
    <div class="banner">
        <img src="{{ asset('build/assets/cor.jpg') }}" alt="">
    </div>
    <section>
        <h2>Partidas do Paulistão 2025</h2>
        <table border="1">
        <tr>
                <th>Data</th>
              <th>Time 1</th>
                <th>Time 2</th>
                <th>Estádio</th>
         </tr>
         <tr>
                <td>12/02/2025</td>
                <td>São Paulo</td>
                <td>Palmeiras</td>
                <td>Morumbi</td>
         </tr>
         <tr>
                <td>13/02/2025</td>
                <td>Santos</td>
                <td>Corinthians</td>
                <td>Vila Belmiro</td>
            </tr>
            <tr>
                <td>14/02/2025</td>
                <td>Bragantino</td>
                <td>São Bento</td>
                <td>Bragança Paulista</td>
            </tr>
        </table>

    </section>
     <section>
        <h2>Inscrição de Time</h2>
        <form action="/enviar-inscricao" method="POST">
            <label for="nome-time">Nome do Time:</label>
            <input type="text" id="nome-time" name="nome-time" required><br><br>

            <label for="nome-treinador">Treinador:</label>
            <input type="text" id="nome-treinador" name="nome-treinador" required><br><br>

            <button type="submit">Enviar</button>
        </form>
    </section>
</body>
</html>