// Global Variables
let allImages = [];
let currentView = 'home';
let currentFilter = 'all';
let likedImages = JSON.parse(localStorage.getItem('likedImages') || '[]');
let currentImageId = null;

// Start initialization
document.addEventListener('DOMContentLoaded', function() {
    CardTemplatesLoad();
    setTimeout(() => {
        loadImages();
        setupEventListeners();
        updateLikesCount();
        getCurrentYear();
    }, 800)
});

// Setup event listeners
function setupEventListeners() {
    // Upload Modal
    const uploadForm = document.getElementById('upload-form');
    const imageInput = document.getElementById('image-input');
    const descTextarea = document.querySelector('textarea[name="descripcion"]');
    
    uploadForm.addEventListener('submit', handleImageUpload);
    imageInput.addEventListener('change', handleImagePreview);
    descTextarea.addEventListener('input', updateDescCounter);
    
    // Click on upload area
    const uploadArea = document.querySelector('.border-dashed');
    uploadArea.addEventListener('click', () => imageInput.click());
}

// load API images
async function loadImages() {
    try {
        const response = await fetch('./api/images.php');
        const data = await response.json();
        
        if (data.success) {
            allImages = data.images;
            displayImages();
        } else {
            showError('Error al cargar las imágenes: ' + data.message);
        }
    } catch (error) {
        showError('Error de conexión: ' + error.message);
    }

    checkUrlImageId();
}

// Show images based on current view
function displayImages() {
    if (currentView === 'home') {
        displayHomeSections();
    } else {
        displayGalleryView();
    }
}

// Show sections of the main page
function displayHomeSections() {
    // Recent Images (last 8)
    const recentImages = allImages.slice(0, 8);
    displayImageGrid('recent-images', recentImages);

    // Images by category (last 6 of each)
    const mangaImages = allImages.filter(img => img.category === 'manga').slice(0, 6);
    const animeImages = allImages.filter(img => img.category === 'anime').slice(0, 6);
    const communityImages = allImages.filter(img => img.category === 'comunity').slice(0, 6);
    
    displayImageGrid('manga-images', mangaImages);
    displayImageGrid('anime-images', animeImages);
    displayImageGrid('community-images', communityImages);
}

// Show full gallery
function displayGalleryView() {
    let filteredImages = allImages;
    
    if (currentFilter !== 'all') {
        filteredImages = allImages.filter(img => img.category === currentFilter);
    }
    
    displayImageGrid('gallery-grid', filteredImages);
}

// Show grid of images
function displayImageGrid(containerId, images) {
    const container = document.getElementById(containerId);
    
    if (images.length === 0) {
        container.innerHTML = `
            <div class="col-span-full text-center py-12" aria-label="No hay imágenes disponibles">
                <box-icon name='image' size="96px" class="fill-gray-300 mb-4" aria-label="Ícono sin imágenes"></box-icon>
                <p class="text-gray-500 text-lg" aria-label="Mensaje sin imágenes">No hay imágenes disponibles</p>
                <p class="text-gray-400" aria-label="Invitación a subir imagen">¡Sé el primero en subir una imagen!</p>
            </div>
        `;
        return;
    }
    
    container.innerHTML = images.map(image => createImageCard(image)).join('');
}

