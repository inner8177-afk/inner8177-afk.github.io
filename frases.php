<<?php
// Lista expandida de frases motivacionales categorizadas
$frases_categorias = [
    'inspiracion' => [
        "Cada día es una nueva oportunidad para empezar de nuevo.",
        "Eres más fuerte de lo que piensas, más valiente de lo que crees.",
        "El sol siempre vuelve a salir, incluso después de la tormenta.",
        "Tu potencial es infinito, solo necesitas creer en ti.",
        "Los sueños no tienen fecha de caducidad, nunca es tarde para perseguirlos.",
        "Las mejores vistas vienen después de las subidas más difíciles."
    ],
    'fortaleza' => [
        "No tienes que hacerlo todo hoy, solo da un paso.",
        "Tu esfuerzo de hoy es la victoria de mañana.",
        "Confía en ti, lo estás haciendo mejor de lo que crees.",
        "Pequeños pasos también son progreso significativo.",
        "Cada desafío superado te hace más fuerte.",
        "Tu resistencia es más poderosa que cualquier obstáculo."
    ],
    'paz' => [
        "Respira, lo peor ya pasó y lo mejor está por venir.",
        "El descanso también es parte del camino hacia el éxito.",
        "Tu paz mental vale más que cualquier perfección.",
        "Está bien no estar bien, es parte de ser humano.",
        "El presente es un regalo, por eso se llama presente.",
        "Tu corazón sabe el camino, solo necesitas escucharlo."
    ],
    'crecimiento' => [
        "Cree en ti y en lo que eres capaz de lograr.",
        "Cada error es una lección disfrazada de experiencia.",
        "Tu zona de confort es hermosa, pero nada crece ahí.",
        "La magia sucede cuando no te rindes.",
        "Eres una obra en progreso, y está bien estar incompleto.",
        "Tu historia única es tu mayor fortaleza."
    ]
];

// Seleccionar categoría aleatoria y luego frase aleatoria
$categoria_elegida = array_rand($frases_categorias);
$frases_categoria = $frases_categorias[$categoria_elegida];
$frase_elegida = $frases_categoria[array_rand($frases_categoria)];

// Emojis por categoría
$emojis_categoria = [
    'inspiracion' => '✨',
    'fortaleza' => '💪',
    'paz' => '🕊️',
    'crecimiento' => '🌱'
];

$emoji_categoria = $emojis_categoria[$categoria_elegida];

// Nombres bonitos para las categorías
$nombres_categoria = [
    'inspiracion' => 'Inspiración',
    'fortaleza' => 'Fortaleza',
    'paz' => 'Paz Interior',
    'crecimiento' => 'Crecimiento'
];

