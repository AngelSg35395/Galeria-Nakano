<!DOCTYPE html>
<html lang="es-MX">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Galería Nakano - Miku Nakano Community</title>
    <link rel="shortcut icon" href="./resources/icon.webp" type="image/x-icon">
    <link rel="stylesheet" href="./resources/style.css">
    <meta name="description" content="Galería Nakano es una plataforma creada por y para fans de Miku Nakano, donde la comunidad puede compartir y explorar imágenes del personaje."/>
    <script defer src="./resources/script.js"></script>
    <!-- Imports -->
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <script src="https://unpkg.com/boxicons@2.1.4/dist/boxicons.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
</head>

<body class="bg-gradient-to-br from-slate-50 via-blue-50 to-indigo-50 min-h-screen text-slate-700 font-sans antialiased">
    <header class="fixed top-0 left-0 right-0 z-40 bg-white/80 backdrop-blur-sm border-b border-slate-200/50">
        <div class="max-w-5xl mx-auto px-2 sm:px-6 py-2 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <img src="./resources/icon.webp" alt="Miku Nakano" draggable="false" class="w-10 h-10 rounded-xl shadow-sm border border-slate-200 select-none">
                <h1 class="text-lg sm:text-xl font-semibold bg-gradient-to-r from-slate-600 via-blue-500 to-indigo-500 bg-clip-text text-transparent tracking-tight select-none">
                    Galería Nakano
                </h1>
            </div>

            <nav class="hidden md:flex items-center gap-6">
                <a href="#home" class="px-3 py-2 rounded-lg text-slate-600 hover:bg-slate-100 hover:text-slate-800 transition-colors duration-200 select-none">Inicio</a>
                <a href="#gallery" class="px-3 py-2 rounded-lg text-slate-600 hover:bg-slate-100 hover:text-slate-800 transition-colors duration-200 select-none">Galería</a>
                <a href="#contact" class="px-3 py-2 rounded-lg text-slate-600 hover:bg-slate-100 hover:text-slate-800 transition-colors duration-200 select-none">Contacto</a>
            </nav>
            <div class="flex items-center gap-1">
                <button type="button" onclick="openUploadModal()" aria-label="Subir Imagen" class="hidden sm:flex items-center gap-2 bg-slate-100 text-slate-700 hover:bg-slate-200 px-4 py-2 rounded-xl shadow-sm border border-slate-200 transition-colors duration-200 cursor-pointer">
                    <box-icon name="image-add" class="fill-slate-700"></box-icon>
                    <span class="font-semibold text-base select-none">Subir Imagen</span>
                </button>
                <button type="button" onclick="openLikesModal()" aria-label="Abrir mis me gustas" class="relative p-2 rounded-lg hover:bg-rose-50 transition-colors duration-200 group cursor-pointer flex">
                    <box-icon name='like' class="fill-rose-300"></box-icon>
                    <span id="likes-count" class="absolute -top-1 -right-1 bg-rose-400 text-white text-[0.65rem] rounded-full w-5 h-5 flex items-center justify-center select-none hidden">0</span>
                </button>
                <a href="admin-login.php" class="hidden sm:block p-2 rounded-lg hover:bg-gray-50 transition-colors duration-200 flex" title="Panel de Administración">
                    <box-icon name="crown" class="fill-gray-500"></box-icon>
                </a>
                <button type="button" onclick="toggleMobileMenu()" aria-label="Abrir menú móvil" class="md:hidden flex p-2 text-slate-600 rounded-lg hover:bg-slate-100 transition-colors duration-200 cursor-pointer">
                    <box-icon name="menu" class="fill-slate-600"></box-icon>
                </button>
            </div>
        </div>
        <!-- Mobile Nav -->
        <div id="mobile-menu" class="md:hidden border-t border-slate-200/50 bg-white/90 shadow-lg absolute top-full left-0 w-full hidden z-20">
            <div class="flex flex-col p-4 gap-2">
                <a href="#home" class="rounded-lg py-2 px-3 hover:bg-slate-50 hover:text-slate-700 transition-colors duration-200 select-none">Inicio</a>
                <a href="#gallery" class="rounded-lg py-2 px-3 hover:bg-slate-50 hover:text-slate-700 transition-colors duration-200 select-none">Galería</a>
                <a href="#contact" class="rounded-lg py-2 px-3 hover:bg-slate-50 hover:text-slate-700 transition-colors duration-200 select-none">Contacto</a>
                <a href="admin-login.php" class="rounded-lg py-2 px-3 flex items-center gap-2 hover:bg-slate-50 hover:text-slate-700 transition-colors duration-200 select-none">
                    <box-icon name="crown" class="fill-slate-700"></box-icon>
                    Administración
                </a>
                <button type="button" onclick="openUploadModal()" aria-label="Subir Imagen" class="flex items-center gap-2 bg-slate-100 text-slate-700 hover:bg-slate-200 px-4 py-2 rounded-xl shadow-sm border border-slate-200 transition-colors duration-200 mt-3 cursor-pointer select-none">
                    <box-icon name="image-add" class="fill-slate-700"></box-icon>
                    <span>Subir Imagen</span>
                </button>
            </div>
        </div>
    </header>

    <main class="pt-28 max-w-5xl mx-auto px-4">
        <section id="home" class="py-16 bg-gradient-to-tr from-indigo-50 via-blue-50 to-rose-50 rounded-3xl mt-8 shadow border border-slate-100">
            <div class="px-8 py-4 text-center flex flex-col items-center">
                <h2 class="text-4xl sm:text-5xl font-semibold mb-4 text-transparent bg-gradient-to-r from-indigo-500 via-sky-400 to-rose-400 bg-clip-text select-none tracking-tight">
                    Galería Comunitaria
                </h2>
                <p class="text-lg sm:text-xl mb-10 text-slate-400 max-w-2xl mx-auto select-none">
                    Comparte tu amor por Miku Nakano en esta galería creada por y para la comunidad.
                </p>
                <button type="button" onclick="openUploadModal()" aria-label="Subir tu primera imagen" class="inline-flex items-center gap-2 px-8 py-3 rounded-full text-base font-medium bg-gradient-to-r from-blue-100 via-slate-50 to-rose-100 text-slate-700 shadow hover:from-blue-200 hover:to-rose-200 transition-colors border border-slate-100 cursor-pointer select-none">
                    <box-icon name="image-add" class="fill-slate-700"></box-icon>
                    Subir tu primera imagen
                </button>
            </div>
        </section>

        <div class="mt-12" id="gallery">
            <div class="space-y-12" id="home-view">
                <section class="py-8">
                    <div class="px-2">
                        <h3 class="text-xl sm:text-2xl font-semibold text-center mb-8 flex items-center gap-2 justify-center text-slate-500 select-none" data-aos="fade-up">
                            <box-icon name="timer" class="fill-slate-500"></box-icon>
                            Imágenes Recientes
                        </h3>
                        <div id="recent-images" class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-8" data-aos="fade-up" data-aos-delay="200"></div>
                        <div class="text-center mt-10">
                            <button type="button" onclick="showFullGallery()" aria-label="Ver todas las imágenes recientes" class="px-7 py-3 rounded-full bg-gradient-to-r from-slate-50 to-blue-100 text-slate-700 hover:from-blue-100 hover:to-slate-200 font-medium border border-slate-100 transition-colors cursor-pointer select-none">Ver todas las imágenes recientes</button>
                        </div>
                    </div>
                </section>

                <section class="py-8 bg-gradient-to-br from-violet-100 via-violet-50 to-slate-50 rounded-2xl">
                    <div class="px-2">
                        <h3 class="text-xl sm:text-2xl font-semibold text-center mb-8 flex items-center gap-2 justify-center text-violet-400 select-none" data-aos="fade-up">
                            <box-icon name="book-open" class="fill-violet-400"></box-icon>
                            Manga
                        </h3>
                        <div id="manga-images" class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-8" data-aos="fade-up" data-aos-delay="200"></div>
                        <div class="text-center mt-10">
                            <button type="button" onclick="showFullGallery('manga')" aria-label="Ver todas las imágenes de manga" class="px-7 py-3 rounded-full bg-gradient-to-r from-violet-50 to-violet-100 text-violet-500 hover:from-violet-200 hover:to-violet-300 font-medium border border-violet-100 transition-colors cursor-pointer select-none">Ver todas las imágenes de manga</button>
                        </div>
                    </div>
                </section>

                <section class="py-8">
                    <div class="px-2">
                        <h3 class="text-xl sm:text-2xl font-semibold text-center mb-8 flex items-center gap-2 justify-center text-green-400 select-none" data-aos="fade-up">
                            <box-icon name="tv" class="fill-green-400"></box-icon>
                            Anime
                        </h3>
                        <div id="anime-images" class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-8" data-aos="fade-up" data-aos-delay="200"></div>
                        <div class="text-center mt-10">
                            <button type="button" onclick="showFullGallery('anime')" aria-label="Ver todas las imágenes de anime" class="px-7 py-3 rounded-full bg-gradient-to-r from-green-50 to-green-100 text-green-500 hover:from-green-100 hover:to-green-200 font-medium border border-green-100 transition-colors cursor-pointer select-none">Ver todas las imágenes de anime</button>
                        </div>
                    </div>
                </section>

                <section class="py-8 bg-gradient-to-br from-pink-50 via-white to-pink-100 rounded-2xl">
                    <div class="px-2">
                        <h3 class="text-xl sm:text-2xl font-semibold text-center mb-8 flex items-center gap-2 justify-center text-pink-400 select-none" data-aos="fade-up">
                            <box-icon name="group" class="fill-pink-400"></box-icon>
                            Comunidad
                        </h3>
                        <div id="community-images" class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-8" data-aos="fade-up" data-aos-delay="200"></div>
                        <div class="text-center mt-10">
                            <button type="button" onclick="showFullGallery('comunity')" aria-label="Ver todas las imágenes de comunidad" class="px-7 py-3 rounded-full bg-gradient-to-r from-pink-50 to-pink-100 text-pink-500 hover:from-pink-100 hover:to-pink-200 font-medium border border-pink-100 transition-colors cursor-pointer select-none">Ver todas las imágenes de comunidad</button>
                        </div>
                    </div>
                </section>
            </div>

            <div class="hidden" id="gallery-view">
                <section class="py-12">
                    <div>
                        <div class="flex flex-wrap justify-center gap-4 mb-10">
                            <button type="button" onclick="filterGallery('all')" aria-label="Filtrar: Todas las imágenes" class="filter-btn px-7 py-3 rounded-full font-medium border border-slate-100 shadow-sm cursor-pointer select-none active bg-blue-100 text-blue-400 focus:outline-blue-100">Todas</button>
                            <button type="button" onclick="filterGallery('manga')" aria-label="Filtrar: Manga" class="filter-btn px-7 py-3 rounded-full font-medium border border-slate-100 shadow-sm cursor-pointer select-none bg-violet-100 text-violet-400 focus:outline-blue-100">Manga</button>
                            <button type="button" onclick="filterGallery('anime')" aria-label="Filtrar: Anime" class="filter-btn px-7 py-3 rounded-full font-medium border border-slate-100 shadow-sm cursor-pointer select-none bg-green-100 text-green-400 focus:outline-blue-100">Anime</button>
                            <button type="button" onclick="filterGallery('comunity')" aria-label="Filtrar: Comunidad" class="filter-btn px-7 py-3 rounded-full font-medium border border-slate-100 shadow-sm cursor-pointer select-none bg-pink-100 text-pink-400 focus:outline-blue-100">Comunidad</button>
                        </div>
                        <div id="gallery-grid" class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-8"></div>
                        <div class="text-center mt-12">
                            <button type="button" onclick="showHomeView()" aria-label="Volver al inicio" class="bg-gradient-to-r from-slate-50 to-blue-100 text-slate-700 px-7 py-3 rounded-full hover:from-blue-100 hover:to-slate-100 transition-colors font-medium flex items-center gap-2 mx-auto justify-center border border-slate-100 shadow-sm cursor-pointer select-none">
                                <box-icon name="exit" class="fill-slate-700"></box-icon>
                                Volver al inicio
                            </button>
                        </div>
                    </div>
                </section>
            </div>
        </div>
    </main>

    <!-- Modals -->

    <dialog id="upload-modal" class="fixed inset-0 bg-black/20 z-40 flex items-center justify-center">
        <div class="modal bg-white rounded-3xl w-full max-w-md shadow-xl overflow-y-auto max-h-[90vh] border border-slate-100">
            <div class="p-8">
                <div class="flex justify-between items-center mb-8">
                    <h3 class="text-2xl font-semibold text-slate-700 select-none">Subir Imagen</h3>
                    <button type="button" onclick="closeUploadModal()" aria-label="Cerrar modal de subida" class="fill-slate-400 hover:fill-slate-600 transition-colors duration-200 cursor-pointer">
                        <box-icon type="solid" name="x-circle"></box-icon>
                    </button>
                </div>
                <form id="upload-form" enctype="multipart/form-data">
                    <div class="mb-7">
                        <label class="block text-sm font-medium text-slate-600 mb-3 select-none">Imagen <span class="text-red-500">*</span></label>
                        <div id="dropZone" class="border-2 border-dashed border-slate-200 rounded-xl p-6 text-center hover:border-blue-200 transition-colors cursor-pointer bg-slate-50/30">
                            <input type="file" id="image-input" name="image" accept="image/*" class="hidden" required>
                            <div id="image-preview" class="hidden mb-4">
                                <img id="preview-img" class="max-w-full max-h-40 mx-auto rounded-lg shadow" />
                            </div>
                            <box-icon name="image-add" class="fill-slate-400"></box-icon>
                            <p class="text-slate-400 text-sm mt-2 select-none">Selecciona, arrastra o pega una imagen</p>
                            <p class="text-xs text-slate-300 mt-1 select-none">JPG, PNG, WEBP, GIF (máx. 5MB)</p>
                            <p class="text-xs text-slate-300 mt-1 select-none">También puedes usar Ctrl+V para pegar</p>
                        </div>
                    </div>
                    <div class="mb-7">
                        <label class="block text-sm font-medium text-slate-600 mb-3 select-none">Tu Alias <span class="text-red-500">*</span></label>
                        <input type="text" name="username" maxlength="30" placeholder="¿Cómo quieres que te conozcan?" class="w-full px-4 py-3 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-100 bg-slate-50 transition-colors select-none" required>
                    </div>
                    <div class="mb-7">
                        <label class="block text-sm font-medium text-slate-600 mb-3 select-none">Descripción <span class="text-red-500">*</span></label>
                        <textarea name="descripcion" maxlength="500" rows="4" placeholder="Describe tu imagen, contexto, fuente, etc." class="w-full px-4 py-3 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-100 bg-slate-50 resize-none transition-colors select-none" required></textarea>
                        <div class="text-right text-xs text-slate-400 mt-2 select-none">
                            <span id="desc-counter">0</span>/500
                        </div>
                    </div>
                    <div class="mb-7">
                        <label class="block text-sm font-medium text-slate-600 mb-3 select-none">Categoría <span class="text-red-500">*</span></label>
                        <div class="flex flex-col gap-3">
                            <label class="flex items-center gap-3 p-3 rounded-lg hover:bg-green-50 cursor-pointer transition-colors">
                                <input type="radio" name="category" value="anime" class="accent-green-400" required>
                                <box-icon name="tv"></box-icon>
                                <span class="select-none">Anime</span>
                            </label>
                            <label class="flex items-center gap-3 p-3 rounded-lg hover:bg-violet-50 cursor-pointer transition-colors">
                                <input type="radio" name="category" value="manga" class="accent-violet-400" required>
                                <box-icon name="book-open"></box-icon>
                                <span class="select-none">Manga</span>
                            </label>
                            <label class="flex items-center gap-3 p-3 rounded-lg hover:bg-pink-50 cursor-pointer transition-colors">
                                <input type="radio" name="category" value="comunity" class="accent-pink-400" required>
                                <box-icon name="group"></box-icon>
                                <span class="select-none">Comunidad</span>
                            </label>
                        </div>
                    </div>
                    <div class="mb-7">
                        <label class="flex flex-col items-start p-3 rounded-lg hover:bg-orange-50 cursor-pointer transition-colors">
                            <div class="select-none">
                                <input type="checkbox" name="adult_content" class="accent-orange-400">
                                <span class="font-medium text-slate-700 select-none select-none">Contenido +18</span>
                            </div>
                            <span class="text-xs text-slate-400 select-none">(Esta imagen la catalogas como contenido para adultos (desnudos, temas sexuales, etc.))</span>
                        </label>
                        <p class="text-xs text-orange-500 mt-3 flex items-center gap-1.5 select-none">
                            <box-icon name="info-circle" class="fill-orange-500"></box-icon>
                            Las imágenes +18 se mostrarán censuradas
                        </p>
                    </div>
                    <div class="flex gap-4">
                        <button type="button" onclick="closeUploadModal()" aria-label="Cancelar subida" class="flex-1 px-4 py-3 border border-slate-200 text-slate-400 rounded-xl hover:bg-slate-50 transition-colors cursor-pointer select-none focus:outline-none">Cancelar</button>
                        <button type="submit" id="submit-btn" aria-label="Subir Imagen" class="flex-1 px-4 py-3 bg-gradient-to-r from-blue-100 via-slate-50 to-rose-100 text-slate-700 rounded-xl shadow hover:from-blue-200 hover:to-rose-200 flex items-center justify-center gap-2 font-medium transition-colors cursor-pointer select-none focus:outline-none disabled:bg-slate-50 disabled:text-slate-400 disabled:cursor-not-allowed">
                            <box-icon name="upload"></box-icon>
                            Subir Imagen
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </dialog>

    <dialog id="detail-modal">
        <div class="modal bg-white rounded-3xl max-w-3xl w-full max-h-[90vh] overflow-y-auto shadow-xl border border-slate-100">
            <div class="p-8">
                <div class="flex justify-between items-center mb-8">
                    <h3 class="text-2xl font-semibold text-slate-700 select-none">Detalles de la Imagen</h3>
                    <button type="button" onclick="closeDetailModal()" aria-label="Cerrar detalles de la imagen" class="fill-slate-400 hover:fill-slate-600 transition-colors duration-200 cursor-pointer">
                        <box-icon type="solid" name="x-circle"></box-icon>
                    </button>
                </div>
                <div id="detail-content"></div>
            </div>
        </div>
    </dialog>

    <dialog id="likes-modal" class="fixed inset-0 bg-black/20 z-40 flex items-center justify-center">
        <div class="bg-white rounded-3xl max-w-xl w-full max-h-[90vh] overflow-y-auto shadow-xl border border-slate-100">
            <div class="p-8">
                <div class="flex justify-between items-center mb-8">
                    <h3 class="text-2xl font-semibold text-rose-400 flex items-center gap-2 select-none">
                        <box-icon name="heart-circle" class="fill-rose-400"></box-icon>
                        Mis Me Gustas
                    </h3>
                    <button type="button" onclick="closeLikesModal()" aria-label="Cerrar mis me gustas" class="fill-slate-400 hover:fill-slate-600 transition-colors duration-200 cursor-pointer">
                        <box-icon type="solid" name="x-circle"></box-icon>
                    </button>
                </div>
                <div id="likes-content" class="grid grid-cols-1 sm:grid-cols-2 gap-6"></div>
                <div id="no-likes" class="text-center py-8 hidden">
                    <box-icon name="heart-circle" class="fill-slate-400"></box-icon>
                    <p class="text-slate-400 text-base mt-2 select-none">Aún no has dado me gusta a ninguna imagen</p>
                    <p class="text-slate-300 text-sm select-none">¡Explora la galería y encuentra tus favoritas!</p>
                </div>
            </div>
        </div>
    </dialog>

    <dialog id="adult-warning-modal" class="fixed inset-0 bg-black/30 z-50 flex items-center justify-center">
        <div class="bg-white rounded-3xl max-w-sm w-full border border-orange-100 shadow-xl">
            <div class="p-8 text-center">
                <box-icon name="error-alt" class="fill-orange-400"></box-icon>
                <h3 class="text-xl font-semibold text-orange-400 mb-3 mt-2 select-none">Contenido +18</h3>
                <p class="text-slate-400 text-base mb-6 select-none">Esta imagen esta cataloga para adultos.<br>¿Estás seguro de que quieres verla?</p>
                <div class="flex gap-3">
                    <button type="button" onclick="closeAdultWarning()" aria-label="Cancelar ver contenido +18" class="flex-1 px-4 py-3 border border-slate-200 text-slate-400 rounded-xl hover:bg-slate-50 transition-colors whitespace-nowrap cursor-pointer select-none focus:outline-none">Cancelar</button>
                    <button type="button" onclick="showAdultContent()" aria-label="Ver contenido +18" class="flex-1 px-4 py-3 bg-gradient-to-r from-orange-100 to-rose-50 text-orange-600 rounded-xl hover:from-orange-200 hover:to-rose-100 font-medium transition-colors whitespace-nowrap cursor-pointer select-none focus:outline-none">Ver Contenido</button>
                </div>
            </div>
        </div>
    </dialog>

    <footer id="contact" class="mt-20 py-8 border-t border-slate-100 text-slate-400 text-sm">
        <div class="select-none p-2">
            <div class="flex justify-center items-center gap-2 flex-wrap text-center">
                <div>
                    <span>&copy;</span>
                    <span id="current-year"></span>
                    <span>Galería Nakano. Creado por la comunidad para la comunidad de Miku Nakano.</span>
                    <span> - </span>
                </div>
                <a href="https://github.com/AngelSg35395" target="_blank" class="flex items-center gap-1 hover:underline transition-75 duration-200">
                    <span class="text-slate-400">AngelSg35395</span>
                    <box-icon type='logo' name='github' class="fill-slate-400"></box-icon>
                </a>
            </div>
        </div>
    </footer>

    <!-- Scripts -->
    <script>
        AOS.init({
            duration: 800,
            once: true
        });
    </script>
</body>
</html>