// Create image card
function createImageCard(image) {
    const isLiked = likedImages.includes(image.id_image);
    const isAdult = image.allPublic == 0;
    const categoryColors = {
        'manga': 'purple',
        'anime': 'green',
        'comunity': 'pink'
    };
    
    return `
        <article class="bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1"
            data-aos="fade-up"
            aria-label="Tarjeta de imagen de @${image.username} en categoría ${image.category}">
            <!-- Header -->
            <header class="p-4 flex justify-between items-center" aria-label="Encabezado de la tarjeta">
                <div class="flex items-center space-x-2" aria-label="Usuario que subió la imagen">
                    <span class="text-sm font-medium text-gray-700 select-none" aria-label="Usuario">@${image.username}</span>
                </div>
                <div class="flex items-center gap-2" aria-label="Acciones principales de la imagen">
                    <button onclick="downloadImage('${image.path}')"
                        class="text-gray-400 hover:text-blue-600 transition-colors flex cursor-pointer"
                        aria-label="Descargar imagen de ${image.descripcion}">
                        <box-icon name='download' size="18px" class="fill-gray-400 cursor-pointer hover:fill-gray-600" aria-label="Ícono de descarga"></box-icon>
                    </button>
                    <button onclick="shareImage('${image.id_image}')"
                        class="text-gray-400 hover:text-blue-600 transition-colors flex cursor-pointer"
                        aria-label="Compartir imagen de ${image.descripcion}">
                        <box-icon name='share' size="18px" class="fill-gray-400 cursor-pointer hover:fill-gray-600" aria-label="Ícono de compartir"></box-icon>
                    </button>
                </div>
            </header>
            
            <!-- Image -->
            <section class="relative cursor-pointer" onclick="openImageDetail(${image.id_image})" aria-label="Vista previa de la imagen">
                <img src="${image.path}" draggable="false" alt="${image.descripcion}" 
                    class="w-full h-48 object-contain select-none ${isAdult ? 'blur-sm' : ''}" 
                    loading="lazy"
                    aria-label="Imagen publicada por ${image.username}${isAdult ? ' (Contenido +18)' : ''}">
                
                ${isAdult ? `
                    <div class="absolute inset-0 bg-opacity-50 flex items-center justify-center" aria-label="Aviso de imagen con contenido para adultos">
                        <div class="text-center text-red-900 w-full py-4 bg-white/50 text-shadow-sm text-shadow-red-900/50">
                            <box-icon name='error-alt' size="24px" class="fill-red-900"></box-icon>
                            <p class="font-semibold select-none" aria-label="Texto +18">Contenido +18</p>
                            <p class="text-sm select-none" aria-label="Instrucción para ver contenido adulto">Haz clic para ver</p>
                        </div>
                    </div>
                ` : ''}
                
                <!-- Overlay hover -->
                <div class="absolute inset-0 pointer-events-none group/overlay" aria-label="Descripción de la imagen al pasar el cursor">
                    <div class="transition-all duration-300 opacity-0 group-hover/overlay:opacity-100 pointer-events-auto flex items-end h-full">
                        <div class="p-4 w-full bg-white/55">
                            <p class="text-sm line-clamp-2 text-gray-800 select-none" aria-label="Descripción corta de la imagen">${image.descripcion}</p>
                        </div>
                    </div>
                </div>
            </section>
            
            <!-- Footer -->
            <footer class="p-4 flex justify-between items-center gap-2" aria-label="Sección de información y me gusta">
                <div class="flex items-center space-x-4" aria-label="Datos sobre la imagen">
                    <span class="text-xs text-gray-500 select-none" aria-label="Fecha de publicación">
                        <box-icon name='calendar' class="fill-gray-400" size="16px"></box-icon>
                        ${formatDate(image.pub_date)}
                    </span>
                    <span class="px-2 py-1 bg-${categoryColors[image.category]}-100 text-${categoryColors[image.category]}-700 text-xs rounded-full select-none"
                        aria-label="Categoría: ${image.category}">
                        ${image.category}
                    </span>
                </div>
                <button onclick="toggleLike(${image.id_image}, this)" 
                        class="cursor-pointer flex items-center space-x-1 text-gray-400 hover:text-red-500 transition-colors"
                        aria-label="${isLiked ? 'Quitar me gusta' : 'Dar me gusta'} a la imagen">
                    <box-icon name='heart' type='${isLiked ? 'solid' : 'regular'}' class="text-lg ${isLiked ? 'fill-red-600' : 'fill-red-300'}" aria-label="Ícono de me gusta"></box-icon>
                    <span class="text-sm select-none" aria-label="Número de me gusta">${image.likes}</span>
                </button>
            </footer>
        </article>
    `;
}

// open modal of upload
function openUploadModal() {
    document.getElementById('upload-modal').showModal();
    document.querySelector('body').style.overflow = 'hidden';
}

