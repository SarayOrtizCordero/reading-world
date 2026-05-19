<?php 
session_start();

$assetVersion = '1.0.0';

// Estadísticas
$stats = [
    [
        'icon' => 'bi bi-people-fill',
        'target' => 1200,
        'label' => 'Lectores activos',
    ],
    [
        'icon'=> 'bi-book-fill',
        'target' => 500,
        'label' => 'Libros recomendados',
    ],
    [
        'icon' => 'bi-newpaper',
        'target' => 150,
        'label' => 'Noticias publicadas',
    ],
    [
        'icon' => 'bi-star-fill',
        'target' => 90,
        'label' => 'Valoraciones',
    ],
];

// Características
$features = [
    [
        'icon' => 'bi-book',
        'title' => 'Noticias literarias',
        'description' => 'Entérate de las novedades del mundo literario: lanzamientos, eventos, entrevistas y más.',
        'url' => 'views/news.php',
        'aria' => 'Ver noticias',
        'label' => 'Ver noticias',
    ],
    [
        'icon' => 'bi-person-lines-fill',
        'title' => 'Gestión de citas',
        'description' => 'Solicita, edita o cancela tus citas con nuestros autores.',
        'url' => 'views/appointments.php',
        'aria' => 'Gestionar citas',
        'label' => 'Gestionar citas',
    ],
    [
        'icon' => 'bi-pencil-square',
        'title' => 'Perfil de usuario',
        'description' => 'Administra tu perfil y tus preferencias de lectura.',
        'url' => 'views/profile.php',
        'aria' => 'Ver perfil',
        'label' => 'Ver perfil',
    ],
];

// Libros destacados
$highlightedBooks = [
    [
        'badge' => 'Novedad',
        'badge_class' => '',
        'image' => 'assets/images/su_rostro_es_el_sol.jpg',
        'alt' => 'Portada de Su rostro es el sol',
        'title' => 'Su rostro es el sol',
        'rating' => 4.14,
        'stars' => [true, true, true, true, 'half'],
    ],
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Reading World, tu comunidad literaria online. Encuentra libros, noticias, citas con autores y más.">
    <!-- CDN -->
    <link rel="preconnect" href="https://cdn.jsdelivr.net">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;600;700&family=Playfair+Display:wght@400;500;600;700&family=Merriweather:wght@400;700&display=swap" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <!-- Bootstrap -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.5.0/font/bootstrap-icons.css" rel="stylesheet">
    <!-- CSS -->
    <link rel="stylesheet" href="assets/css/style.css?v=<?php echo $assetVersion; ?>">
    <!-- Favicon -->
    <link rel="icon" href="assets/images/favicon.png" type="image/x-icon">
    <title>Reading World</title>
</head>
<body class="d-flex flex-column min-vh-100">
    <?php include 'includes/navbar.php'; ?>

    <main class="flex-grow-1">
        <!-- Hero -->
        <section class="hero-section">
            <div class="hero-content">
                <div class="container">
                    <div class="hero-badge mb-3">
                        <i class="bi bi-star-fill"></i>
                        La comunidad literaria más vibrante.
                    </div>
                    <h1 class="hero-title">Bienvenido/a a <span class="text-gradient">Reading World</span></h1>
                    <p class="hero-subtitle">Tu rincón favorito para descubrir libros, noticias litearias y conectar con otros apasionados lectores.</p>
                    
                </div>
            </div>
        </section>
    </main>

</body>
</html>