$nombre_categoria = $nombres_categoria[$categoria_elegida];
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Frase Motivadora - <?php echo $nombre_categoria; ?></title>
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: 'SF Pro Display', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 20px;
      position: relative;
      overflow: hidden;
    }

    /* Particles background */
    body::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      background: radial-gradient(circle at 20% 30%, rgba(255,255,255,0.1) 1px, transparent 1px),
                  radial-gradient(circle at 80% 70%, rgba(255,255,255,0.1) 1px, transparent 1px),
                  radial-gradient(circle at 40% 80%, rgba(255,255,255,0.05) 1px, transparent 1px);
      animation: float 20s ease-in-out infinite;
    }

    @keyframes float {
      0%, 100% { transform: translateY(0px) rotate(0deg); }
      50% { transform: translateY(-20px) rotate(2deg); }
    }

    .quote-container {
      max-width: 420px;
      width: 100%;
      background: rgba(255, 255, 255, 0.95);
      backdrop-filter: blur(20px);
      border-radius: 25px;
      padding: 0;
      box-shadow: 
        0 20px 60px rgba(0, 0, 0, 0.3),
        0 0 0 1px rgba(255, 255, 255, 0.2);
      position: relative;
      z-index: 10;
      overflow: hidden;
      animation: slideIn 0.8s ease-out;
    }

    @keyframes slideIn {
      from {
        opacity: 0;
        transform: translateY(50px) scale(0.9);
      }
      to {
        opacity: 1;
        transform: translateY(0) scale(1);
      }
    }

    .quote-header {
      background: linear-gradient(135deg, rgba(102, 126, 234, 0.9), rgba(118, 75, 162, 0.9));
      padding: 30px 25px 25px;
      text-align: center;
      color: white;
      position: relative;
    }

    .quote-header::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      background: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.05'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E") repeat;
      opacity: 0.1;
    }

    .category-badge {
      display: inline-block;
      background: rgba(255, 255, 255, 0.2);
      padding: 8px 16px;
      border-radius: 20px;
      font-size: 12px;
      font-weight: 600;
      text-transform: uppercase;
      letter-spacing: 1px;
      margin-bottom: 15px;
    }

    .quote-icon {
      font-size: 48px;
      margin-bottom: 10px;
      display: block;
      filter: drop-shadow(0 4px 8px rgba(0,0,0,0.1));
    }

    .quote-title {
      font-size: 18px;
      font-weight: 600;
      opacity: 0.95;
    }

    .quote-content {
      padding: 35px 25px 25px;
      text-align: center;
      position: relative;
    }

    .quote-mark {
      font-size: 60px;
      color: rgba(102, 126, 234, 0.2);
      position: absolute;
      top: 10px;
      left: 20px;
      line-height: 1;
      font-family: serif;
    }

    .quote-text {
      font-size: 22px;
      line-height: 1.5;
      color: #333;
      font-weight: 400;
      margin: 0 0 25px 0;
      font-style: italic;
      position: relative;
      z-index: 2;
    }

    .quote-actions {
      display: flex;
      gap: 12px;
      justify-content: center;
      padding: 0 25px 25px;
    }

    .btn {
      padding: 14px 24px;
      border: none;
      border-radius: 25px;
      font-size: 14px;
      font-weight: 600;
      cursor: pointer;
      transition: all 0.3s ease;
      text-decoration: none;
      display: inline-flex;
      align-items: center;
      gap: 8px;
    }

    .btn-primary {
      background: linear-gradient(135deg, #667eea, #764ba2);
      color: white;
      box-shadow: 0 8px 25px rgba(102, 126, 234, 0.4);
      flex: 1;
      justify-content: center;
    }

    .btn-primary:hover {
      transform: translateY(-3px);
      box-shadow: 0 12px 35px rgba(102, 126, 234, 0.6);
    }

    .btn-secondary {
      background: rgba(108, 117, 125, 0.1);
      color: #6c757d;
      border: 1px solid rgba(108, 117, 125, 0.2);
    }

    .btn-secondary:hover {
      background: rgba(108, 117, 125, 0.15);
      transform: translateY(-1px);
    }

    .share-section {
      padding: 20px 25px;
      border-top: 1px solid rgba(0, 0, 0, 0.05);
      text-align: center;
    }

    .share-title {
      font-size: 14px;
      color: #666;
      margin-bottom: 15px;
      font-weight: 500;
    }

    .share-buttons {
      display: flex;
      gap: 10px;
      justify-content: center;
    }

    .share-btn {
      width: 45px;
      height: 45px;
      border-radius: 50%;
      border: none;
      cursor: pointer;
      transition: all 0.3s ease;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 18px;
      color: white;
    }

    .share-whatsapp {
      background: #25D366;
      box-shadow: 0 4px 15px rgba(37, 211, 102, 0.3);
    }

    .share-twitter {
      background: #1DA1F2;
      box-shadow: 0 4px 15px rgba(29, 161, 242, 0.3);
    }

    .share-copy {
      background: #6c757d;
      box-shadow: 0 4px 15px rgba(108, 117, 125, 0.3);
    }

    .share-btn:hover {
      transform: translateY(-3px) scale(1.1);
    }

    .stats-bar {
      padding: 15px 25px;
      background: rgba(102, 126, 234, 0.05);
      border-top: 1px solid rgba(102, 126, 234, 0.1);
      display: flex;
      justify-content: space-between;
      align-items: center;
      font-size: 12px;
      color: #666;
    }

    .favorite-btn {
      background: none;
      border: none;
      font-size: 20px;
      cursor: pointer;
      transition: transform 0.3s ease;
    }

    .favorite-btn:hover {
      transform: scale(1.2);
    }

    .favorite-btn.active {
      color: #e74c3c;
      animation: heartBeat 0.6s ease;
    }

    @keyframes heartBeat {
      0% { transform: scale(1); }
      50% { transform: scale(1.3); }
      100% { transform: scale(1); }
    }

    /* Toast notification */
    .toast {
      position: fixed;
      top: 20px;
      right: 20px;
      background: rgba(0, 0, 0, 0.8);
      color: white;
      padding: 12px 20px;
      border-radius: 25px;
      font-size: 14px;
      z-index: 1000;
      transform: translateX(400px);
      transition: transform 0.3s ease;
    }

    .toast.show {
      transform: translateX(0);
    }

    /* Mobile responsive */
    @media (max-width: 480px) {
      body {
        padding: 15px;
      }

      .quote-container {
        max-width: 100%;
      }

      .quote-text {
        font-size: 20px;
      }

      .quote-actions {
        flex-direction: column;
      }

      .btn-primary {
        flex: none;
      }

      .share-buttons {
        flex-wrap: wrap;
      }
    }

    /* Animación de entrada para diferentes elementos */
    .quote-header {
      animation: fadeInDown 0.8s ease 0.2s both;
    }

    .quote-content {
      animation: fadeInUp 0.8s ease 0.4s both;
    }

    .quote-actions {
      animation: fadeInUp 0.8s ease 0.6s both;
    }

    @keyframes fadeInDown {
      from {
        opacity: 0;
        transform: translateY(-30px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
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
  </style>
</head>
<body>
  
  <div class="quote-container">
    
    <!-- Header -->
    <div class="quote-header">
      <div class="category-badge">
        <?php echo $emoji_categoria; ?> <?php echo $nombre_categoria; ?>
      </div>
      <span class="quote-icon">💡</span>
      <h1 class="quote-title">Tu Frase de Inspiración</h1>
    </div>

    <!-- Quote Content -->
    <div class="quote-content">
      <div class="quote-mark">"</div>
      <p class="quote-text"><?php echo htmlspecialchars($frase_elegida); ?></p>
    </div>

    <!-- Actions -->
    <div class="quote-actions">
      <a href="frases.php" class="btn btn-primary">
        🔄 Nueva Frase
      </a>
      <a href="index.html" class="btn btn-secondary">
        🏠 Inicio
      </a>
    </div>

    <!-- Share Section -->
    <div class="share-section">
      <div class="share-title">Comparte esta inspiración</div>
      <div class="share-buttons">
        <button class="share-btn share-whatsapp" onclick="shareWhatsApp()" title="Compartir en WhatsApp">
          📱
        </button>
        <button class="share-btn share-twitter" onclick="shareTwitter()" title="Compartir en Twitter">
          🐦
        </button>
        <button class="share-btn share-copy" onclick="copyQuote()" title="Copiar frase">
          📋
        </button>
      </div>
    </div>

    <!-- Stats Bar -->
    <div class="stats-bar">
      <span>Categoría: <?php echo $nombre_categoria; ?></span>
      <button class="favorite-btn" onclick="toggleFavorite()" title="Agregar a favoritos">
        🤍
      </button>
    </div>

  </div>

  <!-- Toast Notification -->
  <div id="toast" class="toast"></div>

  <script>
    // Variables
    const quote = <?php echo json_encode($frase_elegida); ?>;
    const category = <?php echo json_encode($nombre_categoria); ?>;
    let isFavorite = false;

    // Función para mostrar toast
    function showToast(message) {
      const toast = document.getElementById('toast');
      toast.textContent = message;
      toast.classList.add('show');
      
      setTimeout(() => {
        toast.classList.remove('show');
      }, 3000);
    }

    // Compartir en WhatsApp
    function shareWhatsApp() {
      const text = encodeURIComponent(`💡 "${quote}"\n\n✨ Comparte positividad - Mi Espacio Emocional`);
      window.open(`https://wa.me/?text=${text}`, '_blank');
      showToast('Compartiendo en WhatsApp 📱');
    }

    // Compartir en Twitter
    function shareTwitter() {
      const text = encodeURIComponent(`💡 "${quote}"\n\n#FraseMotivadora #BienestarMental #Inspiracion`);
      window.open(`https://twitter.com/intent/tweet?text=${text}`, '_blank');
      showToast('Compartiendo en Twitter 🐦');
    }

    // Copiar frase
    function copyQuote() {
      navigator.clipboard.writeText(`"${quote}"`).then(() => {
        showToast('Frase copiada al portapapeles 📋');
      }).catch(() => {
        // Fallback para navegadores que no soportan clipboard API
        const textArea = document.createElement('textarea');
        textArea.value = `"${quote}"`;
        document.body.appendChild(textArea);
        textArea.select();
        document.execCommand('copy');
        document.body.removeChild(textArea);
        showToast('Frase copiada 📋');
      });
    }

    // Toggle favorito
    function toggleFavorite() {
      const btn = document.querySelector('.favorite-btn');
      isFavorite = !isFavorite;
      
      if (isFavorite) {
        btn.textContent = '❤️';
        btn.classList.add('active');
        showToast('Agregada a favoritos ❤️');
        
        // Guardar en localStorage
        const favorites = JSON.parse(localStorage.getItem('favoriteQuotes') || '[]');
        favorites.push({
          quote: quote,
          category: category,
          date: new Date().toISOString()
        });
        localStorage.setItem('favoriteQuotes', JSON.stringify(favorites));
        
      } else {
        btn.textContent = '🤍';
        btn.classList.remove('active');
        showToast('Removida de favoritos');
        
        // Remover de localStorage
        const favorites = JSON.parse(localStorage.getItem('favoriteQuotes') || '[]');
        const filtered = favorites.filter(fav => fav.quote !== quote);
        localStorage.setItem('favoriteQuotes', JSON.stringify(filtered));
      }
    }

    // Verificar si ya está en favoritos al cargar
    document.addEventListener('DOMContentLoaded', function() {
      const favorites = JSON.parse(localStorage.getItem('favoriteQuotes') || '[]');
      const isAlreadyFavorite = favorites.some(fav => fav.quote === quote);
      
      if (isAlreadyFavorite) {
        const btn = document.querySelector('.favorite-btn');
        btn.textContent = '❤️';
        btn.classList.add('active');
        isFavorite = true;
      }

      // Mostrar mensaje de bienvenida
      setTimeout(() => {
        showToast('✨ Esperamos que esta frase ilumine tu día');
      }, 1500);
    });

    // Atajos de teclado
    document.addEventListener('keydown', function(e) {
      if (e.key === ' ' || e.key === 'Enter') {
        e.preventDefault();
        window.location.href = 'frases.php';
      } else if (e.key === 'Escape') {
        window.location.href = 'index.html';
      } else if (e.key === 'c' || e.key === 'C') {
        copyQuote();
      } else if (e.key === 'f' || e.key === 'F') {
        toggleFavorite();
      }
    });

    // Efecto de partículas en el fondo
    function createParticle() {
      const particle = document.createElement('div');
      particle.style.cssText = `
        position: absolute;
        width: 4px;
        height: 4px;
        background: rgba(255, 255, 255, 0.6);
        border-radius: 50%;
        pointer-events: none;
        top: ${Math.random() * 100}vh;
        left: ${Math.random() * 100}vw;
        animation: particleFloat ${5 + Math.random() * 10}s linear infinite;
      `;
      document.body.appendChild(particle);

      setTimeout(() => {
        particle.remove();
      }, 15000);
    }

    // Crear partículas periódicamente
    setInterval(createParticle, 2000);

    // Agregar animación de partículas
    const particleStyle = document.createElement('style');
    particleStyle.textContent = `
      @keyframes particleFloat {
        0% {
          transform: translateY(100vh) rotate(0deg);
          opacity: 0;
        }
        10% {
          opacity: 1;
        }
        90% {
          opacity: 1;
        }
        100% {
          transform: translateY(-10vh) rotate(360deg);
          opacity: 0;
        }
      }
    `;
    document.head.appendChild(particleStyle);

    // Feedback háptico en dispositivos móviles
    function hapticFeedback() {
      if ('vibrate' in navigator) {
        navigator.vibrate(50);
      }
    }

    // Agregar feedback háptico a los botones
    document.querySelectorAll('.btn, .share-btn, .favorite-btn').forEach(btn => {
      btn.addEventListener('click', hapticFeedback);
    });
  </script>

</body>
</html>