// close modal of upload
function closeUploadModal() {
    document.getElementById('upload-modal').close();
    document.querySelector('body').style.overflow = 'auto';
    resetUploadForm();
}

// Reset form of upload
function resetUploadForm() {
    document.getElementById('upload-form').reset();
    document.getElementById('image-preview').classList.add('hidden');
    document.getElementById('desc-counter').textContent = '0';
}

// show preview of image
function handleImagePreview(event) {
    const file = event.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('preview-img').src = e.target.result;
            document.getElementById('image-preview').classList.remove('hidden');
        };
        reader.readAsDataURL(file);
    }
}

// Update counter of description
function updateDescCounter(event) {
    const counter = document.getElementById('desc-counter');
    counter.textContent = event.target.value.length;
}

// handle upload of image
async function handleImageUpload(event) {
    event.preventDefault();
    
    const formData = new FormData(event.target);
    formData.append('action', 'upload');
    
    try {
        const response = await fetch('./api/images.php', {
            method: 'POST',
            body: formData
        });
        
        const data = await response.json();
        
        if (data.success) {
            showSuccess('¡Imagen subida exitosamente!');
            closeUploadModal();
            loadImages(); // Reload Images
        } else {
            showError(data.message);
        }
    } catch (error) {
        showError('Error al subir la imagen: ' + error.message);
    }
}

function openImageDetail(imageId) {
    const image = allImages.find(img => img.id_image == imageId);
    if (!image) return;
    
    currentImageId = imageId;
    
    if (image.allPublic == 0 && !document.querySelector('#detail-modal').open) {
        // Show warning for +18 content
        document.getElementById('adult-warning-modal').showModal();
        document.querySelector('body').style.overflow = 'hidden';
    } else {
        showImageDetail(image);
    }
}

function showAdultContent() {
    const image = allImages.find(img => img.id_image == currentImageId);
    if (image) {
        showImageDetail(image, true);
    }
    closeAdultWarning();
    document.querySelector('body').style.overflow = 'hidden';
}

// close warning for +18 content
function closeAdultWarning() {
    document.getElementById('adult-warning-modal').close();
    document.querySelector('body').style.overflow = 'auto';
    if (!document.querySelector('#detail-modal').open) {
        deleteUrlParams();
    }
}

