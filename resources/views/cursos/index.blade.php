<!DOCTYPE html>
 <html>
 <head>
     <meta charset="UTF-8">
     <title>Cursos de Kichwa</title>
     <style>
         body { font-family: Arial, sans-serif; padding: 2em; background: #f3f3f3; }
         h1 { color: #333; }
         .curso {
             background: #fff;
             padding: 1em;
             margin-bottom: 1em;
             border-radius: 8px;
             box-shadow: 0 2px 5px rgba(0,0,0,0.1);
         }
         .titulo {
             font-size: 1.2em;
             font-weight: bold;
         }
         .descripcion {
             color: #666;
         }
     </style>
 </head>
 <body>
     <h1>Cursos para Aprender Kichwa</h1>
     @foreach ($cursos as $curso)
         <div class="curso">
             <div class="titulo">{{ $curso->titulo }}</div>
             <div class="descripcion">{{ $curso->descripcion }}</div>
         </div>
     @endforeach
 </body>
 </html>

 <!DOCTYPE html>
<html>
<head>
    <title>Cursos de Kichwa</title>
</head>
<body>
    <h1>Lista de Cursos</h1>

    <ul>
        @foreach ($cursos as $curso)
            <li><strong>{{ $curso->titulo }}</strong> - {{ $curso->descripcion }}</li>
        @endforeach
    </ul>
</body>
</html>