// Show details of image
function showImageDetail(image) {
    const isLiked = likedImages.includes(image.id_image);
    const categoryColors = {
        'manga': 'purple',
        'anime': 'green',
        'comunity': 'pink'
    };
    
    const detailContent = document.getElementById('detail-content');
    detailContent.innerHTML = `
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6" aria-label="Detalle de la imagen seleccionada">
            <!-- image -->
            <div class="relative" aria-label="Vista ampliada de la imagen">
                <img src="${image.path}" 
                     alt="${image.descripcion}" 
                     class="w-full h-auto rounded-lg select-none"
                     loading="lazy"
                     draggable="false"
                     aria-label="Imagen publicada por ${image.username}${image.allPublic == 0 ? ' (Contenido +18)' : ''}"
                >
            </div>
            
            <!-- information -->
            <div class="space-y-4" aria-label="Información y acciones de la imagen">
                <div aria-label="Información del autor, fecha y categoría">
                    <h4 class="text-lg font-semibold text-gray-800 mb-2 select-none" aria-label="Título sección información">Información</h4>
                    <div class="space-y-2">
                        <div class="flex items-center space-x-2" aria-label="Usuario que subió la imagen">
                            <box-icon name='group' class="fill-gray-400" aria-label="Ícono usuario"></box-icon>
                            <span class="text-gray-700 select-none" aria-label="Nombre de usuario">@${image.username}</span>
                        </div>
                        <div class="flex items-center space-x-2" aria-label="Fecha de publicación">
                            <box-icon name='calendar' class="fill-gray-400" aria-label="Ícono calendario"></box-icon>
                            <span class="text-gray-700 select-none" aria-label="Fecha">${formatDate(image.pub_date)}</span>
                        </div>
                        <div class="flex items-center space-x-2" aria-label="Categoría de la imagen">
                            <span class="px-2 py-1 bg-${categoryColors[image.category]}-100 text-${categoryColors[image.category]}-700 text-sm rounded-full select-none" aria-label="Categoría">${image.category}</span>
                        </div>
                    </div>
                </div>
                
                <div aria-label="Descripción de la imagen">
                    <h4 class="text-lg font-semibold text-gray-800 mb-2 select-none" aria-label="Título sección descripción">Descripción</h4>
                    <p class="text-gray-600 select-none" aria-label="Texto descriptivo">${image.descripcion}</p>
                </div>
                
                <div class="flex items-center justify-between pt-4 border-t gap-2 flex-wrap" aria-label="Acciones sobre la imagen">
                    <button onclick="toggleLike(${image.id_image}, this)" 
                        class="cursor-pointer flex space-x-1 px-4 py-2 rounded-lg transition-colors ${isLiked ? 'bg-red-100 text-red-600' : 'bg-gray-100 text-gray-600 hover:bg-red-100 hover:text-red-600'}"
                        aria-label="${isLiked ? 'Quitar me gusta de la imagen' : 'Dar me gusta a la imagen'}">
                        <box-icon name='heart' type='${isLiked ? 'solid' : 'regular'}' class="text-xl ${isLiked ? 'fill-red-600' : 'fill-red-300'}" aria-label="Ícono de me gusta"></box-icon>
                        <span class="select-none" aria-label="Cantidad de me gusta">${image.likes}</span>
                    </button>
                    
                    <div class="flex items-center flex-wrap gap-2" aria-label="Opciones de compartir y descargar">
                        <button onclick="shareImage('${image.id_image}')" 
                                class="cursor-pointer flex items-center space-x-2 px-4 py-2 bg-gray-100 text-gray-600 rounded-lg hover:bg-gray-200 transition-colors"
                                aria-label="Compartir imagen">
                            <box-icon name='share' class="fill-gray-600" aria-label="Ícono de compartir"></box-icon>
                            <span class="select-none" aria-label="Texto compartir">Compartir</span>
                        </button>
                        <button onclick="downloadImage('${image.path}')" 
                                class="cursor-pointer flex items-center space-x-2 px-4 py-2 bg-blue-100 text-blue-600 rounded-lg hover:bg-blue-200 transition-colors"
                                aria-label="Descargar imagen">
                            <box-icon name='download' class="fill-blue-600" aria-label="Ícono de descarga"></box-icon>
                            <span class="select-none" aria-label="Texto descargar">Descargar</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    `;
    
    document.getElementById('detail-modal').showModal();
    document.querySelector('body').style.overflow = 'hidden';
    createImageUrl(image.id_image);
}

// close modal of details
function closeDetailModal() {
    document.getElementById('detail-modal').close();
    deleteUrlParams();

    if (!document.getElementById('likes-modal').open) {
        document.querySelector('body').style.overflow = 'auto';
    }
}

// toggle like
async function toggleLike(imageId, buttonElement) {
    const isLiked = likedImages.includes(imageId);
    const action = isLiked ? 'remove' : 'add';
    
    try {
        const formData = new FormData();
        formData.append('action', 'like');
        formData.append('id', imageId);
        formData.append('action_type', action);
        
        const response = await fetch('./api/images.php', {
            method: 'POST',
            body: formData
        });
        
        const data = await response.json();
        
        if (data.success) {
            // Update localStorage
            if (action === 'add') {
                likedImages.push(imageId);
            } else {
                likedImages = likedImages.filter(id => id !== imageId);
            }
            localStorage.setItem('likedImages', JSON.stringify(likedImages));
            
            // Update UI
            updateLikeButton(buttonElement, !isLiked, data.likes);
            updateLikesCount();
            
            // Reload images to update counters
            loadImages();

            // Reload likes images in the modal
            const likesContent = document.getElementById('likes-content');
            const noLikes = document.getElementById('no-likes');

            if (likedImages.length <= 0) {
                likesContent.classList.add('hidden');
                noLikes.classList.remove('hidden');
            } else {
                noLikes.classList.add('hidden');
                likesContent.classList.remove('hidden');

                // Show only images with like
                const likedImagesData = allImages.filter(img => likedImages.includes(img.id_image));
                likesContent.innerHTML = likedImagesData.map(image => createImageCard(image)).join('');
                likesContent.querySelectorAll('[data-aos]').forEach(el => {
                    el.removeAttribute('data-aos');
                });
            }
        } else {
            showError('Error al actualizar el like: ' + data.message);
        }
    } catch (error) {
        showError('Error de conexión: ' + error.message);
    }
}

// Update button of like
function updateLikeButton(buttonElement, isLiked, likesCount) {
    const icon = buttonElement.querySelector('box-icon');
    const countSpan = buttonElement.querySelector('span');
    
    icon.className = isLiked ? 'fill-red-500' : 'fill-gray-400';
    
    if (countSpan) {
        countSpan.textContent = likesCount;
    }
}

// Update counter of likes in header
function updateLikesCount() {
    const countElement = document.getElementById('likes-count');
    const count = likedImages.length;
    
    if (count > 0) {
        countElement.textContent = (count > 99 ? '+99' : count);
        countElement.classList.remove('hidden');
    } else {
        countElement.classList.add('hidden');
    }
}

// open modal of likes
function openLikesModal() {
    const likesContent = document.getElementById('likes-content');
    const noLikes = document.getElementById('no-likes');
    
    if (likedImages.length <= 0) {
        likesContent.classList.add('hidden');
        noLikes.classList.remove('hidden');
    } else {
        noLikes.classList.add('hidden');
        likesContent.classList.remove('hidden');
        
        // Show only images with like
        const likedImagesData = allImages.filter(img => likedImages.includes(img.id_image));

        // Remove AOS animation
        likesContent.innerHTML = likedImagesData.map(image => createImageCard(image)).join('');
        // Remove the "data-aos" attribute from all child elements in likesContent (removes animation)
        likesContent.querySelectorAll('[data-aos]').forEach(el => {
            el.removeAttribute('data-aos');
        });
    }
    
    document.getElementById('likes-modal').showModal();
    document.querySelector('body').style.overflow = 'hidden';
}

// close modal of likes
function closeLikesModal() {
    document.getElementById('likes-modal').close();
    document.querySelector('body').style.overflow = 'auto';
}

// Show full gallery view
function showFullGallery(category = 'all') {
    currentView = 'gallery';
    currentFilter = category;
    
    document.getElementById('home-view').classList.add('hidden');
    document.getElementById('gallery-view').classList.remove('hidden');
    updateFilterButtons();
    displayGalleryView();
}

// Show home view
function showHomeView() {
    currentView = 'home';
    
    document.getElementById('gallery-view').classList.add('hidden');
    document.getElementById('home-view').classList.remove('hidden');
    
    displayHomeSections();
}

// Filter gallery
function filterGallery(category) {
    currentFilter = category;
    updateFilterButtons();
    displayGalleryView();
}

// Update buttons of filter
function updateFilterButtons() {
    document.querySelectorAll('.filter-btn').forEach(btn => {
        btn.classList.remove('active');
    });
    
    const activeBtn = document.querySelector(`[onclick="filterGallery('${currentFilter}')"]`);
    if (activeBtn) {
        activeBtn.classList.add('active');
    }
}

// Download image
function downloadImage(imagePath) {
    const link = document.createElement('a');
    link.href = imagePath;
    link.download = imagePath.split('/').pop();
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);
}

// Share image
function shareImage(imageId) {
    const shareUrl = `${window.location.origin}/?id=${imageId}`;

    navigator.clipboard.writeText(shareUrl).then(() => {
        showSuccess('URL de la imagen copiada al portapapeles');
    }).catch(() => {
        showError('No se pudo copiar el enlace al portapapeles');
    });
}

// Toggle mobile menu
function toggleMobileMenu() {
    const menu = document.getElementById('mobile-menu');
    menu.classList.toggle('hidden');
}

// Format date
function formatDate(dateString) {
    const date = new Date(dateString);
    return date.toLocaleDateString('es-MX', {
        day: '2-digit',
        month: '2-digit',
        year: 'numeric'
    });
}

// Show success message
function showSuccess(message) {
    const toast = document.createElement('div');
    toast.className = 'fixed top-4 right-4 bg-green-300 text-white px-6 py-3 rounded-lg shadow-lg z-50 transform translate-x-full transition-transform duration-300';
    toast.innerHTML = `
        <div class="flex items-center space-x-2" role="status" aria-live="polite" aria-label="Mensaje de éxito">
            <box-icon name="check-circle" size="24px" class="fill-green-700" aria-label="Ícono de éxito"></box-icon>
            <span class="select-none text-green-700" aria-label="Texto del mensaje de éxito">${message}</span>
        </div>
    `;
    
    document.body.appendChild(toast);
    
    setTimeout(() => {
        toast.classList.remove('translate-x-full');
    }, 100);
    
    setTimeout(() => {
        toast.classList.add('translate-x-full');
        setTimeout(() => {
            document.body.removeChild(toast);
        }, 300);
    }, 3000);
}

// Show error message
function showError(message) {
    const toast = document.createElement('div');
    toast.className = 'fixed top-4 right-4 bg-red-300 text-white px-6 py-3 rounded-lg shadow-lg z-50 transform translate-x-full transition-transform duration-300';
    toast.innerHTML = `
        <div class="flex items-center space-x-2" role="alert" aria-live="assertive" aria-label="Mensaje de error">
            <box-icon name="error-circle" size="24px" class="fill-red-700" aria-label="Ícono de error"></box-icon>
            <span class="select-none text-red-700" aria-label="Texto del mensaje de error">${message}</span>
        </div>
    `;
    
    document.body.appendChild(toast);
    
    setTimeout(() => {
        toast.classList.remove('translate-x-full');
    }, 100);
    
    setTimeout(() => {
        toast.classList.add('translate-x-full');
        setTimeout(() => {
            document.body.removeChild(toast);
        }, 300);
    }, 5000);
}

// Get current year
function getCurrentYear() {
    const currentYear = new Date().getFullYear();
    document.getElementById('current-year').textContent = currentYear;
}

// Create card templates
function CardTemplatesLoad() {
    const cardTemplate = `
        <div class="w-full flex justify-center items-center" aria-label="Contenedor de tarjeta en carga">
            <div class="overflow-hidden rounded-xl bg-white shadow-lg w-[215px]" aria-label="Tarjeta de imagen en carga">
                <!-- Header -->
                <div class="flex items-center justify-between p-4" aria-label="Encabezado de la tarjeta en carga">
                    <div class="flex items-center space-x-2" aria-label="Usuario en carga">
                        <div class="h-6 w-6 rounded-full bg-gray-200" aria-label="Avatar en carga"></div>
                        <div class="h-4 w-20 rounded bg-gray-200" aria-label="Nombre de usuario en carga"></div>
                    </div>
                    <div class="h-5 w-5 rounded-full bg-gray-200" aria-label="Acción principal en carga"></div>
                </div>
                <!-- Image skeleton -->
                <div class="relative flex h-48 w-full items-center justify-center bg-gray-200 animate-pulse" aria-label="Imagen en carga"></div>
                <!-- Footer -->
                <div class="flex items-center justify-between gap-2 p-4" aria-label="Pie de tarjeta en carga">
                    <div class="flex items-center space-x-4" aria-label="Datos secundarios en carga">
                        <div class="h-3 w-12 rounded bg-gray-200" aria-label="Dato de imagen en carga"></div>
                        <div class="h-4 w-20 rounded-full bg-gray-200" aria-label="Categoría en carga"></div>
                    </div>
                    <div class="flex items-center space-x-1" aria-label="Acciones secundarias en carga">
                        <div class="h-4 w-4 rounded-full bg-gray-200" aria-label="Ícono de acción en carga"></div>
                        <div class="h-3 w-6 rounded bg-gray-200" aria-label="Contador de acción en carga"></div>
                    </div>
                </div>
            </div>
        </div>
        `;

    const cardTemplates = [
        "recent-images", 
        "manga-images",
        "anime-images",
        "community-images"
    ]

    cardTemplates.forEach(templateId => {
        const template = document.getElementById(templateId);
        for (let i = 0; i < 8; i++) {
            template.innerHTML += cardTemplate;
        }
    });
}

// Close modals when clicking outside
document.addEventListener('click', function(event) {
    const modals = ['upload-modal', 'detail-modal', 'likes-modal', 'adult-warning-modal'];
    
    modals.forEach(modalId => {
        const modal = document.getElementById(modalId);
        if (modal && !modal.classList.contains('hidden') && event.target === modal) {
            if (modalId === 'upload-modal') closeUploadModal();
            else if (modalId === 'detail-modal') closeDetailModal();
            else if (modalId === 'likes-modal') closeLikesModal();
            else if (modalId === 'adult-warning-modal') closeAdultWarning();
        }
    });
});

// Close modals with Escape
document.addEventListener('keydown', function(event) {
    if (event.key === 'Escape') {
        if (!document.getElementById('upload-modal').classList.contains('hidden')) {
            closeUploadModal();
        } else if (!document.getElementById('detail-modal').classList.contains('hidden')) {
            closeDetailModal();
        } else if (!document.getElementById('likes-modal').classList.contains('hidden')) {
            closeLikesModal();
        } else if (!document.getElementById('adult-warning-modal').classList.contains('hidden')) {
            closeAdultWarning();
        }

        if (document.querySelector('body').style.overflow === 'hidden') {
            document.querySelector('body').style.overflow = 'auto';
        }
    }
});

// Create image url
function createImageUrl(imageID) {
    const url = `${window.location.pathname}?id=${imageID}`;
    history.pushState({ path: imageID }, '', url);
};

// Delete url params
function deleteUrlParams() {
    const url = new URL(window.location.href);
    url.searchParams.delete('id');
    history.pushState({ path: null }, '', url.toString());
};

// Detect if ?id to load exists in the url
function checkUrlImageId() {
    const params = new URLSearchParams(window.location.search);
    if (!params.has('id')) return;
    
    const imageId = params.get('id');
    if (imageId && allImages.find(img => img.id_image == imageId)) {
        openImageDetail(imageId);
    } else {
        deleteUrlParams();
        showError('No se encontró la imagen');
    }
};

window.addEventListener('popstate', function(event) {
    const params = new URLSearchParams(window.location.search);
    const imageId = params.get('id');
    if (imageId) {
        openImageDetail(imageId);
    }
});

// Dropzone and paste events
function ImageModalPreview(file) {
    if (!file || !file.type.startsWith('image/')) {
        showError('Por favor selecciona un archivo de imagen válido');
        return;
    }

    const url = URL.createObjectURL(file);
    document.getElementById('preview-img').src = url;
    document.querySelector('#image-preview').classList.remove('hidden');

    const dataTransfer = new DataTransfer();
    dataTransfer.items.add(file);
    document.getElementById('image-input').files = dataTransfer.files;
}

// Paste in the upload modal
document.querySelector('body').addEventListener('paste', e => {
    if (!document.querySelector('#upload-modal').open) return;
    e.preventDefault();
    const items = e.clipboardData.items;
    
    for (const item of items) {
        if (item.type.startsWith('image/')) {
            const blob = item.getAsFile();
            const file = new File([blob], 'imagen_pegada.png', { type: blob.type });
            ImageModalPreview(file);
            showSuccess('Imagen pegada correctamente');
            break;
        }
    }
});

const dropZone = document.getElementById('dropZone');
// Drag and drop events
dropZone.addEventListener('dragover', e => {
    e.preventDefault();
});

dropZone.addEventListener('dragenter', e => {
    e.preventDefault();
});

dropZone.addEventListener('dragleave', e => {
    e.preventDefault();
});

dropZone.addEventListener('drop', e => {
    e.preventDefault();
    
    const files = e.dataTransfer.files;
    if (files && files.length > 0) {
        const file = files[0];
        ImageModalPreview(file);
        showSuccess('Imagen arrastrada correctamente');
    }
});